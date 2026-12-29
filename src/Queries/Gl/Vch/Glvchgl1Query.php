<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\Gl\Vch;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGetSttRec;
use Diepxuan\Simba\StoredProcedures\AsGLDelCt1;
use Diepxuan\Simba\StoredProcedures\AsGLDelPh1;
use Diepxuan\Simba\StoredProcedures\AsGLFilt1;
use Diepxuan\Simba\StoredProcedures\AsGLGetCt1;
use Diepxuan\Simba\StoredProcedures\AsGLInsCt1;
use Diepxuan\Simba\StoredProcedures\AsGLInsPh1;
use Diepxuan\Simba\StoredProcedures\AsGLUpdPh1;
use Illuminate\Support\Collection;

/**
 * Đọc PHIẾU KẾ TOÁN `GlPh1` (header) + `GlCt1` (chi tiết) — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `Gl\Vch\Glvchgl1` và API
 * `Api\V1\Gl\Vch\Glvchgl1Controller` đều gọi class này.
 *
 * ## Vì sao chỉ đọc
 *
 * Web chỉ hiển thị danh sách + chọn một phiếu để xem chi tiết (`selectVoucher`),
 * không có nút thêm/sửa/xoá. API đối xứng 1-1 nên chỉ đọc.
 *
 * ## ⚠️ `asGLFilt1` NHẬN SQL WHERE FRAGMENT — CẨN THẬN INJECTION
 *
 * `pKeyPh` / `pKeyCt` là **đoạn SQL WHERE** (nvarchar 1000) chứ không phải tham
 * số lọc thông thường. Web tự ghép chuỗi và escape quote bằng cách nhân đôi:
 * ```php
 * $s = str_replace("'", "''", $this->pSearch);
 * $keyPh[] = "so_ct like N'%{$s}%'";
 * ```
 * Query này làm **y hệt web** — KHÔNG cho client truyền WHERE thô. `search` chỉ
 * đi vào `so_ct like N'%...%'` sau khi đã nhân đôi quote; các điều kiện còn lại
 * là hằng (`ma_cty`, `ma_ct`) lấy từ context/const.
 *
 * ## Mã chứng từ cố định `GL1`
 *
 * `Glvchgl1::$MA_CT = 'GL1'` — màn này chỉ phiếu kế toán loại `GL1`.
 *
 * ## Dữ liệu thật
 *
 * `GlPh1` = **29 dòng** (cty 001), `GlCt1` = 58 dòng. `GlCt` tổng = 811.576 dòng
 * (nhiều loại chứng từ khác).
 *
 * Nguồn dữ liệu:
 * - `asGLFilt1` (pKeyPh, pKeyCt) — danh sách
 * - `asGLGetCt1` (pMa_cty, pStt_rec, pStruct) — chi tiết
 */
class Glvchgl1Query
{
    use ResolvesCompany;

    /** Mã chứng từ cố định — đồng bộ web `Glvchgl1::MA_CT`. */
    public const MA_CT = 'GL1';

    /**
     * Danh sách phiếu kế toán.
     *
     * @param null|string $search Tìm theo `so_ct` (LIKE `%...%`)
     * @param null|string $maCty
     *
     * @return Collection<int, object>
     */
    public function list(array|string|null $filters = null, ?string $maCty = null): Collection
    {
        // Tương thích signature cũ: list(?string $search, ?string $maCty).
        if (\is_string($filters) || null === $filters) {
            $filters = ['search' => $filters];
        }

        $companyCode = $this->resolveCompanyCode($maCty ?? ($filters['ma_cty'] ?? null));
        $this->assertCompanyAccess($companyCode);

        $f = static fn (string $k): string => trim((string) ($filters[$k] ?? ''));
        $esc = fn (string $v): string => $this->escape($v);

        $keyPh = [
            "ma_cty = '" . $esc($companyCode) . "'",
            "ma_ct = '" . $esc(self::MA_CT) . "'",
        ];

        $keyword = $f('search');
        if ('' !== $keyword) {
            $keyPh[] = "so_ct like N'%" . $esc($keyword) . "%'";
        }

        // Task 597 — Tìm kiếm nâng cao (frmGlVchGL1Find + frmVoucherFind).
        if ('' !== $f('ngay_ct1')) {
            $keyPh[] = "ngay_ct >= '" . $esc($f('ngay_ct1')) . "'";
        }
        if ('' !== $f('ngay_ct2')) {
            $keyPh[] = "ngay_ct <= '" . $esc($f('ngay_ct2')) . " 23:59:59'";
        }

        if ('' !== $f('so_ct1') && '' !== $f('so_ct2')) {
            $keyPh[] = "(so_ct between N'" . $esc($f('so_ct1')) . "' and N'" . $esc($f('so_ct2')) . "')";
        } elseif ('' !== $f('so_ct1')) {
            $keyPh[] = "so_ct >= N'" . $esc($f('so_ct1')) . "'";
        } elseif ('' !== $f('so_ct2')) {
            $keyPh[] = "so_ct <= N'" . $esc($f('so_ct2')) . "'";
        }

        if ('' !== $f('so_tien1') && '' !== $f('so_tien2')) {
            $keyPh[] = '(t_tt_nt between ' . (float) $f('so_tien1') . ' and ' . (float) $f('so_tien2') . ')';
        } elseif ('' !== $f('so_tien1')) {
            $keyPh[] = 't_tt_nt >= ' . (float) $f('so_tien1');
        } elseif ('' !== $f('so_tien2')) {
            $keyPh[] = 't_tt_nt <= ' . (float) $f('so_tien2');
        }

        // Thông tin chi tiết → GLCT1 (SP lọc `stt_rec in (select ... GLCT1 where @pKeyCt)`).
        $ctFilter = "ma_cty = '" . $esc($companyCode) . "'";
        foreach ([
            'ma_kh'   => 'ma_kh',
            'tk'      => 'tk',
            'ma_bp'   => 'ma_bp',
            'ma_phi'  => 'ma_phi',
            'ma_hd'   => 'ma_hd',
            'ma_spct' => 'ma_spct',
            'ma_lo'   => 'ma_lo',
        ] as $key => $col) {
            $val = $f($key);
            if ('' === $val) {
                continue;
            }
            $ctFilter .= " and {$col} like N'" . $esc($val) . "%'";
        }
        if ('' !== $f('dien_giai')) {
            $ctFilter .= " and dien_giai like N'%" . $esc($f('dien_giai')) . "%'";
        }

        return AsGLFilt1::call([
            'pKeyPh' => implode(' and ', $keyPh),
            'pKeyCt' => $ctFilter,
        ]);
    }

    /**
     * Một phiếu theo `stt_rec` — khớp **CHÍNH XÁC**.
     *
     * @return null|object
     */
    public function findBySttRec(string $sttRec, ?string $maCty = null): ?object
    {
        $target = trim($sttRec);

        if ('' === $target) {
            return null;
        }

        foreach ($this->list(null, $maCty) as $row) {
            if (trim((string) $this->value($row, 'stt_rec')) === $target) {
                return $row;
            }
        }

        return null;
    }

    /**
     * Chi tiết phiếu kế toán.
     *
     * @return Collection<int, object>
     */
    public function details(string $sttRec, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsGLGetCt1::call([
            'pMa_cty'  => $companyCode,
            'pStt_rec' => trim($sttRec),
            'pStruct'  => '0',
        ]);
    }

    /**
     * Nhân đôi dấu nháy đơn — escape phần `so_ct` trong WHERE.
     *
     * Lưu ý: `ProcedureCaller` cũng escape toàn bộ giá trị truyền vào (nhân đôi
     * quote lần nữa) — đúng như web. Nhờ vậy giá trị cuối cùng SP nhận được vẫn
     * là chuỗi đã escape an toàn.
     */
    private function escape(string $value): string
    {
        return str_replace("'", "''", $value);
    }

    private function value(object $row, string $key): mixed
    {
        return $row->{$key} ?? $row->{strtoupper($key)} ?? null;
    }

    /**
     * Tên cột của dòng phiếu đầu (header).
     *
     * @return list<string>
     */
    public function columns(Collection $rows): array
    {
        $first = $rows->first();

        if (null === $first) {
            return [];
        }

        return array_keys(\is_array($first) ? $first : get_object_vars($first));
    }

    /**
     * Sinh `stt_rec` mới cho GL1 — `asGetSttRec` (pMa_cty, pMa_ct).
     */
    public function newSttRec(?string $maCty = null, string $maCt = 'GL1'): string
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $rows = AsGetSttRec::call([
            'pMa_cty' => $companyCode,
            'pMa_ct'  => $maCt,
        ]);
        $first = $rows->first();

        if (null === $first) {
            return '';
        }

        $arr = \is_array($first) ? $first : (array) $first;

        return (string) ($arr['pStt_rec'] ?? $arr['stt_rec'] ?? '');
    }

    /**
     * Lưu header phiếu kế toán — INSERT (`asGLInsPh1`) / UPDATE (`asGLUpdPh1`).
     *
     * Cả 2 SP **22 tham số**; `pRet` OUTPUT: `0` = thành công.
     * `asGLInsPh1` dùng `pUser`, `asGLUpdPh1` dùng `pLUser`.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool, stt_rec:string, ret:int}
     */
    public function saveHeader(array $data, ?string $maCty = null, string $user = 'SYSTEM', bool $isUpdate = false): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $s = static fn (string $k, string $d = ''): string => trim((string) ($data[$k] ?? $d));
        $n = static fn (string $k, float $d = 0.0): float => (float) ($data[$k] ?? $d);

        $ngayCt = $s('ngay_ct');

        $payload = [
            'pMa_cty'       => $companyCode,
            'pMa_ct'        => $s('ma_ct', 'GL1'),
            'pStt_rec'      => $s('stt_rec'),
            'pSo_ct'        => $s('so_ct'),
            'pNgay_ct'      => '' !== $ngayCt ? $ngayCt : now()->toDateString(),
            'pNgay_lct'     => $s('ngay_lct') !== '' ? $s('ngay_lct') : ('' !== $ngayCt ? $ngayCt : now()->toDateString()),
            'pNt_ph'        => $s('nt_ph', '1'),
            'pKht_thue_vao' => false,
            'pKht_thue_ra'  => false,
            'pMa_nt'        => $s('ma_nt', 'VND'),
            'pTy_gia'       => $n('ty_gia', 1.0) > 0 ? $n('ty_gia', 1.0) : 1.0,
            'pT_tien'       => $n('t_tien'),
            'pT_tien_nt'    => $n('t_tien_nt'),
            'pT_thue_vao'   => $n('t_thue_vao'),
            'pT_thue_ra'    => $n('t_thue_ra'),
            'pT_thue_vao_nt' => $n('t_thue_vao_nt'),
            'pT_thue_ra_nt' => $n('t_thue_ra_nt'),
            'pT_tt'         => $n('t_tt'),
            'pT_tt_nt'      => $n('t_tt_nt'),
            'pTrang_thai'   => $s('trang_thai'),
        ];

        if ($isUpdate) {
            $payload['pLUser'] = $user;
            $class = AsGLUpdPh1::class;
        } else {
            $payload['pUser'] = $user;
            $class = AsGLInsPh1::class;
        }

        /** @var Collection $result */
        $result = $class::call($payload);
        $row = $result->first();
        $ret = \is_array($row) ? ($row['pRet'] ?? 0) : ($row->pRet ?? 0);

        return [
            'ok'      => 0 === (int) $ret,
            'stt_rec' => $s('stt_rec'),
            'ret'     => (int) $ret,
        ];
    }

    /**
     * Xoá toàn bộ chi tiết của phiếu — `asGLDelCT1` (pMa_cty, pStt_rec).
     *
     * @return array{ok:bool, stt_rec:string, ret:int}
     */
    public function deleteDetails(string $sttRec, ?string $maCty = null): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        /** @var Collection $result */
        $result = AsGLDelCt1::call([
            'pMa_cty'  => $companyCode,
            'pStt_rec' => trim($sttRec),
        ]);
        $row = $result->first();
        $ret = \is_array($row) ? ($row['pRet'] ?? 0) : ($row->pRet ?? 0);

        return [
            'ok'      => 0 === (int) $ret,
            'stt_rec' => $sttRec,
            'ret'     => (int) $ret,
        ];
    }

    /**
     * Thêm 1 dòng chi tiết — `asGLInsCt1` (20 tham số), `pRet` OUTPUT.
     *
     * @param array<string, mixed> $row
     *
     * @return array{ok:bool, ret:int}
     */
    public function insertDetail(string $sttRec, int $index, array $row, ?string $maCty = null): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $s = static fn (string $k, string $d = ''): string => trim((string) ($row[$k] ?? $d));
        $n = static fn (string $k, float $d = 0.0): float => (float) ($row[$k] ?? $d);

        /** @var Collection $result */
        $result = AsGLInsCt1::call([
            'pMa_cty'    => $companyCode,
            'pStt_rec'   => trim($sttRec),
            'pStt_rec0'  => sprintf('%03d', $index),
            'pTk'        => $s('tk'),
            'pMa_nt'     => $s('ma_nt', 'VND'),
            'pTy_gia'    => $n('ty_gia', 1.0) > 0 ? $n('ty_gia', 1.0) : 1.0,
            'pMa_kh'     => $s('ma_kh'),
            'pDien_giai' => $s('dien_giai'),
            'pPs_co'     => $n('ps_co'),
            'pPs_co_nt'  => $n('ps_co_nt'),
            'pPs_no'     => $n('ps_no'),
            'pPs_no_nt'  => $n('ps_no_nt'),
            'pNh_dk'     => $s('nh_dk'),
            'pMa_ku'     => $s('ma_ku'),
            'pMa_lo'     => $s('ma_lo'),
            'pMa_bp'     => $s('ma_bp'),
            'pMa_hd'     => $s('ma_hd'),
            'pMa_phi'    => $s('ma_phi'),
            'pMa_spct'   => $s('ma_spct'),
        ]);
        $r = $result->first();
        $ret = \is_array($r) ? ($r['pRet'] ?? 0) : ($r->pRet ?? 0);

        return [
            'ok'  => 0 === (int) $ret,
            'ret' => (int) $ret,
        ];
    }

    /**
     * Xoá cả phiếu (header) — `asGLDelPh1` (pMa_cty, pStt_rec, pLUser, pRet).
     *
     * @return array{ok:bool, stt_rec:string, ret:int}
     */
    public function delete(string $sttRec, ?string $maCty = null, string $user = 'SYSTEM'): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        /** @var Collection $result */
        $result = AsGLDelPh1::call([
            'pMa_cty'  => $companyCode,
            'pStt_rec' => trim($sttRec),
            'pLUser'   => $user,
        ]);
        $row = $result->first();
        $ret = \is_array($row) ? ($row['pRet'] ?? 0) : ($row->pRet ?? 0);

        return [
            'ok'      => 0 === (int) $ret,
            'stt_rec' => $sttRec,
            'ret'     => (int) $ret,
        ];
    }
}
