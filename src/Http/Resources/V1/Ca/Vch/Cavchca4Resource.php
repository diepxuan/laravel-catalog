<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\Ca\Vch;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho một dòng báo cáo `CAVchCA4` (chứng từ báo nợ).
 */
final class Cavchca4Resource extends JsonResource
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
