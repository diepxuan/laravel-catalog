<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-11
 */

namespace Diepxuan\Catalog\Queries\In\Dict;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsINDelDMVT;
use Diepxuan\Simba\StoredProcedures\AsINGetDMVT;
use Diepxuan\Simba\StoredProcedures\AsINInsDMVT;
use Diepxuan\Simba\StoredProcedures\AsINUpdDMVT;
use Illuminate\Support\Collection;
use InvalidArgumentException;

/**
 * Đọc/ghi danh mục VẬT TƯ `InDmVt`.
 *
 * TẦNG DÙNG CHUNG — web `In\Dict\Indmvt`/`IndmvtForm`/`IndmvtList` và API
 * `Api\V1\In\Dict\IndmvtController` đều gọi class này.
 *
 * Khoá chính: `ma_cty` + `ma_vt`.
 *
 * ## Điểm đặc biệt
 *
 * 1. **Bảng lớn** — khoảng 3663 dòng. `asINGetDMVT` là **prefix search** theo
 *    `pMa_vt`, nên luôn khuyến khích client truyền `search` để giảm tải.
 * 2. **`pLanguage`** — SP nhận tham số ngôn ngữ; mặc định `'vi'` (đồng bộ web).
 * 3. **`pGia_ton`/`pQcdg`** chỉ có trong INSERT, không có trong UPDATE
 *    (UPDATE dùng `pTon_kho`, `pMa_lo` thay thế) — gửi thừa sẽ bị SP bỏ qua.
 *
 * Nguồn dữ liệu: `asINGetDMVT`, `asINInsDMVT`, `asINUpdDMVT`, `asINDelDMVT`.
 */
final class IndmvtQuery
{
    use ResolvesCompany;

    /** Ngôn ngữ mặc định cho `pLanguage`. */
    private const DEFAULT_LANGUAGE = 'vi';

    /**
     * Danh sách vật tư.
     *
     * @param null|string $search Prefix theo `ma_vt` (SP làm prefix, không exact)
     *
     * @return Collection<int, object>
     */
    public function list(?string $search = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        return AsINGetDMVT::call([
            'pMa_cty'    => $companyCode,
            'pMa_vt'     => $search,
            'pStruct'    => '0',
            'pLanguage'  => self::DEFAULT_LANGUAGE,
        ]);
    }

    /**
     * Một vật tư theo mã — khớp **CHÍNH XÁC**.
     *
     * @return null|object
     */
    public function findByCode(string $maVt, ?string $maCty = null): ?object
    {
        $target = trim($maVt);

        if ('' === $target) {
            return null;
        }

        foreach ($this->list($maVt, $maCty) as $row) {
            if (trim((string) $this->value($row, 'ma_vt')) === $target) {
                return $row;
            }
        }

        return null;
    }

    /**
     * Tạo vật tư.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool, ma_vt:string, ret:int}
     */
    public function create(array $data, ?string $maCty = null, string $user = ''): array
    {
        $maVt = trim((string) ($data['ma_vt'] ?? ''));

        if ('' === $maVt) {
            throw new InvalidArgumentException('Thiếu `ma_vt` khi tạo vật tư.');
        }

        return $this->persist(AsINInsDMVT::class, $maVt, $data, $maCty, $user, true);
    }

    /**
     * Cập nhật vật tư.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool, ma_vt:string, ret:int}
     */
    public function update(string $maVt, array $data, ?string $maCty = null, string $user = ''): array
    {
        $maVt = trim($maVt);

        if ('' === $maVt) {
            throw new InvalidArgumentException('Thiếu `ma_vt` khi cập nhật vật tư.');
        }

        return $this->persist(AsINUpdDMVT::class, $maVt, $data, $maCty, $user, false);
    }

    /**
     * Xoá vật tư.
     *
     * @throws InvalidArgumentException Khi không tìm thấy
     */
    public function delete(string $maVt, ?string $maCty = null): bool
    {
        if (null === $this->findByCode($maVt, $maCty)) {
            throw new InvalidArgumentException("Không tìm thấy vật tư '{$maVt}'.");
        }

        $companyCode = $this->resolveCompanyCode($maCty);

        AsINDelDMVT::call([
            'pMa_cty' => $companyCode,
            'pMa_vt'  => trim($maVt),
        ]);

        return true;
    }

    /**
     * Gọi SP insert/update.
     *
     * `InDmVt` có rất nhiều cột NOT NULL — gửi đủ để tránh NULL ngoài ý muốn.
     *
     * @param class-string         $class
     * @param array<string, mixed> $data
     * @param bool                 $isInsert INSERT có thêm `pQcdg`/`pGia_ton`
     *
     * @return array{ok:bool, ma_vt:string, ret:int}
     */
    private function persist(
        string $class,
        string $maVt,
        array $data,
        ?string $maCty,
        string $user,
        bool $isInsert,
    ): array {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $payload = [
            'pMa_cty' => $companyCode,
            'pMa_vt'  => $maVt,
            'pLUser'  => $user,
        ];

        // Thông tin cơ bản
        $payload['pLoai']    = trim((string) ($data['loai'] ?? ''));
        $payload['pTen_vt']  = trim((string) ($data['ten_vt'] ?? ''));
        $payload['pPart_no'] = trim((string) ($data['part_no'] ?? ''));
        $payload['pDvt']     = trim((string) ($data['dvt'] ?? ''));

        // Đơn vị quy đổi
        $payload['pDvt_ban']   = trim((string) ($data['dvt_ban'] ?? ''));
        $payload['pHs_dvtban'] = $this->num($data, 'hs_dvtban');
        $payload['pDvt_mua']   = trim((string) ($data['dvt_mua'] ?? ''));
        $payload['pHs_dvtmua'] = $this->num($data, 'hs_dvtmua');
        // pDvdg la DECIMAL(19,4) theo simba-docs -> gui SO, khong phai chuoi.
        $payload['pDvdg']      = $this->num($data, 'dvdg');

        // Tồn kho / giá — cac cot DECIMAL NOT NULL, phai gui so (khong duoc thieu)
        $payload['pTon_kho'] = $this->num($data, 'ton_kho');
        $payload['pGia_ton'] = $this->num($data, 'gia_ton');
        $payload['pQcdg']    = $this->num($data, 'qcdg');
        $payload['pGia_nt0'] = $this->num($data, 'gia_nt0');
        $payload['pGia_nt2'] = $this->num($data, 'gia_nt2');

        // Phan loai vat tu 1/2/3
        $payload['pMa_plvt1'] = trim((string) ($data['ma_plvt1'] ?? ''));
        $payload['pMa_plvt2'] = trim((string) ($data['ma_plvt2'] ?? ''));
        $payload['pMa_plvt3'] = trim((string) ($data['ma_plvt3'] ?? ''));

        // Tài khoản
        $payload['pTk_vt']    = trim((string) ($data['tk_vt'] ?? ''));
        $payload['pTk_dt']    = trim((string) ($data['tk_dt'] ?? ''));
        $payload['pTk_dtnb']  = trim((string) ($data['tk_dtnb'] ?? ''));
        $payload['pTk_gv']    = trim((string) ($data['tk_gv'] ?? ''));
        $payload['pTk_tl']    = trim((string) ($data['tk_tl'] ?? ''));
        $payload['pTk_ck']    = trim((string) ($data['tk_ck'] ?? ''));

        // Thuế
        $payload['pMa_thue']  = trim((string) ($data['ma_thue'] ?? ''));
        $payload['pTinh_gt']  = !empty($data['tinh_gt']) ? 1 : 0;
        $payload['pTs_nk']    = $this->num($data, 'ts_nk');
        $payload['pTs_gtgt']  = $this->num($data, 'ts_gtgt');
        $payload['pTs_xk']    = $this->num($data, 'ts_xk');
        $payload['pTs_ttdb']  = $this->num($data, 'ts_ttdb');

        // Phân nhóm
        $payload['pMa_nhvt']  = trim((string) ($data['ma_nhvt'] ?? ''));
        $payload['pMa_nhvat'] = trim((string) ($data['ma_nhvat'] ?? ''));

        // Định mức tồn
        $payload['pSl_min'] = $this->num($data, 'sl_min');
        $payload['pSl_max'] = $this->num($data, 'sl_max');

        // Kho mặc định
        $payload['pMa_kho']   = trim((string) ($data['ma_kho'] ?? ''));
        $payload['pMa_vitri'] = trim((string) ($data['ma_vitri'] ?? ''));
        $payload['pCo_ct']    = !empty($data['co_ct']) ? 1 : 0;

        // INSERT co `pMa_lo`; UPDATE khong co (wrapper tu xu ly).
        $payload['pMa_lo'] = trim((string) ($data['ma_lo'] ?? ''));

        // Khác
        $payload['pGhi_chu']  = trim((string) ($data['ghi_chu'] ?? ''));
        $payload['pNha_sx']   = trim((string) ($data['nha_sx'] ?? ''));
        $payload['pNha_pp']   = trim((string) ($data['nha_pp'] ?? ''));
        $payload['pNuoc_sx']  = trim((string) ($data['nuoc_sx'] ?? ''));
        $payload['pKsd']      = !empty($data['ksd']) ? 1 : 0;

        /** @var Collection $result */
        $result = $class::call($payload);

        $row = $result->first();
        $ret = is_array($row) ? ($row['pRet'] ?? 0) : ($row->pRet ?? 0);

        return ['ok' => 0 === (int) $ret, 'ma_vt' => $maVt, 'ret' => (int) $ret];
    }

    private function num(array $data, string $key): float
    {
        $value = $data[$key] ?? null;

        if (null === $value || '' === $value) {
            return 0.0;
        }

        return (float) str_replace(',', '.', (string) $value);
    }

    private function value(object $row, string $key): mixed
    {
        return $row->{$key} ?? $row->{strtoupper($key)} ?? null;
    }
}
