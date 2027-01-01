<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Queries\Gl\Vch;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLDKCTGS;
use Diepxuan\Simba\StoredProcedures\AsGLGetDMCTGS;
use Illuminate\Support\Collection;

/**
 * Đăng ký chứng từ ghi sổ GLDKCTGS — task 255.
 * SP `asGLGetDMCTGS` (list) + `asGLDKCTGS` (đăng ký).
 */
final class GldkctgsQuery
{
    use ResolvesCompany;

    /**
     * @return Collection<int, object>
     */
    public function list(?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsGLGetDMCTGS::call(['pMa_cty' => $companyCode, 'pMa_ct' => '']);
    }

    /**
     * @param list<string> $maCts
     *
     * @return array{registered:int,errors:list<string>}
     */
    public function register(array $maCts, ?string $maCty = null): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $rows = $this->list($companyCode)->keyBy('ma_ct');
        $n = 0;
        $errors = [];
        foreach ($maCts as $maCt) {
            $r = $rows->get($maCt);
            if (null === $r) {
                $errors[] = "Không tìm thấy mã CT '{$maCt}'.";
                continue;
            }
            try {
                AsGLDKCTGS::call([
                    'pMa_cty' => $companyCode,
                    'pThang' => (int) now()->month,
                    'pNam' => (int) now()->year,
                    'pMa_ct' => (string) $r->ma_ct,
                    'pTk' => (string) ($r->tk ?? ''),
                    'pTen_ctgs' => (string) ($r->ten_ctgs ?? ''),
                    'pSo_hieu' => (string) ($r->so_hieu ?? ''),
                    'pNgay' => (int) (($r->ngay ?? '') !== '' ? $r->ngay : 30),
                ]);
                ++$n;
            } catch (\Throwable $e) {
                $errors[] = "Lỗi đăng ký {$maCt}: {$e->getMessage()}";
            }
        }

        return ['registered' => $n, 'errors' => $errors];
    }
}
