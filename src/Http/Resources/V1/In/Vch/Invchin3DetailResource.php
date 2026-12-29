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
 * Shape JSON cho một dòng chi tiết phiếu xuất điều chuyển `InCt3`.
 */
final class Invchin3DetailResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'stt_rec0'  => $this->str('stt_rec0'),
            'ma_vt'     => $this->str('ma_vt'),
            'ten_vt'    => $this->str('ten_vt'),
            'dvt'       => $this->str('dvt'),
            // Task 605 — lưới chi tiết 11 cột theo ảnh SimbaERP.
            'ma_khox'   => $this->str('ma_khox'),
            'ten_khox'  => $this->str('ten_khox'),
            'ma_khon'   => $this->str('ma_khon'),
            'ten_khon'  => $this->str('ten_khon'),
            'so_luong'  => $this->num('so_luong'),
            'gia'       => $this->num('gia'),
            'tien'      => $this->num('tien'),
            'tk_no'     => $this->str('tk_no'),
            'tk_vt'     => $this->str('tk_vt'),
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

    private function raw(string $key): mixed
    {
        $row = $this->resource;

        if (\is_array($row)) {
            return $row[$key] ?? $row[strtoupper($key)] ?? null;
        }

        return $row->{$key} ?? $row->{strtoupper($key)} ?? null;
    }
}
