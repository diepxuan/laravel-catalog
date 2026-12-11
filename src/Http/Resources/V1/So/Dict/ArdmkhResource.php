<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-10
 */

namespace Diepxuan\Catalog\Http\Resources\V1\So\Dict;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho một đối tượng `ArDmKh` (khách hàng / nhà cung cấp / nhân viên).
 *
 * VÌ SAO cần Resource: SP trả tên cột SQL; app đọc trực tiếp thì khi SP đổi
 * cột là vỡ. Resource là hợp đồng ổn định, đồng thời ép kiểu và ẩn cột nội bộ
 * (`cdate`, `cuser`, `ldate`, `luser`).
 *
 * Cờ `iskh` / `isncc` / `isnv` trả dạng **boolean** vì chúng độc lập — một đối
 * tượng có thể đồng thời là khách hàng + nhà cung cấp + nhân viên.
 */
final class ArdmkhResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'ma_kh'      => $this->str('ma_kh'),
            'ten_kh'     => $this->str('ten_kh'),
            'dia_chi'    => $this->str('dia_chi'),
            'tel'        => $this->str('tel'),
            'fax'        => $this->str('fax'),
            'email'      => $this->str('email'),
            'home_page'  => $this->str('home_page'),
            'ma_so_thue' => $this->str('ma_so_thue'),
            'nguoi_gd'   => $this->str('nguoi_gd'),

            // Ngân hàng
            'ma_ngh'     => $this->str('ma_ngh'),
            'ten_nh'     => $this->str('ten_nh'),
            'cn_nh'      => $this->str('cn_nh'),
            'so_tk_nh'   => $this->str('so_tk_nh'),
            'tinh_tp_nh' => $this->str('tinh_tp_nh'),

            // Thanh toán / chiết khấu
            'tk'         => $this->str('tk'),
            'ma_tt'      => $this->str('ma_tt'),
            'ma_httt'    => $this->str('ma_httt'),
            'ma_httt_po' => $this->str('ma_httt_po'),
            'gh_no'      => $this->num('gh_no'),
            'han_ck'     => $this->num('han_ck'),
            'tl_ck'      => $this->num('tl_ck'),
            'han_tt'     => $this->num('han_tt'),
            'ls_qh'      => $this->num('ls_qh'),

            // Phân loại / nhóm
            'ma_plkh1'   => $this->str('ma_plkh1'),
            'ma_plkh2'   => $this->str('ma_plkh2'),
            'ma_plkh3'   => $this->str('ma_plkh3'),
            'ma_nhkh'    => $this->str('ma_nhkh'),
            'ghi_chu'    => $this->str('ghi_chu'),

            // Cờ loại đối tượng — độc lập, có thể cùng true
            'is_kh'      => $this->bool('iskh'),
            'is_ncc'     => $this->bool('isncc'),
            'is_nv'      => $this->bool('isnv'),
            'tinh_dt_nb' => $this->bool('tinh_dt_nb'),
            'ksd'        => $this->bool('ksd'),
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
