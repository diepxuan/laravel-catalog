<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Po\Dict;

use Diepxuan\Catalog\Http\Api\V1\Si\Vch\SidmctController as BaseController;

/**
 * API **KHAI BÁO MÀN HÌNH NHẬP CHỨNG TỪ** `SiDmCt` — alias module `Po`.
 *
 * Task 094: 3 menu cùng DLL `SIDMCT` dùng chung bảng `SiDmCt` + SP
 * `asSIGetDMCT`. Controller kế thừa base (Si/Vch/Sidmct), chỉ khác route.
 *
 * **READ-ONLY** — web chỉ có bảng + 2 ô lọc (`pPhan_he`, `pMa_ct`).
 *
 * Endpoint:
 * - GET /api/v1/po/dict/sidmct        danh sách
 * - GET /api/v1/po/dict/sidmct/{ma_ct}  chi tiết
 */
final class SidmctController extends BaseController
{
}
