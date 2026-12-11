<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-11
 */

namespace Diepxuan\Catalog\Queries\Co\Dict;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsCODelDMCoBomCT;
use Diepxuan\Simba\StoredProcedures\AsCODelDMCoBomPH;
use Diepxuan\Simba\StoredProcedures\AsCOGetDMCoBomCT;
use Diepxuan\Simba\StoredProcedures\AsCOGetDMCoBomPH;
use Diepxuan\Simba\StoredProcedures\AsCOInsDMCoBomCT;
use Diepxuan\Simba\StoredProcedures\AsCOInsDMCoBomPH;
use Diepxuan\Simba\StoredProcedures\AsCOUpdDMCoBomCT;
use Diepxuan\Simba\StoredProcedures\AsCOUpdDMCoBomPH;
use Illuminate\Support\Collection;
use InvalidArgumentException;

/**
 * Đọc/ghi danh mục ĐỊNH MỨC NGUYÊN VẬT LIỆU `CoDmBom` — quan hệ **master-detail**.
 *
 * Cấu trúc:
 * - **Header** (`asCOGetDMCoBomPH` / `Ins` / `Upd` / `Del`): thông tin chung của
 *   sản phẩm công trình — `ma_spct`, `ten_spct`, `ngay1`, `ngay2`, `don_gia_luong`, `ghi_chu`.
 * - **Detail** (`asCOGetDMCoBomCT` / `Ins` / `Upd` / `Del`): danh sách vật tư —
 *   `ma_vt`, `vt_chinh`, `so_luong`.
 *
 * Một sản phẩm (`ma_spct`) có 1 header và N dòng detail. Khoá chính:
 * - Header: `ma_cty` + `ma_spct`
 * - Detail: `ma_cty` + `ma_spct` + `ma_vt`
 *
 * Nguồn dữ liệu: SP gốc SimbaERP (simba-docs/procedures/CO/procedures.md).
 *
 * LƯU Ý LỊCH SỬ: 4 wrapper `AsCO{Ins,Upd}DMCoBom{PH,CT}` trước đây là
 * **rỗng hoàn toàn** (không truyền param nào) nên gọi luôn lỗi. Đã bổ sung
 * đầy đủ tham số theo simba-docs.
 */
final class CodmbomQuery
{
    use ResolvesCompany;

    /**
     * Danh sách header định mức.
     *
     * @param null|string $search Lọc phía PHP theo `ma_spct` / `ten_spct` (SP không nhận search)
     *
     * @return Collection<int, object>
     */
    public function listHeaders(?string $search = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $rows = AsCOGetDMCoBomPH::call([
            'pMa_cty'  => $companyCode,
            'pma_spct' => '',
        ]);

        $keyword = trim((string) $search);

        if ('' === $keyword) {
            return $rows;
        }

        $needle = $this->lower($keyword);

        return $rows->filter(
            fn ($row): bool => str_contains($this->lower((string) $this->value($row, 'ma_spct')), $needle)
                || str_contains($this->lower((string) $this->value($row, 'ten_spct')), $needle)
        )->values();
    }

    /**
     * Một header theo `ma_spct` — khớp **CHÍNH XÁC**.
     *
     * @return null|object
     */
    public function findHeader(string $maSpct, ?string $maCty = null): ?object
    {
        $target = $this->lower(trim($maSpct));

        if ('' === $target) {
            return null;
        }

        foreach ($this->listHeaders(null, $maCty) as $row) {
            if ($this->lower((string) $this->value($row, 'ma_spct')) === $target) {
                return $row;
            }
        }

        return null;
    }

    /**
     * Danh sách detail (vật tư) của một sản phẩm.
     *
     * @param null|string $maVt Lọc theo mã vật tư (null = tất cả)
     *
     * @return Collection<int, object>
     */
    public function listDetails(string $maSpct, ?string $maVt = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        // `pMa_vt` phai la CHUOI RONG (khong phai null) — giong web
        // `Co\Dict\Codmbom::getDetails()`. Truyen null lam SP loc khac -> 0 dong.
        return AsCOGetDMCoBomCT::call([
            'pMa_cty'  => $companyCode,
            'pma_spct' => trim($maSpct),
            'pMa_vt'   => null === $maVt ? '' : trim($maVt),
        ]);
    }

    /**
     * Tạo header + danh sách detail trong một lần gọi.
     *
     * `details` là mảng các phần tử `{ma_vt, vt_chinh, so_luong}`.
     *
     * @param array<string, mixed> $data
     *
     * @throws InvalidArgumentException
     */
    public function create(array $data, ?string $maCty = null, string $user = ''): bool
    {
        $maSpct = trim((string) ($data['ma_spct'] ?? ''));

        if ('' === $maSpct) {
            throw new InvalidArgumentException('Thiếu `ma_spct` khi tạo định mức.');
        }

        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $this->writeHeader(AsCOInsDMCoBomPH::class, $companyCode, $maSpct, $data, $user);

        foreach ($this->normalizeDetails($data) as $line) {
            $this->writeDetail(AsCOInsDMCoBomCT::class, $companyCode, $maSpct, $line, $user);
        }

        return true;
    }

    /**
     * Cập nhật header + đồng bộ detail.
     *
     * Chiến lược đồng bộ: xoá những `ma_vt` không còn trong payload, thêm mới
     * những `ma_vt` chưa có, cập nhật những `ma_vt` đã có. Nhờ vậy client chỉ
     * cần gửi **toàn bộ** danh sách detail mong muốn.
     *
     * @param array<string, mixed> $data
     */
    public function update(string $maSpct, array $data, ?string $maCty = null, string $user = ''): bool
    {
        $maSpct = trim($maSpct);

        if ('' === $maSpct) {
            throw new InvalidArgumentException('Thiếu `ma_spct` khi cập nhật định mức.');
        }

        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        $this->writeHeader(AsCOUpdDMCoBomPH::class, $companyCode, $maSpct, $data, $user);

        // Chi dong bo detail khi client CO gui `details` — tranh xoa nham
        // toan bo dinh muc khi chi muon sua thong tin chung.
        if (\array_key_exists('details', $data)) {
            $wanted = collect($this->normalizeDetails($data))->keyBy('ma_vt');
            $current = collect($this->listDetails($maSpct, null, $maCty))
                ->keyBy(fn ($row): string => (string) $this->value($row, 'ma_vt'))
            ;

            // Xoá dòng không còn trong payload.
            foreach ($current->keys() as $maVt) {
                if (!$wanted->has($maVt)) {
                    AsCODelDMCoBomCT::call([
                        'pMa_cty'  => $companyCode,
                        'pMa_spct' => $maSpct,
                        'pMa_vt'   => $maVt,
                    ]);
                }
            }

            // Thêm mới / cập nhật.
            foreach ($wanted as $maVt => $line) {
                $class = $current->has($maVt) ? AsCOUpdDMCoBomCT::class : AsCOInsDMCoBomCT::class;
                $this->writeDetail($class, $companyCode, $maSpct, $line, $user);
            }
        }

        return true;
    }

    /**
     * Xoá header. SP xoá luôn detail (kiểm chứng qua hành vi SP).
     *
     * @throws InvalidArgumentException Khi không tìm thấy
     */
    public function delete(string $maSpct, ?string $maCty = null): bool
    {
        if (null === $this->findHeader($maSpct, $maCty)) {
            throw new InvalidArgumentException("Không tìm thấy định mức '{$maSpct}'.");
        }

        $companyCode = $this->resolveCompanyCode($maCty);

        // Xoá detail trước để không phụ thuộc hành vi cascade của SP.
        foreach ($this->listDetails($maSpct, null, $maCty) as $row) {
            AsCODelDMCoBomCT::call([
                'pMa_cty'  => $companyCode,
                'pMa_spct' => trim($maSpct),
                'pMa_vt'   => (string) $this->value($row, 'ma_vt'),
            ]);
        }

        AsCODelDMCoBomPH::call([
            'pMa_cty'  => $companyCode,
            'pMa_spct' => trim($maSpct),
        ]);

        return true;
    }

    /**
     * Gọi SP insert/update header.
     *
     * @param class-string         $class
     * @param array<string, mixed> $data
     */
    private function writeHeader(string $class, string $companyCode, string $maSpct, array $data, string $user): void
    {
        // `ngay1`/`ngay2` la NOT NULL (CoDmBomPh). Khi cap nhat ma client khong
        // gui ngay, phai GIU gia tri cu — neu khong SP bao
        // 'Cannot insert the value NULL into column ngay1'.
        $existing = null;
        $current  = $this->findHeader($maSpct, $companyCode);

        if (null !== $current) {
            $existing = [
                'ngay1' => $this->value($current, 'ngay1'),
                'ngay2' => $this->value($current, 'ngay2'),
            ];
        }

        $ngay1 = $this->date($data, 'ngay1') ?? $this->asDate($existing['ngay1'] ?? null);
        $ngay2 = $this->date($data, 'ngay2') ?? $this->asDate($existing['ngay2'] ?? null);

        // Tao moi ma thieu ngay -> dung hom nay (cot NOT NULL, khong the null).
        $ngay1 ??= now()->toDateString();
        $ngay2 ??= now()->toDateString();

        $class::call([
            'pMa_cty'        => $companyCode,
            'pMa_spct'       => $maSpct,
            'pNgay1'         => $ngay1,
            'pNgay2'         => $ngay2,
            'pDon_gia_luong' => $this->num($data, 'don_gia_luong'),
            'pGhi_chu'       => trim((string) ($data['ghi_chu'] ?? '')),
            'pUser'          => $user,
        ]);
    }

    /**
     * Chuyen gia tri date tu SP (co the la DateTime hoac string) ve Y-m-d.
     */
    private function asDate(mixed $value): ?string
    {
        if (null === $value || '' === $value) {
            return null;
        }

        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d');
        }

        $ts = strtotime((string) $value);

        return false === $ts ? null : date('Y-m-d', $ts);
    }

    /**
     * Gọi SP insert/update detail.
     *
     * @param class-string      $class
     * @param array<string, mixed> $line
     */
    private function writeDetail(string $class, string $companyCode, string $maSpct, array $line, string $user): void
    {
        $class::call([
            'pMa_cty'   => $companyCode,
            'pMa_spct'  => $maSpct,
            'pMa_vt'    => trim((string) ($line['ma_vt'] ?? '')),
            'pvt_chinh' => !empty($line['vt_chinh']) ? 1 : 0,
            // Detail update dung `pso_luong` (chu thuong), insert dung `pSo_luong`.
            'pSo_luong' => $this->num($line, 'so_luong'),
            'pso_luong' => $this->num($line, 'so_luong'),
            'pUser'     => $user,
        ]);
    }

    /**
     * Chuẩn hoá mảng detail, bỏ dòng thiếu `ma_vt`.
     *
     * @param array<string, mixed> $data
     *
     * @return array<int, array<string, mixed>>
     */
    private function normalizeDetails(array $data): array
    {
        $details = $data['details'] ?? [];

        if (!\is_array($details)) {
            return [];
        }

        $out = [];

        foreach ($details as $line) {
            if (!\is_array($line)) {
                continue;
            }

            if ('' === trim((string) ($line['ma_vt'] ?? ''))) {
                continue;
            }

            $out[] = $line;
        }

        return $out;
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
