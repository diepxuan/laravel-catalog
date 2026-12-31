<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\Gl\Vch;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Kế hoạch ngân sách GlBudget — field tường minh (12 tháng).
 */
final class GlbudgetEditResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $r = $this->resource;
        $get = static fn (string $k): mixed => is_array($r) ? ($r[$k] ?? null) : ($r->{$k} ?? null);

        $out = [
            'stt_rec'     => $get('stt_rec'),
            'nam'         => $get('nam'),
            'tk'          => $get('tk'),
            'ten_tk'      => $get('ten_tk'),
            'tk_du'       => $get('tk_du'),
            'ten_tk_du'   => $get('ten_tk_du'),
            'ttps_no_co'  => $get('ttps_no_co'),
            'ma_bp'       => $get('ma_bp'),
            'ten_bp'      => $get('ten_bp'),
            'ma_phi'      => $get('ma_phi'),
            'ten_phi'     => $get('ten_phi'),
            'ma_spct'     => $get('ma_spct'),
            'ten_spct'    => $get('ten_spct'),
        ];
        for ($i = 1; $i <= 12; ++$i) {
            $out['t'.$i] = $get('t'.$i);
        }
        $out += [
            'cdate' => $get('cdate'),
            'cuser' => $get('cuser'),
            'ldate' => $get('ldate'),
            'luser' => $get('luser'),
        ];

        return $out;
    }
}
