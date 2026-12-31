<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\So\Vch;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Chi tiết hoá đơn dịch vụ SO5 (asSOGetCT5).
 */
final class Sovchso5DetailResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $r = $this->resource;
        $get = static fn (string $k): mixed => is_array($r) ? ($r[$k] ?? null) : ($r->{$k} ?? null);

        return [
            'stt_rec0' => $get('stt_rec0'),
            'ma_vt'    => $get('ma_vt'),
            'ten_vt'   => $get('ten_vt'),
            'dvt'      => $get('dvt'),
            'so_luong' => $get('so_luong'),
            'gia'      => $get('gia'),
            'tien'     => $get('tien'),
        ];
    }
}
