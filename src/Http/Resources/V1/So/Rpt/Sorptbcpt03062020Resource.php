<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\So\Rpt;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho một dòng báo cáo `Sorptbcpt03062020`.
 *
 * Báo cáo trả cột động từ SP — pass-through toàn bộ cột (client dựng bảng).
 */
final class Sorptbcpt03062020Resource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $row = $this->resource;

        if (\is_array($row)) {
            return $row;
        }

        return get_object_vars($row);
    }
}
