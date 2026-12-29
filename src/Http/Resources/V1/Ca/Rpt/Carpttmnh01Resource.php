<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\Ca\Rpt;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho một dòng báo cáo tiền mặt `Carpttmnh01`.
 *
 * Báo cáo trả cột động từ SP — pass-through toàn bộ cột.
 */
final class Carpttmnh01Resource extends JsonResource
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

        // Task 613 — dong "Du dau" cua asCARptTMNH01 tra Ngay_lct = 1900-01-01;
        // web hien ' / / ' (giong ngayCt). API tra cung sentinel + ngay format.
        $raw = $data['Ngay_lct'] ?? $data['ngay_lct'] ?? null;
        if (null !== $raw && '' !== (string) $raw) {
            try {
                $date = \Illuminate\Support\Carbon::parse((string) $raw);
                $isSentinel = $date->isSameDay(\Illuminate\Support\Carbon::create(1900, 1, 1));
                $data['ngay_lct_dmy'] = $isSentinel ? ' / / ' : $date->format('d/m/Y');
            } catch (\Throwable) {
                $data['ngay_lct_dmy'] = null;
            }
        }

        return $data;
    }
}
