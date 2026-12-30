<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\So\Dict;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho giá bán `SoDmGiaBan` — khai báo tường minh field + key composite.
 */
final class SodmgiabanResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $r = $this->resource;
        $get = static fn (string $k): mixed => is_array($r) ? ($r[$k] ?? null) : ($r->{$k} ?? null);

        $maVt = (string) $get('ma_vt');
        $ngayAd = substr((string) $get('ngay_ad'), 0, 10);
        $maNt = (string) $get('ma_nt');

        return [
            'key'      => "{$maVt}::{$ngayAd}::{$maNt}",
            'ma_vt'    => $get('ma_vt'),
            'ngay_ad'  => $get('ngay_ad'),
            'ma_nt'    => $get('ma_nt'),
            'gia_nt2'  => $get('gia_nt2'),
        ];
    }
}
