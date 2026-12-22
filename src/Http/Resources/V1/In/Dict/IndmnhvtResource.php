<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Resources\V1\In\Dict;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho một nhóm vật tư `InDmNhvt` (phân cấp).
 *
 * Gom theo nhóm: thông tin cơ bản → phân cấp → tài khoản → cờ.
 * `nhom_me` rỗng nghĩa là nhóm gốc (cấp 1).
 */
final class IndmnhvtResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'ma_nhvt'  => $this->str('ma_nhvt'),
            'ten_nhvt' => $this->str('ten_nhvt'),

            // Phân cấp
            'cap'      => (int) ($this->raw('cap') ?? 0),
            'stt_nhom' => $this->str('stt_nhom'),
            'nhom_me'  => $this->str('nhom_me'),

            // Tính chất
            'cong_sl' => $this->bool('cong_sl'),

            // Tài khoản hạch toán
            'tai_khoan' => [
                'vt'   => $this->str('tk_vt'),
                'dt'   => $this->str('tk_dt'),
                'dtnb' => $this->str('tk_dtnb'),
                'gv'   => $this->str('tk_gv'),
                'tl'   => $this->str('tk_tl'),
                'ck'   => $this->str('tk_ck'),
            ],

            'ksd' => $this->bool('ksd'),
        ];
    }

    private function str(string $key): ?string
    {
        $value = $this->raw($key);

        return null === $value ? null : (string) $value;
    }

    private function bool(string $key): bool
    {
        $value = $this->raw($key);

        if (null === $value) {
            // cong_sl default 1 (BIT NOT NULL) — khac voi ksd default 0
            return 'cong_sl' === $key;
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
