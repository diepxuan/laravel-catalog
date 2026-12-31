<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\In\Dict;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Bộ phận SD cho menu IN — field tường minh (dùng chung bảng FaDmBpsd, task 531).
 */
final class FadmbpsdResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $r = $this->resource;
        $get = static fn (string $k): mixed => is_array($r) ? ($r[$k] ?? null) : ($r->{$k} ?? null);

        return [
            'ma_bpsd'  => $get('ma_bpsd'),
            'ten_bpsd' => $get('ten_bpsd'),
            'ksd'      => $get('ksd'),
        ];
    }
}
