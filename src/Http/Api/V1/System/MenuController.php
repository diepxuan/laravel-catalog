<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-11-29
 */

namespace Diepxuan\Catalog\Http\Api\V1\System;

use Diepxuan\Catalog\Queries\System\MenuQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API menu SimbaERP — xuất cây menu cho app dựng sidebar.
 *
 * ĐỐI XỨNG với web: component `System\SimbaErpMenus` (route `system.menu`)
 * và controller này cùng đọc `Queries\System\MenuQuery`.
 *
 * | Endpoint                                   | Nội dung                          |
 * |--------------------------------------------|-----------------------------------|
 * | GET /api/v1/system/menu                    | Cây đầy đủ (gồm cả active = 0)    |
 * | GET /api/v1/system/menu?active=1           | Chỉ menu đang bật                 |
 * | GET /api/v1/system/menu?flat=1             | Dạng phẳng                        |
 * | GET /api/v1/system/menu?search=...         | Lọc theo menuid/tên/dll/route     |
 * | GET /api/v1/system/menu/{menuid}           | Một menu                          |
 * | GET /api/v1/system/menu-stats              | Thống kê bật/tắt/đã map           |
 *
 * Cờ `is_active` cho app biết menu nào đang tắt trên SimbaERP gốc — web hiển
 * thị bằng chấm đỏ (PROJECT_CONVENTIONS §10).
 */
final class MenuController
{
    /**
     * GET /api/v1/system/menu
     */
    public function index(Request $request, MenuQuery $query): JsonResponse
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'active' => ['nullable', 'boolean'],
            'flat'   => ['nullable', 'boolean'],
        ]);

        $search = $validated['search'] ?? null;
        $onlyActive = (bool) ($validated['active'] ?? false);
        $flat = (bool) ($validated['flat'] ?? false);

        if ($flat) {
            $data = $query->flat($search);

            if ($onlyActive) {
                $data = array_values(array_filter(
                    $data,
                    static fn (array $node): bool => (bool) $node['is_active']
                ));
            }
        } else {
            $data = $onlyActive ? $query->activeTree($search) : $query->tree($search);
        }

        return response()->json([
            'data'  => $data,
            'meta'  => $query->stats(),
        ]);
    }

    /**
     * GET /api/v1/system/menu/{menuid}
     */
    public function show(string $menuid, MenuQuery $query): JsonResponse
    {
        $node = $query->find($menuid);

        if (null === $node) {
            return response()->json([
                'message' => "Không tìm thấy menu '{$menuid}'.",
            ], 404);
        }

        return response()->json(['data' => $node]);
    }

    /**
     * GET /api/v1/system/menu-stats
     */
    public function stats(MenuQuery $query): JsonResponse
    {
        return response()->json(['data' => $query->stats()]);
    }
}
