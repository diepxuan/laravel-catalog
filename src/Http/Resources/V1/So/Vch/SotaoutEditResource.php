<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\So\Vch;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho bản ghi **hoá đơn đầu ra** khi thêm mới (`asGetTAOUT` 1 dòng).
 *
 * Task 588: web `So\Vch\SotaoutEdit` thêm màn hình Mới/Xoá; API trả về 30 field
 * của form edit (cùng bộ field `asInsTAOUT` nhận) + `key`.
 */
final class SotaoutEditResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $row = $this->resource;

        if (\is_array($row)) {
            $r = $row;
        } else {
            $r = get_object_vars($row);
        }

        $s = static fn (string $k, string $d = ''): string => isset($r[$k]) && '' !== (string) $r[$k] ? (string) $r[$k] : $d;
        $n = static fn (string $k, float $d = 0.0): float => (float) ($r[$k] ?? $d);

        return [
            'key'          => $s('stt_rec'),
            'stt_rec'      => $s('stt_rec'),
            'stt_rec0'     => $s('stt_rec0'),
            'ma_ct'        => $s('ma_ct'),
            'ngay_ct'      => $s('ngay_ct'),
            'thang'        => (int) ($r['thang'] ?? 0),
            'nam'          => (int) ($r['nam'] ?? 0),
            'ngay_lct'     => $s('ngay_lct'),
            'so_ct'        => $s('so_ct'),
            'so_seri'      => $s('so_seri'),
            'so_seri_mhd'  => $s('so_seri_mhd'),
            'ma_kh'        => $s('ma_kh'),
            'ten_kh'       => $s('ten_kh'),
            'dia_chi'      => $s('dia_chi'),
            'ma_so_thue'   => $s('ma_so_thue'),
            'ma_vt'        => $s('ma_vt'),
            'ten_vt'       => $s('ten_vt'),
            'so_luong'     => $n('so_luong'),
            'gia'          => $n('gia'),
            'gia_nt'       => $n('gia_nt'),
            'ma_nt'        => $s('ma_nt'),
            'ty_gia'       => $n('ty_gia', 1.0),
            't_tien'       => $n('t_tien'),
            't_tien_nt'    => $n('t_tien_nt'),
            'ma_thue'      => $s('ma_thue'),
            'thue_suat'    => $n('thue_suat'),
            't_thue'       => $n('t_thue'),
            't_thue_nt'    => $n('t_thue_nt'),
            'tk_thue'      => $s('tk_thue'),
            'tk_du'        => $s('tk_du'),
            'ma_spct'      => $s('ma_spct'),
            'ma_lo'        => $s('ma_lo'),
            'ma_bp'        => $s('ma_bp'),
            'ma_hd'        => $s('ma_hd'),
            'ghi_chu'      => $s('ghi_chu'),
        ];
    }
}
