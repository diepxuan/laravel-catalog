<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Resources\V1\Gl\Vch;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho một dòng chi tiết phiếu kế toán `GlCt1`.
 *
 * `stt_rec0` = số thứ tự dòng trong phiếu (định danh dòng).
 */
final class Glvchgl1DetailResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'stt_rec'   => $this->str('stt_rec'),
            'stt_rec0'  => $this->str('stt_rec0'),
            'tk'        => $this->str('tk'),
            'tk_cn'     => $this->str('tk_cn'),
            'dien_giai' => $this->str('dien_giai'),
            'ps_no'     => $this->num('ps_no'),
            'ps_co'     => $this->num('ps_co'),
            'ma_nt'     => $this->str('ma_nt'),
            // Task 604 — lưới chi tiết 8 cột theo ảnh SimbaERP.
            'ma_kh'     => $this->str('ma_kh'),
            'ten_kh'    => $this->str('ten_kh'),
            'nh_dk'     => $this->str('nh_dk'),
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
