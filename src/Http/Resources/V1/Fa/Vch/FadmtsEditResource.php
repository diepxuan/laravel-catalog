<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Resources\V1\Fa\Vch;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Shape JSON cho bản ghi **tài sản cố định** khi thêm/sửa (`asFaGetDMTS` 1 dòng).
 *
 * Task 591: web `Fa\Vch\FadmtsEdit` thêm màn hình Mới/Sửa/Xoá; API trả về 36 field
 * của form edit (cùng bộ field `asFaInsDMTS`/`asFaUpdDMTS` nhận) + `key`.
 */
final class FadmtsEditResource extends JsonResource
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
            'key'        => $s('ma_ts'),
            'ma_ts'      => $s('ma_ts'),
            'ten_ts'     => $s('ten_ts'),
            'dvt'        => $s('dvt'),
            'so_luong'   => $n('so_luong'),
            'nha_cc'     => $s('nha_cc'),
            'nuoc_sx'    => $s('nuoc_sx'),
            'nam_sx'     => (int) ($r['nam_sx'] ?? 0),
            'ngay_dvsd'  => $s('ngay_dvsd'),
            'cong_suat'  => $s('cong_suat'),
            'ma_bpsd'    => $s('ma_bpsd'),
            'ma_spct'    => $s('ma_spct'),
            'ma_phi'     => $s('ma_phi'),
            'tk_ts'      => $s('tk_ts'),
            'tk_kh'      => $s('tk_kh'),
            'tk_cp'      => $s('tk_cp'),
            'ma_nhts1'   => $s('ma_nhts1'),
            'ma_nhts2'   => $s('ma_nhts2'),
            'ma_nhts3'   => $s('ma_nhts3'),
            'ma_tg_ts'   => $s('ma_tg_ts'),
            'so_ct'      => $s('so_ct'),
            'ngay_ct'    => $s('ngay_ct'),
            'ngay_tang'  => $s('ngay_tang'),
            'ma_giam_ts' => $s('ma_giam_ts'),
            'ngay_giam'  => $s('ngay_giam'),
            'ngay_gt_cl' => $s('ngay_gt_cl'),
            'ngay_bdkh'  => $s('ngay_bdkh'),
            'ngay_tkh'   => $s('ngay_tkh'),
            'ngay_dc'    => $s('ngay_dc'),
            'ld_dc'      => $s('ld_dc'),
            'tinh_kh'    => (int) ($r['tinh_kh'] ?? 0),
            'st_kh'      => (int) ($r['st_kh'] ?? 0),
            'tl_kh'      => $n('tl_kh'),
            'ng_gia_n1'  => $n('ng_gia_n1'),
            'ng_gia_n2'  => $n('ng_gia_n2'),
            'ng_gia_n3'  => $n('ng_gia_n3'),
            'ng_gia_n4'  => $n('ng_gia_n4'),
            't_ng_gia'   => $n('t_ng_gia'),
            'gt_kh_n1'   => $n('gt_kh_n1'),
            'gt_kh_n2'   => $n('gt_kh_n2'),
            'gt_kh_n3'   => $n('gt_kh_n3'),
            'gt_kh_n4'   => $n('gt_kh_n4'),
            't_gt_kh'    => $n('t_gt_kh'),
            'gt_cl_n1'   => $n('gt_cl_n1'),
            'gt_cl_n2'   => $n('gt_cl_n2'),
            'gt_cl_n3'   => $n('gt_cl_n3'),
            'gt_cl_n4'   => $n('gt_cl_n4'),
            't_gt_cl'    => $n('t_gt_cl'),
            'kh_th_n1'   => $n('kh_th_n1'),
            'kh_th_n2'   => $n('kh_th_n2'),
            'kh_th_n3'   => $n('kh_th_n3'),
            'kh_th_n4'   => $n('kh_th_n4'),
            't_kh_th'    => $n('t_kh_th'),
            'sua_kh'     => $s('sua_kh'),
        ];
    }
}
