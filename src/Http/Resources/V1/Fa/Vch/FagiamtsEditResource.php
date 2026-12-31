<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\Fa\Vch;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Giảm TSCĐ FaGiamTs — field tường minh.
 */
final class FagiamtsEditResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $r = $this->resource;
        $get = static fn (string $k): mixed => is_array($r) ? ($r[$k] ?? null) : ($r->{$k} ?? null);

        return [
            'ma_cty'        => $get('ma_cty'),
            'ma_ts'         => $get('ma_ts'),
            'ten_ts'        => $get('ten_ts'),
            'dvt'           => $get('dvt'),
            't_ng_gia'      => $get('t_ng_gia'),
            'ngay_tang'     => $get('ngay_tang'),
            'ngay_bdkh'     => $get('ngay_bdkh'),
            'st_kh'         => $get('st_kh'),
            'so_luong'      => $get('so_luong'),
            'so_ct_giam'    => $get('so_ct_giam'),
            'ngay_ct_giam'  => $get('ngay_ct_giam'),
            'ngay_giam'     => $get('ngay_giam'),
            'ma_giam_ts'    => $get('ma_giam_ts'),
            'luser'         => $get('luser'),
        ];
    }
}
