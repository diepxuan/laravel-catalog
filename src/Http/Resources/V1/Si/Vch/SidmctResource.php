<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Resources\V1\Si\Vch;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho một khai báo màn hình nhập chứng từ `SiDmCt`.
 *
 * Gom theo nhóm: định danh → tài khoản → đánh số chứng từ → cờ điều khiển.
 */
final class SidmctResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'ma_ct'    => $this->str('ma_ct'),
            'phan_he'  => $this->str('phan_he'),
            'ten_ct'   => $this->str('ten_ct'),
            'ma_ct_me' => $this->str('ma_ct_me'),

            // Tài khoản mặc định
            'tai_khoan' => [
                'no' => $this->str('tk_no'),
                'co' => $this->str('tk_co'),
            ],

            // Ngoại tệ / số liên
            'ma_nt'   => $this->str('ma_nt'),
            'so_lien' => $this->str('so_lien'),

            // Đánh số chứng từ
            'stt_nkc'     => $this->str('stt_nkc'),
            'stt_ntxt'    => $this->str('stt_ntxt'),
            'vn_prefix'   => $this->str('vn_prefix'),
            'vn_sequence' => $this->str('vn_sequence'),

            // Điều khiển
            'ct_dc'   => $this->str('ct_dc'),
            'loc_nsd' => $this->str('loc_nsd'),
            'menuid'  => $this->str('menuid'),

            // Cờ nghiệp vụ (BIT)
            'co' => [
                'vv'    => $this->bool('vv'),
                'spct'  => $this->bool('spct'),
                'phi'   => $this->bool('phi'),
                'bp'    => $this->bool('bp'),
                'lo'    => $this->bool('lo'),
                'ph'    => $this->bool('ph'),
                'ct'    => $this->bool('ct'),
                'sd'    => $this->bool('sd'),
                'nxt'   => $this->bool('nxt'),
            ],

            'ksd' => $this->bool('ksd'),
        ];
    }

    private function str(string $key): ?string
    {
        $value = $this->raw($key);

        return null === $value ? null : (string) $value;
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
