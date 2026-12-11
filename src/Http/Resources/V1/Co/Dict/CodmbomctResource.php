<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-11
 */

namespace Diepxuan\Catalog\Http\Resources\V1\Co\Dict;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho một dòng detail định mức — vật tư trong `CoDmBomCT`.
 *
 * `vt_chinh` = vật tư chính (BIT). `so_luong` là DECIMAL(19,7) → trả float.
 */
final class CodmbomctResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'ma_spct'  => $this->str('ma_spct'),
            'ma_vt'    => $this->str('ma_vt'),
            'ten_vt'   => $this->str('ten_vt'),
            'dvt'      => $this->str('dvt'),
            'vt_chinh' => $this->bool('vt_chinh'),
            'so_luong' => $this->num('so_luong'),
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
