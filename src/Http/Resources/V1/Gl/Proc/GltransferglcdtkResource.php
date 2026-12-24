<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Resources\V1\Gl\Proc;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho **xem trước** chuyển số dư tài khoản sang năm sau.
 *
 * Không phải một "bản ghi" — đây là thông tin tính toán trước khi thực hiện
 * (năm hiện tại → năm sau, ngày chuyển). Đồng bộ `render()` của web
 * `System\Balance\Transfer`.
 */
final class GltransferglcdtkResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data = (array) $this->resource;

        return [
            'current_year'  => (int) ($data['current_year'] ?? 0),
            'new_year'      => (int) ($data['new_year'] ?? 0),
            'transfer_date' => $data['transfer_date'] ?? null,
            'min_year'      => (int) ($data['min_year'] ?? 0),
            'max_year'      => (int) ($data['max_year'] ?? 0),
            'ma_cty'        => $data['ma_cty'] ?? null,
        ];
    }
}
