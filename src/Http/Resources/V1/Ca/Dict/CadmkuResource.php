<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-10
 */

namespace Diepxuan\Catalog\Http\Resources\V1\Ca\Dict;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho một khế ước `CADMKU`.
 *
 * Gom theo nhóm nghiệp vụ để app dễ map vào form: thông tin khế ước → tài sản
 * → tài khoản → số tiền → phương thức trả.
 */
final class CadmkuResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'ma_ku'  => $this->str('ma_ku'),
            'ten_ku' => $this->str('ten_ku'),
            'so_ku'  => $this->str('so_ku'),

            // Ngày tháng
            'ngay_vay'   => $this->date('ngay_vay'),
            'ngay_ky'    => $this->date('ngay_ky'),
            'ngay_dh'    => $this->date('ngay_dh'),
            'ngay_ngung' => $this->date('ngay_ngung'),
            'thoi_han'   => $this->str('thoi_han'),
            'ma_hd'      => $this->str('ma_hd'),

            // Tài sản gắn kèm
            'tai_san' => [
                'ma_tscd'    => $this->str('ma_tscd'),
                'ten_tscd'   => $this->str('ten_tscd'),
                'ma_nh'      => $this->str('ma_nh'),
                'ma_loai'    => $this->str('ma_loai'),
                'nguyen_gia' => $this->num('nguyen_gia'),
                'ty_le_kh'   => $this->num('ty_le_kh'),
                'so_kh_thang' => $this->num('so_kh_thang'),
                'gia_tri_ha' => $this->num('gia_tri_ha'),
                'ngay_mua'   => $this->date('ngay_mua'),
                'ngay_sd'    => $this->date('ngay_sd'),
            ],

            // Tài khoản hạch toán
            'tai_khoan' => [
                'nguyen_gia' => $this->str('tk_nguyen_gia'),
                'khau_hao'   => $this->str('tk_kh'),
                'chi_phi'    => $this->str('tk_cp'),
                'chi_phi_pt' => $this->str('tk_cp_pt'),
                'vay'        => $this->str('tk_vay'),
            ],

            // Số tiền / lãi
            'tien' => [
                'ma_nt'    => $this->str('ma_nt'),
                'tien_nt'  => $this->num('tien_nt'),
                'tien'     => $this->num('tien'),
                'lai_suat' => $this->num('lai_suat'),
                'ls_qh'    => $this->num('ls_qh'),
            ],

            // Phương thức trả
            'tra' => [
                'tinh_theo'   => $this->str('tinh_theo'),
                'phuong_phap' => $this->str('phuong_phap'),
                'ky_tt_goc'   => $this->str('ky_tt_goc'),
                'ky_tt_lai'   => $this->str('ky_tt_lai'),
            ],

            'dien_giai' => $this->str('dien_giai'),
            'ghi_chu'   => $this->str('ghi_chu'),
            'ksd'       => $this->bool('ksd'),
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

    private function date(string $key): ?string
    {
        $value = $this->raw($key);

        if (null === $value || '' === $value) {
            return null;
        }

        // SQL Server trả DateTime object — chuẩn hoá về Y-m-d cho app.
        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d');
        }

        $timestamp = strtotime((string) $value);

        return false === $timestamp ? null : date('Y-m-d', $timestamp);
    }

    private function bool(string $key): bool
    {
        $value = $this->raw($key);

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
