<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\Fa\Vch;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsFaDelDMTS;
use Diepxuan\Simba\StoredProcedures\AsFaGetDMTS;
use Diepxuan\Simba\StoredProcedures\AsFaInsDMTS;
use Diepxuan\Simba\StoredProcedures\AsFaUpdDMTS;
use Illuminate\Support\Collection;

/**
 * Đọc SỔ TÀI SẢN CỐ ĐỊNH `FaDmTs` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `Fa\Vch\Fadmts` và API
 * `Api\V1\Fa\Vch\FadmtsController` đều gọi class này.
 *
 * ## Vì sao chỉ đọc
 *
 * Web component chỉ hiển thị bảng + filter `pMa_ts` (không có nút thêm/sửa/xoá —
 * view chỉ có `wire:model` cho ô lọc, `grep -c` không có nút). API đối xứng 1-1
 * nên chỉ đọc.
 *
 * ## Dữ liệu thật
 *
 * | cty | Số dòng |
 * |---|---:|
 * | 001 | **0** |
 * | 002 | **1** (TS001 — mặt bằng showroom) |
 *
 * Bảng `FaDmTs` — khoá chính `ma_cty` + `ma_ts`.
 *
 * Nguồn dữ liệu: `asFaGetDMTS` (pMa_cty, pMa_ts, pStruct).
 */
class FadmtsQuery
{
    use ResolvesCompany;

    /**
     * Danh sách tài sản cố định.
     *
     * @param null|string $search Prefix theo `ma_ts` (SP dùng `=`)
     * @param null|string $maCty
     *
     * @return Collection<int, object>
     */
    public function list(?string $search = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsFaGetDMTS::call([
            'pMa_cty' => $companyCode,
            'pMa_ts'  => trim((string) ($search ?? '')),
            'pStruct' => '0',
        ]);
    }

    /**
     * Một tài sản theo mã — khớp **CHÍNH XÁC**.
     *
     * @return null|object
     */
    public function findByCode(string $maTs, ?string $maCty = null): ?object
    {
        $target = trim($maTs);

        if ('' === $target) {
            return null;
        }

        foreach ($this->list($maTs, $maCty) as $row) {
            if (trim((string) $this->value($row, 'ma_ts')) === $target) {
                return $row;
            }
        }

        return null;
    }

    private function value(object $row, string $key): mixed
    {
        return $row->{$key} ?? $row->{strtoupper($key)} ?? null;
    }

    /**
     * Tên cột của dòng đầu.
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
     * Lưu tài sản cố định — INSERT (`asFaInsDMTS`) / UPDATE (`asFaUpdDMTS`).
     *
     * Cả 2 SP **56 tham số**; `pRet` OUTPUT: `0` = thành công.
     * `asFaInsDMTS` dùng `pCUser`, `asFaUpdDMTS` dùng `pLUser` — cùng tham số.
     *
     * @param array<string, mixed> $data
     * @param null|string          $maCty
     * @param string               $user
     * @param bool                 $isUpdate
     *
     * @return array{ok:bool, ma_ts:string, ret:int}
     */
    public function save(array $data, ?string $maCty = null, string $user = 'SYSTEM', bool $isUpdate = false): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $s = static fn (string $k, string $d = ''): string => trim((string) ($data[$k] ?? $d));
        $n = static fn (string $k, float $d = 0.0): float => (float) ($data[$k] ?? $d);
        $d = static fn (string $k): ?string => '' !== trim((string) ($data[$k] ?? '')) ? trim((string) $data[$k]) : null;

        $maTs = $s('ma_ts');

        $payload = [
            'pMa_cty'    => $companyCode,
            'pMa_ts'     => $maTs,
            'pTen_ts'    => $s('ten_ts'),
            'pDvt'       => $s('dvt'),
            'pSo_luong'  => $n('so_luong'),
            'pNha_cc'    => $s('nha_cc'),
            'pNuoc_sx'   => $s('nuoc_sx'),
            'pNam_sx'    => (int) ($data['nam_sx'] ?? 0),
            'pNgay_dvsd' => $d('ngay_dvsd'),
            'pCong_suat' => $s('cong_suat'),
            'pMa_bpsd'   => $s('ma_bpsd'),
            'pma_spct'   => $s('ma_spct'),
            'pma_phi'    => $s('ma_phi'),
            'pTk_ts'     => $s('tk_ts'),
            'pTk_kh'     => $s('tk_kh'),
            'pTk_cp'     => $s('tk_cp'),
            'pma_nhts1'  => $s('ma_nhts1'),
            'pma_nhts2'  => $s('ma_nhts2'),
            'pma_nhts3'  => $s('ma_nhts3'),
            'pMa_tg_ts'  => $s('ma_tg_ts'),
            'pSo_ct'     => $s('so_ct'),
            'pNgay_ct'   => $d('ngay_ct'),
            'pNgay_tang' => $d('ngay_tang'),
            'pMa_giam_ts' => $s('ma_giam_ts'),
            'pNgay_giam' => $d('ngay_giam'),
            'pNgay_gt_cl' => $d('ngay_gt_cl'),
            'pNgay_bdkh' => $d('ngay_bdkh'),
            'pNgay_tkh'  => $d('ngay_tkh'),
            'pNgay_Dc'   => $d('ngay_dc'),
            'pLd_Dc'     => $s('ld_dc'),
            'pTinh_kh'   => (int) ($data['tinh_kh'] ?? 0),
            'pSt_kh'     => (int) ($data['st_kh'] ?? 0),
            'pTl_kh'     => $n('tl_kh'),
            'pNg_gia_n1' => $n('ng_gia_n1'),
            'pNg_gia_n2' => $n('ng_gia_n2'),
            'pNg_gia_n3' => $n('ng_gia_n3'),
            'pNg_gia_n4' => $n('ng_gia_n4'),
            'pT_ng_gia'  => $n('t_ng_gia'),
            'pGt_kh_n1'  => $n('gt_kh_n1'),
            'pGt_kh_n2'  => $n('gt_kh_n2'),
            'pGt_kh_n3'  => $n('gt_kh_n3'),
            'pGt_kh_n4'  => $n('gt_kh_n4'),
            'pT_gt_kh'   => $n('t_gt_kh'),
            'pGt_cl_n1'  => $n('gt_cl_n1'),
            'pGt_cl_n2'  => $n('gt_cl_n2'),
            'pGt_cl_n3'  => $n('gt_cl_n3'),
            'pGt_cl_n4'  => $n('gt_cl_n4'),
            'pT_gt_cl'   => $n('t_gt_cl'),
            'pKh_th_n1'  => $n('kh_th_n1'),
            'pKh_th_n2'  => $n('kh_th_n2'),
            'pKh_th_n3'  => $n('kh_th_n3'),
            'pKh_th_n4'  => $n('kh_th_n4'),
            'pT_kh_th'   => $n('t_kh_th'),
            'pSua_kh'    => $s('sua_kh'),
        ];

        if ($isUpdate) {
            $payload['pLUser'] = $user;
            $class = AsFaUpdDMTS::class;
        } else {
            $payload['pCUser'] = $user;
            $class = AsFaInsDMTS::class;
        }

        /** @var Collection $result */
        $result = $class::call($payload);
        $row = $result->first();
        $ret = \is_array($row) ? ($row['pRet'] ?? 0) : ($row->pRet ?? 0);

        return [
            'ok'    => 0 === (int) $ret,
            'ma_ts' => $maTs,
            'ret'   => (int) $ret,
        ];
    }

    /**
     * Xoá tài sản cố định — `asFaDelDMTS` (pMa_cty, pMa_ts, pRet).
     *
     * SP xoá cả `FaDmTs1`, `FaDmLk`, `FaDtSd` (is_dmts=1).
     *
     * @return array{ok:bool, ma_ts:string, ret:int}
     */
    public function delete(string $maTs, ?string $maCty = null): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        /** @var Collection $result */
        $result = AsFaDelDMTS::call([
            'pMa_cty' => $companyCode,
            'pMa_ts'  => trim($maTs),
        ]);
        $row = $result->first();
        $ret = \is_array($row) ? ($row['pRet'] ?? 0) : ($row->pRet ?? 0);

        return [
            'ok'    => 0 === (int) $ret,
            'ma_ts' => $maTs,
            'ret'   => (int) $ret,
        ];
    }
}
