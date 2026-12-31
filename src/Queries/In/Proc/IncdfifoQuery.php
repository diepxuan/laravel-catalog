<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\In\Proc;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsINGetCDFIFO;
use Illuminate\Support\Collection;

/**
 * Nhập tồn kho đầu kỳ NTXT (INCDFIFO) — READ-ONLY (task 529).
 * Web `In\Proc\Incdfifo`; SP `asINGetCDFIFO` (6 tham số).
 */
final class IncdfifoQuery
{
    use ResolvesCompany;

    /**
     * @param array<string, mixed> $q
     *
     * @return Collection<int, object>
     */
    public function list(array $q = [], ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsINGetCDFIFO::call([
            'pMa_cty'     => $companyCode,
            'pNam'        => (int) ($q['nam'] ?? now()->year),
            'pMa_kho'     => trim((string) ($q['ma_kho'] ?? '')),
            'pMa_vt'      => trim((string) ($q['ma_vt'] ?? '')),
            'pStt_rec_nt' => trim((string) ($q['stt_rec_nt'] ?? '')),
            'pStt_rec0'   => trim((string) ($q['stt_rec0'] ?? '')),
        ]);
    }

    /**
     * @return list<string>
     */
    public function columns(Collection $rows): array
    {
        $first = $rows->first();

        return null === $first ? [] : array_keys(\is_array($first) ? $first : get_object_vars($first));
    }
}
