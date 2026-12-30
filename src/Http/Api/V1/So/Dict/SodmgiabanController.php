<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\So\Dict;

use Diepxuan\Catalog\Http\Resources\V1\So\Dict\SodmgiabanResource;
use Diepxuan\Catalog\Queries\So\Dict\SodmgiabanQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * API GIÁ BÁN `SoDmGiaBan` — CRUD đối xứng web `So\Dict\Sodmgiaban` (task 559).
 *
 * Khoá composite 3 cột → URL `{ma_vt}::{ngay_ad}::{ma_nt}` (dấu `::` vì ngày có `-`).
 *
 * Endpoint:
 * - GET    /api/v1/so/dict/sodmgiaban
 * - POST   /api/v1/so/dict/sodmgiaban
 * - GET    /api/v1/so/dict/sodmgiaban/{key}
 * - PUT    /api/v1/so/dict/sodmgiaban/{key}
 * - DELETE /api/v1/so/dict/sodmgiaban/{key}
 */
class SodmgiabanController
{
    private const PER_PAGE_DEFAULT = 50;
    private const PER_PAGE_MAX = 200;

    public function index(Request $request, SodmgiabanQuery $query): JsonResponse
    {
        $validated = $request->validate([
            'page'     => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:' . self::PER_PAGE_MAX],
            'ma_cty'   => ['nullable', 'string', 'max:3'],
        ]);

        $rows = $query->list([], $validated['ma_cty'] ?? null);
        $total = $rows->count();
        $page = (int) ($validated['page'] ?? 1);
        $perPage = (int) ($validated['per_page'] ?? self::PER_PAGE_DEFAULT);
        $paged = $rows->slice(($page - 1) * $perPage, $perPage)->values();

        return response()->json([
            'data'  => SodmgiabanResource::collection($paged)->resolve($request),
            'meta'  => [
                'total'        => $total,
                'per_page'     => $perPage,
                'current_page' => $page,
                'last_page'    => (int) max(1, ceil($total / $perPage)),
            ],
        ]);
    }

    public function show(string $key, Request $request, SodmgiabanQuery $query): JsonResponse|SodmgiabanResource
    {
        [$maVt, $ngayAd, $maNt] = $this->parseKey($key);
        $maCty = $request->query('ma_cty');
        $row = $query->findByKey($maVt, $ngayAd, $maNt, \is_string($maCty) ? $maCty : null);

        if (null === $row) {
            return response()->json(['message' => "Không tìm thấy giá bán '{$key}'."], 404);
        }

        return new SodmgiabanResource($row);
    }

    public function store(Request $request, SodmgiabanQuery $query): JsonResponse
    {
        $data = $this->validatePayload($request);

        try {
            $result = $query->create($data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json(['message' => "Không thể tạo giá bán '{$result['key']}'.", 'ret' => $result['ret']], 422);
        }

        return response()->json(['message' => "Đã tạo giá bán '{$result['key']}'."], 201);
    }

    public function update(Request $request, string $key, SodmgiabanQuery $query): JsonResponse
    {
        [$maVt, $ngayAd, $maNt] = $this->parseKey($key);
        $data = $this->validatePayload($request);
        // Khoá lấy từ URL (tránh client đổi khoá trong body).
        $data['ma_vt'] = $maVt;
        $data['ngay_ad'] = $ngayAd;
        $data['ma_nt'] = $maNt;

        try {
            $result = $query->update($data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json(['message' => "Không thể cập nhật '{$key}'.", 'ret' => $result['ret']], 422);
        }

        return response()->json(['message' => "Đã cập nhật '{$key}'."]);
    }

    public function destroy(string $key, Request $request, SodmgiabanQuery $query): JsonResponse
    {
        [$maVt, $ngayAd, $maNt] = $this->parseKey($key);
        $maCty = $request->query('ma_cty');

        try {
            $query->delete($maVt, $ngayAd, $maNt, \is_string($maCty) ? $maCty : null);
        } catch (\InvalidArgumentException $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã xoá giá bán '{$key}'."]);
    }

    /**
     * @return array{0:string,1:string,2:string}
     */
    private function parseKey(string $key): array
    {
        $parts = explode('::', rawurldecode($key));
        if (3 !== \count($parts)) {
            throw new \Symfony\Component\HttpKernel\Exception\NotFoundHttpException("Khoá giá bán không hợp lệ: {$key}");
        }

        return [$parts[0], $parts[1], $parts[2]];
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'ma_vt'    => ['required', 'string', 'max:20'],
            'ngay_ad'  => ['required', 'date'],
            'ma_nt'    => ['required', 'string', 'max:3'],
            'gia_nt2'  => ['required', 'numeric'],
            'ma_cty'   => ['nullable', 'string', 'max:3'],
        ]);
    }
}
