<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Resources\V1\In\Proc;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho **xem trước** chuyển tồn kho sang năm sau.
 *
 * Không phải một "bản ghi" — là thông tin tính toán trước khi thực hiện
 * (năm tài chính → năm sau, ngày chuyển 31/12).
 */
final class IntransferincdvtResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data = (array) $this->resource;

        return [
            'year'          => (int) ($data['year'] ?? 0),
            'new_year'      => (int) ($data['new_year'] ?? 0),
            'transfer_date' => $data['transfer_date'] ?? null,
            'kho'           => $data['kho'] ?? [],
            'ma_cty'        => $data['ma_cty'] ?? null,
        ];
    }
}
