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
 * Shape JSON cho một header định mức nguyên vật liệu `CoDmBom`.
 *
 * Detail (danh sách vật tư) nằm ở `CodmbomctResource` — tách riêng để app
 * không phải tải toàn bộ vật tư khi chỉ cần danh sách định mức.
 */
final class CodmbomResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'ma_spct'       => $this->str('ma_spct'),
            'ten_spct'      => $this->str('ten_spct'),
            'ngay1'         => $this->date('ngay1'),
            'ngay2'         => $this->date('ngay2'),
            'don_gia_luong' => $this->num('don_gia_luong'),
            'ghi_chu'       => $this->str('ghi_chu'),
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

        $timestamp = strtotime((string) $value);

        return false === $timestamp ? null : date('Y-m-d', $timestamp);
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
