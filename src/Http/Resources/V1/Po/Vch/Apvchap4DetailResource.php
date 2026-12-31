<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\Po\Vch;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Chi tiết phiếu bù trừ công nợ AP4 (asApGetPH4).
 */
final class Apvchap4DetailResource extends JsonResource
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
            'tk_cn'     => $get('tk_cn'),
            'ma_kh'     => $get('ma_kh'),
            'dien_giai' => $get('dien_giai'),
            'ps_no'     => $get('ps_no'),
            'ps_co'     => $get('ps_co'),
        ];
    }
}
