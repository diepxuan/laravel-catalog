<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\So\Vch;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Phiếu bù trừ công nợ AR4 — field tường minh (task 508).
 */
final class Arvchar4Resource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $r = $this->resource;
        $get = static fn (string $k): mixed => is_array($r) ? ($r[$k] ?? null) : ($r->{$k} ?? null);

        return [
            'stt_rec'    => $get('stt_rec'),
            'ma_ct'      => $get('ma_ct'),
            'so_ct'      => $get('so_ct'),
            'ngay_ct'    => $get('ngay_ct') ? substr((string) $get('ngay_ct'), 0, 10) : null,
            'ma_nt'      => $get('ma_nt'),
            't_tien'     => $get('t_tien'),
            't_thue_vao' => $get('t_thue_vao'),
            't_thue_ra'  => $get('t_thue_ra'),
        ];
    }
}
