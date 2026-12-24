<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\Fa\Rpt;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsFARptBCTS06;
use Illuminate\Support\Collection;

/**
 * Đọc BÁO CÁO TĂNG GIẢM TSCĐ `FARptBCTS06` — **READ-ONLY**, trả 2 result set.
 *
 * TẦNG DÙNG CHUNG — web `Fa\Rpt\Farptbcts06` (extends `AbstractReport`) và API
 * `Api\V1\Fa\Rpt\Farptbcts06Controller` đều gọi class này.
 *
 * ## ⚠️ SP TRẢ 2 RESULT SET — rowset đầu 0 CỘT
 *
 * `asFARptBCTS06` trả 2 result set: rowset đầu (temporary table `#Kq`) có
 * **0 cột** → gọi `DB::select()` bị lỗi "The active result for the query
 * contains no fields". Wrapper đã thêm `callWithDataSets()` (PDO rowset loop).
 *
 * Query này gọi `callWithDataSets()` — cùng đường với web.
 *
 * ## ⚠️ 6 THAM SỐ
 *
 * | Param | Ý nghĩa |
 * |---|---|
 * | `pMa_Cty` | mã công ty |
 * | `pNgay_Dk` | ngày đầu kỳ |
 * | `pNgay_Ck` | ngày cuối kỳ |
 * | `pMa_bpsd` | mã bộ phận sử dụng |
 * | `pMa_phi` | mã khoản mục phí |
 * | `pMa_spct` | mã sản phẩm/công trình |
 *
 * Dữ liệu thật: **cty 001 = 0 dòng**, **cty 002 = 2 dòng** (kỳ 2026).
 *
 * Nguồn dữ liệu: `asFARptBCTS06` (6 tham số, 2 result set).
 */
final class Farptbcts06Query
{
    use ResolvesCompany;

    /**
     * Gọi SP trả 2 result set — trả về cả 2.
     *
     * @param null|string $ngayDk ngày đầu kỳ (Y-m-d)
     * @param null|string $ngayCk ngày cuối kỳ (Y-m-d)
     * @param null|string $maBpsd mã bộ phận sử dụng
     * @param null|string $maPhi  mã khoản mục phí
     * @param null|string $maSpct mã sản phẩm/công trình
     * @param null|string $maCty
     *
     * @return array{ph:Collection, ct:Collection}
     */
    private function dataSets(
        ?string $ngayDk,
        ?string $ngayCk,
        ?string $maBpsd,
        ?string $maPhi,
        ?string $maSpct,
        ?string $maCty,
    ): array {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        // callWithDataSets tra ['ph' => Collection, 'ct' => Collection]
        // — PDO rowset loop vi rowset dau 0 cot (bug #Kq).
        return AsFARptBCTS06::callWithDataSets([
            'pMa_Cty'  => $companyCode,
            'pNgay_Dk' => $ngayDk,
            'pNgay_Ck' => $ngayCk,
            'pMa_bpsd' => trim((string) ($maBpsd ?? '')),
            'pMa_phi'  => trim((string) ($maPhi ?? '')),
            'pMa_spct' => trim((string) ($maSpct ?? '')),
        ]);
    }

    /**
     * Danh sách dòng báo cáo (result set 1).
     *
     * @return Collection<int, object>
     */
    public function list(
        ?string $ngayDk = null,
        ?string $ngayCk = null,
        ?string $maBpsd = null,
        ?string $maPhi = null,
        ?string $maSpct = null,
        ?string $maCty = null,
    ): Collection {
        return $this->dataSets($ngayDk, $ngayCk, $maBpsd, $maPhi, $maSpct, $maCty)['ph'] ?? collect();
    }

    /**
     * Chi tiết (result set 2).
     *
     * @return Collection<int, object>
     */
    public function details(
        ?string $ngayDk = null,
        ?string $ngayCk = null,
        ?string $maBpsd = null,
        ?string $maPhi = null,
        ?string $maSpct = null,
        ?string $maCty = null,
    ): Collection {
        return $this->dataSets($ngayDk, $ngayCk, $maBpsd, $maPhi, $maSpct, $maCty)['ct'] ?? collect();
    }

    /**
     * Các tên cột của dữ liệu.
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
