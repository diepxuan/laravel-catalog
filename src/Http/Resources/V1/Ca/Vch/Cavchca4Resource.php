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
            $data = $row;
        } else {
            $data = get_object_vars($row);
        }

        // Task 612: SP asGLRptNKC03 tra tk_no/tk_co; web GlCt accessor map
        // tk = tk_no, tk_du = tk_co. API bo sung aliases de doi xung.
        $data['tk']    = $data['tk'] ?? $data['tk_no'] ?? null;
        $data['tk_du'] = $data['tk_du'] ?? $data['tk_co'] ?? null;

        return $data;
    }
}
