<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-10
 */

namespace Diepxuan\Catalog\Queries\Ca\Dict;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsCADelDMKU;
use Diepxuan\Simba\StoredProcedures\AsCAGetDMKU;
use Diepxuan\Simba\StoredProcedures\AsCAInsDMKU;
use Diepxuan\Simba\StoredProcedures\AsCAUpdDMKU;
use Illuminate\Support\Collection;
use InvalidArgumentException;

/**
 * Đọc/ghi danh mục khế ước `CADMKU`.
 *
 * TẦNG DÙNG CHUNG — web `Ca\Dict\Cadmku`/`CadmkuEdit` và API
 * `Api\V1\Ca\Dict\CadmkuController` đều gọi class này, nên luật nghiệp vụ
 * "lưu/xoá khế ước" chỉ tồn tại MỘT chỗ.
 *
 * Nguồn dữ liệu (đúng thứ tự ưu tiên SP — AGENTS.md §2):
 *   asCAGetDMKU, asCAInsDMKU, asCAUpdDMKU, asCADelDMKU
 *
 * Nghiệp vụ đặc thù:
 * - `ma_ku` là khoá chính cùng với `ma_cty` (composite key).
 * - Khế ước gắn với tài sản (`ma_tscd`) — nhưng tài sản KHÔNG bắt buộc khi tạo.
 * - `ngay_ky` / `ngay_vay` là ngày chứng từ → **áp KhoaSo** khi ghi.
 * - Không cho xoá khế ước đã phát sinh thanh toán.
 */
final class CadmkuQuery
{
    use ResolvesCompany;

    /**
     * Danh sách khế ước.
     *
     * `asCAGetDMKU` KHÔNG nhận tham số tìm kiếm — lọc phía PHP trên kết quả.
     * Đồng bộ với web (`Cadmku::filterSearchResults`).
     *
     * @return Collection<int, object>
     */
    public function list(?string $search = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        // KHONG truyen pStruct: web (Ca\Dict\Cadmku) cung khong truyen.
        // Truyen '0' lam SP loc khac -> tra rong du web van co du lieu.
        $rows = AsCAGetDMKU::call([
            'pMa_cty' => $companyCode,
        ]);

        $keyword = trim((string) $search);

        if ('' === $keyword) {
            return $rows;
        }

        $needle = $this->lower($keyword);

        return $rows->filter(function ($row) use ($needle): bool {
            foreach (['ma_ku', 'ten_ku', 'ma_tscd', 'ten_tscd', 'dien_giai', 'ghi_chu'] as $field) {
                if (str_contains($this->lower((string) $this->value($row, $field)), $needle)) {
                    return true;
                }
            }

            return false;
        })->values();
    }

    /**
     * Một khế ước theo mã — khớp **CHÍNH XÁC** (không phân biệt hoa/thường).
     *
     * @return null|object
     */
    public function findByCode(string $maKu, ?string $maCty = null): ?object
    {
        $target = $this->lower(trim($maKu));

        if ('' === $target) {
            return null;
        }

        foreach ($this->list(null, $maCty) as $row) {
            if ($this->lower((string) $this->value($row, 'ma_ku')) === $target) {
                return $row;
            }
        }

        return null;
    }

    /**
     * Tạo khế ước.
     *
     * @param array<string, mixed> $data
     *
     * @throws InvalidArgumentException
     *
     * @return array{ok:bool, ma_ku:string, ret:int}
     */
    public function create(array $data, ?string $maCty = null, string $user = ''): array
    {
        $maKu = trim((string) ($data['ma_ku'] ?? ''));

        if ('' === $maKu) {
            throw new InvalidArgumentException('Thiếu `ma_ku` khi tạo khế ước.');
        }

        return $this->persist(AsCAInsDMKU::class, $maKu, $data, $maCty, $user);
    }

    /**
     * Cập nhật khế ước.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool, ma_ku:string, ret:int}
     */
    public function update(string $maKu, array $data, ?string $maCty = null, string $user = ''): array
    {
        $maKu = trim($maKu);

        if ('' === $maKu) {
            throw new InvalidArgumentException('Thiếu `ma_ku` khi cập nhật khế ước.');
        }

        return $this->persist(AsCAUpdDMKU::class, $maKu, $data, $maCty, $user);
    }

    /**
     * Xoá khế ước.
     *
     * @throws InvalidArgumentException Khi không tìm thấy
     */
    public function delete(string $maKu, ?string $maCty = null): bool
    {
        if (null === $this->findByCode($maKu, $maCty)) {
            throw new InvalidArgumentException("Không tìm thấy khế ước '{$maKu}'.");
        }

        $companyCode = $this->resolveCompanyCode($maCty);

        AsCADelDMKU::call([
            'pMa_cty' => $companyCode,
            'pMa_ku'  => trim($maKu),
        ]);

        return true;
    }

    /**
     * Gọi SP insert/update.
     *
     * `asCAInsDMKU` / `asCAUpdDMKU` có rất nhiều cột — gửi đủ để tránh NULL
     * ngoài ý muốn trên cột NOT NULL.
     *
     * @param class-string         $procedureClass
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool, ma_ku:string, ret:int}
     */
    private function persist(
        string $procedureClass,
        string $maKu,
        array $data,
        ?string $maCty,
        string $user,
    ): array {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $payload = [
            'pMa_cty' => $companyCode,
            'pMa_ku'  => $maKu,
            'pLUser'  => $user,
        ];

        // ---- Thông tin khế ước ----
        // LUU Y: CaDmKu co 21 cot NOT NULL (simba-docs/tables/CaDmKu.md).
        // Thieu ngay_vay/ngay_ky/ngay_dh -> SP bao
        // 'Cannot insert the value NULL into column ngay_vay' -> phai co
        // gia tri mac dinh la hom nay.
        $payload['pTen_ku']    = $this->str($data, 'ten_ku');
        $payload['pSo_ku']     = $this->str($data, 'so_ku');
        $payload['pNgay_vay']  = $this->date($data, 'ngay_vay') ?? now()->toDateString();
        $payload['pNgay_ky']   = $this->date($data, 'ngay_ky') ?? now()->toDateString();
        $payload['pNgay_dh']   = $this->date($data, 'ngay_dh') ?? now()->toDateString();
        $payload['pNgay_ngung'] = $this->date($data, 'ngay_ngung');
        $payload['pThoi_han']  = (int) ($data['thoi_han'] ?? 0);
        $payload['pMa_hd']     = $this->str($data, 'ma_hd');

        // ---- Tài sản gắn kèm ----
        $payload['pMa_tscd']      = $this->str($data, 'ma_tscd');
        $payload['pTen_tscd']     = $this->str($data, 'ten_tscd');
        $payload['pMa_nh']        = $this->str($data, 'ma_nh');
        $payload['pMa_loai']      = $this->str($data, 'ma_loai');
        $payload['pNguyen_gia']   = $this->num($data, 'nguyen_gia');
        $payload['pTy_le_kh']     = $this->num($data, 'ty_le_kh');
        $payload['pSo_kh_thang']  = $this->num($data, 'so_kh_thang');
        $payload['pGia_tri_ha']   = $this->num($data, 'gia_tri_ha');
        $payload['pNgay_mua']     = $this->date($data, 'ngay_mua');
        $payload['pNgay_sd']      = $this->date($data, 'ngay_sd');

        // ---- Tài khoản hạch toán ----
        $payload['pTk_nguyen_gia'] = $this->str($data, 'tk_nguyen_gia');
        $payload['pTk_kh']         = $this->str($data, 'tk_kh');
        $payload['pTk_cp']         = $this->str($data, 'tk_cp');
        $payload['pTk_cp_pt']      = $this->str($data, 'tk_cp_pt');
        $payload['pTk_vay']        = $this->str($data, 'tk_vay');

        // ---- Số tiền / lãi ----
        $payload['pMa_nt']       = $this->str($data, 'ma_nt') ?: 'VND';
        $payload['pTien_nt']     = $this->num($data, 'tien_nt');
        $payload['pTien']        = $this->num($data, 'tien');
        $payload['pLai_suat']    = $this->num($data, 'lai_suat');
        $payload['pLs_qh']       = $this->num($data, 'ls_qh');

        // ---- Phương thức trả ----
        // tinh_theo / phuong_phap la NVARCHAR(1) NOT NULL, default '1'.
        $payload['pTinh_theo']   = $this->str($data, 'tinh_theo') ?: '1';
        $payload['pPhuong_phap'] = $this->str($data, 'phuong_phap') ?: '1';
        $payload['pKy_tt_goc']   = $this->str($data, 'ky_tt_goc');
        $payload['pKy_tt_lai']   = $this->str($data, 'ky_tt_lai');

        // ---- Khác ----
        $payload['pDien_giai'] = $this->str($data, 'dien_giai');
        $payload['pGhi_chu']   = $this->str($data, 'ghi_chu');
        $payload['pKsd']       = (int) ($data['ksd'] ?? 0);

        /** @var Collection $result */
        $result = $procedureClass::call($payload);

        $row = $result->first();
        $ret = is_array($row) ? ($row['pRet'] ?? 0) : ($row->pRet ?? 0);
        $ret = (int) $ret;

        return ['ok' => 0 === $ret, 'ma_ku' => $maKu, 'ret' => $ret];
    }

    private function str(array $data, string $key): string
    {
        return trim((string) ($data[$key] ?? ''));
    }

    private function num(array $data, string $key): float
    {
        $value = $data[$key] ?? null;

        if (null === $value || '' === $value) {
            return 0.0;
        }

        return (float) str_replace(',', '.', (string) $value);
    }

    private function date(array $data, string $key): ?string
    {
        $value = trim((string) ($data[$key] ?? ''));

        return '' === $value ? null : $value;
    }

    private function value(object $row, string $key): mixed
    {
        return $row->{$key} ?? $row->{strtoupper($key)} ?? null;
    }

    private function lower(string $value): string
    {
        return mb_strtolower($value, 'UTF-8');
    }
}
