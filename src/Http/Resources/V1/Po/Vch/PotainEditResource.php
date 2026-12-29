<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\Po\Vch;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho bản ghi **hoá đơn GTGT đầu vào** khi thêm/xem (`asGetTain` 1 dòng).
 *
 * Task 589: web `Po\Vch\PotainEdit` thêm màn hình Mới/Xem-Xoá; API trả về 43 field
 * của form edit (cùng bộ field `asInsTaIn` nhận) + `key`.
 */
final class PotainEditResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $row = $this->resource;
        $r = \is_array($row) ? $row : get_object_vars($row);

        $s = static fn (string $k, string $d = ''): string => isset($r[$k]) && '' !== (string) $r[$k] ? (string) $r[$k] : $d;
        $n = static fn (string $k, float $d = 0.0): float => (float) ($r[$k] ?? $d);

        return [
            'key'          => $s('stt_rec'),
            'stt_rec'      => $s('stt_rec'),
            'stt_rec0'     => $s('stt_rec0'),
            'ma_ct'        => $s('ma_ct'),
            'ma_bp'        => $s('ma_bp'),
            'ngay_ct'      => $s('ngay_ct'),
            'so_seri_mhd'  => $s('so_seri_mhd'),
            'ngay_ct0'     => $s('ngay_ct0'),
            'so_ct'        => $s('so_ct'),
            'so_ct0'       => $s('so_ct0'),
            'so_seri0'     => $s('so_seri0'),
            'mau_bc'       => $s('mau_bc'),
            'ma_kh'        => $s('ma_kh'),
            'ten_kh'       => $s('ten_kh'),
            'dia_chi'      => $s('dia_chi'),
            'ma_so_thue'   => $s('ma_so_thue'),
            'ma_vt'        => $s('ma_vt'),
            'ten_vt'       => $s('ten_vt'),
            'so_luong'     => $n('so_luong'),
            'gia_nt'       => $n('gia_nt'),
            'tien_hang_nt' => $n('tien_hang_nt'),
            'thue_nk_nt'   => $n('thue_nk_nt'),
            'thue_ttdb_nt' => $n('thue_ttdb_nt'),
            't_tien_nt'    => $n('t_tien_nt'),
            'thue_suat'    => $n('thue_suat'),
            't_thue_nt'    => $n('t_thue_nt'),
            'ma_nt'        => $s('ma_nt'),
            'ty_gia'       => $n('ty_gia', 1.0),
            'gia'          => $n('gia'),
            'tien_hang'    => $n('tien_hang'),
            'thue_nk'      => $n('thue_nk'),
            'thue_ttdb'    => $n('thue_ttdb'),
            't_tien'       => $n('t_tien'),
            't_thue'       => $n('t_thue'),
            'tk_thue_no'   => $s('tk_thue_no'),
            'tk_du'        => $s('tk_du'),
            'ghi_chu'      => $s('ghi_chu'),
            'ma_spct'      => $s('ma_spct'),
            'ma_lo'        => $s('ma_lo'),
            'vat_nk'       => $s('vat_nk'),
            'stt_rec_pc'   => $s('stt_rec_pc'),
        ];
    }
}
