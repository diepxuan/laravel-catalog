<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\Gl\Rpt;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho một dòng báo cáo `Glrptf5nkc07` (F5 Sổ chữ T một tài khoản).
 *
 * Báo cáo trả cột động từ SP — pass-through toàn bộ cột.
 */
final class Glrptf5nkc07Resource extends JsonResource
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
