<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Po\Vch;

use Diepxuan\Simba\StoredProcedures\AsGetSoCt;
use Diepxuan\Simba\StoredProcedures\AsGetSttRec;
use Diepxuan\Simba\StoredProcedures\AsPOGetCT1;
use Diepxuan\Simba\StoredProcedures\AsPOGetPH1;
use Diepxuan\Simba\StoredProcedures\AsPOInsCT1;
use Diepxuan\Simba\StoredProcedures\AsPOInsPH1;
use Diepxuan\Simba\StoredProcedures\AsPODelCT1;
use Diepxuan\Simba\StoredProcedures\AsPODelPH1;
use Diepxuan\Simba\StoredProcedures\AsPOUpdPH1;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 583 — PO: Đơn đặt hàng mua `PO1` — màn hình **Mới / Sửa / Xoá** (menu 10.10.05).
 *
 * Ảnh SimbaERP `po1-don-hang-mua.webp`: header (Mã NCC, Địa chỉ, Người bán,
 * Ngày đơn hàng, Số đơn hàng, Diễn giải, Trạng thái, Mã thanh toán, Tỷ giá)
 * + lưới chi tiết (Mã hàng, Tên hàng, Đvt, Kho, Vị trí, Tồn, Số lượng,
 * Đơn giá VND, Thành tiền VND, %VAT, VAT VND, Bộ phận, Phí, SPCT, Lô)
 * + nút **Mới · In · Sửa · Xoá** (F4 thêm dòng, F8 xoá dòng).
 *
 * 🔑 SP (`sysDAOInfo` table `POPH1`/`POCT1`):
 *  - `asPOInsPH1` / `asPOUpdPH1` (**29 param**):
 *    `pMa_cty, pStt_rec, pMa_ct, pMa_kh, pNguoi_gd, pDien_giai, pSo_ct, pNgay_ct,
 *     pNgay_lct, pMa_tt_po, pHan_ck, pTl_ck, pHan_tt, pLs_qh, pMa_nt, pTy_gia,
 *     pT_tien_nt0, pT_tien0, pT_thue, pT_thue_nt, pT_tt, pT_tt_nt, pT_so_luong,
 *     pSua_tien, pSua_tt, pPost2gl, pTrang_thai, pLUser, pRet`
 *  - `asPOInsCT1` (30 param), `asPODelCT1` (3), `asPODelPH1` (4)
 *  - sinh `stt_rec`: `asGetSttRec` (`pMa_cty, pMa_ct, pStt_rec OUTPUT`)
 *  - sinh `so_ct`: `asGetSoCt` (`pMa_ct, pMa_Cty, pNgay_Ct`)
 *  - ⚠️ `asPOGetPH1` **`select top 1`** → chỉ đọc 1 chứng từ (mới nhất) ⇒ load
 *    header sửa phải truyền `pStt_rec` chính xác.
 *
 * 🐛 5 wrapper bug đã fix (pRet OUTPUT): `AsPOInsPH1`, `AsPOUpdPH1`, `AsPODelPH1`,
 *    `AsPOInsCT1`, `AsPODelCT1`.
 */
class Povchpo1Edit extends Component
{
    public const MA_CT = 'PO1';

    public ?string $pStt_rec = null;

    public string $pMode = 'create';

    public string $pNgay_ct = '';

    public string $pNgay_lct = '';

    public string $pSo_ct = '';

    public string $pMa_kh = '';

    public string $pNguoi_gd = '';

    public string $pDien_giai = '';

    public string $pMa_tt_po = '';

    public string $pMa_nt = 'VND';

    public float $pTy_gia = 1;

    public float $pT_tien_nt0 = 0;

    public float $pT_tien0 = 0;

    public float $pT_thue = 0;

    public float $pT_thue_nt = 0;

    public float $pT_tt = 0;

    public float $pT_tt_nt = 0;

    public float $pT_so_luong = 0;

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
            $this->pSo_ct = (string) (AsGetSoCt::call([
                'pMa_ct' => self::MA_CT,
                'pMa_Cty' => \Diepxuan\Catalog\Support\CompanyCode::current(),
                'pNgay_Ct' => $this->pNgay_ct,
            ]) ?? '');
        } catch (\Throwable $e) {
            report($e);
        }
    }

    public function loadVoucher(string $sttRec): void
    {
        try {
            $headers = AsPOGetPH1::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
                'pStt_rec' => $sttRec,
                'pMa_ct' => self::MA_CT,
                'pStruct' => '0',
            ]);
        } catch (\Throwable $e) {
            report($e);
            $this->errorMessage = 'Không tải được đơn đặt hàng: '.$e->getMessage();

            return;
        }

        $first = $headers->first();
        if (null === $first) {
            $this->errorMessage = 'Không tìm thấy đơn đặt hàng '.$sttRec.'.';

            return;
        }

        $h = is_array($first) ? $first : (array) $first;
        $this->pStt_rec = (string) ($h['stt_rec'] ?? $sttRec);
        $this->pSo_ct = (string) ($h['so_ct'] ?? '');
        $this->pNgay_ct = $this->dateOnly($h['ngay_ct'] ?? '');
        $this->pNgay_lct = $this->dateOnly($h['ngay_lct'] ?? '');
        $this->pMa_kh = (string) ($h['ma_kh'] ?? '');
        $this->pNguoi_gd = (string) ($h['nguoi_gd'] ?? '');
        $this->pDien_giai = (string) ($h['dien_giai'] ?? '');
        $this->pMa_tt_po = (string) ($h['ma_tt_po'] ?? '');
        $this->pMa_nt = (string) ($h['ma_nt'] ?? 'VND');
        $this->pTy_gia = (float) ($h['ty_gia'] ?? 1);
        $this->pTrang_thai = (string) ($h['trang_thai'] ?? '0');
        $this->pT_tien_nt0 = (float) ($h['t_tien_nt0'] ?? 0);
        $this->pT_tien0 = (float) ($h['t_tien0'] ?? 0);
        $this->pT_thue = (float) ($h['t_thue'] ?? 0);
        $this->pT_thue_nt = (float) ($h['t_thue_nt'] ?? 0);
        $this->pT_tt = (float) ($h['t_tt'] ?? 0);
        $this->pT_tt_nt = (float) ($h['t_tt_nt'] ?? 0);
        $this->pT_so_luong = (float) ($h['t_so_luong'] ?? 0);

        try {
            $ct = AsPOGetCT1::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
                'pStt_rec' => $sttRec,
                'pStt_rec0' => '',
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
                    'ma_vitri' => (string) ($a['ma_vitri'] ?? ''),
                    'so_luong' => (float) ($a['so_luong'] ?? 0),
                    'gia_nt0' => (float) ($a['gia_nt0'] ?? 0),
                    'tien0' => (float) ($a['tien0'] ?? 0),
                    'ts_gtgt' => (float) ($a['ts_gtgt'] ?? 0),
                    'thue_gtgt' => (float) ($a['thue_gtgt'] ?? 0),
                    'ma_bp' => (string) ($a['ma_bp'] ?? ''),
                    'ma_phi' => (string) ($a['ma_phi'] ?? ''),
                    'ma_spct' => (string) ($a['ma_spct'] ?? ''),
                    'ma_lo' => (string) ($a['ma_lo'] ?? ''),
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
            'ma_kho' => '', 'ma_vitri' => '', 'so_luong' => 0, 'gia_nt0' => 0,
            'tien0' => 0, 'ts_gtgt' => 0, 'thue_gtgt' => 0,
            'ma_bp' => '', 'ma_phi' => '', 'ma_spct' => '', 'ma_lo' => '',
        ];
    }

    public function removeRow(int $index): void
    {
        unset($this->pChiTiet[$index]);
        $this->pChiTiet = array_values($this->pChiTiet);
    }

    public function recalcTotals(): void
    {
        $totalSl = 0.0;
        $totalTien = 0.0;
        $totalThue = 0.0;

        foreach ($this->pChiTiet as $i => $row) {
            $sl = (float) ($row['so_luong'] ?? 0);
            $gia = (float) ($row['gia_nt0'] ?? 0);
            $tien = $sl * $gia;
            $ts = (float) ($row['ts_gtgt'] ?? 0);
            $thue = $tien * $ts / 100;

            $this->pChiTiet[$i]['tien0'] = $tien;
            $this->pChiTiet[$i]['thue_gtgt'] = $thue;

            $totalSl += $sl;
            $totalTien += $tien;
            $totalThue += $thue;
        }

        $this->pT_so_luong = $totalSl;
        $this->pT_tien_nt0 = $totalTien;
        $this->pT_tien0 = $totalTien;
        $this->pT_thue = $totalThue;
        $this->pT_thue_nt = $totalThue;
        $this->pT_tt = $totalTien + $totalThue;
        $this->pT_tt_nt = $totalTien + $totalThue;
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
                    throw new \RuntimeException('Không sinh được stt_rec cho PO1.');
                }
            }

            DB::beginTransaction();

            $payload = [
                'pMa_cty' => $maCty,
                'pStt_rec' => $this->pStt_rec,
                'pMa_ct' => self::MA_CT,
                'pMa_kh' => trim($this->pMa_kh),
                'pNguoi_gd' => trim($this->pNguoi_gd),
                'pDien_giai' => trim($this->pDien_giai),
                'pSo_ct' => trim($this->pSo_ct),
                'pNgay_ct' => $this->pNgay_ct,
                'pNgay_lct' => '' !== $this->pNgay_lct ? $this->pNgay_lct : $this->pNgay_ct,
                'pMa_tt_po' => trim($this->pMa_tt_po),
                'pHan_ck' => 0,
                'pTl_ck' => 0,
                'pHan_tt' => 0,
                'pLs_qh' => 0,
                'pMa_nt' => '' !== trim($this->pMa_nt) ? trim($this->pMa_nt) : 'VND',
                'pTy_gia' => $this->pTy_gia > 0 ? $this->pTy_gia : 1,
                'pT_tien_nt0' => $this->pT_tien_nt0,
                'pT_tien0' => $this->pT_tien0,
                'pT_thue' => $this->pT_thue,
                'pT_thue_nt' => $this->pT_thue_nt,
                'pT_tt' => $this->pT_tt,
                'pT_tt_nt' => $this->pT_tt_nt,
                'pT_so_luong' => $this->pT_so_luong,
                'pSua_tien' => false,
                'pSua_tt' => false,
                'pPost2gl' => false,
                'pTrang_thai' => '' !== $this->pTrang_thai ? $this->pTrang_thai : '0',
                'pLUser' => $this->lUser(),
            ];

            $class = 'edit' === $this->pMode ? AsPOUpdPH1::class : AsPOInsPH1::class;
            $res = $class::call($payload);
            $ret = $this->retOf($res);
            if (0 !== $ret) {
                throw new \RuntimeException('Lỗi lưu header PO1 (pRet='.$ret.').');
            }

            // Ghi lại chi tiết: xoá cũ rồi chèn mới (asPODelCT1 xoá theo stt_rec).
            AsPODelCT1::call([
                'pMa_cty' => $maCty,
                'pStt_rec' => $this->pStt_rec,
            ]);

            foreach (array_values($this->pChiTiet) as $i => $row) {
                $maVt = trim((string) ($row['ma_vt'] ?? ''));
                if ('' === $maVt) {
                    continue;
                }

                $soLuong = (float) ($row['so_luong'] ?? 0);
                $gia = (float) ($row['gia_nt0'] ?? 0);
                $tien = $soLuong * $gia;
                $ts = (float) ($row['ts_gtgt'] ?? 0);
                $thue = $tien * $ts / 100;

                $ctRes = AsPOInsCT1::call([
                    'pMa_cty' => $maCty,
                    'pStt_rec' => $this->pStt_rec,
                    'pStt_rec0' => sprintf('%03d', $i + 1),
                    'pStt_rec_pdn' => '',
                    'pStt_rec0_pdn' => '',
                    'pSo_pdn' => '',
                    'pMa_vt' => $maVt,
                    'pTen_vt' => trim((string) ($row['ten_vt'] ?? '')),
                    'pTk_vt' => '',
                    'pTk_thue' => '',
                    'pMa_kho' => trim((string) ($row['ma_kho'] ?? '')),
                    'pMa_vitri' => trim((string) ($row['ma_vitri'] ?? '')),
                    'pSo_luong' => $soLuong,
                    'pDvt' => trim((string) ($row['dvt'] ?? '')),
                    'pSo_luong_qd' => $soLuong,
                    'pGia_nt0' => $gia,
                    'pGia0' => $gia,
                    'pTien_nt0' => $tien,
                    'pTien0' => $tien,
                    'pTs_gtgt' => $ts,
                    'pThue_gtgt_nt' => $thue,
                    'pThue_gtgt' => $thue,
                    'pTt_nt' => $tien + $thue,
                    'pTt' => $tien + $thue,
                    'pMa_lo' => trim((string) ($row['ma_lo'] ?? '')),
                    'pMa_bp' => trim((string) ($row['ma_bp'] ?? '')),
                    'pMa_hd' => '',
                    'pMa_phi' => trim((string) ($row['ma_phi'] ?? '')),
                    'pMa_spct' => trim((string) ($row['ma_spct'] ?? '')),
                ]);
                $ctRet = $this->retOf($ctRes);
                if (0 !== $ctRet) {
                    throw new \RuntimeException('Lỗi lưu chi tiết PO1 dòng '.($i + 1).' (pRet='.$ctRet.').');
                }
            }

            DB::commit();

            $this->successMessage = 'Đã lưu đơn đặt hàng '.$this->pStt_rec.'.';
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
            $res = AsPODelPH1::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
                'pStt_rec' => $this->pStt_rec,
                'pLUser' => $this->lUser(),
            ]);
            $ret = $this->retOf($res);
            if (0 !== $ret) {
                throw new \RuntimeException('Không thể xóa đơn đặt hàng (pRet='.$ret.').');
            }

            $this->successMessage = 'Đã xóa đơn đặt hàng '.$this->pStt_rec.'.';
            $this->redirect(simbaroute('po.vch.povchpo1'));
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        return view('catalog::po.vch.povchpo1-edit', [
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
