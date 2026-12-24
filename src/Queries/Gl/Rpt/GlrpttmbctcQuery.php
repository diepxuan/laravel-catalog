<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\Gl\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTM;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMI;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMIX;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVII;
use Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVIII;
use Illuminate\Support\Collection;

/**
 * Đọc **THUYẾT MINH BÁO CÁO TÀI CHÍNH** — **READ-ONLY**, 32 mẫu / 32 SP.
 *
 * TẦNG DÙNG CHUNG — web `Gl\Rpt\Glrpttmbctc` (extends `AbstractReport`) và API
 * `Api\V1\Gl\Rpt\GlrpttmbctcController` đều gọi class này.
 *
 * ## ⚠️ 32 mẫu — mỗi mẫu 1 SP
 *
 * Mỗi mẫu trong `sysReportInfo` (menuid `02.50.20`) ứng với 1 SP
 * `asGLRptBCTCTM*`: `I`, `IX`, `VI01`, `VI02a`... `VIII`, `X`.
 *
 * ## ⚠️ `pMau` PHẢI là `'200'`, KHÔNG phải tên mẫu
 *
 * Giá trị `mau` thật trong `GlMauBctcTm*` = `'200'` cho cả 32 mẫu.
 * Truyền `'VII'`, `'X'`, `'15'`, `'VI18'` → **0 dòng**. Web gửi `'200'`.
 *
 * ## 4 tham số SP
 *
 * `pMa_cty`, `pMau`, `pNgay1`, `pNgay2`.
 *
 * Nguồn dữ liệu: 32 SP `asGLRptBCTCTM*` (sysReportInfo menuid 02.50.20).
 */
final class GlrpttmbctcQuery
{
    use ResolvesCompany;

    /**
     * 32 mẫu → wrapper class (sysReportInfo menuid 02.50.20).
     *
     * @var array<string, class-string>
     */
    public const MAU_SP = [
        'I'      => AsGLRptBCTCTMI::class,
        'IX'     => AsGLRptBCTCTMIX::class,
        'VI01'   => 'Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI01',
        'VI02a'  => 'Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI02a',
        'VI02B'  => 'Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI02B',
        'VI02c'  => 'Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI02c',
        'VI03'   => 'Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI03',
        'VI04'   => 'Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI04',
        'VI05'   => 'Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI05',
        'VI06'   => 'Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI06',
        'VI0708' => 'Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI0708',
        'VI08b'  => 'Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI08b',
        'VI09'   => 'Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI09',
        'VI10'   => 'Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI10',
        'VI11'   => 'Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI11',
        'VI12'   => 'Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI12',
        'VI13'   => 'Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI13',
        'VI15A'  => 'Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI15a',
        'VI15c'  => 'Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTmVI15c',
        'VI15D'  => 'Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI15D',
        'VI16'   => 'Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI16',
        'VI17'   => 'Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI17',
        'VI18'   => 'Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI18',
        'VI211'  => 'Diepxuan\Simba\StoredProcedures\AsGLRptBctcTmVI211',
        'VI212'  => 'Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI212',
        'VI23'   => 'Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI23',
        'VI25a'  => 'Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI25a',
        'VI25b'  => 'Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI25b',
        'VI29B'  => 'Diepxuan\Simba\StoredProcedures\AsGLRptBCTCTMVI29b',
        'VII'    => AsGLRptBCTCTMVII::class,
        'VIII'   => AsGLRptBCTCTMVIII::class,
        'X'      => AsGLRptBCTCTM::class,
    ];

    /**
     * Danh sách dòng của một mẫu.
     *
     * @param null|string           $maMau tên mẫu (mặc định VII)
     * @param array<string, mixed>  $q     bộ lọc (không bắt buộc)
     *
     * @return Collection<int, object>
     */
    public function list(array $q = [], ?string $maCty = null, string $maMau = 'VII'): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $sp = self::MAU_SP[$maMau] ?? self::MAU_SP['VII'];

        return $sp::call([
            'pMa_cty' => $companyCode,
            'pMau'    => $this->pMauValue($q),
            'pNgay1'  => $this->dateOr($q, 'ngay1', now()->startOfMonth()->toDateString()),
            'pNgay2'  => $this->dateOr($q, 'ngay2', now()->toDateString()),
        ]);
    }

    /**
     * Danh sách 32 tên mẫu.
     *
     * @return list<string>
     */
    public function maMaus(): array
    {
        return array_keys(self::MAU_SP);
    }

    /**
     * Tên cột của dòng đầu — báo cáo trả cột động.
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
     * `pMau` = '200' (giá trị mau thật trong GlMauBctcTm*).
     */
    private function pMauValue(array $q): string
    {
        return isset($q['pMau']) && '' !== trim((string) $q['pMau'])
            ? trim((string) $q['pMau'])
            : '200';
    }

    private function dateOr(array $q, string $key, string $default): string
    {
        $value = trim((string) ($q[$key] ?? ''));

        return '' === $value ? $default : $value;
    }
}
