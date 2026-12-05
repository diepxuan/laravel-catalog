<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-11-29
 */

namespace Diepxuan\Catalog\Http\Resources\V1\In\Dict;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho một kho hàng — đối xứng với component
 * `Http\Livewire\In\Dict\Indmkho`.
 *
 * VÌ SAO cần Resource thay vì trả raw row của SP:
 * - SP trả tên cột SQL (`ma_kho`, `ten_kho`, `ksd`...) — nếu app đọc trực
 *   tiếp thì khi SP đổi tên cột, app vỡ. Resource là hợp đồng ổn định.
 * - Che cột nội bộ (cdate/cuser/ldate/luser) không cần cho app.
 * - Ép kiểu rõ: `ksd` về bool thay vì "0"/"1" string.
 */
final class IndmkhoResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'ma_kho'     => $this->str('ma_kho'),
            'ten_kho'    => $this->str('ten_kho'),
            'dia_chi'    => $this->str('dia_chi'),
            'dien_thoai' => $this->str('tel'),
            'ksd'        => $this->bool('ksd'),
        ];
    }

    /**
     * Đọc cột, chấp nhận cả hoa/thường — SP SimbaERP không đảm bảo case.
     */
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
