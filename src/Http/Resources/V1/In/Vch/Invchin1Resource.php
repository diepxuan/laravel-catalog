<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\In\Vch;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Phiếu nhập kho IN1 — field tường minh (task 103).
 */
final class Invchin1Resource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $r = $this->resource;
        $get = static fn (string $k): mixed => is_array($r) ? ($r[$k] ?? null) : ($r->{$k} ?? null);

        return [
            'stt_rec'     => $get('stt_rec'),
            'ma_ct'       => $get('ma_ct'),
            'so_ct'       => $get('so_ct'),
            'ngay_ct'     => $get('ngay_ct') ? substr((string) $get('ngay_ct'), 0, 10) : null,
            'ma_kh'       => $get('ma_kh'),
            'ten_kh'      => $get('ten_kh'),
            'dien_giai'   => $get('dien_giai'),
            't_so_luong'  => $get('t_so_luong'),
            't_tien'      => $get('t_tien'),
        ];
    }
}
