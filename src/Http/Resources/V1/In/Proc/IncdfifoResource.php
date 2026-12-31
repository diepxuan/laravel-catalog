<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\In\Proc;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Tồn kho đầu kỳ NTXT INCDFIFO — field tường minh (task 529).
 */
final class IncdfifoResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $r = $this->resource;
        $get = static fn (string $k): mixed => is_array($r) ? ($r[$k] ?? null) : ($r->{$k} ?? null);

        return [
            'nam'         => $get('nam'),
            'thang'       => $get('thang'),
            'so_ct'       => $get('so_ct'),
            'ngay_ct'     => $get('ngay_ct'),
            'ma_kho'      => $get('ma_kho'),
            'ma_vt'       => $get('ma_vt'),
            'ten_vt'      => $get('ten_vt'),
            'dvt'         => $get('dvt'),
            'so_luong'    => $get('so_luong'),
            'so_luong_qd' => $get('so_luong_qd'),
            'ma_nt'       => $get('ma_nt'),
            'tien'        => $get('tien'),
            'tien_nt'     => $get('tien_nt'),
            'ton_kho'     => (bool) ($get('ton_kho') ?? false),
            'tat_toan'    => (bool) ($get('tat_toan') ?? false),
        ];
    }
}
