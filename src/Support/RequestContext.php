<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-06
 */

namespace Diepxuan\Catalog\Support;

use Diepxuan\Catalog\Exceptions\CompanyAccessDeniedException;
use Diepxuan\Catalog\Services\CatalogService;
use InvalidArgumentException;

/**
 * Ngữ cảnh làm việc của request hiện tại: **công ty** và **năm làm việc**.
 *
 * Dùng chung cho web và API:
 *
 * | Ngữ cảnh | Nguồn công ty / năm |
 * |---|---|
 * | Web (Livewire) | session `selected_company` / `year` qua `CatalogService` |
 * | API (Expo) | **header** `X-Company-Id` / `X-Year` do client gửi |
 *
 * Vì sao API dùng header thay vì query param: `ma_cty` và `year` là **ngữ cảnh
 * phiên làm việc**, không phải filter nghiệp vụ. Đặt trong header tránh phải
 * lặp `?ma_cty=001` ở mọi URL và tránh lẫn với filter thật.
 *
 * Thiết kế **stateless**: API không ghi session. Client tự lưu company/year
 * (thường sau khi gọi `/api/v1/me`) rồi gửi header ở mỗi request.
 */
final class RequestContext
{
    /** Header chứa mã công ty (`NVARCHAR(3)`, vd `001`). */
    public const HEADER_COMPANY = 'X-Company-Id';

    /** Header chứa năm làm việc (vd `2026`). */
    public const HEADER_YEAR = 'X-Year';

    /** Năm nhỏ nhất hợp lệ — cùng biên với `CatalogService::year()`. */
    public const YEAR_MIN = 2006;

    /** Năm lớn nhất hợp lệ. */
    public const YEAR_MAX = 2100;

    /** Công ty do header quyết định (null = chưa set). */
    private ?string $company = null;

    /** Năm do header quyết định (null = chưa set). */
    private ?int $year = null;

    /**
     * Mã công ty đang dùng.
     *
     * Ưu tiên: header → session (web) → ném lỗi.
     *
     * @throws CompanyAccessDeniedException Khi header chỉ định công ty ngoài quyền user
     * @throws InvalidArgumentException      Khi không xác định được công ty
     */
    public function company(): string
    {
        if (null !== $this->company) {
            return $this->company;
        }

        $fromHeader = $this->companyFromHeader();

        if (null !== $fromHeader) {
            $this->assertCompanyAccess($fromHeader);

            return $this->company = $fromHeader;
        }

        // Doc TRUC TIEP CatalogService (session) — KHONG goi CompanyCode::current()
        // vi ham do lai goi nguoc RequestContext::company() -> de quy vo han.
        $company = app(CatalogService::class)->company();

        if (null === $company) {
            throw new InvalidArgumentException(
                'Không xác định được mã công ty: chưa có header '
                . self::HEADER_COMPANY . ' và user chưa liên kết SimbaERP.'
            );
        }

        return $this->company = CompanyCode::normalize((string) $company->ma_cty);
    }

    /**
     * Năm làm việc đang dùng.
     *
     * Ưu tiên: header → session (web) → năm hiện tại.
     */
    public function year(): int
    {
        if (null !== $this->year) {
            return $this->year;
        }

        $fromHeader = $this->yearFromHeader();

        if (null !== $fromHeader) {
            return $this->year = $fromHeader;
        }

        return $this->year = self::normalizeYear((int) app(CatalogService::class)->year());
    }

    /**
     * Công ty từ header (null nếu không có/không hợp lệ).
     *
     * Giá trị luôn được chuẩn hoá về CHUỖI đúng độ dài `NVARCHAR(3)`:
     * client gửi `1` cũng hiểu là `001`.
     */
    public function companyFromHeader(): ?string
    {
        $raw = $this->header(self::HEADER_COMPANY);

        if (null === $raw) {
            return null;
        }

        $code = CompanyCode::normalize($raw);

        if ('' === $code) {
            return null;
        }

        // NVARCHAR(3) — dài hơn 3 ký tự là client gửi sai.
        if (\strlen($code) > 3) {
            throw new InvalidArgumentException(
                'Header ' . self::HEADER_COMPANY . " không hợp lệ: '{$raw}'. "
                . 'Mã công ty là NVARCHAR(3), vd 001.'
            );
        }

        return $code;
    }

    /**
     * Năm từ header (null nếu không có).
     *
     * @throws InvalidArgumentException Khi giá trị ngoài biên 2006–2100
     */
    public function yearFromHeader(): ?int
    {
        $raw = $this->header(self::HEADER_YEAR);

        if (null === $raw) {
            return null;
        }

        if (!ctype_digit($raw)) {
            throw new InvalidArgumentException(
                'Header ' . self::HEADER_YEAR . " không hợp lệ: '{$raw}'. Phải là số nguyên 4 chữ số."
            );
        }

        return self::normalizeYear((int) $raw);
    }

    /**
     * Ghi đè công ty (dùng khi test hoặc khi cần set trực tiếp).
     */
    public function setCompany(?string $company): void
    {
        $this->company = null === $company ? null : CompanyCode::normalize($company);
    }

    /**
     * Ghi đè năm.
     */
    public function setYear(?int $year): void
    {
        $this->year = null === $year ? null : self::normalizeYear($year);
    }

    /**
     * Đọc header từ request hiện tại — an toàn khi không có HTTP (CLI/queue).
     */
    private function header(string $name): ?string
    {
        if (!app()->bound('request')) {
            return null;
        }

        $request = app('request');

        if (!method_exists($request, 'header')) {
            return null;
        }

        $value = $request->header($name);

        if (null === $value) {
            return null;
        }

        $value = trim((string) $value);

        return '' === $value ? null : $value;
    }

    /**
     * Kiểm tra user có quyền trên công ty chỉ định trong header.
     *
     * Bắt buộc: không cho client đọc dữ liệu công ty khác bằng cách đổi header.
     *
     * @throws CompanyAccessDeniedException
     */
    private function assertCompanyAccess(string $maCty): void
    {
        $allowed = app(CatalogService::class)
            ->companies()
            ->pluck('ma_cty')
            ->map(static fn ($code): string => CompanyCode::normalize((string) $code))
            ->all()
        ;

        // User chưa liên kết Simba -> không có phạm vi, giữ hành vi cũ.
        if ([] === $allowed) {
            return;
        }

        if (!\in_array($maCty, $allowed, true)) {
            throw CompanyAccessDeniedException::forCompany($maCty);
        }
    }

    /**
     * Chuẩn hoá năm về biên hợp lệ.
     *
     * @throws InvalidArgumentException Khi ngoài 2006–2100
     */
    private static function normalizeYear(int $year): int
    {
        if ($year < self::YEAR_MIN || $year > self::YEAR_MAX) {
            throw new InvalidArgumentException(
                "Năm không hợp lệ: {$year}. Phải trong khoảng "
                . self::YEAR_MIN . '–' . self::YEAR_MAX . '.'
            );
        }

        return $year;
    }
}
