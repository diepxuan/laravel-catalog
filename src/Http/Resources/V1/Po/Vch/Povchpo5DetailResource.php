<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Resources\V1\Po\Vch;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho một dòng chi tiết phiếu xuất trả lại `PoCt5`.
 *
 * Có thêm `thue_gtgt` (khác SO4/IN3).
 */
final class Povchpo5DetailResource extends JsonResource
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
            // Task 602 — lưới chi tiết 17 cột theo ảnh SimbaERP.
            'ma_kho'    => $this->str('ma_kho'),
            'ton_kho'   => $this->num('ton_kho'),
            'so_luong'  => $this->num('so_luong'),
            'gia'       => $this->num('gia'),
            'tien'      => $this->num('tien'),
            'ts_gtgt'   => $this->num('ts_gtgt'),
            'thue_gtgt' => $this->num('thue_gtgt'),
            'ma_lo'     => $this->str('ma_lo'),
            'ma_hd'     => $this->str('ma_hd'),
            'ma_bp'     => $this->str('ma_bp'),
            'ma_phi'    => $this->str('ma_phi'),
            'ma_spct'   => $this->str('ma_spct'),
            'so_pn'     => $this->str('so_pn'),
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
