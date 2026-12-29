<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\So\Vch;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho Sovchso3DetailResource (SO3 hoá đơn bán hàng).
 */
final class Sovchso3DetailResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $row = $this->resource;

        if (is_array($row)) {
            return $row;
        }

        return get_object_vars($row);
    }
}
