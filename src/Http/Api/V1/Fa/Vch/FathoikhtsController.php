<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Fa\Vch;

use Diepxuan\Catalog\Http\Resources\V1\Fa\Vch\FathoikhtsResource;
use Diepxuan\Catalog\Queries\Fa\Vch\FathoikhtsQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * API TẠM NGỪNG KHẤU HAO `FaThoiKHTS` — CRUD (task 564).
 *
 * Web `Fa\Vch\Fathoikhts`; SP `asFaGet/Ins/Upd/DelDungKH`.
 * Khoá composite `ma_ts::ngay_dung_kh` → URL `{key}`.
 *
 * Endpoint:
 * - GET    /api/v1/fa/vch/fathoikhts
 * - POST   /api/v1/fa/vch/fathoikhts
 * - GET    /api/v1/fa/vch/fathoikhts/{key}
 * - PUT    /api/v1/fa/vch/fathoikhts/{key}
 * - DELETE /api/v1/fa/vch/fathoikhts/{key}
 */
class FathoikhtsController
{
    public function index(Request $request, FathoikhtsQuery $query): JsonResponse
    {
        $validated = $request->validate([
            'ma_ts'  => ['nullable', 'string', 'max:20'],
            'search' => ['nullable', 'string', 'max:20'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        $rows = $query->list($validated['ma_ts'] ?? $validated['search'] ?? null, $validated['ma_cty'] ?? null);

        return response()->json([
            'data'    => FathoikhtsResource::collection($rows)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => ['total' => $rows->count()],
        ]);
    }

    public function show(string $key, Request $request, FathoikhtsQuery $query): JsonResponse|FathoikhtsResource
    {
        $maCty = $request->query('ma_cty');
        $row = $query->find($key, \is_string($maCty) ? $maCty : null);

        if (null === $row) {
            return response()->json(['message' => "Không tìm thấy tạm ngừng KH '{$key}'."], 404);
        }

        return new FathoikhtsResource($row);
    }

    public function store(Request $request, FathoikhtsQuery $query): JsonResponse
    {
        $data = $this->validatePayload($request);

        try {
            $result = $query->insert($data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã tạo tạm ngừng KH '{$result['key']}'.", 'key' => $result['key']], 201);
    }

    public function update(Request $request, string $key, FathoikhtsQuery $query): JsonResponse
    {
        [$maTs, $ngay] = $this->parseKey($key);
        $data = $this->validatePayload($request);
        $data['ma_ts'] = $maTs;
        $data['ngay_dung_kh'] = $ngay;

        try {
            $query->save($data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã cập nhật tạm ngừng KH '{$key}'."]);
    }

    public function destroy(string $key, Request $request, FathoikhtsQuery $query): JsonResponse
    {
        [$maTs, $ngay] = $this->parseKey($key);
        $maCty = $request->query('ma_cty');

        try {
            $query->delete($maTs, $ngay, \is_string($maCty) ? $maCty : null);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã xoá tạm ngừng KH '{$key}'."]);
    }

    /**
     * @return array{0:string,1:string}
     */
    private function parseKey(string $key): array
    {
        $parts = explode('::', rawurldecode($key));
        if (2 !== \count($parts)) {
            throw new NotFoundHttpException("Khoá tạm ngừng KH không hợp lệ: {$key}");
        }

        return [$parts[0], $parts[1]];
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'ma_ts'        => ['required', 'string', 'max:20'],
            'ngay_dung_kh' => ['required', 'date'],
            'ngay_kh_lai'  => ['nullable', 'date'],
            'dien_giai'    => ['nullable', 'string', 'max:255'],
            'ma_cty'       => ['nullable', 'string', 'max:3'],
        ]);
    }
}
