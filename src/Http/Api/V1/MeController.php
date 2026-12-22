<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 * @author     Tran Ngoc Duc <caothu91@gmail.com>
 *
 * @lastupdate 2026-11-29
 */

namespace Diepxuan\Catalog\Http\Api\V1;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Throwable;

/**
 * Thông tin ngữ cảnh của user đang đăng nhập — endpoint đầu tiên app gọi
 * sau khi có token.
 *
 * Trả về: user, công ty hiện tại + danh sách công ty được phép, năm làm việc.
 * Ba thông tin này app cần trước mọi call khác (vì mọi SP đều nhận `pMa_cty`,
 * nhiều báo cáo nhận năm).
 *
 * GET /api/v1/me
 */
final class MeController
{
    public function __invoke(Request $request): JsonResponse
    {
        $user = $request->user();

        return response()->json([
            'data' => [
                'user' => [
                    'id'    => $user?->id,
                    'name'  => $user?->name,
                    'email' => $user?->email,
                ],
                'company'    => $this->currentCompany($request),
                'companies'  => $this->companies(),
                'year'       => $this->currentYear(),
                'context'    => [
                    // Nguồn: header (API) hoặc session (web) — xem RequestContext.
                    // Client nên gửi lại 2 header này ở mỗi request.
                    'headers' => [
                        \Diepxuan\Catalog\Support\RequestContext::HEADER_COMPANY,
                        \Diepxuan\Catalog\Support\RequestContext::HEADER_YEAR,
                    ],
                ],
            ],
        ]);
    }

    /**
     * Công ty hiện tại — **ưu tiên header `X-Company-Id`** rồi mới tới session.
     *
     * Trước đây hàm này gọi thẳng CatalogService (chỉ đọc session) nên
     * client gửi `X-Company-Id: 002` vẫn nhận company `001` — sai với mọi
     * endpoint khác (đều đi qua `RequestContext`). Sửa: dùng `RequestContext`
     * để thống nhất một nguồn xác định công ty.
     *
     * @return null|array{ma_cty: string, ten_cty: string}
     */
    private function currentCompany(Request $request): ?array
    {
        $context = app(\Diepxuan\Catalog\Support\RequestContext::class);

        $maCty = $this->safe(fn (): string => $context->company());

        if (null === $maCty) {
            return null;
        }

        // Tra ten_cty trong danh sach cong ty duoc phep.
        foreach ($this->companies() as $company) {
            if ($company['ma_cty'] === $maCty) {
                return $company;
            }
        }

        return ['ma_cty' => $maCty, 'ten_cty' => ''];
    }

    /**
     * Danh sách công ty user được phép truy cập.
     *
     * @return list<array{ma_cty: string, ten_cty: string}>
     */
    private function companies(): array
    {
        $companies = $this->safe(fn () => catalog()->companies());

        if (null === $companies) {
            return [];
        }

        $result = [];

        foreach ($companies as $company) {
            $result[] = [
                'ma_cty'  => (string) ($company->ma_cty ?? ''),
                'ten_cty' => (string) ($company->ten_cty ?? ''),
            ];
        }

        return $result;
    }

    /**
     * Năm làm việc hiện tại (session `year`).
     */
    private function currentYear(): int
    {
        $year = $this->safe(fn () => (int) catalog()->year());

        return null !== $year && $year > 1900 ? $year : (int) now()->year;
    }

    /**
     * Gọi an toàn: lỗi DB/session không làm sập endpoint /me.
     *
     * @template T
     *
     * @param callable(): T $callback
     *
     * @return null|T
     */
    private function safe(callable $callback): mixed
    {
        try {
            return $callback();
        } catch (Throwable $exception) {
            report($exception);

            return null;
        }
    }
}
