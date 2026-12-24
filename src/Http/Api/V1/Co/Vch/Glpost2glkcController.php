<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Co\Vch;

use Diepxuan\Catalog\Http\Api\V1\Gl\Vch\Glpost2glkcController as BaseController;

/**
 * API **KẾT CHUYỂN CHI PHÍ TỰ ĐỘNG** `GLPost2GLKC` — menu `18.10.02`, moduleid `CO`.
 *
 * Alias của `Gl\Vch\Glpost2glkc` — task 483. `sysMenu.par1='CO'` →
 * `pModuleid='CO'`. 1 bảng, dùng chung SP `asGLGetDMKC4KC`.
 *
 * **READ-ONLY** — SP GHI (`asGLCrtKC` / `asGLDelKC`) chưa gắn nút trên web.
 */
final class Glpost2glkcController extends BaseController
{
    /**
     * Moduleid `CO` — menu 18.10.02.
     */
    protected function moduleId(): string
    {
        return 'CO';
    }
}
