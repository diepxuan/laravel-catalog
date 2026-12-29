<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\Ca\Vch;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho một dòng chi tiết phiếu báo có `CACT1` (task 611 — 10 cột).
 */
final class Cavchca3DetailResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $r = $this->resource;
        $get = static fn (string $k): mixed => is_array($r) ? ($r[$k] ?? null) : ($r->{$k} ?? null);

        return [
            'stt_rec0'  => $get('stt_rec0'),
            'tk'        => $get('tk'),
            'ten_tk'    => $get('ten_tk'),
            'ps_no'     => (float) ($get('ps_no') ?? 0),
            'ps_co'     => (float) ($get('ps_co') ?? 0),
            'ps_no_nt'  => (float) ($get('ps_no_nt') ?? 0),
            'ps_co_nt'  => (float) ($get('ps_co_nt') ?? 0),
            'ty_gia_gs' => (float) ($get('ty_gia_gs') ?? 0),
            'ma_kh'     => $get('ma_kh'),
            'ten_kh'    => $get('ten_kh'),
            'du13'      => (float) ($get('du13') ?? 0),
            'dien_giai' => $get('dien_giai'),
            'ma_bp'     => $get('ma_bp'),
            'ten_bp'    => $get('ten_bp'),
            'ma_phi'    => $get('ma_phi'),
            'ten_phi'   => $get('ten_phi'),
            'ma_hd'     => $get('ma_hd'),
            'ten_hd'    => $get('ten_hd'),
            'ma_spct'   => $get('ma_spct'),
            'ma_lo'     => $get('ma_lo'),
            'ma_ku'     => $get('ma_ku'),
        ];
    }
}
