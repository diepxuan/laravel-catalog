<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Resources\V1\In\Vch;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho một phiếu xuất điều chuyển `InPh3` (header).
 *
 * `stt_rec` là ID duy nhất — dùng cho `/invchin3/{stt_rec}/details`.
 */
final class Invchin3Resource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'stt_rec'   => $this->str('stt_rec'),
            'ma_ct'     => $this->str('ma_ct'),
            'so_ct'     => $this->str('so_ct'),
            'ngay_ct'   => $this->date('ngay_ct'),
            'ma_kh'     => $this->str('ma_kh'),
            'ten_kh'    => $this->str('ten_kh'),
            'dien_giai' => $this->str('dien_giai'),

            // Tổng
            't_so_luong' => $this->num('t_so_luong'),
            't_tien'     => $this->num('t_tien'),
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
