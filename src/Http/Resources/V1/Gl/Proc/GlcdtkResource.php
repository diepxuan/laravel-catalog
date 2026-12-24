<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Resources\V1\Gl\Proc;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho một dòng số dư đầu kỳ tài khoản `GlCdTk`.
 *
 * `du_no`/`du_co` (nội tệ) + `du_no_nt`/`du_co_nt` (ngoại tệ).
 */
final class GlcdtkResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'tk'     => $this->str('tk'),
            'ten_tk' => $this->str('ten_tk'),
            'ma_nt'  => $this->str('ma_nt'),

            // Số dư đầu kỳ (nội tệ)
            'du_no' => $this->num('du_no'),
            'du_co' => $this->num('du_co'),

            // Số dư đầu kỳ (ngoại tệ)
            'du_no_nt' => $this->num('du_no_nt'),
            'du_co_nt' => $this->num('du_co_nt'),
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
