<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Api\V1\Fa\Vch;

use Diepxuan\Catalog\Http\Resources\V1\Fa\Vch\Fachuyents201017Resource;
use Diepxuan\Catalog\Queries\Fa\Vch\Fachuyents201017Query;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * API ĐIỀU CHUYỂN TÀI SẢN `FaChuyenTS` (DTSD) — CRUD (task 565).
 *
 * Web `Fa\Vch\Fachuyents201017` (mã màn hình 20.10.17).
 * Khoá composite `ma_ts::ngay::loai_dt` → URL `{key}`.
 *
 * Endpoint:
 * - GET    /api/v1/fa/vch/fachuyents201017
 * - POST   /api/v1/fa/vch/fachuyents201017
 * - GET    /api/v1/fa/vch/fachuyents201017/{key}
 * - PUT    /api/v1/fa/vch/fachuyents201017/{key}
 * - DELETE /api/v1/fa/vch/fachuyents201017/{key}
 */
class Fachuyents201017Controller
{
    public function index(Request $request, Fachuyents201017Query $query): JsonResponse
    {
        $validated = $request->validate([
            'ma_ts'  => ['nullable', 'string', 'max:20'],
            'search' => ['nullable', 'string', 'max:20'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        $rows = $query->list($validated['ma_ts'] ?? $validated['search'] ?? null, $validated['ma_cty'] ?? null);

        return response()->json([
            'data'    => Fachuyents201017Resource::collection($rows)->resolve($request),
            'columns' => $query->columns($rows),
            'meta'    => ['total' => $rows->count()],
        ]);
    }

    public function show(string $key, Request $request, Fachuyents201017Query $query): JsonResponse|Fachuyents201017Resource
    {
        [$maTs, $ngay, $loaiDt] = $this->parseKey($key);
        $maCty = $request->query('ma_cty');
        $row = $query->findByKey($maTs, $ngay, $loaiDt, \is_string($maCty) ? $maCty : null);

        if (null === $row) {
            return response()->json(['message' => "Không tìm thấy điều chuyển '{$key}'."], 404);
        }

        return new Fachuyents201017Resource($row);
    }

    public function store(Request $request, Fachuyents201017Query $query): JsonResponse
    {
        $data = $this->validatePayload($request);

        try {
            $result = $query->insert($data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã tạo điều chuyển '{$result['key']}'.", 'key' => $result['key']], 201);
    }

    public function update(Request $request, string $key, Fachuyents201017Query $query): JsonResponse
    {
        [$maTs, $ngay, $loaiDt] = $this->parseKey($key);
        $data = $this->validatePayload($request);
        // Khoá lấy từ URL.
        $data['ma_ts'] = $maTs;
        $data['ngay'] = $ngay;
        $data['loai_dt'] = $loaiDt;

        try {
            $result = $query->save($data, $data['ma_cty'] ?? null, (string) ($request->user()?->name ?? ''));
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã cập nhật điều chuyển '{$key}'."]);
    }

    public function destroy(string $key, Request $request, Fachuyents201017Query $query): JsonResponse
    {
        [$maTs, $ngay, $loaiDt] = $this->parseKey($key);
        $maCty = $request->query('ma_cty');

        try {
            $query->delete($maTs, $ngay, $loaiDt, \is_string($maCty) ? $maCty : null);
        } catch (\Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }

        return response()->json(['message' => "Đã xoá điều chuyển '{$key}'."]);
    }

    /**
     * @return array{0:string,1:string,2:string}
     */
    private function parseKey(string $key): array
    {
        $parts = explode('::', rawurldecode($key));
        if (3 !== \count($parts)) {
            throw new NotFoundHttpException("Khoá điều chuyển không hợp lệ: {$key}");
        }

        return [$parts[0], $parts[1], $parts[2]];
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request): array
    {
        return $request->validate([
            'ma_ts'    => ['required', 'string', 'max:20'],
            'ngay'     => ['required', 'date'],
            'loai_dt'  => ['required', 'string', 'max:20'],
            'ma_bpsd'  => ['nullable', 'string', 'max:20'],
            'ma_spct'  => ['nullable', 'string', 'max:20'],
            'ma_phi'   => ['nullable', 'string', 'max:20'],
            'tk_ts'    => ['nullable', 'string', 'max:20'],
            'tk_kh'    => ['nullable', 'string', 'max:20'],
            'tk_cp'    => ['nullable', 'string', 'max:20'],
            'ma_cty'   => ['nullable', 'string', 'max:3'],
        ]);
    }
}
