<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\Po\Dict;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Hình thức TT PO (Podmhttt) — field tường minh (dùng chung bảng SO/PO, task 554).
 */
final class PodmhtttResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $r = $this->resource;
        $get = static fn (string $k): mixed => is_array($r) ? ($r[$k] ?? null) : ($r->{$k} ?? null);

        return [
            'ma_httt'           => $get('ma_httt'),
            'ten_httt'          => $get('ten_httt'),
            'tk'                => $get('tk'),
            'tk_thue_gtgt_mua'  => $get('tk_thue_gtgt_mua'),
            'tk_thue_gtgt_ban'  => $get('tk_thue_gtgt_ban'),
            'tk_thue_nk'        => $get('tk_thue_nk'),
            'tk_thue_xk'        => $get('tk_thue_xk'),
            'tk_gtgt_nk_no'     => $get('tk_gtgt_nk_no'),
            'tk_gtgt_nk_co'     => $get('tk_gtgt_nk_co'),
            'tk_thue_gtgt_xk'   => $get('tk_thue_gtgt_xk'),
            'tk_thue_ttdb'      => $get('tk_thue_ttdb'),
            'tk_ck'             => $get('tk_ck'),
            'ksd'               => $get('ksd'),
        ];
    }
}
