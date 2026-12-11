<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-11
 */

namespace Diepxuan\Catalog\Http\Api\V1\Co\Dict;

use Diepxuan\Catalog\Http\Resources\V1\Co\Dict\CodmbomctResource;
use Diepxuan\Catalog\Http\Resources\V1\Co\Dict\CodmbomResource;
use Diepxuan\Catalog\Queries\Co\Dict\CodmbomQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use InvalidArgumentException;

/**
 * API danh mục ĐỊNH MỨC NGUYÊN VẬT LIỆU — đối xứng 1-1 với màn web `Co\Dict\Codmbom`.
 *
 * | Web                        | API                                |
 * |----------------------------|------------------------------------|
 * | `Co\Dict\Codmbom`          | `Api\V1\Co\Dict\CodmbomController` |
 * | route `co.dict.codmbom`    | route `api.v1.co.dict.codmbom`     |
 * | uri `/simba/co/dict/codmbom` | uri `/api/v1/co/dict/codmbom`    |
 * | Cùng gọi `Queries\Co\Dict\CodmbomQuery`                              |
 *
 * Đây là danh mục **master-detail**: 1 header (`ma_spct`) + N dòng vật tư.
 *
 * Endpoint:
 * - GET    /api/v1/co/dict/codmbom                 danh sách header
 * - POST   /api/v1/co/dict/codmbom                 tạo header + details
 * - GET    /api/v1/co/dict/codmbom/{ma_spct}       chi tiết header
 * - PUT    /api/v1/co/dict/codmbom/{ma_spct}       cập nhật header (+ đồng bộ details)
 * - DELETE /api/v1/co/dict/codmbom/{ma_spct}       xoá header + details
 * - GET    /api/v1/co/dict/codmbom/{ma_spct}/details   danh sách vật tư
 */
final class CodmbomController
{
    /**
     * Sub-resource: sinh route `GET .../{id}/{sub}` tự động (xem routes/api.php).
     *
     * @var array<string, string>
     */
    public const SUB_RESOURCES = [
        'details' => 'details',
    ];

    /**
     * GET /api/v1/co/dict/codmbom
     */
    public function index(Request $request, CodmbomQuery $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        return CodmbomResource::collection(
            $query->listHeaders(
                $validated['search'] ?? null,
                $validated['ma_cty'] ?? null,
            )
        );
    }

    /**
     * GET /api/v1/co/dict/codmbom/{ma_spct}
     */
    public function show(string $maSpct, CodmbomQuery $query): JsonResponse|CodmbomResource
    {
        $row = $query->findHeader($maSpct);

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy định mức '{$maSpct}'.",
            ], 404);
        }

        return new CodmbomResource($row);
    }

    /**
     * GET /api/v1/co/dict/codmbom/{ma_spct}/details
     */
    public function details(string $maSpct, CodmbomQuery $query): AnonymousResourceCollection
    {
        return CodmbomctResource::collection($query->listDetails($maSpct));
    }

    /**
     * POST /api/v1/co/dict/codmbom
     *
     * Body: `{ ma_spct, ten_spct?, ngay1?, ngay2?, don_gia_luong?, ghi_chu?, details: [...] }`
     */
    public function store(Request $request, CodmbomQuery $query): JsonResponse
    {
        $data = $this->validatePayload($request, true);

        try {
            $query->create(
                $data,
                $data['ma_cty'] ?? null,
                (string) ($request->user()?->name ?? ''),
            );
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        $row = $query->findHeader((string) $data['ma_spct'], $data['ma_cty'] ?? null);

        return (new CodmbomResource($row))->response()->setStatusCode(201);
    }

    /**
     * PUT /api/v1/co/dict/codmbom/{ma_spct}
     *
     * Nếu body có `details`, danh sách vật tư được **đồng bộ** (xoá dòng thừa,
     * thêm dòng mới, cập nhật dòng cũ). Không gửi `details` = chỉ sửa header.
     */
    public function update(Request $request, string $maSpct, CodmbomQuery $query): JsonResponse
    {
        $data = $this->validatePayload($request, false);

        try {
            $query->update(
                $maSpct,
                $data,
                $data['ma_cty'] ?? null,
                (string) ($request->user()?->name ?? ''),
            );
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        $row = $query->findHeader($maSpct, $data['ma_cty'] ?? null);

        return (new CodmbomResource($row))->response();
    }

    /**
     * DELETE /api/v1/co/dict/codmbom/{ma_spct}
     */
    public function destroy(string $maSpct, CodmbomQuery $query): JsonResponse
    {
        try {
            $query->delete($maSpct);
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        return response()->json(['message' => "Đã xoá định mức '{$maSpct}'."]);
    }

    /**
     * Validate payload tạo/sửa.
     *
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request, bool $isCreate): array
    {
        $rules = [
            'ten_spct'      => ['nullable', 'string', 'max:200'],
            'ngay1'         => ['nullable', 'date'],
            'ngay2'         => ['nullable', 'date'],
            'don_gia_luong' => ['nullable', 'numeric'],
            'ghi_chu'       => ['nullable', 'string', 'max:255'],
            'ma_cty'        => ['nullable', 'string', 'max:3'],

            // Master-detail: mảng vật tư.
            'details'             => ['nullable', 'array'],
            'details.*.ma_vt'     => ['required_with:details', 'string', 'max:20'],
            'details.*.vt_chinh'  => ['nullable', 'boolean'],
            'details.*.so_luong'  => ['nullable', 'numeric'],
        ];

        if ($isCreate) {
            $rules['ma_spct'] = ['required', 'string', 'max:20'];
        }

        return $request->validate($rules);
    }
}
