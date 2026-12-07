<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-06
 */

namespace Diepxuan\Catalog\Http\Middleware;

use Diepxuan\Catalog\Exceptions\CompanyAccessDeniedException;
use Diepxuan\Catalog\Support\RequestContext;
use Closure;
use Illuminate\Http\Request;
use InvalidArgumentException;
use Symfony\Component\HttpFoundation\Response;
use Throwable;

/**
 * Áp ngữ cảnh công ty/năm từ header cho request API.
 *
 * Header:
 * - `X-Company-Id` : mã công ty (NVARCHAR(3), vd `001`)
 * - `X-Year`       : năm làm việc (2006–2100, vd `2026`)
 *
 * Cả hai đều **không bắt buộc** — thiếu thì rơi về session/năm hiện tại.
 * Có thì phải hợp lệ; sai → trả JSON lỗi ngay, không chạy tiếp.
 *
 * Response luôn trả lại 2 header này để client xác nhận ngữ cảnh đang dùng
 * (hữu ích khi client không gửi header mà server tự suy ra).
 */
final class ResolveApiContext
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var RequestContext $context */
        $context = app(RequestContext::class);

        try {
            // Đọc sớm để validate + áp quyền trước khi controller chạy.
            $company = $context->company();
            $year    = $context->year();
        } catch (CompanyAccessDeniedException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
                'error'   => 'company_forbidden',
            ], 403);
        } catch (InvalidArgumentException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
                'error'   => 'invalid_context_header',
            ], 422);
        } catch (Throwable $exception) {
            report($exception);

            return response()->json([
                'message' => 'Không xác định được ngữ cảnh công ty/năm.',
                'error'   => 'context_unresolved',
            ], 422);
        }

        /** @var Response $response */
        $response = $next($request);

        // Trả lại ngữ cảnh đang dùng để client đối chiếu.
        $response->headers->set(RequestContext::HEADER_COMPANY, $company);
        $response->headers->set(RequestContext::HEADER_YEAR, (string) $year);

        return $response;
    }
}
