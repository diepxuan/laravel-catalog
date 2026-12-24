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
 * Shape JSON cho một phiếu xuất trả lại `PoPh5` (header).
 *
 * Lưu ý web: `ten_kh_vat` fallback `ten_kh` (`$item->ten_kh_vat ?? $item->ten_kh`).
 */
final class Povchpo5Resource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'stt_rec'    => $this->str('stt_rec'),
            'ma_ct'      => $this->str('ma_ct'),
            'so_ct'      => $this->str('so_ct'),
            'so_hd'      => $this->str('so_hd'),
            'ngay_ct'    => $this->date('ngay_ct'),
            'ma_kh'      => $this->str('ma_kh'),
            // Web fallback ten_kh_vat -> ten_kh (nguoc lai voi SO4).
            'ten_kh_vat' => $this->str('ten_kh_vat') ?? $this->str('ten_kh'),
            'dien_giai'  => $this->str('dien_giai'),

            // Tổng tiền
            't_tien' => $this->num('t_tien'),
            't_thue' => $this->num('t_thue'),
            't_tt'   => $this->num('t_tt'),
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
