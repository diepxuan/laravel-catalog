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
use Diepxuan\Simba\StoredProcedures\AsSORptBCPT06;
use Illuminate\Support\Collection;

/**
 * Đọc BÁO CÁO BÁN HÀNG THEO HAI CHỈ TIÊU `SORptBCPT06` — **READ-ONLY**.
 *
 * TẦNG DÙNG CHUNG — web `So\Rpt\Sorptbcpt06` (extends `AbstractReport`) và API
 * `Api\V1\So\Rpt\Sorptbcpt06Controller` đều gọi class này.
 *
 * ## ⚠️ SP 26 THAM SỐ — LỌC RỘNG
 *
 * `asSORptBCPT06` (26 params) trả **7.205 dòng** khi gọi trực tiếp. Web hiển thị
 * **505 dòng** (đã nhóm/lọc theo `pGroup`/`pDetail`) — component có rất nhiều bộ
 * lọc: khách hàng, nhóm KH, phân loại KH, bộ phận, nhân viên KD, hợp đồng,
 * nhóm HĐ, phân loại vật tư 1-3, hình thức thanh toán, kho, vật tư, nhóm vật tư,
 * hàng bán, khuyến mãi, trả chiết khấu, trả lãi, ngoại tệ, group, detail.
 *
 * **API bắt buộc phân trang** (`?page=&per_page=`, mặc định 50, tối đa 200).
 *
 * ## Hằng số mặc định
 *
 * - `pHang_ban`, `pkhuyen_mai`, `pTra_ck`, `pTra_lai` — int (0/1).
 * - `pGroup`, `pDetail` — chuỗi.
 *
 * Nguồn dữ liệu: `asSORptBCPT06` (26 params).
 */
final class Sorptbcpt06Query
{
    use ResolvesCompany;

    /**
     * Danh sách dòng báo cáo (**chưa phân trang**).
     *
     * @param array<string, mixed> $filters Bộ lọc từ request (tuỳ chọn)
     * @param null|string           $maCty
     *
     * @return Collection<int, object>
     */
    public function list(array $filters = [], ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        // Chuan hoa gia tri int cua 4 co (web ep (int)).
        $int = static function (array $f, string $key): int {
            return (int) ($f[$key] ?? 0);
        };
        $str = static function (array $f, string $key): string {
            return trim((string) ($f[$key] ?? ''));
        };

        return AsSORptBCPT06::call([
            'pMa_cty'     => $companyCode,
            'pNgay1'      => $filters['ngay1'] ?? null,
            'pNgay2'      => $filters['ngay2'] ?? null,
            'pMa_kh'      => $str($filters, 'ma_kh'),
            'pMa_nhkh'    => $str($filters, 'ma_nhkh'),
            'pMa_plkh1'   => $str($filters, 'ma_plkh1'),
            'pMa_plkh2'   => $str($filters, 'ma_plkh2'),
            'pMa_plkh3'   => $str($filters, 'ma_plkh3'),
            'pMa_Bp'      => $str($filters, 'ma_bp'),
            'pMa_nvkd'    => $str($filters, 'ma_nvkd'),
            'pMa_hd'      => $str($filters, 'ma_hd'),
            'pMa_nhhd'    => $str($filters, 'ma_nhhd'),
            'pMa_plvt1'   => $str($filters, 'ma_plvt1'),
            'pMa_plvt2'   => $str($filters, 'ma_plvt2'),
            'pMa_plvt3'   => $str($filters, 'ma_plvt3'),
            'pMa_HTTT'    => $str($filters, 'ma_htt'),
            'pMa_kho'     => $str($filters, 'ma_kho'),
            'pMa_vt'      => $str($filters, 'ma_vt'),
            'pMa_nhvt'    => $str($filters, 'ma_nhvt'),
            'pHang_ban'   => $int($filters, 'hang_ban'),
            'pkhuyen_mai' => $int($filters, 'khuyen_mai'),
            'pTra_ck'     => $int($filters, 'tra_ck'),
            'pTra_lai'    => $int($filters, 'tra_lai'),
            'pMa_NT'      => $str($filters, 'ma_nt'),
            'pGroup'      => $str($filters, 'group'),
            'pDetail'     => $str($filters, 'detail'),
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
