<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\So\Vch;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Hoá đơn dịch vụ SO5 — field tường minh (task 507).
 */
final class Sovchso5Resource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $r = $this->resource;
        $get = static fn (string $k): mixed => is_array($r) ? ($r[$k] ?? null) : ($r->{$k} ?? null);

        return [
            'stt_rec'  => $get('stt_rec'),
            'ma_ct'    => $get('ma_ct'),
            'ma_kh'    => $get('ma_kh'),
            'ten_kh'   => $get('ten_kh_vat') ?? $get('ten_kh'),
            'so_ct'    => $get('so_ct'),
            'so_hd'    => $get('so_hd'),
            'ngay_ct'  => $get('ngay_ct') ? substr((string) $get('ngay_ct'), 0, 10) : null,
            'dien_giai' => $get('dien_giai'),
            't_tien'   => $get('t_tien'),
            't_thue'   => $get('t_thue'),
            't_tt'     => $get('t_tt'),
        ];
    }
}
