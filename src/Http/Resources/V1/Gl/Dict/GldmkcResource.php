<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Resources\V1\Gl\Dict;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho một bút toán kết chuyển `GlDmKc`.
 *
 * Gom theo nhóm: thông tin → tài khoản → điều kiện kết chuyển → cờ.
 * `kc_*` là các cờ BIT cho biết bút toán áp cho những gì.
 */
final class GldmkcResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id'       => $this->raw('id'),
            'moduleid' => $this->str('moduleid'),
            'stt'      => $this->str('stt'),
            'ten_bt'   => $this->str('ten_bt'),
            'tag'      => $this->str('tag'),

            // Tài khoản
            'tk'    => $this->str('tk'),
            'tk_du' => $this->str('tk_du'),

            // Loại kết chuyển
            'loai_kc'  => $this->str('loai_kc'),
            'ten_loai' => $this->str('ten_loai'),

            // Điều kiện kết chuyển (BIT)
            'kc' => [
                'bp'    => $this->bool('kc_bp'),
                'hd'    => $this->bool('kc_hd'),
                'spct'  => $this->bool('kc_spct'),
                'phi'   => $this->bool('kc_phi'),
                'lo'    => $this->bool('kc_lo'),
                'dt_ps' => $this->bool('kc_dt_ps'),
            ],

            // Chứng từ
            'so_ct'   => $this->str('so_ct'),
            'stt_seq' => $this->str('stt_seq'),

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
