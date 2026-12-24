<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\Po\Vch;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho một dòng chi tiết đơn đặt hàng mua (`POCT1`).
 */
final class Povchpo1DetailResource extends JsonResource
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
