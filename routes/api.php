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

use Diepxuan\Catalog\Http\Api\V1\AuthController;
use Diepxuan\Catalog\Http\Api\V1\MeController;
use Illuminate\Support\Facades\Route;

/*
 *--------------------------------------------------------------------------
 * API Routes — v1
 *--------------------------------------------------------------------------
 *
 * Dùng cho app mobile (Expo / React Native) — xem `docs/api/`.
 *
 * Nguyên tắc:
 * - Auth: Sanctum Bearer token, KHÔNG dùng session cookie.
 * - Đặt tên resource: tiếng Việt không dấu kebab-case theo nghiệp vụ
 *   SimbaERP (`doi-tuong`, `vat-tu`, `hoa-don-ban`) — KHÔNG dùng
 *   `products`/`categories`/`invoices`.
 * - Nghiệp vụ đặt trong `Actions/` (write) và `Queries/` (read), không
 *   viết trong controller.
 * - Dữ liệu qua SP wrapper (`StoredProcedures/`), không query Eloquent
 *   trực tiếp, trừ khi `simba-docs` không có SP phù hợp.
 * - Guard nghiệp vụ (KhoaSo, ksd, 35 cột NOT NULL ArDmKh) không được
 *   bỏ qua trên API.
 *
 * Breaking change -> tạo `/api/v2`, KHÔNG sửa `/v1`.
 *
 */

Route::prefix('v1')->group(static function (): void {
    /*
    |----------------------------------------------------------------------
    | Public — đăng nhập
    |----------------------------------------------------------------------
    | throttle:5,1 = tối đa 5 lần/phút mỗi IP, chống brute force mật khẩu.
    */
    Route::post('auth/token', [AuthController::class, 'token'])
        ->middleware('throttle:5,1')
        ->name('api.auth.token');

    /*
    |----------------------------------------------------------------------
    | Protected — yêu cầu Bearer token hợp lệ
    |----------------------------------------------------------------------
    | throttle:60,1 = 60 request/phút cho toàn bộ API đã xác thực.
    */
    Route::middleware(['auth:sanctum', 'throttle:60,1'])->group(static function (): void {
        Route::post('auth/revoke', [AuthController::class, 'revoke'])->name('api.auth.revoke');

        // Ngữ cảnh user: công ty, danh sách công ty, năm làm việc.
        Route::get('me', MeController::class)->name('api.me');
    });
});
