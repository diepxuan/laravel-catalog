<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\So\Dict;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho danh mục hợp đồng `SiDmHd` — khai báo tường minh field.
 */
final class SidmhdResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $r = $this->resource;
        $get = static fn (string $k): mixed => is_array($r) ? ($r[$k] ?? null) : ($r->{$k} ?? null);

        return [
            'ma_hd'     => $get('ma_hd'),
            'so_hd'     => $get('so_hd'),
            'ma_nhhd'   => $get('ma_nhhd'),
            'loai'      => $get('loai'),
            'ngay_hd'   => $get('ngay_hd'),
            'ngay_hh'   => $get('ngay_hh'),
            'ten_hd'    => $get('ten_hd'),
            'ma_kh'     => $get('ma_kh'),
            'noi_dung'  => $get('noi_dung'),
            'ma_nt'     => $get('ma_nt'),
            'tien'      => $get('tien'),
            'tien_nt'   => $get('tien_nt'),
            'ksd'       => $get('ksd'),
        ];
    }
}
