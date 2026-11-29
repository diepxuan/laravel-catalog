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

namespace Diepxuan\Catalog\Models\Concerns;

use Diepxuan\Catalog\Models\Simba\SysUserInfo;
use Diepxuan\Catalog\Models\UserLink;

/**
 * Liên kết Laravel user ↔ SimbaERP user (`SysUserInfo`).
 *
 * Vì sao cần trait này:
 * - `config/auth.php` dùng `App\Models\User`, nên `Auth::user()` trả về model
 *   đó — KHÔNG phải `Diepxuan\Catalog\Models\User`.
 * - `CatalogService::resolveSimbaUser()` gọi `$laravelUser->simbaLink` và
 *   `$laravelUser->getSimbaUser()`; nếu model thiếu 2 method này thì mọi
 *   luồng cần công ty/năm (web + API `/me`) đều nhận `null`.
 * - Đặt trait trong package để cả `App\Models\User` và
 *   `Diepxuan\Catalog\Models\User` dùng chung một nguồn logic.
 */
trait HasSimbaLink
{
    /**
     * Bản ghi liên kết tới user SimbaERP (có thể null nếu chưa bind).
     *
     * Dev / SSO-only flow hợp lệ khi không có UserLink — caller phải tự
     * xử lý null, không được giả định luôn có.
     */
    public function simbaLink()
    {
        return $this->hasOne(UserLink::class, 'laravel_user_id');
    }

    /**
     * Hồ sơ user bên SimbaERP (`SysUserInfo`), null nếu chưa bind.
     *
     * Đây là nguồn của `->companies` (danh sách công ty được phép) mà
     * `CatalogService` dùng để resolve công ty hiện tại.
     */
    public function getSimbaUser(): ?SysUserInfo
    {
        $link = $this->simbaLink;

        if (null === $link) {
            return null;
        }

        $simbaUserId = $link->simba_user_id;

        if (null === $simbaUserId || '' === trim((string) $simbaUserId)) {
            return null;
        }

        return SysUserInfo::find($simbaUserId);
    }
}
