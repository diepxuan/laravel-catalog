<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Queries\Po\Dict;

use Diepxuan\Catalog\Queries\Concerns\ResolvesCompany;
use Diepxuan\Simba\StoredProcedures\AsPODelDmGiaMua;
use Diepxuan\Simba\StoredProcedures\AsPOGetDmGiaMua;
use Diepxuan\Simba\StoredProcedures\AsPOInsDmGiaMua;
use Diepxuan\Simba\StoredProcedures\AsPOUpdDmGiaMua;
use Illuminate\Support\Collection;
use InvalidArgumentException;

/**
 * Đọc/ghi danh mục GIÁ MUA `PoDmGiaMua`.
 *
 * TẦNG DÙNG CHUNG — web `Po\Dict\Podmgiamua` và API
 * `Api\V1\Po\Dict\PodmgiamuaController` đều gọi class này.
 *
 * ## KHOÁ CHÍNH ĐẶC BIỆT — 4 CỘT
 *
 * `PoDmGiaMua` có PK = `ma_cty` + `ma_vt` + `ngay_ad` + `ma_nt`
 * (simba-docs/tables/PODmGiaMua.md). Nghĩa là **cùng một vật tư** có thể có
 * nhiều giá theo **ngày áp dụng** và **loại ngoại tệ**.
 *
 * Thiết kế URL: `{ma_vt}-{ngay_ad}-{ma_nt}` — vd `EBGP1620-2026-01-01-VND`.
 *
 * ## HIỆU NĂNG — bảng 13.849 dòng
 *
 * `asPOGetDmGiaMua` nhận **duy nhất** `pMa_cty` (không có tham số search) →
 * tải hết toàn bộ rồi lọc phía PHP. BẮT BUỘC filter `ma_vt`/`ma_nt` ở API để
 * app không phải nhận 13.849 dòng.
 *
 * Nguồn dữ liệu: `asPOGetDmGiaMua`, `asPOInsDmGiaMua`, `asPOUpdDmGiaMua`,
 * `asPODelDmGiaMua`.
 */
final class PodmgiamuaQuery
{
    use ResolvesCompany;

    /** Dấu phân cách các thành phần khoá trên URL. */
    public const KEY_SEPARATOR = '::';

    /**
     * Danh sách giá mua.
     *
     * @param null|string $search  Lọc theo `ma_vt` hoặc `ten_vt` (substring, không phân biệt hoa/thường)
     * @param null|string $maNt    Lọc theo mã ngoại tệ (exact)
     * @param null|string $maCty
     *
     * @return Collection<int, object>
     */
    public function list(?string $search = null, ?string $maNt = null, ?string $maCty = null): Collection
    {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        // SP KHONG nhan tham so search -> lay het roi loc phia PHP (giong web).
        $rows = AsPOGetDmGiaMua::call([
            'pMa_cty' => $companyCode,
        ]);

        $keyword = trim((string) $search);
        $nt      = trim((string) $maNt);

        if ('' === $keyword && '' === $nt) {
            return $rows;
        }

        $needle = $this->lower($keyword);
        $ntLower = $this->lower($nt);

        return $rows->filter(function ($row) use ($needle, $ntLower): bool {
            if ('' !== $ntLower
                && $this->lower((string) $this->value($row, 'ma_nt')) !== $ntLower) {
                return false;
            }

            if ('' === $needle) {
                return true;
            }

            return str_contains($this->lower((string) $this->value($row, 'ma_vt')), $needle)
                || str_contains($this->lower((string) $this->value($row, 'ten_vt')), $needle);
        })->values();
    }

    /**
     * Một dòng giá theo **đủ 3 thành phần khoá** — khớp CHÍNH XÁC.
     *
     * @return null|object
     */
    public function findByKey(string $maVt, string $ngayAd, string $maNt, ?string $maCty = null): ?object
    {
        // KHONG trim `ma_vt`: dữ liệu thật có mã kèm space đầu (vd
        // ' BO CNHEEVERON') — trim sẽ không khớp được.
        $targetVt = $this->lower($maVt);
        $targetDate = $this->dateKey($ngayAd);
        $targetNt = $this->lower(trim($maNt));

        if ('' === $targetVt || '' === $targetDate || '' === $targetNt) {
            return null;
        }

        foreach ($this->list($maVt, null, $maCty) as $row) {
            if ($this->lower((string) $this->value($row, 'ma_vt')) !== $targetVt) {
                continue;
            }

            if ($this->dateKey((string) $this->value($row, 'ngay_ad')) !== $targetDate) {
                continue;
            }

            if ($this->lower((string) $this->value($row, 'ma_nt')) !== $targetNt) {
                continue;
            }

            return $row;
        }

        return null;
    }

    /**
     * Tạo dòng giá mua.
     *
     * @param array<string, mixed> $data Phải có `ma_vt`, `ngay_ad`, `ma_nt`
     *
     * @return array{ok:bool, ma_vt:string, ret:int}
     */
    public function create(array $data, ?string $maCty = null, string $user = ''): array
    {
        // KHONG trim `ma_vt` — dữ liệu thật có space đầu.
        $maVt = (string) ($data['ma_vt'] ?? '');
        $ngayAd = $this->dateKey((string) ($data['ngay_ad'] ?? ''));
        $maNt = trim((string) ($data['ma_nt'] ?? ''));

        if ('' === $maVt) {
            throw new InvalidArgumentException('Thiếu `ma_vt` khi tạo giá mua.');
        }

        if ('' === $ngayAd) {
            throw new InvalidArgumentException(
                'Thiếu `ngay_ad` khi tạo giá mua — đây là thành phần khoá chính.'
            );
        }

        if ('' === $maNt) {
            throw new InvalidArgumentException(
                'Thiếu `ma_nt` khi tạo giá mua — đây là thành phần khoá chính.'
            );
        }

        return $this->persist(AsPOInsDmGiaMua::class, $maVt, $ngayAd, $maNt, $data, $maCty, $user);
    }

    /**
     * Cập nhật dòng giá mua.
     *
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool, ma_vt:string, ret:int}
     */
    public function update(string $maVt, string $ngayAd, string $maNt, array $data, ?string $maCty = null, string $user = ''): array
    {
        return $this->persist(
            AsPOUpdDmGiaMua::class,
            $maVt,
            $this->dateKey($ngayAd),
            trim($maNt),
            $data,
            $maCty,
            $user
        );
    }

    /**
     * Xoá dòng giá mua.
     *
     * @throws InvalidArgumentException Khi không tìm thấy
     */
    public function delete(string $maVt, string $ngayAd, string $maNt, ?string $maCty = null): bool
    {
        if (null === $this->findByKey($maVt, $ngayAd, $maNt, $maCty)) {
            throw new InvalidArgumentException(
                "Không tìm thấy giá mua của vật tư '{$maVt}' ngày '{$ngayAd}' ngoại tệ '{$maNt}'."
            );
        }

        $companyCode = $this->resolveCompanyCode($maCty);

        AsPODelDmGiaMua::call([
            'pMa_cty'  => $companyCode,
            'pMa_vt'   => $maVt,
            'pNgay_ad' => $this->dateKey($ngayAd),
            'pMa_nt'   => trim($maNt),
        ]);

        return true;
    }

    /**
     * Gọi SP insert/update.
     *
     * @param class-string         $class
     * @param array<string, mixed> $data
     *
     * @return array{ok:bool, ma_vt:string, ret:int}
     */
    private function persist(
        string $class,
        string $maVt,
        string $ngayAd,
        string $maNt,
        array $data,
        ?string $maCty,
        string $user,
    ): array {
        $companyCode = $this->resolveCompanyCode($maCty);
        $this->assertCompanyAccess($companyCode);

        /** @var Collection $result */
        $result = $class::call([
            'pMa_cty'  => $companyCode,
            'pMa_vt'   => $maVt,
            'pNgay_ad' => $ngayAd,
            'pMa_nt'   => $maNt,
            // gia_nt0 DECIMAL NOT NULL -> gui so, khong phai chuoi.
            'pGia_nt0' => $this->num($data, 'gia_nt0'),
            'pLUser'   => $user,
        ]);

        $row = $result->first();
        $ret = is_array($row) ? ($row['pRet'] ?? 0) : ($row->pRet ?? 0);

        return ['ok' => 0 === (int) $ret, 'ma_vt' => $maVt, 'ret' => (int) $ret];
    }

    /**
     * Chuẩn hoá ngày thành `Y-m-d` — để so khớp khoá ổn định.
     */
    private function dateKey(string $value): string
    {
        $value = trim($value);

        if ('' === $value) {
            return '';
        }

        $ts = strtotime($value);

        return false === $ts ? $value : date('Y-m-d', $ts);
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

    private function lower(string $value): string
    {
        return mb_strtolower($value, 'UTF-8');
    }
}
