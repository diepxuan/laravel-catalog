<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\Fa\Vch;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Sổ công cụ dụng cụ FaDmcc — field tường minh.
 */
final class FadmccEditResource extends JsonResource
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
            'ma_cc'      => $get('ma_cc'),
            'so_ct'      => $get('so_ct'),
            'ngay_ct'    => $get('ngay_ct'),
            'ten_cc'     => $get('ten_cc'),
            'dvt'        => $get('dvt'),
            'so_luong'   => $get('so_luong'),
            'don_gia'    => $get('don_gia'),
            'ng_gia'     => $get('ng_gia'),
            'gt_da_kh'   => $get('gt_da_kh'),
            'gt_cl'      => $get('gt_cl'),
            'so_ky'      => $get('so_ky'),
            'kh_ky'      => $get('kh_ky'),
            'ngay_bdkh'  => $get('ngay_bdkh'),
            'ngay_gt_cl' => $get('ngay_gt_cl'),
            'tk_cc'      => $get('tk_cc'),
            'tk_cp'      => $get('tk_cp'),
            'ma_bpsd'    => $get('ma_bpsd'),
            'ma_spct'    => $get('ma_spct'),
            'ma_phi'     => $get('ma_phi'),
            'tinh_kh'    => $get('tinh_kh'),
            'sua_kh'     => $get('sua_kh'),
        ];
    }
}
