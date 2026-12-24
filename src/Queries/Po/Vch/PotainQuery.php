<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Po\Vch;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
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
final class PotainQuery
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
}
