<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\Po\Vch;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Phiếu bù trừ công nợ phải trả AP4 — field tường minh (task 509).
 */
final class Apvchap4Resource extends JsonResource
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
            'trang_thai' => $get('trang_thai'),
        ];
    }
}
