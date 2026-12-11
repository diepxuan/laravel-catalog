<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-11
 */

namespace Diepxuan\Catalog\Http\Resources\V1\In\Dict;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho một vật tư `InDmVt`.
 *
 * Gom theo nhóm để app map vào form: cơ bản → đơn vị → tồn kho → tài khoản
 * → thuế → phân nhóm → nhà sản xuất.
 */
final class IndmvtResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'ma_vt'   => $this->str('ma_vt'),
            'ten_vt'  => $this->str('ten_vt'),
            'loai'    => $this->str('loai'),
            'part_no' => $this->str('part_no'),
            'dvt'     => $this->str('dvt'),

            'quy_doi' => [
                'dvt_ban'   => $this->str('dvt_ban'),
                'hs_dvtban' => $this->num('hs_dvtban'),
                'dvt_mua'   => $this->str('dvt_mua'),
                'hs_dvtmua' => $this->num('hs_dvtmua'),
                'dvdg'      => $this->str('dvdg'),
            ],

            'ton_kho' => [
                'ton_kho' => $this->num('ton_kho'),
                'gia_ton' => $this->num('gia_ton'),
                'sl_min'  => $this->num('sl_min'),
                'sl_max'  => $this->num('sl_max'),
            ],

            'tai_khoan' => [
                'vt'   => $this->str('tk_vt'),
                'dt'   => $this->str('tk_dt'),
                'dtnb' => $this->str('tk_dtnb'),
                'gv'   => $this->str('tk_gv'),
                'tl'   => $this->str('tk_tl'),
                'ck'   => $this->str('tk_ck'),
            ],

            'thue' => [
                'ma_thue' => $this->str('ma_thue'),
                'tinh_gt' => $this->bool('tinh_gt'),
                'ts_nk'   => $this->num('ts_nk'),
                'ts_gtgt' => $this->num('ts_gtgt'),
                'ts_xk'   => $this->num('ts_xk'),
                'ts_ttdb' => $this->num('ts_ttdb'),
            ],

            'phan_nhom' => [
                'ma_nhvt'  => $this->str('ma_nhvt'),
                'ma_nhvat' => $this->str('ma_nhvat'),
            ],

            'kho' => [
                'ma_kho'   => $this->str('ma_kho'),
                'ma_vitri' => $this->str('ma_vitri'),
                'co_ct'    => $this->bool('co_ct'),
            ],

            'nha_sx'  => $this->str('nha_sx'),
            'nha_pp'  => $this->str('nha_pp'),
            'nuoc_sx' => $this->str('nuoc_sx'),
            'ghi_chu' => $this->str('ghi_chu'),
            'ksd'     => $this->bool('ksd'),
        ];
    }

    private function str(string $key): ?string
    {
        $value = $this->raw($key);

        return null === $value ? null : (string) $value;
    }

    private function num(string $key): float
    {
        $value = $this->raw($key);

        return null === $value || '' === $value ? 0.0 : (float) $value;
    }

    private function bool(string $key): bool
    {
        $value = $this->raw($key);

        if (null === $value) {
            return false;
        }

        return !\in_array((string) $value, ['0', '', 'false'], true);
    }

    private function raw(string $key): mixed
    {
        $row = $this->resource;

        if (\is_array($row)) {
            return $row[$key] ?? $row[strtoupper($key)] ?? null;
        }

        return $row->{$key} ?? $row->{strtoupper($key)} ?? null;
    }
}
