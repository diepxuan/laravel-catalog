<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\Co\Rpt;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho một dòng báo cáo `Corptgt03182502`.
 *
 * Báo cáo trả cột động từ SP — pass-through toàn bộ cột (client dựng bảng).
 */
final class Corptgt03182502Resource extends JsonResource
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
