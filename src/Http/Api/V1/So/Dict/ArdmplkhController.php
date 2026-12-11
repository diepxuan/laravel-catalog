<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-11
 */

namespace Diepxuan\Catalog\Http\Api\V1\So\Dict;

use Diepxuan\Catalog\Http\Resources\V1\So\Dict\ArdmplkhResource;
use Diepxuan\Catalog\Queries\So\Dict\ArdmplkhQuery;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use InvalidArgumentException;

/**
 * API danh mục PHÂN LOẠI KHÁCH HÀNG — đối xứng 1-1 với web `So\Dict\Ardmplkh`.
 *
 * | Web                        | API                                 |
 * |----------------------------|-------------------------------------|
 * | `So\Dict\Ardmplkh`         | `Api\V1\So\Dict\ArdmplkhController` |
 * | route `so.dict.ardmplkh`   | route `api.v1.so.dict.ardmplkh`     |
 * | uri `/simba/so/dict/ardmplkh` | uri `/api/v1/so/dict/ardmplkh`   |
 * | Cùng gọi `Queries\So\Dict\ArdmplkhQuery`                              |
 *
 * ## URL đặc biệt — khoá chính composite 3 cột
 *
 * `ArDmPlKh` có PK = `ma_cty` + `ma_plkh` + `loai`. Vì vậy định danh một bản ghi
 * trên URL cần **cả 2** thành phần: dạng `{ma_plkh}-{loai}`.
 *
 * ```
 * GET    /api/v1/so/dict/ardmplkh/KH1-1
 * PUT    /api/v1/so/dict/ardmplkh/KH1-1
 * DELETE /api/v1/so/dict/ardmplkh/KH1-1
 * ```
 *
 * Response có field `key` = `{ma_plkh}-{loai}` để client dùng lại trực tiếp.
 *
 * Endpoint:
 * - GET    /api/v1/so/dict/ardmplkh           danh sách (?search=, ?loai=)
 * - POST   /api/v1/so/dict/ardmplkh           tạo mới
 * - GET    /api/v1/so/dict/ardmplkh/{key}     chi tiết
 * - PUT    /api/v1/so/dict/ardmplkh/{key}     cập nhật
 * - DELETE /api/v1/so/dict/ardmplkh/{key}     xoá
 */
final class ArdmplkhController
{
    /**
     * GET /api/v1/so/dict/ardmplkh
     */
    public function index(Request $request, ArdmplkhQuery $query): AnonymousResourceCollection
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:8'],
            'loai'   => ['nullable', 'integer', 'min:0', 'max:9'],
            'ma_cty' => ['nullable', 'string', 'max:3'],
        ]);

        return ArdmplkhResource::collection(
            $query->list(
                $validated['search'] ?? null,
                isset($validated['loai']) ? (int) $validated['loai'] : null,
                $validated['ma_cty'] ?? null,
            )
        );
    }

    /**
     * GET /api/v1/so/dict/ardmplkh/{key}
     */
    public function show(string $key, ArdmplkhQuery $query): JsonResponse|ArdmplkhResource
    {
        try {
            [$maPlkh, $loai] = $this->parseKey($key);
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        $row = $query->findByCode($maPlkh, $loai);

        if (null === $row) {
            return response()->json([
                'message' => "Không tìm thấy phân loại '{$maPlkh}' loại '{$loai}'.",
            ], 404);
        }

        return new ArdmplkhResource($row);
    }

    /**
     * POST /api/v1/so/dict/ardmplkh
     */
    public function store(Request $request, ArdmplkhQuery $query): JsonResponse
    {
        $data = $this->validatePayload($request, true);

        try {
            $result = $query->create(
                $data,
                $data['ma_cty'] ?? null,
                (string) ($request->user()?->name ?? ''),
            );
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json([
                'message' => "Không thể tạo phân loại '{$result['ma_plkh']}' loại '{$result['loai']}'.",
                'ret'     => $result['ret'],
            ], 422);
        }

        $row = $query->findByCode($result['ma_plkh'], $result['loai'], $data['ma_cty'] ?? null);

        return (new ArdmplkhResource($row))->response()->setStatusCode(201);
    }

    /**
     * PUT /api/v1/so/dict/ardmplkh/{key}
     */
    public function update(Request $request, string $key, ArdmplkhQuery $query): JsonResponse
    {
        try {
            [$maPlkh, $loai] = $this->parseKey($key);
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        $data = $this->validatePayload($request, false);

        try {
            $result = $query->update(
                $maPlkh,
                $loai,
                $data,
                $data['ma_cty'] ?? null,
                (string) ($request->user()?->name ?? ''),
            );
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        if (!$result['ok']) {
            return response()->json([
                'message' => "Không thể cập nhật phân loại '{$result['ma_plkh']}'.",
                'ret'     => $result['ret'],
            ], 422);
        }

        $row = $query->findByCode($maPlkh, $loai, $data['ma_cty'] ?? null);

        return (new ArdmplkhResource($row))->response();
    }

    /**
     * DELETE /api/v1/so/dict/ardmplkh/{key}
     */
    public function destroy(string $key, ArdmplkhQuery $query): JsonResponse
    {
        try {
            [$maPlkh, $loai] = $this->parseKey($key);
            $query->delete($maPlkh, $loai);
        } catch (InvalidArgumentException $exception) {
            return response()->json(['message' => $exception->getMessage()], 422);
        }

        return response()->json([
            'message' => "Đã xoá phân loại '{$maPlkh}' loại '{$loai}'.",
        ]);
    }

    /**
     * Tách `{ma_plkh}-{loai}` thành 2 phần.
     *
     * `ma_plkh` là NVARCHAR(8), `loai` là NVARCHAR(1) — nghĩa là `loai` LUÔN là
     * ký tự cuối cùng sau dấu `-` cuối. Dùng `strrpos` để `ma_plkh` có chứa dấu
     * `-` vẫn tách đúng.
     *
     * @throws InvalidArgumentException Khi không đúng định dạng
     *
     * @return array{0:string, 1:string}
     */
    private function parseKey(string $key): array
    {
        $key = trim($key);
        $pos = strrpos($key, ArdmplkhQuery::KEY_SEPARATOR);

        if (false === $pos || 0 === $pos || $pos === \strlen($key) - 1) {
            throw new InvalidArgumentException(
                "Khoá '{$key}' không hợp lệ. Định dạng đúng: {{ma_plkh}}-{{loai}}, vd 'KH1-1'."
            );
        }

        $maPlkh = substr($key, 0, $pos);
        $loai   = substr($key, $pos + 1);

        if (!ctype_digit($loai)) {
            throw new InvalidArgumentException(
                "Phần `loai` trong '{$key}' phải là số, nhận '{$loai}'."
            );
        }

        return [$maPlkh, $loai];
    }

    /**
     * Validate payload tạo/sửa.
     *
     * @return array<string, mixed>
     */
    private function validatePayload(Request $request, bool $isCreate): array
    {
        $rules = [
            'ten_plkh' => ['nullable', 'string', 'max:50'],
            'ksd'      => ['nullable', 'boolean'],
            'ma_cty'   => ['nullable', 'string', 'max:3'],
        ];

        if ($isCreate) {
            // Ca 2 deu la thanh phan khoa chinh -> bat buoc khi tao.
            $rules['ma_plkh'] = ['required', 'string', 'max:8'];
            $rules['loai']    = ['required', 'integer', 'min:0', 'max:9'];
        }

        return $request->validate($rules);
    }
}
