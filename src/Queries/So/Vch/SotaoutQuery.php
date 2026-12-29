<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\So\Vch;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsDelTAOUT;
use Diepxuan\Simba\StoredProcedures\AsGetTAOUT;
use Diepxuan\Simba\StoredProcedures\AsInsTAOUT;
use Illuminate\Support\Collection;

/**
 * Đọc/ghi **HOÁ ĐƠN ĐẦU RA** `SOTaOut` — menu `06.10.03`.
 *
 * Task 588: web `So\Vch\SotaoutEdit` thêm màn hình **Mới + Xoá** (KHÔNG có
 * SP update `asUpdTAOUT` trong DB). Query bổ sung `find()`, `insert()`,
 * `delete()` đối xứng web.
 *
 * TẦNG DÙNG CHUNG — web `So\Vch\Sotaout` và API `Api\V1\So\Vch\SotaoutController`
 * đều gọi SP `asGetTAOUT`.
 *
 * ## 4 tham số SP
 *
 * | Query | SP param |
 * |---|---|
 * | (cố định) | `pStt_rec` = `''` |
 * | (cố định) | `pStt_rec0` = `''` |
 * | (cố định) | `pStruct` = `'0'` |
 * | `ma_cty` | `pMa_cty` |
 *
 * Web gọi `asGetTAOUT pMa_cty, pStt_rec='', pStt_rec0='', pStruct='0'` →
 * **84.932 dòng** (cty 001). Web lọc client + cắt **500 dòng** đầu.
 *
 * ## ⚠️ BẮT BUỘC PHÂN TRANG — 84.932 dòng
 *
 * API phân trang `?page=&per_page=` (mặc định 50, tối đa 200), `search` lọc
 * client theo so_ct / ma_kh / ten_kh (giống web), tổng trong `meta.total`.
 *
 * ## Chỉ đọc — web chỉ có bảng + ô tìm kiếm.
 *
 * Nguồn dữ liệu: `asGetTAOUT` (pMa_cty, pStt_rec, pStt_rec0, pStruct).
 */
final class SotaoutQuery
{
    use ResolvesCompany;

    /**
     * Danh sách hoá đơn đầu ra.
     *
     * @param array<string, mixed> $q     Bộ lọc từ request
     * @param null|string          $maCty
     *
     * @return Collection<int, object>
     */
    public function list(array $q = [], ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $rows = AsGetTAOUT::call([
            'pMa_cty'   => $companyCode,
            'pStt_rec'  => '',
            'pStt_rec0' => '',
            'pStruct'   => '0',
        ]);

        if (isset($q['search']) && '' !== trim((string) $q['search'])) {
            $s = mb_strtolower(trim((string) $q['search']));
            $rows = $rows->filter(static fn ($it): bool => str_contains(mb_strtolower((string) ($it->so_ct ?? '')), $s)
                || str_contains(mb_strtolower((string) ($it->ma_kh ?? '')), $s)
                || str_contains(mb_strtolower((string) ($it->ten_kh ?? '')), $s))->values();
        }

        return $rows;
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
     * Tìm 1 hoá đơn theo `stt_rec` — `asGetTAOUT` (pMa_cty, pStt_rec, '').
     *
     * @param string      $sttRec
     * @param null|string $maCty
     *
     * @return null|array<string, mixed>
     */
    public function find(string $sttRec, ?string $maCty = null): ?array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $rows = AsGetTAOUT::call([
            'pMa_cty'   => $companyCode,
            'pStt_rec'  => $sttRec,
            'pStt_rec0' => '',
            'pStruct'   => '0',
        ]);

        $first = $rows->first();

        if (null === $first) {
            return null;
        }

        return \is_array($first) ? $first : (array) $first;
    }

    /**
     * Thêm hoá đơn GTGT đầu ra — `asInsTAOUT` (37 tham số).
     *
     * `pStt_rec` để `''` → SP tự sinh. `pRet` là OUTPUT; `0` = thành công.
     *
     * @param array<string, mixed> $data
     * @param null|string          $maCty
     * @param string               $user
     *
     * @return array{ok:bool, stt_rec:string, ret:int}
     */
    public function insert(array $data, ?string $maCty = null, string $user = 'SYSTEM'): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $s = static fn (string $k, string $d = ''): string => trim((string) ($data[$k] ?? $d));
        $n = static fn (string $k, float $d = 0.0): float => (float) ($data[$k] ?? $d);

        $ngayCt = $s('ngay_ct');
        $payload = [
            'pMa_cty'      => $companyCode,
            'pStt_rec'     => $s('stt_rec'),
            'pStt_rec0'    => $s('stt_rec0', '001'),
            'pMa_ct'       => $s('ma_ct', 'SOUT'),
            'pNgay_ct'     => '' !== $ngayCt ? $ngayCt : now()->toDateString(),
            'pThang'       => (int) ($data['thang'] ?? (int) now()->format('n')),
            'pNam'         => (int) ($data['nam'] ?? (int) now()->format('Y')),
            'pNgay_lct'    => $s('ngay_lct') !== '' ? $s('ngay_lct') : ('' !== $ngayCt ? $ngayCt : now()->toDateString()),
            'pSo_ct'       => $s('so_ct'),
            'pSo_seri'     => $s('so_seri'),
            'pSo_seri_mhd' => $s('so_seri_mhd'),
            'pMa_kh'       => $s('ma_kh'),
            'pTen_kh'      => $s('ten_kh'),
            'pDia_chi'     => $s('dia_chi'),
            'pMa_so_thue'  => $s('ma_so_thue'),
            'pMa_vt'       => $s('ma_vt'),
            'pTen_vt'      => $s('ten_vt'),
            'pSo_luong'    => $n('so_luong'),
            'pGia'         => $n('gia'),
            'pGia_nt'      => $n('gia_nt'),
            'pMa_nt'       => $s('ma_nt', 'VND'),
            'pTy_gia'      => $n('ty_gia', 1.0) > 0 ? $n('ty_gia', 1.0) : 1.0,
            'pT_tien'      => $n('t_tien'),
            'pT_tien_nt'   => $n('t_tien_nt'),
            'pMa_thue'     => $s('ma_thue', '00'),
            'pThue_suat'   => $n('thue_suat'),
            'pT_thue'      => $n('t_thue'),
            'pT_thue_nt'   => $n('t_thue_nt'),
            'pTk_thue'     => $s('tk_thue'),
            'pTk_du'       => $s('tk_du'),
            'pMa_spct'     => $s('ma_spct'),
            'pMa_lo'       => $s('ma_lo'),
            'pMa_bp'       => $s('ma_bp'),
            'pMa_hd'       => $s('ma_hd'),
            'pGhi_chu'     => $s('ghi_chu'),
            'pLUser'       => $user,
        ];

        /** @var Collection $result */
        $result = AsInsTAOUT::call($payload);
        $row = $result->first();
        $ret = \is_array($row) ? ($row['pRet'] ?? 0) : ($row->pRet ?? 0);

        return [
            'ok'      => 0 === (int) $ret,
            'stt_rec' => $s('stt_rec'),
            'ret'     => (int) $ret,
        ];
    }

    /**
     * Xoá hoá đơn theo `stt_rec` — `asDelTAOUT` (3: pMa_cty, pStt_rec, pRet).
     *
     * @param string      $sttRec
     * @param null|string $maCty
     *
     * @return array{ok:bool, stt_rec:string, ret:int}
     */
    public function delete(string $sttRec, ?string $maCty = null): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        /** @var Collection $result */
        $result = AsDelTAOUT::call([
            'pMa_cty'  => $companyCode,
            'pStt_rec' => $sttRec,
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
