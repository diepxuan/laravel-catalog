<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Po\Vch;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsDelTain;
use Diepxuan\Simba\StoredProcedures\AsGetTain;
use Diepxuan\Simba\StoredProcedures\AsInsTaIn;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Đọc **HOÁ ĐƠN GTGT ĐẦU VÀO** `POTaIn` — **READ-ONLY**, menu `10.10.53`.
 *
 * TẦNG DÙNG CHUNG — web `Po\Vch\Potain` và API `Api\V1\Po\Vch\PotainController`
 * đều đọc cùng bảng `Tain`.
 *
 * ## ⚠️ SP `asGetTain` BẮT BUỘC `stt_rec` — đọc bảng `Tain` trực tiếp
 *
 * `asGetTain` lọc `where a.Ma_cty=@pMa_cty and a.Stt_rec=@pStt_rec` → để trống
 * `stt_rec` = **0 dòng**. Màn hình đọc **trực tiếp bảng `Tain`** để liệt kê
 * (task 079).
 *
 * ## Dữ liệu thật
 *
 * | cty | Số dòng |
 * |---|---:|
 * | 001 | **79** |
 *
 * Web cắt **500 dòng** đầu (`slice(0, 500)`). API phân trang `?page=&per_page=`
 * (mặc định 50, tối đa 200).
 *
 * ## Bộ lọc (giống web)
 *
 * `search` (so_ct / so_ct0 / ma_kh / ten_kh), `ma_cty`.
 *
 * ## Chỉ đọc — web chỉ có bảng + ô tìm kiếm.
 *
 * Nguồn dữ liệu: bảng `Tain`.
 */
class PotainQuery
{
    use ResolvesCompany;

    /**
     * Danh sách hoá đơn GTGT đầu vào.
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

        $query = DB::connection('sqlsrv')->table('Tain')->where('ma_cty', $companyCode);

        if (isset($q['search']) && '' !== trim((string) $q['search'])) {
            $s = trim((string) $q['search']);
            $query->where(static function ($w) use ($s): void {
                $w->where('so_ct', 'like', "%{$s}%")
                    ->orWhere('so_ct0', 'like', "%{$s}%")
                    ->orWhere('ma_kh', 'like', "%{$s}%")
                    ->orWhere('ten_kh', 'like', "%{$s}%");
            });
        }

        return collect($query->orderByDesc('ngay_ct')->get());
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
     * Tìm 1 hoá đơn theo `stt_rec` — **`asGetTain` (bắt buộc stt_rec)**.
     *
     * `asGetTain` pMa_cty + pStt_rec; để trống = 0 dòng.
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

        $rows = AsGetTain::call([
            'pMa_cty'  => $companyCode,
            'pStt_rec' => $sttRec,
        ]);

        $first = $rows->first();

        if (null === $first) {
            return null;
        }

        return \is_array($first) ? $first : (array) $first;
    }

    /**
     * Thêm hoá đơn GTGT đầu vào — `asInsTaIn` (42 tham số).
     *
     * `pStt_rec` để `''` → SP tự sinh. `pRet` OUTPUT: `0` = thành công.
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
            'pMa_cty'       => $companyCode,
            'pStt_rec'      => $s('stt_rec'),
            'pStt_rec0'     => $s('stt_rec0', '001'),
            'pMa_ct'        => $s('ma_ct', 'PO3'),
            'pMa_bp'        => $s('ma_bp'),
            'pNgay_ct'      => '' !== $ngayCt ? $ngayCt : now()->toDateString(),
            'pSo_seri_mhd'  => $s('so_seri_mhd'),
            'pNgay_ct0'     => $s('ngay_ct0') !== '' ? $s('ngay_ct0') : ('' !== $ngayCt ? $ngayCt : now()->toDateString()),
            'pSo_ct'        => $s('so_ct'),
            'pSo_ct0'       => $s('so_ct0'),
            'pSo_seri0'     => $s('so_seri0'),
            'pMau_bc'       => $s('mau_bc', '1'),
            'pMa_kh'        => $s('ma_kh'),
            'pTen_kh'       => $s('ten_kh'),
            'pDia_chi'      => $s('dia_chi'),
            'pMa_so_thue'   => $s('ma_so_thue'),
            'pMa_vt'        => $s('ma_vt'),
            'pTen_vt'       => $s('ten_vt'),
            'pSo_luong'     => $n('so_luong'),
            'pGia_nt'       => $n('gia_nt'),
            'pTien_hang_nt' => $n('tien_hang_nt'),
            'pThue_nk_nt'   => $n('thue_nk_nt'),
            'pThue_ttdb_nt' => $n('thue_ttdb_nt'),
            'pT_tien_nt'    => $n('t_tien_nt'),
            'pThue_suat'    => $n('thue_suat'),
            'pT_thue_nt'    => $n('t_thue_nt'),
            'pMa_nt'        => $s('ma_nt', 'VND'),
            'pTy_gia'       => $n('ty_gia', 1.0) > 0 ? $n('ty_gia', 1.0) : 1.0,
            'pGia'          => $n('gia'),
            'pTien_hang'    => $n('tien_hang'),
            'pThue_nk'      => $n('thue_nk'),
            'pThue_ttdb'    => $n('thue_ttdb'),
            'pT_tien'       => $n('t_tien'),
            'pT_thue'       => $n('t_thue'),
            'pTk_thue_no'   => $s('tk_thue_no'),
            'pTk_du'        => $s('tk_du'),
            'pGhi_chu'      => $s('ghi_chu'),
            'pMa_spct'      => $s('ma_spct'),
            'pMa_lo'        => $s('ma_lo'),
            'pVAT_NK'       => $s('vat_nk', '0'),
            'pStt_rec_pc'   => $s('stt_rec_pc'),
            'pLUser'        => $user,
        ];

        /** @var Collection $result */
        $result = AsInsTaIn::call($payload);
        $row = $result->first();
        $ret = \is_array($row) ? ($row['pRet'] ?? 0) : ($row->pRet ?? 0);

        return [
            'ok'      => 0 === (int) $ret,
            'stt_rec' => $s('stt_rec'),
            'ret'     => (int) $ret,
        ];
    }

    /**
     * Xoá hoá đơn GTGT đầu vào theo `stt_rec` — `asDelTain` (3: pMa_cty, pStt_rec, pRet).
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
        $result = AsDelTain::call([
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
