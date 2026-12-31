<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\Co\Proc;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Phát sinh lũy kế COLK — field tường minh (task 532).
 */
final class ColkResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $r = $this->resource;
        $get = static fn (string $k): mixed => is_array($r) ? ($r[$k] ?? null) : ($r->{$k} ?? null);

        return [
            'thang'     => $get('thang'),
            'nam'       => $get('nam'),
            'ma_spct'   => $get('ma_spct'),
            'tk'        => $get('tk'),
            'tk_du'     => $get('tk_du'),
            'ps_no'     => $get('ps_no'),
            'ps_no_nt'  => $get('ps_no_nt'),
            'ps_co'     => $get('ps_co'),
            'ps_co_nt'  => $get('ps_co_nt'),
        ];
    }
}
