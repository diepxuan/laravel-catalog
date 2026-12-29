<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\Ca\Rpt;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho một dòng báo cáo sổ chi tiết tiền vay `Carpttmnh06`.
 *
 * Task 615: bộ lọc VND/Ngoại tệ; dòng Dư đầu sentinel 1900-01-01 -> ' / / '.
 */
final class Carpttmnh06Resource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $row = $this->resource;
        $data = \is_array($row) ? $row : get_object_vars($row);

        // SP TMNH06 tra key thuong (ngay_ct/ngay_lct); cac report TMNH khac tra Hoa.
        $ngayCtRaw = $data['Ngay_ct'] ?? $data['ngay_ct'] ?? null;
        $ngayLctRaw = $data['Ngay_lct'] ?? $data['ngay_lct'] ?? null;
        $data['dien_giai'] = $data['dien_giai'] ?? $data['Dien_giai'] ?? null;
        $data['ma_nt'] = $data['ma_nt'] ?? $data['Ma_nt'] ?? null;

        foreach ([['raw' => $ngayCtRaw, 'dst' => 'ngay_ct_dmy'], ['raw' => $ngayLctRaw, 'dst' => 'ngay_lct_dmy']] as $item) {
            $raw = $item['raw'];
            $dst = $item['dst'];
            if (null === $raw || '' === (string) $raw) {
                $data[$dst] = null;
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
