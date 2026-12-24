<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\So\Dict;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho một hình thức thanh toán `SiDmHttt`.
 */
final class SodmhtttResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'ma_httt'          => $this->str('ma_httt'),
            'ten_httt'         => $this->str('ten_httt'),
            'tk'               => $this->str('tk'),
            'tk_thue_gtgt_ban' => $this->str('tk_thue_gtgt_ban'),
            'tk_thue_gtgt_mua' => $this->str('tk_thue_gtgt_mua'),
            'ksd'              => $this->bool('ksd'),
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
