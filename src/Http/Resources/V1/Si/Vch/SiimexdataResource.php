<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\Si\Vch;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho một dòng cấu hình chuyển số liệu (`asSiGetImExDataInfo`).
 */
final class SiimexdataResource extends JsonResource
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
