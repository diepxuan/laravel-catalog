<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\Fa\Dict;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho một nhóm tài sản `FaDmNhts`.
 */
final class FadmnhtsResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'ma_cty'   => $this->str('ma_cty'),
            'ma_nhts'  => $this->str('ma_nhts'),
            'loai_nh'  => $this->str('loai_nh'),
            'ten_nhts' => $this->str('ten_nhts'),
            'ksd'      => $this->bool('ksd'),
            'cdate'    => $this->str('cdate'),
            'cuser'    => $this->str('cuser'),
            'ldate'    => $this->str('ldate'),
            'luser'    => $this->str('luser'),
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
