<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Resources\V1\Ca\Dict;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho một dòng tỷ giá ngoại tệ `SiDmTgNt`.
 *
 * `key` = `{ma_nt}::{ngay_tg}` — dùng trực tiếp cho URL chi tiết (khoá composite
 * 3 cột gồm cả `ma_cty`, lấy từ header/session).
 */
final class SidmtgntResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $maNt = (string) $this->raw('ma_nt');
        $ngayTg = $this->date('ngay_tg');

        return [
            'ma_nt'   => $maNt,
            'ngay_tg' => $ngayTg,
            'ty_gia'  => $this->num('ty_gia'),
            'key'     => $maNt . '::' . $ngayTg,
        ];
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

        // Web cat chuoi 10 ky tu: substr((string) $item->ngay_tg, 0, 10)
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
