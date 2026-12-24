<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Po\Dict;

use Diepxuan\Catalog\Http\Api\V1\So\Dict\ArdmplkhController as BaseController;

/**
 * API danh mục PHÂN LOẠI NHÀ CUNG CẤP — alias module PO (menu `10.90.25`).
 *
 * Task 445: `Po\Dict\Ardmplkh` là alias của `So\Dict\Ardmplkh` (cùng bảng
 * `DMPlKH`, SP `asARGetDMPLKH`). Controller kế thừa toàn bộ logic base, chỉ
 * khác route module PO.
 *
 * Endpoint (giống base):
 * - GET    /api/v1/po/dict/ardmplkh
 * - POST   /api/v1/po/dict/ardmplkh
 * - GET    /api/v1/po/dict/ardmplkh/{key}
 * - PUT    /api/v1/po/dict/ardmplkh/{key}
 * - DELETE /api/v1/po/dict/ardmplkh/{key}
 */
final class ArdmplkhController extends BaseController
{
}
