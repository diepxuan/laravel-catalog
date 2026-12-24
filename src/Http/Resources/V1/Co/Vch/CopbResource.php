<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Resources\V1\Co\Vch;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho một dòng phân bổ chi phí `CoDmPb`.
 *
 * Gom theo nhóm: kỳ → tài khoản nhận phân bổ → đối tượng được phân bổ → hệ số
 * và tiền nhận.
 */
final class CopbResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->raw('id'),

            // Kỳ phân bổ
            'thang' => $this->str('thang'),
            'nam'   => $this->str('nam'),

            // Tài khoản nhận phân bổ
            'tk_nhan_pb' => $this->str('tk_nhan_pb'),
            'ten_tk'     => $this->str('ten_tk'),

            // Đối tượng được phân bổ
            'ma_spct'  => $this->str('ma_spct'),
            'ten_spct' => $this->str('ten_spct'),
            'ma_bp'    => $this->str('ma_bp'),
            'ten_bp'   => $this->str('ten_bp'),

            // Kết quả phân bổ
            'he_so'     => $this->num('he_so'),
            'tien_nhan' => $this->num('tien_nhan'),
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
