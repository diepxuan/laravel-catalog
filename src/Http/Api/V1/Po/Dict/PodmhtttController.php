<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Po\Dict;

use Diepxuan\Catalog\Http\Api\V1\So\Dict\SodmhtttController as BaseController;

/**
 * API danh mục **HÌNH THỨC THANH TOÁN (PO)** — alias `Podmhttt` (menu `10.90.02`).
 *
 * Task 068: dùng chung bảng `SiDmHttt` + SP `asSIGetDMHTTT` với `pModuleid='PO'`
 * → **6 dòng**. Controller kế thừa base (SO), chỉ khác `moduleId()`.
 *
 * Endpoint:
 * - GET /api/v1/po/dict/podmhttt
 * - GET /api/v1/po/dict/podmhttt/{ma_httt}
 */
final class PodmhtttController extends BaseController
{
    protected function moduleId(): string
    {
        return 'PO';
    }
}
