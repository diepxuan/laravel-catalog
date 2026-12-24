<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Si\Vch;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Đọc **THỐNG KÊ CẬP NHẬT CHỨNG TỪ** `SIRptLOGCT` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `Si\Vch\Sirptlogct` và API
 * `Api\V1\Si\Vch\SirptlogctController` đều gọi class này.
 *
 * ## ⚠️ SP `asSIRptLogCt` NÉM LỖI — đọc bảng `LogCt` trực tiếp
 *
 * SP `asSIRptLogCt` báo `Invalid column name 'stt_rec'` → không dùng được.
 * Web đọc **trực tiếp bảng `LogCt`** và lọc (task 099).
 *
 * ## Dữ liệu thật
 *
 * | cty | Số dòng |
 * |---|---:|
 * | 001 | **91.793** |
 * | 002 | 86 |
 *
 * Web cắt **300 dòng** đầu (`limit(300)`) — API **phân trang** (`?page=&per_page=`,
 * mặc định 50, tối đa 200).
 *
 * ## Bộ lọc (giống web)
 *
 * `ma_ct` (khớp), `action` (prefix), `date_from`, `date_to`, `search` (stt_rec /
 * ma_ct / user / content), `ma_cty`.
 *
 * ## Chỉ đọc
 *
 * Web chỉ có bảng + ô lọc (`wire:model.live`), không nút thêm/sửa/xoá.
 *
 * Nguồn dữ liệu: bảng `LogCt`.
 */
final class SirptlogctQuery
{
    use ResolvesCompany;

    /**
     * Danh sách log cập nhật chứng từ.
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

        $query = DB::connection('sqlsrv')->table('LogCt')->where('ma_cty', $companyCode);

        if (isset($q['ma_ct']) && '' !== trim((string) $q['ma_ct'])) {
            $query->where('ma_ct', trim((string) $q['ma_ct']));
        }
        if (isset($q['action']) && '' !== trim((string) $q['action'])) {
            $query->where('action', 'like', trim((string) $q['action']) . '%');
        }
        if (isset($q['date_from']) && '' !== trim((string) $q['date_from'])) {
            $query->where('date', '>=', trim((string) $q['date_from']));
        }
        if (isset($q['date_to']) && '' !== trim((string) $q['date_to'])) {
            $query->where('date', '<=', trim((string) $q['date_to']) . ' 23:59:59');
        }
        if (isset($q['search']) && '' !== trim((string) $q['search'])) {
            $s = trim((string) $q['search']);
            $query->where(static function ($w) use ($s): void {
                $w->where('stt_rec', 'like', "%{$s}%")
                    ->orWhere('ma_ct', 'like', "%{$s}%")
                    ->orWhere('user', 'like', "%{$s}%")
                    ->orWhere('content', 'like', "%{$s}%");
            });
        }

        return collect($query->orderByDesc('date')->get());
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
