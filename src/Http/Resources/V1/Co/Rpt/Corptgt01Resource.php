<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\Co\Rpt;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/** Resource `Corptgt01` — cột động từ SP (pass-through, task 344). */
final class Corptgt01Resource extends JsonResource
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
