<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Po\Vch;

use Diepxuan\Simba\StoredProcedures\AsGetSoCt;
use Diepxuan\Simba\StoredProcedures\AsGetSttRec;
use Diepxuan\Simba\StoredProcedures\AsPOGetCt4;
use Diepxuan\Simba\StoredProcedures\AsPOGetPH4;
use Diepxuan\Simba\StoredProcedures\AsPOInsCT4;
use Diepxuan\Simba\StoredProcedures\AsPOInsPH4;
use Diepxuan\Simba\StoredProcedures\AsPODelCT4;
use Diepxuan\Simba\StoredProcedures\AsPODelPH4;
use Diepxuan\Simba\StoredProcedures\AsPOUpdPH4;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 585 — PO: **Phiếu chi phí mua hàng** `PO4` — màn hình Mới / Sửa / Xoá (menu 10.10.20).
 *
 * Ảnh SimbaERP `po4-phieu-chi-phi-mua-hang.webp`: header (Mã NCC, Địa chỉ,
 * Người bán, Mã số thuế, Diễn giải, Mã thanh toán, Ngày pn, Số pn, Ngày lập,
 * Tỷ giá), tab Chi tiết / Chi phí / Hạch toán / Thuế gtgt; lưới chi tiết
 * (Mã hàng, Tên hàng, Đvt, Kho, Số lượng, Mã NT, Thành tiền, Chi phí VND, Lô,
 * Hợp đồng, Bộ phận, Phí, SPCT, Số PN); tổng Chi phí / Thuế / Tổng cộng;
 * nút **Mới · In · Chị tiền · Sửa · Xoá** (F4 thêm dòng, F8 xoá dòng).
 *
 * 🔑 SP (`sysDAOInfo` table `POPH4` / `POCT4`):
 *  - `asPOGetPH4` (4: `pMa_cty, pStt_rec, pMa_ct, pStruct`) — đọc header (40 dòng cty 001)
 *  - `asPOFilt4` (2: `pKeyPh, pKeyCt`) — danh sách (WHERE clause thô)
 *  - `asPOInsPH4` / `asPOUpdPH4` (**35 param**) — header
 *  - `asPODelPH4` (4: `pMa_cty, pStt_rec, pLUser, pRet`)
 *  - `asPOGetCT4` (3: `pMa_cty, pStt_rec, pStruct`) — chi tiết (238 dòng cty 001)
 *  - `asPOInsCT4` (**40 param**), `asPODelCT4` (3)
 *  - `asGetSttRec` / `asGetSoCt` — sinh số chứng từ
 *
 * 🐛 3 wrapper bug đã fix (pRet OUTPUT): `AsPOUpdPH4`, `AsPODelPH4`, `AsPOInsCT4`.
 */
class Povchpo4Edit extends Component
{
    public const MA_CT = 'PO4';

    public ?string $pStt_rec = null;

    public string $pMode = 'create';

    public string $pNgay_ct = '';

    public string $pNgay_lct = '';

    public string $pSo_ct = '';

    public string $pMa_kh = '';

    public string $pDia_chi = '';

    public string $pNguoi_gd = '';

    public string $pMa_httt = '331';

    public string $pTk_pt = '331';

    public string $pDien_giai = '';

    public string $pMa_tt_po = '';

    public string $pMa_nt = 'VND';

    public float $pTy_gia = 1;

    public float $pT_cp = 0;

    public float $pT_thue = 0;

    public float $pT_tt = 0;

    public float $pT_so_luong = 0;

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
            $rows = AsPOGetPH4::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
                'pStt_rec' => $sttRec,
                'pMa_ct' => self::MA_CT,
                'pStruct' => '0',
            ]);
        } catch (\Throwable $e) {
            report($e);
            $this->errorMessage = 'Không tải được phiếu chi phí: '.$e->getMessage();

            return;
        }

        $first = $rows->first();
        if (null === $first) {
            $this->errorMessage = 'Không tìm thấy phiếu chi phí '.$sttRec.'.';

            return;
        }

        $h = is_array($first) ? $first : (array) $first;
        $this->pStt_rec = (string) ($h['stt_rec'] ?? $sttRec);
        $this->pSo_ct = (string) ($h['so_ct'] ?? '');
        $this->pNgay_ct = $this->dateOnly($h['ngay_ct'] ?? '');
        $this->pNgay_lct = $this->dateOnly($h['ngay_lct'] ?? '');
        $this->pMa_kh = (string) ($h['ma_kh'] ?? '');
        $this->pDia_chi = (string) ($h['dia_chi'] ?? '');
        $this->pNguoi_gd = (string) ($h['nguoi_gd'] ?? '');
        $this->pMa_httt = (string) ($h['ma_httt'] ?? '');
        $this->pTk_pt = (string) ($h['tk_pt'] ?? '');
        $this->pDien_giai = (string) ($h['dien_giai'] ?? '');
        $this->pMa_tt_po = (string) ($h['ma_tt_po'] ?? '');
        $this->pMa_nt = (string) ($h['ma_nt'] ?? 'VND');
        $this->pTy_gia = (float) ($h['ty_gia'] ?? 1);
        $this->pT_cp = (float) ($h['t_cp'] ?? 0);
        $this->pT_thue = (float) ($h['t_thue'] ?? 0);
        $this->pT_tt = (float) ($h['t_tt'] ?? 0);
        $this->pT_so_luong = (float) ($h['t_so_luong'] ?? 0);

        try {
            $ct = AsPOGetCt4::call([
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
                    'ma_nt' => (string) ($a['ma_nt'] ?? 'VND'),
                    'so_luong' => (float) ($a['so_luong'] ?? 0),
                    'tien0' => (float) ($a['tien0'] ?? 0),
                    'cp' => (float) ($a['cp'] ?? 0),
                    'ts_gtgt' => (float) ($a['ts_gtgt'] ?? 0),
                    'thue_gtgt' => (float) ($a['thue_gtgt'] ?? 0),
                    'ma_lo' => (string) ($a['ma_lo'] ?? ''),
                    'ma_hd' => (string) ($a['ma_hd'] ?? ''),
                    'ma_bp' => (string) ($a['ma_bp'] ?? ''),
                    'ma_phi' => (string) ($a['ma_phi'] ?? ''),
                    'ma_spct' => (string) ($a['ma_spct'] ?? ''),
                    'so_pn' => (string) ($a['so_pn'] ?? ''),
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
            'ma_kho' => '', 'ma_nt' => 'VND', 'so_luong' => 0, 'tien0' => 0,
            'cp' => 0, 'ts_gtgt' => 0, 'thue_gtgt' => 0, 'ma_lo' => '', 'ma_hd' => '',
            'ma_bp' => '', 'ma_phi' => '', 'ma_spct' => '', 'so_pn' => '',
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
        $cp = 0.0;
        $thue = 0.0;

        foreach ($this->pChiTiet as $i => $row) {
            $soLuong = (float) ($row['so_luong'] ?? 0);
            $tien = (float) ($row['tien0'] ?? 0);
            $cpRow = (float) ($row['cp'] ?? 0);
            $ts = (float) ($row['ts_gtgt'] ?? 0);
            $thueRow = $tien * $ts / 100;

            $this->pChiTiet[$i]['thue_gtgt'] = $thueRow;

            $sl += $soLuong;
            $cp += $cpRow;
            $thue += $thueRow;
        }

        $this->pT_so_luong = $sl;
        $this->pT_cp = $cp;
        $this->pT_thue = $thue;
        $this->pT_tt = $cp + $thue;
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
                    throw new \RuntimeException('Không sinh được stt_rec cho PO4.');
                }
            }

            DB::beginTransaction();

            $payload = [
                'pMa_cty' => $maCty,
                'pStt_rec' => $this->pStt_rec,
                'pMa_ct' => self::MA_CT,
                'pMa_kh' => trim($this->pMa_kh),
                'pDia_chi' => trim($this->pDia_chi),
                'pNguoi_gd' => trim($this->pNguoi_gd),
                'pMa_httt' => trim($this->pMa_httt),
                'pTk_pt' => trim($this->pTk_pt),
                'pDien_giai' => trim($this->pDien_giai),
                'pSo_seri' => '',
                'pSo_ct' => trim($this->pSo_ct),
                'pNgay_ct' => $this->pNgay_ct,
                'pNgay_lct' => '' !== $this->pNgay_lct ? $this->pNgay_lct : $this->pNgay_ct,
                'pSua_tt' => false,
                'pMa_tt_po' => trim($this->pMa_tt_po),
                'pHan_ck' => 0,
                'pTl_ck' => 0,
                'pHan_tt' => 0,
                'pLs_qh' => 0,
                'pMa_nt' => '' !== trim($this->pMa_nt) ? trim($this->pMa_nt) : 'VND',
                'pTy_gia' => $this->pTy_gia > 0 ? $this->pTy_gia : 1,
                'pT_tien_nt0' => 0,
                'pT_tien0' => 0,
                'pT_cp_nt' => $this->pT_cp,
                'pT_cp' => $this->pT_cp,
                'pT_thue_nt' => $this->pT_thue,
                'pT_thue' => $this->pT_thue,
                'pT_tt' => $this->pT_tt,
                'pT_tt_nt' => $this->pT_tt,
                'pT_so_luong' => $this->pT_so_luong,
                'pPost2gl' => false,
                'pTrang_thai' => '0',
                'pKht_tain' => false,
                'pLUser' => $this->lUser(),
            ];

            $class = 'edit' === $this->pMode ? AsPOUpdPH4::class : AsPOInsPH4::class;
            $ret = $this->retOf($class::call($payload));
            if (0 !== $ret) {
                throw new \RuntimeException('Lỗi lưu header PO4 (pRet='.$ret.').');
            }

            AsPODelCT4::call([
                'pMa_cty' => $maCty,
                'pStt_rec' => $this->pStt_rec,
            ]);

            foreach (array_values($this->pChiTiet) as $i => $row) {
                $maVt = trim((string) ($row['ma_vt'] ?? ''));
                if ('' === $maVt) {
                    continue;
                }

                $soLuong = (float) ($row['so_luong'] ?? 0);
                $tien = (float) ($row['tien0'] ?? 0);
                $cpRow = (float) ($row['cp'] ?? 0);
                $ts = (float) ($row['ts_gtgt'] ?? 0);
                $thue = $tien * $ts / 100;

                $ctRet = $this->retOf(AsPOInsCT4::call([
                    'pMa_cty' => $maCty,
                    'pStt_rec' => $this->pStt_rec,
                    'pStt_rec0' => sprintf('%03d', $i + 1),
                    'pStt_rec_hd' => '',
                    'pStt_rec0_hd' => '',
                    'pStt_rec_pn' => '',
                    'pStt_rec0_pn' => '',
                    'pStt_rec_dh' => '',
                    'pStt_rec0_dh' => '',
                    'pStt_rec_pdn' => '',
                    'pStt_rec0_pdn' => '',
                    'pSo_hd' => '',
                    'pSo_pn' => trim((string) ($row['so_pn'] ?? '')),
                    'pSo_dh' => '',
                    'pSo_pdn' => '',
                    'pMa_vt' => $maVt,
                    'pTen_vt' => trim((string) ($row['ten_vt'] ?? '')),
                    'pTk_vt' => '',
                    'pTk_thue' => '',
                    'pSo_luong' => $soLuong,
                    'pDvt' => trim((string) ($row['dvt'] ?? '')),
                    'pSo_luong_qd' => $soLuong,
                    'pMa_nt' => '' !== trim((string) ($row['ma_nt'] ?? '')) ? trim((string) $row['ma_nt']) : 'VND',
                    'pTien_nt0' => $tien,
                    'pTien0' => $tien,
                    'pCp_nt' => $cpRow,
                    'pCp' => $cpRow,
                    'pTs_gtgt' => $ts,
                    'pThue_gtgt_nt' => $thue,
                    'pThue_gtgt' => $thue,
                    'pTt_nt' => $tien + $cpRow + $thue,
                    'pTt' => $tien + $cpRow + $thue,
                    'pMa_kho' => trim((string) ($row['ma_kho'] ?? '')),
                    'pMa_vitri' => '',
                    'pMa_lo' => trim((string) ($row['ma_lo'] ?? '')),
                    'pMa_bp' => trim((string) ($row['ma_bp'] ?? '')),
                    'pMa_hd' => trim((string) ($row['ma_hd'] ?? '')),
                    'pMa_phi' => trim((string) ($row['ma_phi'] ?? '')),
                    'pMa_spct' => trim((string) ($row['ma_spct'] ?? '')),
                ]));
                if (0 !== $ctRet) {
                    throw new \RuntimeException('Lỗi lưu chi tiết PO4 dòng '.($i + 1).' (pRet='.$ctRet.').');
                }
            }

            DB::commit();

            $this->successMessage = 'Đã lưu phiếu chi phí '.$this->pStt_rec.'.';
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
            $ret = $this->retOf(AsPODelPH4::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
                'pStt_rec' => $this->pStt_rec,
                'pLUser' => $this->lUser(),
            ]));
            if (0 !== $ret) {
                throw new \RuntimeException('Không thể xóa phiếu chi phí (pRet='.$ret.').');
            }

            $this->successMessage = 'Đã xóa phiếu chi phí '.$this->pStt_rec.'.';
            $this->redirect(simbaroute('po.vch.povchpo4'));
        } catch (\Throwable $e) {
            $this->errorMessage = $e->getMessage();
        }
    }

    public function render(): View
    {
        return view('catalog::po.vch.povchpo4-edit', [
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
