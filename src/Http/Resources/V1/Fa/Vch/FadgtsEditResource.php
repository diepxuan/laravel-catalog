<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\Fa\Vch;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Thay đổi nguyên giá TSCĐ FaDgts (DMTS1) — field tường minh + key composite.
 */
final class FadgtsEditResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $r = $this->resource;
        $get = static fn (string $k): mixed => is_array($r) ? ($r[$k] ?? null) : ($r->{$k} ?? null);

        $maTs = (string) $get('ma_ts');
        $tgng = (string) $get('ma_ts_tgng');

        return [
            'key'        => "{$maTs}::{$tgng}",
            'ma_cty'     => $get('ma_cty'),
            'ma_ts'      => $maTs,
            'ten_ts'     => $get('ten_ts'),
            'ma_ts_tgng' => $tgng,
            'dien_giai'  => $get('dien_giai'),
            'tang_giam'  => $get('tang_giam'),
            'ma_ldtg'    => $get('ma_ldtg'),
            'so_ct'      => $get('so_ct'),
            'ngay_ct'    => $get('ngay_ct'),
            'ngay_tg'    => $get('ngay_tg'),
            'so_luong'   => $get('so_luong'),
            'st_kh'      => $get('st_kh'),
            'tl_kh'      => $get('tl_kh'),
            't_ng_gia'   => $get('t_ng_gia'),
            't_gt_kh'    => $get('t_gt_kh'),
            't_gt_cl'    => $get('t_gt_cl'),
            't_kh_th'    => $get('t_kh_th'),
            'sua_kh'     => $get('sua_kh'),
            'is_giam'    => $get('is_giam'),
            'cdate'      => $get('cdate'),
            'cuser'      => $get('cuser'),
            'ldate'      => $get('ldate'),
            'luser'      => $get('luser'),
        ];
    }
}
