<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Tests\Feature;

use PHPUnit\Framework\TestCase;

/**
 * Chan hoi quy: moi caller cua SP wrapper CO `RequiredCompany` phai truyen `pMa_cty`.
 *
 * BOI CANH (PR #445):
 *   `SModel::CTY = '001'` da bi xoa. Cac wrapper StoredProcedures dung
 *   `RequiredCompany::from($paramObj->pMa_cty ?? null, 'spName')` -> nem
 *   InvalidArgumentException khi caller khong truyen ma cong ty.
 *
 *   PR #445 da cap nhat 107 wrapper nhung BO SOT 1 caller:
 *   `Povchpo3Edit::save()` goi `AsPOSavePO3` thieu `pMa_cty`
 *   -> bam Luu phieu PO3 se no exception. Test nay chan tai dien.
 *
 * Test thuan doc file (khong ket noi DB) — chay duoc o mọi môi trường.
 */
class StoredProcedureCallerRequiresCompanyTest extends TestCase
{
    /** Bien the ten tham so ma_cty da gap trong codebase. */
    private const MA_CTY_VARIANTS = [
        'pMa_cty', 'pMa_Cty', 'pma_cty', 'pma_Cty',
        'ma_cty', 'Ma_cty', 'Ma_Cty',
    ];

    public function testMoiCallerCuaSpYeuCauMaCongTyDeuTruyenThamSo(): void
    {
        $spDir = $this->packagePath('laravel-simba/src/StoredProcedures');
        $callerDir = $this->packagePath('laravel-catalog/src');

        self::assertDirectoryExists($spDir, 'Khong tim thay thu muc StoredProcedures.');
        self::assertDirectoryExists($callerDir, 'Khong tim thay thu muc laravel-catalog/src.');

        // 1. SP wrapper nao dung RequiredCompany (tuc la bat buoc pMa_cty).
        $requiredSps = [];

        foreach (glob($spDir . '/*.php') ?: [] as $file) {
            $source = (string) file_get_contents($file);

            if (!str_contains($source, 'RequiredCompany')) {
                continue;
            }

            $requiredSps[basename($file, '.php')] = true;
        }

        self::assertNotEmpty($requiredSps, 'Khong co SP wrapper nao dung RequiredCompany.');

        // 2. Quet moi caller, tim cho goi SP do ma thieu tham so ma_cty.
        $violations = [];

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($callerDir, \FilesystemIterator::SKIP_DOTS)
        );

        foreach ($iterator as $fileInfo) {
            if (!$fileInfo->isFile() || 'php' !== $fileInfo->getExtension()) {
                continue;
            }

            $path = $fileInfo->getPathname();
            $source = (string) file_get_contents($path);

            foreach (array_keys($requiredSps) as $sp) {
                $pattern = '/' . preg_quote($sp, '/') . '::call\(\s*\[(.*?)\]\s*[,)]/s';

                if (!preg_match_all($pattern, $source, $matches, PREG_SET_ORDER)) {
                    continue;
                }

                foreach ($matches as $match) {
                    $args = $match[1];

                    foreach (self::MA_CTY_VARIANTS as $variant) {
                        if (str_contains($args, $variant)) {
                            continue 2;
                        }
                    }

                    $line = substr_count(substr($source, 0, (int) strpos($source, $match[0])), "\n") + 1;
                    $violations[] = $this->relative($path) . ':' . $line . ' -> ' . $sp;
                }
            }
        }

        self::assertSame(
            [],
            $violations,
            "Caller goi SP co RequiredCompany nhung THIEU tham so ma cong ty (se no exception):\n  - "
                . implode("\n  - ", $violations)
        );
    }

    public function testRequiredCompanyNemLoiKhiThieu(): void
    {
        $class = 'Diepxuan\\Simba\\Support\\RequiredCompany';

        if (!class_exists($class)) {
            self::markTestSkipped('RequiredCompany chua ton tai (PR #445 chua merge).');
        }

        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessageMatches('/Thiếu tham số/');

        $class::from(null, 'AsTestSp');
    }

    public function testRequiredCompanyBaoToanLeadingZero(): void
    {
        $class = 'Diepxuan\\Simba\\Support\\RequiredCompany';

        if (!class_exists($class)) {
            self::markTestSkipped('RequiredCompany chua ton tai (PR #445 chua merge).');
        }

        self::assertSame('001', $class::from('1', 'AsTestSp'));
        self::assertSame('001', $class::from('001', 'AsTestSp'));
        self::assertSame('CTY01', $class::from('CTY01', 'AsTestSp'));
    }

    private function packagePath(string $relative): string
    {
        // __DIR__ = diepxuan/laravel-catalog/tests/Feature
        // -> len 3 cap = diepxuan/laravel-catalog
        // -> len 4 cap = repo root (chua thu muc diepxuan/)
        return \dirname(__DIR__, 4) . '/diepxuan/' . $relative;
    }

    private function relative(string $path): string
    {
        $base = \dirname(__DIR__, 4) . '/';

        return str_starts_with($path, $base) ? substr($path, \strlen($base)) : $path;
    }
}
