<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\In\Vch;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGetSttRec;
use Diepxuan\Simba\StoredProcedures\AsINDelCt3;
use Diepxuan\Simba\StoredProcedures\AsINDelPH3;
use Diepxuan\Simba\StoredProcedures\AsINFilt3;
use Diepxuan\Simba\StoredProcedures\AsINGetCt3;
use Diepxuan\Simba\StoredProcedures\AsINInsCT3;
use Diepxuan\Simba\StoredProcedures\AsINInsPH3;
use Diepxuan\Simba\StoredProcedures\AsINUpdPH3;
use Illuminate\Support\Collection;

/**
 * Đọc PHIẾU XUẤT ĐIỀU CHUYỂN `InPh3` (header) + `InCt3` (chi tiết) — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `In\Vch\Invchin3` và API
 * `Api\V1\In\Vch\Invchin3Controller` đều gọi class này.
 *
 * ## ⚠️ DỮ LIỆU RẤT LỚN — 22.898 DÒNG, SP MẤT 22,6 GIÂY
 *
 * | | |
 * |---|---|
 * | `asINFilt3` | **22.898 dòng** / 29 cột / **22,6s** |
 * | `InPh3` | 22.904 dòng |
 * | `InCt3` | 714.435 dòng |
 *
 * Web **chỉ hiển thị 300 dòng đầu** (slice) giữ tổng số. API **bắt buộc phân
 * trang** (`?page=&per_page=`, mặc định 50, tối đa 200 — quy ước README §6).
 * Nếu không phân trang, payload ~22.898 dòng sẽ làm app chết.
 *
 * ## ⚠️ `asINFilt3` NHẬN SQL WHERE FRAGMENT — CẨN THẬN INJECTION
 *
 * `pKeyPh`/`pKeyCt` là đoạn SQL WHERE (như `asGLFilt1`). Web ghép chuỗi và escape
 * quote bằng cách nhân đôi. Query này làm **y hệt web** — KHÔNG cho client
 * truyền WHERE thô.
 *
 * Điều kiện web dựng:
 * - `ma_cty = '...'` + `ma_ct = 'IN3'` (hằng)
 * - `search` → `(so_ct like N'%...%' or so_hd like N'%...%' or ma_kh like N'%...%')`
 * - `ma_kh` → `ma_kh like N'...%'`
 *
 * ## `asINGetCt3` CHỈ 2 THAM SỐ — KHÔNG `pStruct`
 *
 * Khác `asGLGetCt1` (3 tham số có `pStruct`), `asINGetCt3` chỉ nhận `pMa_cty` +
 * `pStt_rec`.
 *
 * Nguồn dữ liệu:
 * - `asINFilt3` (pKeyPh, pKeyCt) — danh sách header
 * - `asINGetCt3` (pMa_cty, pStt_rec) — chi tiết
 */
class Invchin3Query
{
    use ResolvesCompany;

    /** Mã chứng từ cố định — đồng bộ web `Invchin3::MA_CT`. */
    public const MA_CT = 'IN3';

    /** Giới hạn an toàn phía web — web chỉ hiển thị 300 dòng đầu. */
    public const WEB_SLICE = 300;

    /**
     * Danh sách phiếu xuất điều chuyển (**chưa phân trang**).
     *
     * Caller (controller) phải cắt trang — xem `Invchin3Controller::index()`.
     *
     * @param null|string $search  Số CT / số HĐ / mã KH
     * @param null|string $maKh    Prefix theo `ma_kh`
     * @param null|string $maCty
     *
     * @return Collection<int, object>
     */
    public function list(array|string|null $filters = null, ?string $maKh = null, ?string $maCty = null): Collection
    {
        // Tương thích signature cũ: list(?string $search, ?string $maKh, ?string $maCty).
        if (\is_string($filters) || null === $filters) {
            $filters = [
                'search' => $filters,
                'ma_kh'  => $maKh,
            ];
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
            $s = $esc($keyword);
            $keyPh[] = "(so_ct like N'%{$s}%' or so_hd like N'%{$s}%' or ma_kh like N'%{$s}%')";
        }

        if ('' !== $f('ma_kh')) {
            $keyPh[] = "ma_kh like N'" . $esc($f('ma_kh')) . "%'";
        }

        // Task 598 — Tìm kiếm nâng cao (frmInVchIN3Find + frmVoucherFind).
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
            $keyPh[] = '(t_tien_nt between ' . (float) $f('so_tien1') . ' and ' . (float) $f('so_tien2') . ')';
        } elseif ('' !== $f('so_tien1')) {
            $keyPh[] = 't_tien_nt >= ' . (float) $f('so_tien1');
        } elseif ('' !== $f('so_tien2')) {
            $keyPh[] = 't_tien_nt <= ' . (float) $f('so_tien2');
        }

        if ('' !== $f('ma_gd')) {
            $keyPh[] = "ma_gd like N'" . $esc($f('ma_gd')) . "%'";
        }
        if ('' !== $f('nguoi_gd')) {
            $keyPh[] = "nguoi_gd like N'%" . $esc($f('nguoi_gd')) . "%'";
        }
        if ('' !== $f('dien_giai')) {
            $keyPh[] = "dien_giai like N'%" . $esc($f('dien_giai')) . "%'";
        }

        // Thông tin chi tiết → INCT3 (SP lọc `stt_rec in (select ... InCt3 where @pKeyCt)`).
        $ctFilter = "ma_cty = '" . $esc($companyCode) . "'";
        foreach ([
            'ma_khox' => 'ma_khox',
            'ma_khon' => 'ma_khon',
            'ma_lo'   => 'ma_lo',
            'ma_vt'   => 'ma_vt',
            'tk_no'   => 'tk_no',
            'tk_vt'   => 'tk_vt',
            'ma_hd'   => 'ma_hd',
            'ma_bp'   => 'ma_bp',
            'ma_phi'  => 'ma_phi',
            'ma_spct' => 'ma_spct',
        ] as $key => $col) {
            $val = $f($key);
            if ('' === $val) {
                continue;
            }
            $ctFilter .= " and {$col} like N'" . $esc($val) . "%'";
        }

        return AsINFilt3::call([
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

        foreach ($this->list(null, null, $maCty) as $row) {
            if (trim((string) $this->value($row, 'stt_rec')) === $target) {
                return $row;
            }
        }

        return null;
    }

    /**
     * Chi tiết phiếu xuất điều chuyển.
     *
     * @return Collection<int, object>
     */
    public function details(string $sttRec, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        // asINGetCt3 chỉ 2 tham số — KHÔNG có pStruct (khác AsGLGetCt1).
        return AsINGetCt3::call([
            'pMa_cty'  => $companyCode,
            'pStt_rec' => trim($sttRec),
        ]);
    }

    /**
     * Nhân đôi dấu nháy đơn — escape phần `search`/`ma_kh` trong WHERE.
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
     * Sinh `stt_rec` mới cho IN3 — `asGetSttRec` (pMa_cty, pMa_ct).
     *
     * @param null|string $maCty
     *
     * @return string rỗng nếu SP không trả về
     */
    public function newSttRec(?string $maCty = null, string $maCt = 'IN3'): string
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
     * Lưu header phiếu xuất điều chuyển — INSERT hoặc UPDATE.
     *
     * `asINInsPH3` / `asINUpdPH3` **25 tham số**, `pRet` OUTPUT: `0` = thành công.
     *
     * @param array<string, mixed> $data
     * @param null|string          $maCty
     * @param string               $user
     * @param bool                 $isUpdate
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
            'pMa_cty'     => $companyCode,
            'pStt_rec'    => $s('stt_rec'),
            'pMa_ct'      => $s('ma_ct', 'IN3'),
            'pMa_gd'      => $s('ma_gd', '3'),
            'pNgay_ct'    => '' !== $ngayCt ? $ngayCt : now()->toDateString(),
            'pNgay_lct'   => $s('ngay_lct') !== '' ? $s('ngay_lct') : ('' !== $ngayCt ? $ngayCt : now()->toDateString()),
            'pSo_ct'      => $s('so_ct'),
            'pso_pn'      => $s('so_pn'),
            'pMa_kh'      => $s('ma_kh'),
            'pTen_kh'     => $s('ten_kh'),
            'pDia_chi'    => $s('dia_chi'),
            'pNguoi_gd'   => $s('nguoi_gd'),
            'pDien_giai'  => $s('dien_giai'),
            'pMa_nx'      => $s('ma_nx'),
            'pMa_nt'      => $s('ma_nt', 'VND'),
            'pTy_gia'     => $n('ty_gia', 1.0) > 0 ? $n('ty_gia', 1.0) : 1.0,
            'pT_tien_nt'  => $n('t_tien_nt'),
            'pT_tien'     => $n('t_tien'),
            'pT_so_luong' => $n('t_so_luong'),
            'pPX_GDD'     => (int) ($data['px_gdd'] ?? 0),
            'pTrang_thai' => $s('trang_thai', '0'),
            'pPost2gl'    => false,
            'pPost2in'    => false,
            'pLUser'      => $user,
        ];

        $class = $isUpdate ? AsINUpdPH3::class : AsINInsPH3::class;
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
     * Xoá toàn bộ chi tiết của phiếu — `asINDelCt3` (pMa_cty, pStt_rec).
     *
     * @return array{ok:bool, stt_rec:string, ret:int}
     */
    public function deleteDetails(string $sttRec, ?string $maCty = null): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        /** @var Collection $result */
        $result = AsINDelCt3::call([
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
     * Xoá cả phiếu (header) — `asINDelPH3` (pMa_cty, pStt_rec, pLUser, pRet).
     *
     * @return array{ok:bool, stt_rec:string, ret:int}
     */
    public function delete(string $sttRec, ?string $maCty = null, string $user = 'SYSTEM'): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        /** @var Collection $result */
        $result = AsINDelPH3::call([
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

    /**
     * Thêm 1 dòng chi tiết — `asINInsCT3` (26 tham số), `pRet` OUTPUT.
     *
     * @param array<string, mixed> $row
     * @param null|string          $maCty
     *
     * @return array{ok:bool, ret:int}
     */
    public function insertDetail(string $sttRec, int $index, array $row, ?string $maCty = null): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $s = static fn (string $k, string $d = ''): string => trim((string) ($row[$k] ?? $d));
        $n = static fn (string $k, float $d = 0.0): float => (float) ($row[$k] ?? $d);

        $soLuong = $n('so_luong');
        $gia = $n('gia');

        /** @var Collection $result */
        $result = AsINInsCT3::call([
            'pMa_cty'     => $companyCode,
            'pStt_rec'    => trim($sttRec),
            'pStt_rec0'   => sprintf('%03d', $index),
            'pMa_khon'    => $s('ma_khon'),
            'pMa_khox'    => $s('ma_khox'),
            'pMa_vitri'   => $s('ma_vitri'),
            'pMa_vitrin'  => '',
            'pMa_vitrix'  => '',
            'pMa_vt'      => $s('ma_vt'),
            'pDvt'        => $s('dvt'),
            'pSo_luong'   => $soLuong,
            'pSo_luong_qd' => $soLuong,
            'pGia_nt'     => $gia,
            'pGia'        => $gia,
            'pTien_nt'    => $soLuong * $gia,
            'pTien'       => $soLuong * $gia,
            'pMa_nx'      => $s('ma_nx', '3'),
            'pTk_vt'      => $s('tk_vt'),
            'pTk_no'      => $s('tk_no'),
            'pMa_lo'      => $s('ma_lo'),
            'pMa_bp'      => $s('ma_bp'),
            'pMa_hd'      => $s('ma_hd'),
            'pMa_phi'     => $s('ma_phi'),
            'pMa_spct'    => $s('ma_spct'),
            'pTen_vt'     => $s('ten_vt'),
        ]);
        $r = $result->first();
        $ret = \is_array($r) ? ($r['pRet'] ?? 0) : ($r->pRet ?? 0);

        return [
            'ok'  => 0 === (int) $ret,
            'ret' => (int) $ret,
        ];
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
}
