<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\Fa\Vch;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Điều chuyển tài sản FaChuyenTS (DTSD) — field tường minh + key composite.
 */
final class Fachuyents201017EditResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $r = $this->resource;
        $get = static fn (string $k): mixed => is_array($r) ? ($r[$k] ?? null) : ($r->{$k} ?? null);

        $maTs = (string) $get('ma_ts');
        $ngay = substr((string) $get('ngay'), 0, 10);
        $loaiDt = (string) $get('loai_dt');

        return [
            'key'      => "{$maTs}::{$ngay}::{$loaiDt}",
            'ma_cty'   => $get('ma_cty'),
            'ma_ts'    => $maTs,
            'ngay'     => $get('ngay'),
            'loai_dt'  => $loaiDt,
            'is_dmts'  => $get('is_dmts'),
            'ma_bpsd'  => $get('ma_bpsd'),
            'ma_spct'  => $get('ma_spct'),
            'ma_phi'   => $get('ma_phi'),
            'tk_ts'    => $get('tk_ts'),
            'tk_kh'    => $get('tk_kh'),
            'tk_cp'    => $get('tk_cp'),
            'cdate'    => $get('cdate'),
            'cuser'    => $get('cuser'),
            'ldate'    => $get('ldate'),
            'luser'    => $get('luser'),
        ];
    }
}
