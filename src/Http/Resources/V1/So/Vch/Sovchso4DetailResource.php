<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Resources\V1\So\Vch;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho một dòng chi tiết phiếu nhập hàng bán bị trả lại `SoCt4`.
 */
final class Sovchso4DetailResource extends JsonResource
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
            // Task 599 — lưới chi tiết 15 cột theo ảnh SimbaERP.
            'ma_kho'    => $this->str('ma_kho'),
            'ten_kho'   => $this->str('ten_kho'),
            'ton_kho'   => $this->num('ton_kho'),
            'so_luong'  => $this->num('so_luong'),
            // Giá/Tiền bán nằm ở gia2/tien2 (gia/tien là giá vốn — task 599).
            'gia'       => $this->num('gia2', $this->num('gia')),
            'tien'      => $this->num('tien2', $this->num('tien')),
            'tl_ck'     => $this->num('tl_ck'),
            'tien_ck'   => $this->num('tien_ck'),
            'ts_gtgt'   => $this->num('ts_gtgt'),
            'thue_gtgt' => $this->num('thue_gtgt'),
            'tk_gv'     => $this->str('tk_gv'),
            'ten_tk_gv' => $this->str('ten_tk_gv'),
            'ma_nvkd'   => $this->str('ma_nvkd'),
            'ten_nvkd'  => $this->str('ten_nvkd'),
        ];
    }

    private function str(string $key): ?string
    {
        $value = $this->raw($key);

        return null === $value ? null : (string) $value;
    }

    private function num(string $key, ?float $default = null): float
    {
        $value = $this->raw($key);

        if (null === $value || '' === $value) {
            return $default ?? 0.0;
        }

        return (float) $value;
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
