<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-11
 */

namespace Diepxuan\Catalog\Http\Resources\V1\So\Dict;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho một phân loại khách hàng `ArDmPlKh`.
 *
 * `loai` trả về **số nguyên** để app dễ so sánh, dù cột là NVARCHAR(1).
 * Kèm `key` = `{ma_plkh}-{loai}` — dùng trực tiếp cho URL chi tiết vì khoá
 * chính là composite 3 cột.
 */
final class ArdmplkhResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $maPlkh = (string) $this->raw('ma_plkh');
        $loai   = (string) $this->raw('loai');

        return [
            'ma_plkh'  => $maPlkh,
            'ten_plkh' => $this->str('ten_plkh'),
            'loai'     => (int) $loai,
            'key'      => $maPlkh . '-' . $loai,
            'ksd'      => $this->bool('ksd'),

            // 4 cột audit bổ sung theo ảnh SimbaERP (task 543).
            'cdate' => $this->raw('cdate'),
            'cuser' => $this->str('cuser'),
            'ldate' => $this->raw('ldate'),
            'luser' => $this->str('luser'),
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
