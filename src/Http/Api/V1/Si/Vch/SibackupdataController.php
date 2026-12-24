<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Si\Vch;

use Diepxuan\Catalog\Http\Resources\V1\Si\Vch\SibackupdataResource;
use Diepxuan\Catalog\Queries\Si\Vch\SibackupdataQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API **SAO LƯU / PHỤC HỒI DỮ LIỆU** `SiBackupData` — **READ-ONLY**, đối xứng
 * 1-1 với web `Si\Vch\Sibackupdata` (menu `90.30.11`).
 *
 * | Web                       | API                                    |
 * |---------------------------|----------------------------------------|
 * | `Si\Vch\Sibackupdata`     | `Api\V1\Si\Vch\SibackupdataController`  |
 * | route `si.vch.sibackupdata` | route `api.v1.si.vch.sibackupdata`    |
 * | Cùng gọi `Queries\Si\Vch\SibackupdataQuery`                              |
 *
 * ## ⚠️ SP GHI — KHÔNG gọi
 *
 * | SP | Tham số | Tác dụng |
 * |---|---|---|
 * | `asSiAutoBackupData` | pLocalDB, pDbName, pSysName | backup thật (ghi .bak) |
 * | `asSiScheduleAutoBackupData` | + pFreq_interval, pActive_start_time | lên lịch |
 *
 * Màn hình chỉ hiển thị cấu hình + danh sách SP, **chưa gắn nút thực thi**.
 *
 * ## Nguồn dữ liệu

 * config `database.connections.sqlsrv.database` + `PHP_OS_FAMILY` (KHÔNG có bảng
 * `SiBackupData`).
 *
 * Endpoint:
 * - GET /api/v1/si/vch/sibackupdata   cấu hình sao lưu hiện tại
 */
final class SibackupdataController
{
    /**
     * GET /api/v1/si/vch/sibackupdata
     */
    public function index(Request $request, SibackupdataQuery $query): JsonResponse
    {
        $rows = $query->list();

        return response()->json([
            'data'    => SibackupdataResource::collection($rows)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => [
                'total' => $rows->count(),
            ],
        ]);
    }
}
