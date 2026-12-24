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
 * Shape JSON cho một phiếu kế toán `GlPh1` (header).
 *
 * `stt_rec` là ID duy nhất của phiếu — dùng cho `/glvchgl1/{stt_rec}/details`.
 */
final class Glvchgl1Resource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'stt_rec' => $this->str('stt_rec'),
            'ma_ct'   => $this->str('ma_ct'),
            'so_ct'   => $this->str('so_ct'),
            'ngay_ct' => $this->date('ngay_ct'),
            'ma_nt'   => $this->str('ma_nt'),

            // Tổng tiền
            't_tien'     => $this->num('t_tien'),
            't_thue_vao' => $this->num('t_thue_vao'),
            't_thue_ra'  => $this->num('t_thue_ra'),
            't_tt'       => $this->num('t_tt'),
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

        $s = (string) $value;

        return \strlen($s) >= 10 ? substr($s, 0, 10) : $s;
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
