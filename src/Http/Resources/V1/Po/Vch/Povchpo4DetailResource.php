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
 * Shape JSON cho một dòng chi tiết phiếu chi phí mua hàng `PoCt4`.
 *
 * Cột khác các chứng từ khác: `tien0` (thay vì `gia`/`tien`) và `cp` (chi phí).
 */
final class Povchpo4DetailResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'stt_rec0' => $this->str('stt_rec0'),
            'ma_vt'    => $this->str('ma_vt'),
            'ten_vt'   => $this->str('ten_vt'),
            'dvt'      => $this->str('dvt'),
            'so_luong' => $this->num('so_luong'),
            // PoCt4 dung `tien0` + `cp` (khong co gia/tien).
            'tien0'    => $this->num('tien0'),
            'cp'       => $this->num('cp'),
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
