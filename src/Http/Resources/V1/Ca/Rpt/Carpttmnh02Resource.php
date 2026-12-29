<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\Ca\Rpt;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho một dòng báo cáo tiền mặt `Carpttmnh02`.
 *
 * Báo cáo trả cột động từ SP — pass-through toàn bộ cột.
 */
final class Carpttmnh02Resource extends JsonResource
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

        // Task 614 — dong "Du dau" cua asCARptTMNH02 tra Ngay_ct/ngay_lct =
        // 1900-01-01; web hien ' / / ' (SimbaNumberFormat::formatDate). API
        // bo sung ngay_ct_dmy/ngay_lct_dmy doi xung.
        foreach (['Ngay_ct' => 'ngay_ct_dmy', 'ngay_lct' => 'ngay_lct_dmy'] as $src => $dst) {
            $raw = $data[$src] ?? null;
            if (null === $raw || '' === (string) $raw) {
                continue;
            }
            try {
                $date = \Illuminate\Support\Carbon::parse((string) $raw);
                $data[$dst] = $date->isSameDay(\Illuminate\Support\Carbon::create(1900, 1, 1))
                    ? ' / / '
                    : $date->format('d/m/Y');
            } catch (\Throwable) {
                $data[$dst] = null;
            }
        }

        return $data;
    }
}
