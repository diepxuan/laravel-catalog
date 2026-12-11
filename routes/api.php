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
use Diepxuan\Catalog\Http\Middleware\ResolveApiContext;
use Diepxuan\Catalog\Http\Api\V1\MeController;
use Diepxuan\Catalog\Http\Api\V1\TwoFactorController;
use Diepxuan\Catalog\Http\Api\V1\System\MenuController;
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
 * Ngữ cảnh công ty/năm: client gửi header `X-Company-Id` và `X-Year`
 * (middleware `ResolveApiContext`). Thiếu thì rơi về session/năm hiện tại.
 * Response luôn trả lại 2 header đó.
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

    // Bước 2 khi user đã bật 2FA: đổi challenge_token + mã 6 số (hoặc recovery
    // code) lấy access token. Cùng rate limit với login để chống brute force.
    Route::post('auth/two-factor', [TwoFactorController::class, 'verify'])
        ->middleware('throttle:5,1')
        ->name('api.auth.two-factor');

    /*
    |----------------------------------------------------------------------
    | Protected — yêu cầu Bearer token hợp lệ
    |----------------------------------------------------------------------
    | throttle:60,1 = 60 request/phút cho toàn bộ API đã xác thực.
    */
    Route::middleware(['auth:sanctum', 'throttle:60,1', ResolveApiContext::class])->group(static function (): void {
        Route::post('auth/revoke', [AuthController::class, 'revoke'])->name('api.auth.revoke');

        // Ngữ cảnh user: công ty, danh sách công ty, năm làm việc.
        Route::get('me', MeController::class)->name('api.me');

        /*
        |------------------------------------------------------------------
        | Menu SimbaERP — app dựng sidebar
        |------------------------------------------------------------------
        | Khai báo tay vì `System` không thuộc các kind tự động
        | (Dict/Vch/Rpt/Proc). Đối xứng với web `System\SimbaErpMenus`.
        */
        Route::get('system/menu', [MenuController::class, 'index'])->name('api.system.menu');
        Route::get('system/menu-stats', [MenuController::class, 'stats'])->name('api.system.menu.stats');
        Route::get('system/menu/{menuid}', [MenuController::class, 'show'])
            ->where('menuid', '[0-9.]+')
            ->name('api.system.menu.show');

        /*
        |------------------------------------------------------------------
        | Tự động đăng ký route cho controller đặt ĐÚNG convention
        |------------------------------------------------------------------
        | ĐỐI XỨNG 1-1 với web (xem routes/web.php — cùng cơ chế):
        |
        |   Web: src/Http/Livewire/{Module}/{Kind}/{PascalSlug}.php
        |        -> route {module}.{kind}.{slug}
        |        -> uri   /simba/{module}/{kind}/{slug}
        |
        |   API: src/Http/Api/V1/{Module}/{Kind}/{PascalSlug}Controller.php
        |        -> route api.v1.{module}.{kind}.{slug}
        |        -> uri   /api/v1/{module}/{kind}/{slug}
        |
        | Nhờ vậy: mỗi danh mục/chứng từ chỉ cần THÊM FILE controller, không
        | phải sửa routes/api.php -> nhiều PR song song không conflict.
        |
        | Controller có method tương ứng sẽ tự sinh route:
        |   index()   -> GET    {slug}
        |   store()   -> POST   {slug}
        |   show()    -> GET    {slug}/{id}
        |   update()  -> PUT    {slug}/{id}
        |   destroy() -> DELETE {slug}/{id}
        */
        $apiRoot = __DIR__ . '/../src/Http/Api/V1';
        $kindSegments = ['Dict' => 'dict', 'Vch' => 'vch', 'Rpt' => 'rpt', 'Proc' => 'proc'];

        foreach ($kindSegments as $kindDir => $kind) {
            foreach (glob($apiRoot . '/*/' . $kindDir, GLOB_ONLYDIR) ?: [] as $moduleDir) {
                $module = strtolower(basename(\dirname($moduleDir)));

                foreach (glob($moduleDir . '/*Controller.php') ?: [] as $file) {
                    $class = basename($file, '.php');
                    $slug = strtolower(preg_replace('/Controller$/', '', $class));

                    $fqcn = 'Diepxuan\\Catalog\\Http\\Api\\V1\\'
                        . ucfirst($module) . '\\' . $kindDir . '\\' . $class;

                    if (!class_exists($fqcn)) {
                        continue;
                    }

                    $base = "api.v1.{$module}.{$kind}.{$slug}";

                    // index: GET /api/v1/{module}/{kind}/{slug}
                    Route::get("{$module}/{$kind}/{$slug}", [$fqcn, 'index'])->name($base);

                    // store: POST /api/v1/{module}/{kind}/{slug}
                    if (method_exists($fqcn, 'store')) {
                        Route::post("{$module}/{$kind}/{$slug}", [$fqcn, 'store'])->name($base . '.store');
                    }

                    // Tham số {id} không chứa '/' — mã kho/hàng/đối tượng.
                    if (method_exists($fqcn, 'show')) {
                        Route::get("{$module}/{$kind}/{$slug}/{id}", [$fqcn, 'show'])
                            ->where('id', '[^/]+')
                            ->name($base . '.show')
                        ;
                    }

                    // update: PUT/PATCH /api/v1/{module}/{kind}/{slug}/{id}
                    if (method_exists($fqcn, 'update')) {
                        Route::match(['put', 'patch'], "{$module}/{$kind}/{$slug}/{id}", [$fqcn, 'update'])
                            ->where('id', '[^/]+')
                            ->name($base . '.update')
                        ;
                    }

                    // destroy: DELETE /api/v1/{module}/{kind}/{slug}/{id}
                    if (method_exists($fqcn, 'destroy')) {
                        Route::delete("{$module}/{$kind}/{$slug}/{id}", [$fqcn, 'destroy'])
                            ->where('id', '[^/]+')
                            ->name($base . '.destroy')
                        ;
                    }

                    // sub-resource: GET /api/v1/{module}/{kind}/{slug}/{id}/{sub}
                    // Dùng cho danh mục master-detail (vd codmbom/{ma_spct}/details).
                    // Mỗi controller khai báo `SUB_RESOURCES` = ['details' => 'method'].
                    if (\defined("{$fqcn}::SUB_RESOURCES")) {
                        foreach ($fqcn::SUB_RESOURCES as $sub => $method) {
                            Route::get("{$module}/{$kind}/{$slug}/{id}/{$sub}", [$fqcn, $method])
                                ->where('id', '[^/]+')
                                ->name("{$base}.{$sub}")
                            ;
                        }
                    }
                }
            }
        }
    });
});
