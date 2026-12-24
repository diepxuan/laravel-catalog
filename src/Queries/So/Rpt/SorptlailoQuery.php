<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\So\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsSORptLaiLoHopDong;
use Diepxuan\Simba\StoredProcedures\AsSORptLaiLoHopDong02;
use Illuminate\Support\Collection;

/**
 * Đọc BÁO CÁO LÃI LỖ THEO HỢP ĐỒNG — **READ-ONLY**, 2 SP.
 *
 * TẦNG DÙNG CHUNG — web `So\Rpt\Sorptlailo` (+ 2 alias) và API
 * `Api\V1\So\Rpt\SorptlailoController` (+ 2 alias) đều gọi class này.
 *
 * ## 2 SP — chi tiết / tổng hợp
 *
 * | Menu | Route | SP | rows |
 * |---|---|---|---:|
 * | `06.20.47` | `so.rpt.sorptlailo062047` | `asSORptLaiLoHopDong` | **3** / 18 cột |
 * | `06.20.89` | `so.rpt.sorptlailo062089` | `asSORptLaiLoHopDong02` | **1** / 14 cột |
 *
 * `062089` dùng SP **tổng hợp** — đúng tên "Báo cáo tổng hợp lãi lỗ".
 *
 * ## ⚠️ BUG ĐÃ FIX (task 459): wrapper thiếu 10 tham số
 *
 * `AsSORptLaiLoHopDong::call()` trước chỉ truyền `pMa_cty` → luôn 0 dòng.
 * Đã map đủ 11 tham số. Query này gọi đúng 11 tham số đó.
 *
 * ## 11 tham số
 *
 * | Param | Ý nghĩa |
 * |---|---|
 * | `pMa_cty` | mã công ty |
 * | `pNgay1` | ngày đầu kỳ |
 * | `pNgay2` | ngày cuối kỳ |
 * | `pMa_hd` | mã hợp đồng |
 * | `pMa_kh` | mã khách hàng |
 * | `pTk_DT` | tài khoản doanh thu |
 * | `pTkDu_DT` | tài khoản đối ứng doanh thu |
 * | `pPsNc_DT` | phát sinh nội chuyển doanh thu |
 * | `pTk_CP` | tài khoản chi phí |
 * | `pTkDu_CP` | tài khoản đối ứng chi phí |
 * | `pPsNc_CP` | phát sinh nội chuyển chi phí |
 *
 * Nguồn dữ liệu: `asSORptLaiLoHopDong` / `asSORptLaiLoHopDong02`.
 */
final class SorptlailoQuery
{
    use ResolvesCompany;

    /**
     * Danh sách báo cáo chi tiết (062047).
     *
     * @return Collection<int, object>
     */
    public function list(
        ?string $ngay1 = null,
        ?string $ngay2 = null,
        ?string $maHd = null,
        ?string $maKh = null,
        ?string $maCty = null,
    ): Collection {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsSORptLaiLoHopDong::call([
            'pMa_cty'  => $companyCode,
            'pNgay1'   => $ngay1,
            'pNgay2'   => $ngay2,
            'pMa_hd'   => trim((string) ($maHd ?? '')),
            'pMa_kh'   => trim((string) ($maKh ?? '')),
            // 6 tham so con lai de rong (web khong truyen) - xem task 459.
            'pTk_DT'   => '',
            'pTkDu_DT' => '',
            'pPsNc_DT' => '',
            'pTk_CP'   => '',
            'pTkDu_CP' => '',
            'pPsNc_CP' => '',
        ]);
    }

    /**
     * Danh sách báo cáo tổng hợp (062089 — SP 02).
     *
     * @return Collection<int, object>
     */
    public function summary(
        ?string $ngay1 = null,
        ?string $ngay2 = null,
        ?string $maHd = null,
        ?string $maKh = null,
        ?string $maCty = null,
    ): Collection {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsSORptLaiLoHopDong02::call([
            'pMa_cty'  => $companyCode,
            'pNgay1'   => $ngay1,
            'pNgay2'   => $ngay2,
            'pMa_hd'   => trim((string) ($maHd ?? '')),
            'pMa_kh'   => trim((string) ($maKh ?? '')),
            'pTk_DT'   => '',
            'pTkDu_DT' => '',
            'pPsNc_DT' => '',
            'pTk_CP'   => '',
            'pTkDu_CP' => '',
            'pPsNc_CP' => '',
        ]);
    }

    /**
     * Các tên cột của dữ liệu (từ dòng đầu tiên).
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
     * Chuyển Collection object thành mảng thuần để serialize JSON.
     *
     * @return list<array<string, mixed>>
     */
    public function toRows(Collection $rows): array
    {
        $result = [];

        foreach ($rows as $row) {
            $result[] = \is_array($row) ? $row : get_object_vars($row);
        }

        return $result;
    }
}
