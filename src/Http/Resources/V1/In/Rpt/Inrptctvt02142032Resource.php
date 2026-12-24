<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\In\Rpt;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho một dòng báo cáo `Inrptctvt02142032`.
 *
 * Báo cáo trả cột động từ SP — pass-through toàn bộ cột (client dựng bảng).
 */
final class Inrptctvt02142032Resource extends JsonResource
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
