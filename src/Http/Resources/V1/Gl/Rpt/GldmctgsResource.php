<?php

declare(strict_types=1);

/*
 * @copyright  © 2019 Dxvn, Inc.
 *
 * @author     Tran Ngoc Duc <ductn@diepxuan.com>
 *
 * @lastupdate 2026-12-12
 */

namespace Diepxuan\Catalog\Http\Resources\V1\Gl\Rpt;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho một dòng KHAI BÁO CÁCH ĐÁNH CHỨNG TỪ GHI SỔ `GlDmCtgs`.
 *
 * Báo cáo trả cột từ SP; Resource giữ nguyên các cột chính và nhóm cờ.
 */
final class GldmctgsResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'tag'      => $this->str('tag'),
            'ma_cty'   => $this->str('ma_cty'),
            'ma_ct'    => $this->str('ma_ct'),
            'tk'       => $this->str('tk'),
            'ten_tk'   => $this->str('ten_tk'),
            'ten_ctgs' => $this->str('ten_ctgs'),
            'so_hieu'  => $this->str('so_hieu'),
            'ngay'     => $this->date('ngay'),
            'stt'      => $this->str('stt'),
            'ksd'      => $this->bool('ksd'),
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
