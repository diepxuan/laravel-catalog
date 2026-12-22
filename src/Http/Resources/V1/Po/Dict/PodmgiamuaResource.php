<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Resources\V1\Po\Dict;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho một dòng giá mua `PoDmGiaMua`.
 *
 * `key` = `{ma_vt}::{ngay_ad}::{ma_nt}` — dùng trực tiếp cho URL chi tiết
 * (khoá chính composite 4 cột gồm cả `ma_cty`, lấy từ header/session).
 */
final class PodmgiamuaResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $maVt = (string) $this->raw('ma_vt');
        $ngayAd = $this->date('ngay_ad');
        $maNt = (string) $this->raw('ma_nt');

        return [
            'ma_vt'   => $maVt,
            'ten_vt'  => $this->str('ten_vt'),
            'dvt'     => $this->str('dvt'),
            'ngay_ad' => $ngayAd,
            'ma_nt'   => $maNt,
            'gia_nt0' => $this->num('gia_nt0'),
            'key'     => $maVt . '::' . $ngayAd . '::' . $maNt,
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

        // Web cat chuoi 10 ky tu: substr((string) $item->ngay_ad, 0, 10)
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
