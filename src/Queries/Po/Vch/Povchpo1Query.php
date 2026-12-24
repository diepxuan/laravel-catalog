<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Po\Vch;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Đọc **ĐƠN ĐẶT HÀNG MUA** `POVchPO1` — **READ-ONLY**, menu `10.10.05`.
 *
 * TẦNG DÙNG CHUNG — web `Po\Vch\Povchpo1` và API
 * `Api\V1\Po\Vch\Povchpo1Controller` đều đọc bảng `POPH1` + `POCT1`.
 *
 * ## ⚠️ SP `asPOGetPH1` NÉM LỖI — đọc bảng `POPH1`/`POCT1` trực tiếp
 *
 * SP báo `The active result for the query contains no fields` (bảng POPH1 rỗng
 * không trả cột — cùng bug task 127) → không dùng được. Màn hình đọc **trực tiếp
 * bảng `POPH1`** (1 dòng cty 001) + **`POCT1`** (2 dòng chi tiết).
 *
 * ## Dữ liệu thật (cty 001)
 *
 * | Bảng | Số dòng |
 * |---|---:|
 * | `POPH1` (header) | **1** |
 * | `POCT1` (chi tiết) | **2** |
 *
 * ## Master-detail
 *
 * `list()` → header; `findBySttRec()` → header theo `stt_rec`; `details()` →
 * chi tiết `POCT1` theo `stt_rec`.
 *
 * ## Chỉ đọc — web chỉ có bảng + ô tìm kiếm + chọn dòng.
 *
 * Nguồn dữ liệu: bảng `POPH1`, `POCT1`.
 */
final class Povchpo1Query
{
    use ResolvesCompany;

    /**
     * Danh sách đơn đặt hàng mua.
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

        $query = DB::connection('sqlsrv')->table('POPH1')->where('ma_cty', $companyCode);

        if (isset($q['search']) && '' !== trim((string) $q['search'])) {
            $s = trim((string) $q['search']);
            $query->where(static function ($w) use ($s): void {
                $w->where('so_ct', 'like', "%{$s}%")
                    ->orWhere('ma_kh', 'like', "%{$s}%")
                    ->orWhere('dien_giai', 'like', "%{$s}%");
            });
        }

        return collect($query->orderByDesc('ngay_ct')->get());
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

        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $row = DB::connection('sqlsrv')->table('POPH1')
            ->where('ma_cty', $companyCode)
            ->where('stt_rec', $target)
            ->first();

        return null === $row ? null : (object) $row;
    }

    /**
     * Chi tiết `POCT1` theo `stt_rec`.
     *
     * @return Collection<int, object>
     */
    public function details(string $sttRec, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return collect(
            DB::connection('sqlsrv')->table('POCT1')
                ->where('ma_cty', $companyCode)
                ->where('stt_rec', trim($sttRec))
                ->orderBy('stt_rec0')
                ->get()
        );
    }

    private function value(object $row, string $key): mixed
    {
        return $row->{$key} ?? $row->{strtoupper($key)} ?? null;
    }
}
