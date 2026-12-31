<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\Fa\Vch;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Điều chỉnh khấu hao FaAdjustKhTs — field tường minh.
 */
final class FaadjustkhtsEditResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $r = $this->resource;
        $get = static fn (string $k): mixed => is_array($r) ? ($r[$k] ?? null) : ($r->{$k} ?? null);

        return [
            'ma_cty'     => $get('ma_cty'),
            'nam'        => $get('nam'),
            'thang'      => $get('thang'),
            'ma_ts'      => $get('ma_ts'),
            'ma_ts_tgng' => $get('ma_ts_tgng'),
            'ma_bpsd'    => $get('ma_bpsd'),
            'ma_phi'     => $get('ma_phi'),
            'ma_spct'    => $get('ma_spct'),
            'tk_kh'      => $get('tk_kh'),
            'tk_cp'      => $get('tk_cp'),
            'kh_n1'      => $get('kh_n1'),
            'kh_n2'      => $get('kh_n2'),
            'kh_n3'      => $get('kh_n3'),
            'kh_n4'      => $get('kh_n4'),
            'tang_giam'  => $get('tang_giam'),
            'sua_kh'     => $get('sua_kh'),
            'ngay'       => $get('ngay'),
        ];
    }
}
