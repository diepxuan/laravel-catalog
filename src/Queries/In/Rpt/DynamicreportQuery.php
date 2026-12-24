<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\In\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsINRptBangGiaTB;
use Illuminate\Support\Collection;

/**
 * Đọc BẢNG GIÁ TRUNG BÌNH `INRptBangGiaTB` — **READ-ONLY**, báo cáo.
 *
 * TẦNG DÙNG CHUNG — web `In\Rpt\Dynamicreport` (extends `AbstractReport`) và
 * API `Api\V1\In\Rpt\DynamicreportController` đều gọi class này.
 *
 * ## ⚠️ 16.855 DÒNG — BẮT BUỘC PHÂN TRANG
 *
 * `asINRptBangGiaTB` trả **16.855 dòng** / 5 cột (cty 001, kỳ 2026). API bắt
 * buộc `?page=&per_page=` (mặc định 50, tối đa 200 — README §6).
 *
 * ## 5 tham số lọc
 *
 * | Param | Ý nghĩa |
 * |---|---|
 * | `pMa_cty` | mã công ty |
 * | `pNgay1` | ngày đầu kỳ |
 * | `pNgay2` | ngày cuối kỳ |
 * | `pMa_kho` | mã kho |
 * | `pMa_vt` | mã vật tư |
 *
 * ## Cột
 *
 * `ma_kho`, `ma_vt`, `ten_vt`, `gia`, `gia_nt`.
 *
 * ## Tên class `Dynamicreport`
 *
 * Menu dùng DLL `DynamicReport` (báo cáo động), nhưng `sysReportInfo` map menuid
 * `14.20.56` → SP `asINRptBangGiaTB`. Query đặt theo tên **web/route**
 * (`Dynamicreport`) để đối xứng 1-1.
 *
 * Nguồn dữ liệu: `asINRptBangGiaTB` (pMa_cty, pNgay1, pNgay2, pMa_kho, pMa_vt).
 */
final class DynamicreportQuery
{
    use ResolvesCompany;

    /**
     * Danh sách dòng báo cáo (**chưa phân trang**).
     *
     * @param null|string $ngay1 ngày đầu kỳ (Y-m-d)
     * @param null|string $ngay2 ngày cuối kỳ (Y-m-d)
     * @param null|string $maKho mã kho (prefix / rỗng = mọi kho)
     * @param null|string $maVt  mã vật tư
     * @param null|string $maCty
     *
     * @return Collection<int, object>
     */
    public function list(
        ?string $ngay1 = null,
        ?string $ngay2 = null,
        ?string $maKho = null,
        ?string $maVt = null,
        ?string $maCty = null,
    ): Collection {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsINRptBangGiaTB::call([
            'pMa_cty' => $companyCode,
            'pNgay1'   => $ngay1,
            'pNgay2'   => $ngay2,
            'pMa_kho' => trim((string) ($maKho ?? '')),
            'pMa_vt'  => trim((string) ($maVt ?? '')),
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
