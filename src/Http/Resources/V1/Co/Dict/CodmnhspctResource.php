<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\Co\Dict;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho nhóm công trình `CoDmNhspct` — khai báo tường minh field.
 */
final class CodmnhspctResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $r = $this->resource;
        $get = static fn (string $k): mixed => is_array($r) ? ($r[$k] ?? null) : ($r->{$k} ?? null);

        return [
            'ma_nhspct' => $get('ma_nhspct'),
            'ten_nhspct' => $get('ten_nhspct'),
            'cap'       => $get('cap'),
            'stt_nhom'  => $get('stt_nhom'),
            'nhom_me'   => $get('nhom_me'),
            'ghi_chu'   => $get('ghi_chu'),
            'cong_sl'   => $get('cong_sl'),
            'ksd'       => $get('ksd'),
        ];
    }
}
