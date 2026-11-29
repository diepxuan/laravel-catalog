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

namespace Diepxuan\Catalog\Models;

use App\Models\User as Model;
use Diepxuan\Catalog\Models\Concerns\HasSimbaLink;

/**
 * Model User tầng Catalog.
 *
 * Logic liên kết Simba (`simbaLink`, `getSimbaUser`) đã tách sang trait
 * `Concerns\HasSimbaLink` để `App\Models\User` cũng dùng được — xem
 * docblock của trait. Giữ trait ở đây để mọi code cũ đang type-hint
 * `Diepxuan\Catalog\Models\User` không đổi hành vi.
 */
class User extends Model
{
    use HasSimbaLink;
}
