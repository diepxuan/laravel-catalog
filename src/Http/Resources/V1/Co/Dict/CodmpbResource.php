<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Resources\V1\Co\Dict;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho một bút toán phân bổ tự động `CoDmPb`.
 *
 * Gom theo nhóm: định danh → tài khoản/số CT → tiền phân bổ → cờ tiêu thức.
 */
final class CodmpbResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'       => $this->raw('id'),
            'moduleid' => $this->str('moduleid'),
            'stt'      => $this->raw('stt'),
            'ten_bt'   => $this->str('ten_bt'),
            'loai_pb'  => $this->str('loai_pb'),

            // Tài khoản phân bổ + số chứng từ
            'tk_pb' => $this->str('tk_pb'),
            'so_ct' => $this->str('so_ct'),

            // Tiền phân bổ
            'tien_pb'    => $this->num('tien_pb'),
            'tien_pb_nt' => $this->num('tien_pb_nt'),

            // Tiêu thức phân bổ (BIT)
            'theo' => [
                'spct' => $this->bool('theospct'),
                'bp'   => $this->bool('TheoBP'),
                'tkdu' => $this->bool('TheoTKDU'),
                'lo'   => $this->bool('TheoLO'),
                'hd'   => $this->bool('TheoHD'),
            ],

            'ksd' => $this->bool('ksd'),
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
