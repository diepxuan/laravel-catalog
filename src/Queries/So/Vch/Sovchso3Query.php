<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\So\Vch;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsSOGetCT3;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

/**
 * Đọc **HOÁ ĐƠN BÁN HÀNG** `SOVchSO3` — READ-ONLY, menu `06.10.09`.
 *
 * Web `So\Vch\Sovchso3` dùng `asSoFilt3` (pKeyPh/pKeyCt SQL fragment) +
 * `AsSOGetCT3::normalizeDetail`. API đọc trực tiếp bảng `SOPH3`/`SOCT3`
 * (ổn định, không cần kỳ timer) + SP chi tiết `asSOGetCT3`.
 *
 * Task 606: lưới chi tiết 16 cột — `AsSOGetCT3::normalizeDetail` đã map đủ
 * (`ton_kho, gia2, tien2, tl_ck, ...`).
 */
final class Sovchso3Query
{
    use ResolvesCompany;

    public const MA_CT = 'SO3';

    /**
     * Danh sách hoá đơn bán hàng.
     *
     * @param array<string, mixed> $q
     *
     * @return Collection<int, object>
     */
    public function list(array $q = [], ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $query = DB::connection('sqlsrv')->table('SOPH3')
            ->where('ma_cty', $companyCode)
            ->where('ma_ct', self::MA_CT);

        if ('' !== trim((string) ($q['search'] ?? ''))) {
            $s = trim((string) $q['search']);
            $query->where(static function ($w) use ($s): void {
                $w->where('so_ct', 'like', "%{$s}%")
                    ->orWhere('so_hd', 'like', "%{$s}%")
                    ->orWhere('ma_kh', 'like', "%{$s}%");
            });
        }

        if ('' !== trim((string) ($q['ma_kh'] ?? ''))) {
            $query->where('ma_kh', 'like', trim((string) $q['ma_kh']).'%');
        }

        return collect($query->orderByDesc('ngay_ct')->get());
    }

    public function findBySttRec(string $sttRec, ?string $maCty = null): ?object
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return DB::connection('sqlsrv')->table('SOPH3')
            ->where('ma_cty', $companyCode)
            ->where('stt_rec', trim($sttRec))
            ->first();
    }

    /**
     * Chi tiết hoá đơn — `asSOGetCT3` + normalize đủ cột ảnh (task 606).
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function details(string $sttRec, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $rows = AsSOGetCT3::call([
            'pMa_cty'  => $companyCode,
            'pStt_rec' => trim($sttRec),
            'pStruct'  => '0',
        ]);

        return $rows->map(static fn (mixed $r): array => AsSOGetCT3::normalizeDetail($r))->values();
    }
}
