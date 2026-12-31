<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\Po\Dict;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Nhóm hợp đồng Sidmnhhd — field tường minh (dùng chung 3 module, task 540).
 */
final class SidmnhhdResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $r = $this->resource;
        $get = static fn (string $k): mixed => is_array($r) ? ($r[$k] ?? null) : ($r->{$k} ?? null);

        return [
            'ma_nhhd'  => $get('ma_nhhd'),
            'ten_nhhd' => $get('ten_nhhd'),
            'ksd'      => $get('ksd'),
        ];
    }
}
