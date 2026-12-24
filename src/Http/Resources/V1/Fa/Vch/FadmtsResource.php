<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Resources\V1\Fa\Vch;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho một tài sản cố định `FaDmTs`.
 *
 * SP trả ~60 cột; Resource chọn các cột web hiển thị + nhóm tài khoản để app
 * dùng được mà không phình payload.
 */
final class FadmtsResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'ma_ts'  => $this->str('ma_ts'),
            'ten_ts' => $this->str('ten_ts'),
            'dvt'    => $this->str('dvt'),

            'so_luong' => $this->num('so_luong'),

            // Nguồn gốc
            'nha_cc'  => $this->str('nha_cc'),
            'nuoc_sx' => $this->str('nuoc_sx'),
            'nam_sx'  => $this->str('nam_sx'),

            // Đưa vào sử dụng
            'ngay_dvsd' => $this->date('ngay_dvsd'),

            // Phân bổ
            'ma_bpsd'  => $this->str('ma_bpsd'),
            'ma_spct'  => $this->str('ma_spct'),
            'ma_phi'   => $this->str('ma_phi'),
            'cong_suat' => $this->str('cong_suat'),

            // Tài khoản
            'tai_khoan' => [
                'ts' => $this->str('tk_ts'),
                'kh' => $this->str('tk_kh'),
                'cp' => $this->str('tk_cp'),
            ],

            'ksd' => $this->bool('ksd'),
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

    private function date(string $key): ?string
    {
        $value = $this->raw($key);

        if (null === $value || '' === $value) {
            return null;
        }

        if ($value instanceof \DateTimeInterface) {
            return $value->format('Y-m-d');
        }

        $s = (string) $value;

        return \strlen($s) >= 10 ? substr($s, 0, 10) : $s;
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
