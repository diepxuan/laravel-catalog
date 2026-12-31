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
 * Shape JSON cho một sản phẩm / công trình `CoDmSpct`.
 *
 * `san_pham` = `'1'` (sản phẩm) hoặc `'0'` (công trình) — **NVARCHAR**, trả
 * nguyên chuỗi (không ép boolean) để app dùng trực tiếp làm filter.
 */
final class CodmspctResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'ma_spct'   => $this->str('ma_spct'),
            'ten_spct'  => $this->str('ten_spct'),
            'dvt'       => $this->str('dvt'),
            'ma_nhspct' => $this->str('ma_nhspct'),
            'ten_nhspct' => $this->str('ten_nhspct'),
            'san_pham'  => $this->str('san_pham'),

            // Ngày kết chuyển — chỉ có ở DB, web không hiển thị nhưng app có thể cần
            'ngay_kc' => $this->date('ngay_kc'),
            'ngay_kt' => $this->date('ngay_kt'),

            // Dự toán
            'du_toan'    => $this->num('du_toan'),
            'du_toan_nt' => $this->num('du_toan_nt'),
            'dv_tc'      => $this->str('dv_tc'),

            'ghi_chu' => $this->str('ghi_chu'),
            'ksd'     => $this->bool('ksd'),

            // 4 cột audit bổ sung theo ảnh SimbaERP (task 545).
            'cdate' => $this->date('cdate'),
            'cuser' => $this->str('cuser'),
            'ldate' => $this->date('ldate'),
            'luser' => $this->str('luser'),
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
