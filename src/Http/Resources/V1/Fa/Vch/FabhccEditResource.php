<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\Fa\Vch;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Báo hỏng CCDC FaBhcc — field tường minh.
 */
final class FabhccEditResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $r = $this->resource;
        $get = static fn (string $k): mixed => is_array($r) ? ($r[$k] ?? null) : ($r->{$k} ?? null);

        return [
            'id'         => $get('id'),
            'ma_cc'      => $get('ma_cc'),
            'stt_rec'    => $get('stt_rec'),
            'stt_rec0'   => $get('stt_rec0'),
            'so_ct'      => $get('so_ct'),
            'ngay_ct'    => $get('ngay_ct'),
            'ten_cc'     => $get('ten_cc'),
            'dvt'        => $get('dvt'),
            'so_luong'   => $get('so_luong'),
            'don_gia'    => $get('don_gia'),
            'ngay_giam'  => $get('ngay_giam'),
            'tk_cp'      => $get('tk_cp'),
            'tk_cc'      => $get('tk_cc'),
            'ma_bpsd'    => $get('ma_bpsd'),
            'gt_da_kh'   => $get('gt_da_kh'),
            'cdate'      => $get('cdate'),
            'cuser'      => $get('cuser'),
            'ldate'      => $get('ldate'),
            'luser'      => $get('luser'),
        ];
    }
}
