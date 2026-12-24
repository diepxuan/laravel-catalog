<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\In\Rpt;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho một dòng báo cáo chi tiết vật tư 01 (`asINRptCTVT01`).
 */
final class Inrptctvt01Resource extends JsonResource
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
