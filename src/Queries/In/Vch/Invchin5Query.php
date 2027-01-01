<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\In\Vch;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsINFilt5;
use Diepxuan\Simba\StoredProcedures\AsINGetCt5;
use Illuminate\Support\Collection;

/**
 * Phiếu xuất công cụ dụng cụ IN5 `Invchin5` — READ-ONLY master-detail (task 228).
 * SP `asINFilt5` (pKeyPh/pKeyCt) + `asINGetCt5` (pMa_cty, pStt_rec).
 */
final class Invchin5Query
{
    use ResolvesCompany;

    public const MA_CT = 'IN5';

    /**
     * @param array<string, mixed> $q
     *
     * @return Collection<int, object>
     */
    public function list(array $q = [], ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $keyPh = ["ma_cty = '{$companyCode}'", "ma_ct = '" . self::MA_CT . "'"];
        $search = trim((string) ($q['search'] ?? ''));
        if ('' !== $search) {
            $s = str_replace("'", "''", $search);
            $keyPh[] = "(so_ct like N'%{$s}%' or ma_kh like N'%{$s}%' or dien_giai like N'%{$s}%')";
        }
        $maKh = trim((string) ($q['ma_kh'] ?? ''));
        if ('' !== $maKh) {
            $s = str_replace("'", "''", $maKh);
            $keyPh[] = "ma_kh like N'{$s}%'";
        }

        return AsINFilt5::call([
            'pKeyPh' => implode(' and ', $keyPh),
            'pKeyCt' => "ma_cty = '{$companyCode}'",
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

    public function findBySttRec(string $sttRec, ?string $maCty = null): ?object
    {
        $target = trim($sttRec);
        if ('' === $target) {
            return null;
        }
        foreach ($this->list([], $maCty) as $row) {
            $rid = is_array($row) ? ($row['stt_rec'] ?? '') : ($row->stt_rec ?? '');
            if (trim((string) $rid) === $target) {
                return \is_array($row) ? (object) $row : $row;
            }
        }

        return null;
    }

    /**
     * @return Collection<int, object>
     */
    public function details(string $sttRec, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsINGetCt5::call([
            'pMa_cty'  => $companyCode,
            'pStt_rec' => trim($sttRec),
        ]);
    }
}
