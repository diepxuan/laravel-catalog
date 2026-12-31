<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\Fa\Vch;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Tạm ngừng khấu hao FaThoiKHTS (DungKH) — field tường minh + key composite.
 */
final class FathoikhtsEditResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $r = $this->resource;
        $get = static fn (string $k): mixed => is_array($r) ? ($r[$k] ?? null) : ($r->{$k} ?? null);

        $maTs = (string) $get('ma_ts');
        $ngayDungKh = substr((string) $get('ngay_dung_kh'), 0, 10);

        return [
            'key'           => "{$maTs}::{$ngayDungKh}",
            'ma_cty'        => $get('ma_cty'),
            'ma_ts'         => $maTs,
            'ten_ts'        => $get('ten_ts'),
            'ngay_dung_kh'  => $get('ngay_dung_kh'),
            'ngay_kh_lai'   => $get('ngay_kh_lai'),
            'dien_giai'     => $get('dien_giai'),
            'cdate'         => $get('cdate'),
            'cuser'         => $get('cuser'),
            'ldate'         => $get('ldate'),
            'luser'         => $get('luser'),
        ];
    }
}
