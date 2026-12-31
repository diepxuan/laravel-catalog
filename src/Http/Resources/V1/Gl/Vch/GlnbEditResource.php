<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\Gl\Vch;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Chứng từ ngoại bảng NB1 (GlNb) — field tường minh.
 */
final class GlnbEditResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $r = $this->resource;
        $get = static fn (string $k): mixed => is_array($r) ? ($r[$k] ?? null) : ($r->{$k} ?? null);

        return [
            'ma_cty'    => $get('ma_cty'),
            'ma_ct'     => $get('ma_ct'),
            'stt_rec'   => $get('stt_rec'),
            'so_ct'     => $get('so_ct'),
            'ngay_ct'   => $get('ngay_ct'),
            'ma_nt'     => $get('ma_nt'),
            'ty_gia'    => $get('ty_gia'),
            'tk'        => $get('tk'),
            'dien_giai' => $get('dien_giai'),
            'ps_co'     => $get('ps_co'),
            'ps_co_nt'  => $get('ps_co_nt'),
            'ps_no'     => $get('ps_no'),
            'ps_no_nt'  => $get('ps_no_nt'),
            'cdate'     => $get('cdate'),
            'cuser'     => $get('cuser'),
            'ldate'     => $get('ldate'),
            'luser'     => $get('luser'),
        ];
    }
}
