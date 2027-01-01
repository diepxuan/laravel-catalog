<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\Co\Vch;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Chi phí trả trước CO — field tường minh (task 505).
 */
final class Congungkhcptt171508Resource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $r = $this->resource;
        $get = static fn (string $k): mixed => is_array($r) ? ($r[$k] ?? null) : ($r->{$k} ?? null);

        return [
            'ma_cty' => $get('ma_cty'), 'ma_cptt' => $get('ma_cptt'), 'so_ct' => $get('so_ct'),
            'ngay_ct' => $get('ngay_ct'), 'ten_cptt' => $get('ten_cptt'), 'dvt' => $get('dvt'),
            'so_luong' => $get('so_luong'), 'don_gia' => $get('don_gia'), 'ng_gia' => $get('ng_gia'),
            'gt_da_kh' => $get('gt_da_kh'), 'gt_cl' => $get('gt_cl'), 'ky_pb' => $get('ky_pb'),
            'so_ky' => $get('so_ky'), 'kh_ky' => $get('kh_ky'), 'ngay_bdkh' => $get('ngay_bdkh'),
            'ngay_tkh' => $get('ngay_tkh'), 'kh_so_du' => $get('kh_so_du'),
            'ngay_gt_cl' => $get('ngay_gt_cl'), 'ngay_giam' => $get('ngay_giam'),
            'tk_cptt' => $get('tk_cptt'), 'tk_cp' => $get('tk_cp'), 'ma_bpsd' => $get('ma_bpsd'),
            'ma_spct' => $get('ma_spct'), 'ma_phi' => $get('ma_phi'),
            'cong_suat' => $get('cong_suat'), 'ksd' => (bool) ($get('ksd') ?? false),
            'cdate' => $get('cdate'), 'cuser' => $get('cuser'), 'ldate' => $get('ldate'), 'luser' => $get('luser'),
        ];
    }
}
