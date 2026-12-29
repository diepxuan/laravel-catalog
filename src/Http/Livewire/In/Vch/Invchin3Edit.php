<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\In\Vch;

use Diepxuan\Simba\StoredProcedures\AsGetSoCt;
use Diepxuan\Simba\StoredProcedures\AsGetSttRec;
use Diepxuan\Simba\StoredProcedures\AsINDelCt3;
use Diepxuan\Simba\StoredProcedures\AsINDelPH3;
use Diepxuan\Simba\StoredProcedures\AsINGetCt3;
use Diepxuan\Simba\StoredProcedures\AsINGetPh3;
use Diepxuan\Simba\StoredProcedures\AsINInsCT3;
use Diepxuan\Simba\StoredProcedures\AsINInsPH3;
use Diepxuan\Simba\StoredProcedures\AsINUpdPH3;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 590 — IN: **Phiếu xuất điều chuyển kho** `IN3` — Mới / Sửa / Xoá
 * (menu 14.10.08).
 *
 * Ảnh SimbaERP `in3-phieu-xuat-dieu-chuyen-kho.webp`: header (Mã khách hàng,
 * Địa chỉ, Người giao dịch, Diễn giải, Ngày phiếu xuất, Số phiếu xuất,
 * Số phiếu nhập, Ngày lập, Tỷ giá), lưới chi tiết (Mã hàng, Tên hàng, Đvt,
 * Kho xuất, Kho nhập, Số lượng, Giá VND, Thành tiền VND, Tk nợ, Tk có),
 * checkbox "Phiếu xuất giá đích danh", tổng Số lượng / Tiền xuất, nút
 * **Mới · In · Sửa · Xoá** (F4 thêm dòng, F8 xoá dòng).
 *
 * 🔑 SP (`sysDAOInfo` table `INPH3` / `INCT3`):
 *  - `asINGetPH3` (4), `asINFilt3` (2), `asINGetCT3` (2)
 *  - `asINInsPH3` (**25**), `asINUpdPH3` (**25**), `asINDelPH3` (4)
 *  - `asINInsCT3` (**26**), `asINDelCt3` (3)
 *  - `asGetSttRec` / `asGetSoCt`
 *  - ⚠️ **2 tên class xoá**: `AsINDelCt3` (chữ C hoa) và `AsInDelCt3`; wrapper
 *    `AsINDelPH3`.
 *  - Dữ liệu cty 001 rất lớn: **INPH3 = 22.935 dòng**, **INCT3 = 715.065 dòng**
 *    (list cap 300 dòng ở `Invchin3`).
 *
 * 🐛 4 wrapper bug đã fix (pRet OUTPUT): `AsINInsPH3`, `AsINUpdPH3`,
 *    `AsINDelPH3`, `AsINInsCT3`.
 */
class Invchin3Edit extends Component
{
    public const MA_CT = 'IN3';

    public ?string $pStt_rec = null;

    public string $pMode = 'create';

    public string $pNgay_ct = '';

    public string $pNgay_lct = '';

    public string $pSo_ct = '';

    public string $pSo_pn = '';

    public string $pMa_kh = '';

    public string $pTen_kh = '';

    public string $pDia_chi = '';

    public string $pNguoi_gd = '';

    public string $pDien_giai = '';

    public string $pMa_nx = '';

    public string $pMa_nt = 'VND';

    public float $pTy_gia = 1;

    public float $pT_tien = 0;

    public float $pT_tien_nt = 0;

    public float $pT_so_luong = 0;

    public bool $pPX_GDD = false;

    public string $pTrang_thai = '0';

    /** @var array<int,array<string,mixed>> */
    public array $pChiTiet = [];

    public ?string $errorMessage = null;

    public ?string $successMessage = null;

    public function mount(?string $id = null): void
    {
        $this->pNgay_ct = now()->format('Y-m-d');
        $this->pNgay_lct = now()->format('Y-m-d');

        if (null !== $id && '' !== $id) {
            $this->pMode = 'edit';
            $this->loadVoucher($id);

            return;
        }

        try {
            $this->pSo_ct = (string) AsGetSoCt::call([
                'pMa_ct' => self::MA_CT,
                'pMa_Cty' => \Diepxuan\Catalog\Support\CompanyCode::current(),
                'pNgay_Ct' => $this->pNgay_ct,
            ]);
            if ('' === $this->pSo_ct) {
                $this->pSo_ct = '00000';
            }
        } catch (\Throwable $e) {
            report($e);
        }
    }

    public function loadVoucher(string $sttRec): void
    {
        try {
            $rows = AsINGetPh3::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
                'pStt_rec' => $sttRec,
                'pMa_ct' => self::MA_CT,
                'pStruct' => '0',
            ]);
        } catch (\Throwable $e) {
            report($e);
            $this->errorMessage = 'Không tải được phiếu xuất điều chuyển: '.$e->getMessage();

            return;
        }

        $first = $rows->first();
        if (null === $first) {
            $this->errorMessage = 'Không tìm thấy phiếu '.$sttRec.'.';

            return;
        }

        $h = is_array($first) ? $first : (array) $first;
        $this->pStt_rec = (string) ($h['stt_rec'] ?? $sttRec);
        $this->pSo_ct = (string) ($h['so_ct'] ?? '');
        $this->pSo_pn = (string) ($h['so_pn'] ?? '');
        $this->pNgay_ct = $this->dateOnly($h['ngay_ct'] ?? '');
        $this->pNgay_lct = $this->dateOnly($h['ngay_lct'] ?? '');
        $this->pMa_kh = (string) ($h['ma_kh'] ?? '');
        $this->pTen_kh = (string) ($h['ten_kh'] ?? '');
        $this->pDia_chi = (string) ($h['dia_chi'] ?? '');
        $this->pNguoi_gd = (string) ($h['nguoi_gd'] ?? '');
        $this->pDien_giai = (string) ($h['dien_giai'] ?? '');
        $this->pMa_nx = (string) ($h['ma_nx'] ?? '');
        $this->pMa_nt = (string) ($h['ma_nt'] ?? 'VND');
        $this->pTy_gia = (float) ($h['ty_gia'] ?? 1);
        $this->pT_tien = (float) ($h['t_tien'] ?? 0);
        $this->pT_tien_nt = (float) ($h['t_tien_nt'] ?? 0);
        $this->pT_so_luong = (float) ($h['t_so_luong'] ?? 0);
        $this->pPX_GDD = (bool) ($h['px_gdd'] ?? false);
        $this->pTrang_thai = (string) ($h['trang_thai'] ?? '0');

        try {
            $ct = AsINGetCt3::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
                'pStt_rec' => $sttRec,
            ]);
            $this->pChiTiet = collect($ct)->map(static function ($r) {
                $a = is_array($r) ? $r : (array) $r;

                return [
                    'stt_rec0' => (string) ($a['stt_rec0'] ?? ''),
                    'ma_vt' => (string) ($a['ma_vt'] ?? ''),
                    'ten_vt' => (string) ($a['ten_vt'] ?? ''),
                    'dvt' => (string) ($a['dvt'] ?? ''),
                    'ma_khon' => (string) ($a['ma_khon'] ?? ''),
                    'ma_khox' => (string) ($a['ma_khox'] ?? ''),
                    'so_luong' => (float) ($a['so_luong'] ?? 0),
                    'gia' => (float) ($a['gia'] ?? 0),
                    'tien' => (float) ($a['tien'] ?? 0),
                    'tk_vt' => (string) ($a['tk_vt'] ?? ''),
                    'tk_no' => (string) ($a['tk_no'] ?? ''),
                    'ma_lo' => (string) ($a['ma_lo'] ?? ''),
                    'ma_bp' => (string) ($a['ma_bp'] ?? ''),
                    'ma_hd' => (string) ($a['ma_hd'] ?? ''),
                    'ma_phi' => (string) ($a['ma_phi'] ?? ''),
                    'ma_spct' => (string) ($a['ma_spct'] ?? ''),
                    'ma_vitri' => (string) ($a['ma_vitri'] ?? ''),
                ];
            })->slice(0, 300)->values()->all();
        } catch (\Throwable $e) {
            report($e);
            $this->pChiTiet = [];
        }
    }

    public function addRow(): void
    {
        $this->pChiTiet[] = [
            'stt_rec0' => '', 'ma_vt' => '', 'ten_vt' => '', 'dvt' => '',
            'ma_khon' => '', 'ma_khox' => '', 'so_luong' => 0, 'gia' => 0,
            'tien' => 0, 'tk_vt' => '', 'tk_no' => '', 'ma_lo' => '',
            'ma_bp' => '', 'ma_hd' => '', 'ma_phi' => '', 'ma_spct' => '',
            'ma_vitri' => '',
        ];
    }

    public function removeRow(int $index): void
    {
        unset($this->pChiTiet[$index]);
        $this->pChiTiet = array_values($this->pChiTiet);
    }

    public function recalcTotals(): void
    {
        $sl = 0.0;
        $tien = 0.0;

        foreach ($this->pChiTiet as $i => $row) {
            $soLuong = (float) ($row['so_luong'] ?? 0);
            $gia = (float) ($row['gia'] ?? 0);
            $lineTien = $soLuong * $gia;

            $this->pChiTiet[$i]['tien'] = $lineTien;

            $sl += $soLuong;
            $tien += $lineTien;
        }

        $this->pT_so_luong = $sl;
        $this->pT_tien = $tien;
        $tyGia = $this->pTy_gia > 0 ? $this->pTy_gia : 1;
        $this->pT_tien_nt = round($tien / $tyGia, 4);
    }

    public function submit(): void
    {
        $this->errorMessage = null;
        $this->successMessage = null;

        $this->validate([
            'pMa_kh' => ['required', 'string', 'max:20'],
            'pNgay_ct' => ['required', 'date'],
        ], [
            'pMa_kh.required' => 'Mã khách hàng không được rỗng.',
            'pNgay_ct.required' => 'Ngày chứng từ không được rỗng.',
        ]);

        $maCty = (string) \CatalogService::company()->id;
        $this->recalcTotals();

        try {
            if (null === $this->pStt_rec || '' === $this->pStt_rec) {
                $stt = AsGetSttRec::call([
                    'pMa_cty' => $maCty,
                    'pMa_ct' => self::MA_CT,
                ]);
                $first = $stt->first();
                $this->pStt_rec = (string) (is_array($first) ? ($first['pStt_rec'] ?? '') : ($first->pStt_rec ?? ''));
                if ('' === $this->pStt_rec) {
                    throw new \RuntimeException('Không sinh được stt_rec cho IN3.');
                }
            }

            DB::beginTransaction();

            $payload = [
                'pMa_cty' => $maCty,
                'pStt_rec' => $this->pStt_rec,
                'pMa_ct' => self::MA_CT,
                'pMa_gd' => '3',
                'pNgay_ct' => $this->pNgay_ct,
                'pNgay_lct' => '' !== $this->pNgay_lct ? $this->pNgay_lct : $this->pNgay_ct,
                'pSo_ct' => trim($this->pSo_ct),
                'pso_pn' => trim($this->pSo_pn),
                'pMa_kh' => trim($this->pMa_kh),
                'pTen_kh' => trim($this->pTen_kh),
                'pDia_chi' => trim($this->pDia_chi),
                'pNguoi_gd' => trim($this->pNguoi_gd),
                'pDien_giai' => trim($this->pDien_giai),
                'pMa_nx' => trim($this->pMa_nx),
                'pMa_nt' => '' !== trim($this->pMa_nt) ? trim($this->pMa_nt) : 'VND',
                'pTy_gia' => $this->pTy_gia > 0 ? $this->pTy_gia : 1,
                'pT_tien_nt' => $this->pT_tien_nt,
                'pT_tien' => $this->pT_tien,
                'pT_so_luong' => $this->pT_so_luong,
                'pPX_GDD' => $this->pPX_GDD,
                'pTrang_thai' => '' !== $this->pTrang_thai ? $this->pTrang_thai : '0',
                'pPost2gl' => false,
                'pPost2in' => false,
                'pLUser' => $this->lUser(),
            ];

            $class = 'edit' === $this->pMode ? AsINUpdPH3::class : AsINInsPH3::class;
            $ret = $this->retOf($class::call($payload));
            if (0 !== $ret) {
                throw new \RuntimeException('Lỗi lưu header IN3 (pRet='.$ret.').');
            }

            AsINDelCt3::call([
                'pMa_cty' => $maCty,
                'pStt_rec' => $this->pStt_rec,
            ]);

            foreach (array_values($this->pChiTiet) as $i => $row) {
                $maVt = trim((string) ($row['ma_vt'] ?? ''));
                if ('' === $maVt) {
                    continue;
                }

                $soLuong = (float) ($row['so_luong'] ?? 0);
                $gia = (float) ($row['gia'] ?? 0);
                $tien = $soLuong * $gia;

                $ctRet = $this->retOf(AsINInsCT3::call([
                    'pMa_cty' => $maCty,
                    'pStt_rec' => $this->pStt_rec,
                    'pStt_rec0' => sprintf('%03d', $i + 1),
                    'pMa_khon' => trim((string) ($row['ma_khon'] ?? '')),
                    'pMa_khox' => trim((string) ($row['ma_khox'] ?? '')),
                    'pMa_vitri' => trim((string) ($row['ma_vitri'] ?? '')),
                    'pMa_vitrin' => '',
                    'pMa_vitrix' => '',
                    'pMa_vt' => $maVt,
                    'pDvt' => trim((string) ($row['dvt'] ?? '')),
                    'pSo_luong' => $soLuong,
                    'pSo_luong_qd' => $soLuong,
                    'pGia_nt' => $gia,
                    'pGia' => $gia,
                    'pTien_nt' => $tien,
                    'pTien' => $tien,
                    'pMa_nx' => trim($this->pMa_nx),
                    'pTk_vt' => trim((string) ($row['tk_vt'] ?? '')),
                    'pTk_no' => trim((string) ($row['tk_no'] ?? '')),
                    'pMa_lo' => trim((string) ($row['ma_lo'] ?? '')),
                    'pMa_bp' => trim((string) ($row['ma_bp'] ?? '')),
                    'pMa_hd' => trim((string) ($row['ma_hd'] ?? '')),
                    'pMa_phi' => trim((string) ($row['ma_phi'] ?? '')),
                    'pMa_spct' => trim((string) ($row['ma_spct'] ?? '')),
                    'pTen_vt' => trim((string) ($row['ten_vt'] ?? '')),
                ]));
                if (0 !== $ctRet) {
                    throw new \RuntimeException('Lỗi lưu chi tiết IN3 dòng '.($i + 1).' (pRet='.$ctRet.').');
                }
            }

            DB::commit();

            $this->successMessage = 'Đã lưu phiếu xuất điều chuyển '.$this->pStt_rec.'.';
            $this->pMode = 'edit';
        } catch (\Throwable $e) {
            DB::rollBack();
            $this->errorMessage = $e->getMessage();
        }
    }

    public function deleteVoucher(): void
    {
        $this->errorMessage = null;
        $this->successMessage = null;

        if (null === $this->pStt_rec || '' === $this->pStt_rec) {
            $this->errorMessage = 'Chưa có chứng từ để xóa.';

            return;
        }

        try {
            $ret = $this->retOf(AsINDelPH3::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
                'pStt_rec' => $this->pStt_rec,
                'pLUser' => $this->lUser(),
            ]));
            if (0 !== $ret) {
                throw new \RuntimeException('Không thể xóa phiếu IN3 (pRet='.$ret.').');
            }

            $this->successMessage = 'Đã xóa phiếu '.$this->pStt_rec.'.';
            $this->redirect(simbaroute('in.vch.invchin3'));
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        return view('catalog::in.vch.invchin3-edit', [
            'mode' => $this->pMode,
        ])->layout('catalog::layouts.app');
    }

    private function retOf(mixed $res): int
    {
        $first = $res->first() ?? null;
        if (null === $first) {
            return 0;
        }
        $a = is_array($first) ? $first : (array) $first;

        return (int) ($a['pRet'] ?? 0);
    }

    private function dateOnly(mixed $value): string
    {
        if (null === $value || '' === (string) $value) {
            return '';
        }

        try {
            return \Illuminate\Support\Carbon::parse((string) $value)->format('Y-m-d');
        } catch (\Throwable) {
            return substr((string) $value, 0, 10);
        }
    }

    private function lUser(): string
    {
        try {
            return (string) (\CatalogService::simbaUser()->username ?? auth()->user()->name ?? 'SYSTEM');
        } catch (\Throwable) {
            return 'SYSTEM';
        }
    }
}
