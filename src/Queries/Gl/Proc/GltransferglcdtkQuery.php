<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\Gl\Proc;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsGLChuyenSdTk;
use InvalidArgumentException;

/**
 * Chuyển số dư tài khoản sang năm sau — **PROC (SP GHI)**.
 *
 * TẦNG DÙNG CHUNG — web `System\Balance\Transfer` (alias `Gl\Proc\Gltransferglcdtk`)
 * và API `Api\V1\Gl\Proc\GltransferglcdtkController` đều gọi class này.
 *
 * ## ⚠️ ĐÂY LÀ SP GHI THẬT
 *
 * `asGLChuyenSdTk` **INSERT/UPDATE** số dư tài khoản giữa các năm (6 INSERT +
 * 5 UPDATE). KHÔNG gọi thử trên dữ liệu thật.
 *
 * ## SP tự kiểm tra khoá sổ
 *
 * SP trả `pRet = 50012` khi `ngày đầu năm sau <= ngày kế sách (ngay_ks)` →
 * tầng API không cần guard `KhoaSo`; nơi kiểm tra là SP. Nếu cần báo thân thiện,
 * map mã 50012 như web.
 *
 * ## Tham số
 *
 * | SP | pMa_cty | pNgay_cnt | pRet |
 * |---|---|---|---|
 * | `asGLChuyenSdTk` | mã công ty | ngày cuối năm trước (`Y-12-31 23:59:59`) | OUTPUT int |
 */
final class GltransferglcdtkQuery
{
    use ResolvesCompany;

    /** Mã `pRet` SP trả khi ngày đầu năm sau <= ngày khoá sổ. */
    public const RET_PERIOD_LOCKED = 50012;

    /** Bản đồ mã lỗi SP → thông điệp tiếng Việt (đồng bộ web). */
    public const MESSAGES = [
        self::RET_PERIOD_LOCKED => 'Ngày đầu năm sau nhỏ hơn hoặc bằng ngày kế sách. Không thể chuyển số dư.',
    ];

    /**
     * Thông tin xem trước (KHÔNG ghi gì): năm hiện tại → năm sau, ngày chuyển.
     *
     * Đồng bộ `System\Balance\Transfer::resultRender()`:
     * - `newYear` = currentYear + 1
     * - `transferDate` = 31/12/currentYear (endOfYear)
     *
     * @param null|int    $currentYear năm cần chuyển (mặc định năm trước)
     * @param null|string $maCty
     *
     * @return array{current_year:int, new_year:int, transfer_date:string, min_year:int, max_year:int, ma_cty:string}
     */
    public function preview(?int $currentYear = null, ?string $maCty = null): array
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $maxYear = (int) now()->year;
        $minYear = $maxYear - 4;

        $year = $currentYear ?? ($maxYear - 1);

        // Gioi han nam nhu web (validate currentYear|min:2000|max:2100 + bounds)
        if ($year < $minYear || $year > $maxYear) {
            throw new InvalidArgumentException(
                "Năm hiện tại không hợp lệ: {$year}. Cho phép {$minYear}..{$maxYear}."
            );
        }

        return [
            'current_year'  => $year,
            'new_year'      => $year + 1,
            'transfer_date' => sprintf('%04d-12-31', $year),
            'min_year'      => $minYear,
            'max_year'      => $maxYear,
            'ma_cty'        => $companyCode,
        ];
    }

    /**
     * Thực hiện chuyển số dư (GỌI SP GHI THẬT).
     *
     * @param int         $currentYear năm cần chuyển số dư sang năm sau
     * @param null|string $maCty
     *
     * @return array{ok:bool, ret:int, new_year:int, transfer_date:string, message:?string}
     */
    public function execute(int $currentYear, ?string $maCty = null): array
    {
        $context = $this->preview($currentYear, $maCty);

        $ret = (int) AsGLChuyenSdTk::call([
            'pMa_cty'   => $context['ma_cty'],
            // SP muốn 'Y-m-d H:i:s' — dùng 23:59:59 ngày cuối năm (endOfYear).
            'pNgay_cnt' => $context['transfer_date'] . ' 23:59:59',
        ]);

        return [
            'ok'            => 0 === $ret,
            'ret'           => $ret,
            'new_year'      => $context['new_year'],
            'transfer_date' => $context['transfer_date'],
            'message'       => 0 === $ret ? null : (self::MESSAGES[$ret] ?? "Lỗi không xác định (mã {$ret})."),
        ];
    }
}
