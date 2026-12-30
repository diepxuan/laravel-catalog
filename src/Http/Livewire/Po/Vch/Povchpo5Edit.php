<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Po\Vch;

use Diepxuan\Simba\StoredProcedures\AsGetSoCt;
use Diepxuan\Simba\StoredProcedures\AsGetSttRec;
use Diepxuan\Simba\StoredProcedures\AsPOGetCT5;
use Diepxuan\Simba\StoredProcedures\AsPOGetPH5;
use Diepxuan\Simba\StoredProcedures\AsPOInsCT5;
use Diepxuan\Simba\StoredProcedures\AsPOInsPH5;
use Diepxuan\Simba\StoredProcedures\AsPODelCT5;
use Diepxuan\Simba\StoredProcedures\AsPoDelPh5;
use Diepxuan\Simba\StoredProcedures\AsPOUpdPH5;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 586 — PO: **Phiếu xuất trả lại nhà cung cấp** `PO5` — màn hình Mới / Sửa / Xoá
 * (menu 10.10.23).
 *
 * Ảnh SimbaERP `po5-phieu-xuat-tra-lai-ncc.webp`: header (Mã NCC, Địa chỉ,
 * Người giao dịch, Mã số thuế, Diễn giải, Mã thanh toán, Ký hiệu mẫu, Số seri,
 * Ngày ctừ/hóa đơn, Số ctừ/hóa đơn, Ngày lập, Tỷ giá), tab Chi tiết / Hạch toán;
 * lưới chi tiết (Mã hàng, Tên hàng, Đvt, Kho, Tồn, Số lượng, Đơn giá VND,
 * Thành tiền VND, %VAT, VAT VND, Lô, Hợp đồng, Bộ phận, Phí, SPCT, Số HĐ);
 * checkbox "Phiếu xuất giá đích danh"; tổng Số lượng / Tiền hàng / Thuế GTGT /
 * Tổng cộng; nút **Mới · In · Sửa · Xoá** (F4 thêm dòng, F8 xoá dòng).
 *
 * 🔑 SP (`sysDAOInfo` table `POPH5` / `POCT5`):
 *  - `asPOGetPH5` (4), `asPOFilt5` (2), `asGETCT5` (3)
 *  - `asPOInsPH5` (**34**), `asPOUpdPH5` (**33**), `asPODelPH5` (4)
 *  - `asPOInsCT5` (**40**), `asPODelCT5` (3)
 *  - `asGetSttRec` / `asGetSoCt` — sinh số chứng từ
 *
 * 🐛 5 wrapper bug đã fix (pRet OUTPUT): `AsPOInsPH5`, `AsPOUpdPH5`,
 *    `AsPOInsCT5`, `AsPODelCT5`, `AsPoDelPh5` (spelled `AsPoDelPh5` mixed case).
 */
class Povchpo5Edit extends Component
{
    public const MA_CT = 'PO5';

    public ?string $pStt_rec = null;

    public string $pMode = 'create';

    public string $pNgay_ct = '';

    public string $pNgay_lct = '';

    public string $pSo_ct = '';

    public string $pSo_seri = '';

    public string $pSo_seri_mhd = '';

    public string $pMa_kh = '';

    public string $pNguoi_gd = '';

    public string $pDia_chi_vat = '';

    public string $pMa_so_thue = '';

    public string $pDien_giai = '';

    public string $pMa_httt = '331';

    public string $pTk_pt = '331';

    public string $pTk_thue = '1331';

    public string $pMa_nt = 'VND';

    public float $pTy_gia = 1;

    public float $pT_tien = 0;

    public float $pT_thue = 0;

    public float $pT_tt = 0;

    public float $pT_so_luong = 0;

    public bool $pGia_dd = false;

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
            $row = (AsGetSoCt::call([
                'pMa_ct' => self::MA_CT,
                'pMa_Cty' => \Diepxuan\Catalog\Support\CompanyCode::current(),
                'pNgay_Ct' => $this->pNgay_ct,
            ]))->first();
            $this->pSo_ct = (string) (is_array($row) ? ($row['pSo_ct'] ?? '') : ($row->pSo_ct ?? ''));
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
            $rows = AsPOGetPH5::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
                'pStt_rec' => $sttRec,
                'pMa_ct' => self::MA_CT,
                'pStruct' => '0',
            ]);
        } catch (\Throwable $e) {
            report($e);
            $this->errorMessage = 'Không tải được phiếu xuất trả lại: '.$e->getMessage();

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
        $this->pSo_seri = (string) ($h['so_seri'] ?? '');
        $this->pSo_seri_mhd = (string) ($h['so_seri_mhd'] ?? '');
        $this->pNgay_ct = $this->dateOnly($h['ngay_ct'] ?? '');
        $this->pNgay_lct = $this->dateOnly($h['ngay_lct'] ?? '');
        $this->pMa_kh = (string) ($h['ma_kh'] ?? '');
        $this->pNguoi_gd = (string) ($h['nguoi_gd'] ?? '');
        $this->pDia_chi_vat = (string) ($h['dia_chi_vat'] ?? '');
        $this->pMa_so_thue = (string) ($h['ma_so_thue'] ?? '');
        $this->pDien_giai = (string) ($h['dien_giai'] ?? '');
        $this->pMa_httt = (string) ($h['ma_httt'] ?? '');
        $this->pTk_pt = (string) ($h['tk_pt'] ?? '');
        $this->pTk_thue = (string) ($h['tk_thue'] ?? '');
        $this->pMa_nt = (string) ($h['ma_nt'] ?? 'VND');
        $this->pTy_gia = (float) ($h['ty_gia'] ?? 1);
        $this->pT_tien = (float) ($h['t_tien'] ?? 0);
        $this->pT_thue = (float) ($h['t_thue'] ?? 0);
        $this->pT_tt = (float) ($h['t_tt'] ?? 0);
        $this->pT_so_luong = (float) ($h['t_so_luong'] ?? 0);
        $this->pGia_dd = (bool) ($h['gia_dd'] ?? $h['Gia_dd'] ?? false);

        try {
            $ct = AsPOGetCT5::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
                'pStt_rec' => $sttRec,
                'pStruct' => '0',
            ]);
            $this->pChiTiet = collect($ct)->map(static function ($r) {
                $a = is_array($r) ? $r : (array) $r;

                return [
                    'stt_rec0' => (string) ($a['stt_rec0'] ?? ''),
                    'ma_vt' => (string) ($a['ma_vt'] ?? ''),
                    'ten_vt' => (string) ($a['ten_vt'] ?? ''),
                    'dvt' => (string) ($a['dvt'] ?? ''),
                    'ma_kho' => (string) ($a['ma_kho'] ?? ''),
                    'so_luong' => (float) ($a['so_luong'] ?? 0),
                    'gia' => (float) ($a['gia'] ?? 0),
                    'tien' => (float) ($a['tien'] ?? 0),
                    'ts_gtgt' => (float) ($a['ts_gtgt'] ?? 0),
                    'thue_gtgt' => (float) ($a['thue_gtgt'] ?? 0),
                    'ma_lo' => (string) ($a['ma_lo'] ?? ''),
                    'ma_hd' => (string) ($a['ma_hd'] ?? ''),
                    'ma_bp' => (string) ($a['ma_bp'] ?? ''),
                    'ma_phi' => (string) ($a['ma_phi'] ?? ''),
                    'ma_spct' => (string) ($a['ma_spct'] ?? ''),
                    'so_hd' => (string) ($a['so_hd'] ?? ''),
                ];
            })->all();
        } catch (\Throwable $e) {
            report($e);
            $this->pChiTiet = [];
        }
    }

    public function addRow(): void
    {
        $this->pChiTiet[] = [
            'stt_rec0' => '', 'ma_vt' => '', 'ten_vt' => '', 'dvt' => '',
            'ma_kho' => '', 'so_luong' => 0, 'gia' => 0, 'tien' => 0,
            'ts_gtgt' => 0, 'thue_gtgt' => 0, 'ma_lo' => '', 'ma_hd' => '',
            'ma_bp' => '', 'ma_phi' => '', 'ma_spct' => '', 'so_hd' => '',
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
        $thue = 0.0;

        foreach ($this->pChiTiet as $i => $row) {
            $soLuong = (float) ($row['so_luong'] ?? 0);
            $gia = (float) ($row['gia'] ?? 0);
            $lineTien = $soLuong * $gia;
            $ts = (float) ($row['ts_gtgt'] ?? 0);
            $lineThue = $lineTien * $ts / 100;

            $this->pChiTiet[$i]['tien'] = $lineTien;
            $this->pChiTiet[$i]['thue_gtgt'] = $lineThue;

            $sl += $soLuong;
            $tien += $lineTien;
            $thue += $lineThue;
        }

        $this->pT_so_luong = $sl;
        $this->pT_tien = $tien;
        $this->pT_thue = $thue;
        $this->pT_tt = $tien + $thue;
    }

    public function submit(): void
    {
        $this->errorMessage = null;
        $this->successMessage = null;

        $this->validate([
            'pMa_kh' => ['required', 'string', 'max:20'],
            'pNgay_ct' => ['required', 'date'],
        ], [
            'pMa_kh.required' => 'Mã nhà cung cấp không được rỗng.',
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
                    throw new \RuntimeException('Không sinh được stt_rec cho PO5.');
                }
            }

            DB::beginTransaction();

            $payload = [
                'pMa_cty' => $maCty,
                'pStt_rec' => $this->pStt_rec,
                'pMa_ct' => self::MA_CT,
                'pSo_seri_mhd' => trim($this->pSo_seri_mhd),
                'pSo_seri' => trim($this->pSo_seri),
                'pSo_ct' => trim($this->pSo_ct),
                'pNgay_ct' => $this->pNgay_ct,
                'pNgay_lct' => '' !== $this->pNgay_lct ? $this->pNgay_lct : $this->pNgay_ct,
                'pMa_kh' => trim($this->pMa_kh),
                'pNguoi_gd' => trim($this->pNguoi_gd),
                'pTen_kh_vat' => '',
                'pDia_chi_vat' => trim($this->pDia_chi_vat),
                'pMa_so_thue' => trim($this->pMa_so_thue),
                'pMa_httt' => trim($this->pMa_httt),
                'pHttt' => '',
                'pTk_pt' => trim($this->pTk_pt),
                'pTk_thue' => trim($this->pTk_thue),
                'pDien_giai' => trim($this->pDien_giai),
                'pMa_nt' => '' !== trim($this->pMa_nt) ? trim($this->pMa_nt) : 'VND',
                'pTy_gia' => $this->pTy_gia > 0 ? $this->pTy_gia : 1,
                'pT_tien' => $this->pT_tien,
                'pT_tien_nt' => $this->pT_tien,
                'pT_thue' => $this->pT_thue,
                'pT_thue_nt' => $this->pT_thue,
                'pT_tt' => $this->pT_tt,
                'pT_tt_nt' => $this->pT_tt,
                'pT_so_luong' => $this->pT_so_luong,
                'pGia_dd' => $this->pGia_dd,
                'pTrang_thai' => '0',
                'pPost2gl' => false,
                'pPost2in' => false,
                'pMa_gd' => 'PO',
                'pLUser' => $this->lUser(),
            ];

            $class = 'edit' === $this->pMode ? AsPOUpdPH5::class : AsPOInsPH5::class;
            $ret = $this->retOf($class::call($payload));
            if (0 !== $ret) {
                throw new \RuntimeException('Lỗi lưu header PO5 (pRet='.$ret.').');
            }

            AsPODelCT5::call([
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
                $ts = (float) ($row['ts_gtgt'] ?? 0);
                $thue = $tien * $ts / 100;

                $ctRet = $this->retOf(AsPOInsCT5::call([
                    'pMa_cty' => $maCty,
                    'pStt_rec' => $this->pStt_rec,
                    'pStt_rec0' => sprintf('%03d', $i + 1),
                    'pStt_rec_hd' => '',
                    'pStt_rec0_hd' => '',
                    'pStt_rec_pn' => '',
                    'pStt_rec0_pn' => '',
                    'pStt_rec_dh' => '',
                    'pStt_rec0_dh' => '',
                    'pSo_hd' => trim((string) ($row['so_hd'] ?? '')),
                    'pSo_pn' => '',
                    'pSo_dh' => '',
                    'pMa_vt' => $maVt,
                    'pTen_vt' => trim((string) ($row['ten_vt'] ?? '')),
                    'pTk_dt' => '',
                    'pTk_gv' => '',
                    'pTk_vt' => '',
                    'pTk_tl' => '',
                    'pTk_thue' => '',
                    'pSo_luong' => $soLuong,
                    'pDvt' => trim((string) ($row['dvt'] ?? '')),
                    'pSo_luong_qd' => $soLuong,
                    'pGia_nt' => $gia,
                    'pGia' => $gia,
                    'pTien_nt' => $tien,
                    'pTien' => $tien,
                    'pTs_gtgt' => $ts,
                    'pThue_gtgt_nt' => $thue,
                    'pThue_gtgt' => $thue,
                    'pTt_nt' => $tien + $thue,
                    'pTt' => $tien + $thue,
                    'pMa_thue' => '',
                    'pMa_kho' => trim((string) ($row['ma_kho'] ?? '')),
                    'pMa_vitri' => '',
                    'pMa_lo' => trim((string) ($row['ma_lo'] ?? '')),
                    'pMa_bp' => trim((string) ($row['ma_bp'] ?? '')),
                    'pMa_hd' => trim((string) ($row['ma_hd'] ?? '')),
                    'pMa_phi' => trim((string) ($row['ma_phi'] ?? '')),
                    'pMa_spct' => trim((string) ($row['ma_spct'] ?? '')),
                ]));
                if (0 !== $ctRet) {
                    throw new \RuntimeException('Lỗi lưu chi tiết PO5 dòng '.($i + 1).' (pRet='.$ctRet.').');
                }
            }

            DB::commit();

            $this->successMessage = 'Đã lưu phiếu xuất trả lại '.$this->pStt_rec.'.';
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
            $ret = $this->retOf(AsPoDelPh5::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
                'pStt_rec' => $this->pStt_rec,
                'pLUser' => $this->lUser(),
            ]));
            if (0 !== $ret) {
                throw new \RuntimeException('Không thể xóa phiếu xuất trả lại (pRet='.$ret.').');
            }

            $this->successMessage = 'Đã xóa phiếu xuất trả lại '.$this->pStt_rec.'.';
            $this->redirect(simbaroute('po.vch.povchpo5'));
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        return view('catalog::po.vch.povchpo5-edit', [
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
