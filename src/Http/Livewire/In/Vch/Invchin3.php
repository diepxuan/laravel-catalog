<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\In\Vch;

use Diepxuan\Simba\StoredProcedures\AsINFilt3;
use Diepxuan\Simba\StoredProcedures\AsINGetCt3;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 466 — IN: Phiếu xuất điều chuyển (INVchIN3), menu 14.10.08.
 *
 * Route: `in.vch.invchin3`.
 *
 * SP danh sách: `asINFilt3` (pKeyPh, pKeyCt — đoạn SQL WHERE) → **22.898 dòng**.
 * SP chi tiết:  `asINGetCt3` (pMa_cty, pStt_rec) → 43 dòng (2 tham số, KHÔNG có pStruct).
 */
class Invchin3 extends Component
{
    public const MA_CT = 'IN3';

    public string $pSearch = '';

    public string $pMa_kh = '';

    public ?string $selectedSttRec = null;

    public ?string $errorMessage = null;

    /**
     * Task 598 — hộp **Tìm kiếm** nâng cao theo `frmInVchIN3Find : frmVoucherFind`
     * (ảnh `in3-tim-kiem.webp`): Thông tin chung (Chứng từ ngày, Chứng từ số,
     * Số tiền — tag **`t_tien_nt`** theo DLL, **Loại phiếu xuất** `cboMa_gd`,
     * Mã khách hàng, Người giao dịch, Diễn giải) + Thông tin chi tiết (Mã kho
     * xuất, Mã kho nhập, Mã lô `Tag MA_LO`, Mã vật tư, TK nợ → `tk_no`,
     * TK có → `tk_vt`, Mã hợp đồng, Mã bộ phận, Mã phí, Mã SPCT).
     * ⚠️ `asINFilt3`: `pKeyCt` lọc trên **INCT3**, `pKeyPh` lọc trên **INPH3**.
     */
    public bool $showFilter = false;

    public string $pNgayCt1 = '';

    public string $pNgayCt2 = '';

    public string $pSoCt1 = '';

    public string $pSoCt2 = '';

    public string $pSoTien1 = '';

    public string $pSoTien2 = '';

    public string $pMaGd = '';

    public string $pNguoiGd = '';

    public string $pDienGiai = '';

    public string $pMaKhoX = '';

    public string $pMaKhoN = '';

    public string $pMaLo = '';

    public string $pMaVt = '';

    public string $pTkNo = '';

    public string $pTkCo = '';

    public string $pMaHd = '';

    public string $pMaBp = '';

    public string $pMaPhi = '';

    public string $pMaSpct = '';

    public function toggleFilter(): void
    {
        $this->showFilter = !$this->showFilter;
    }

    public function applyFilter(): void
    {
        $this->showFilter = false;
    }

    public function clearFilter(): void
    {
        foreach ([
            'pNgayCt1', 'pNgayCt2', 'pSoCt1', 'pSoCt2', 'pSoTien1', 'pSoTien2',
            'pMaGd', 'pNguoiGd', 'pDienGiai', 'pMaKhoX', 'pMaKhoN', 'pMaLo',
            'pMaVt', 'pTkNo', 'pTkCo', 'pMaHd', 'pMaBp', 'pMaPhi', 'pMaSpct',
            'pMa_kh',
        ] as $field) {
            $this->{$field} = '';
        }

        $this->showFilter = false;
    }

    public function hasFilter(): bool
    {
        foreach ([
            'pNgayCt1', 'pNgayCt2', 'pSoCt1', 'pSoCt2', 'pSoTien1', 'pSoTien2',
            'pMaGd', 'pNguoiGd', 'pDienGiai', 'pMaKhoX', 'pMaKhoN', 'pMaLo',
            'pMaVt', 'pTkNo', 'pTkCo', 'pMaHd', 'pMaBp', 'pMaPhi', 'pMaSpct',
            'pMa_kh',
        ] as $field) {
            if ('' !== trim($this->{$field})) {
                return true;
            }
        }

        return false;
    }

    public function selectVoucher(string $sttRec): void
    {
        $this->selectedSttRec = $sttRec;
    }

    public function render(): View
    {
        $maCty = (string) \CatalogService::company()->id;

        try {
            $keyPh = ['ma_cty = \'' . $maCty . '\'', 'ma_ct = \'' . self::MA_CT . '\''];
            if ('' !== $this->pSearch) {
                $s = str_replace('\'', '\'\'', $this->pSearch);
                $keyPh[] = "(so_ct like N'%{$s}%' or so_hd like N'%{$s}%' or ma_kh like N'%{$s}%')";
            }
            if ('' !== $this->pMa_kh) {
                $s = str_replace('\'', '\'\'', $this->pMa_kh);
                $keyPh[] = "ma_kh like N'{$s}%'";
            }

            // Task 598 — Tìm kiếm nâng cao (frmInVchIN3Find + frmVoucherFind).
            if ('' !== trim($this->pNgayCt1)) {
                $keyPh[] = "ngay_ct >= '".$this->sqlDate($this->pNgayCt1)."'";
            }
            if ('' !== trim($this->pNgayCt2)) {
                $keyPh[] = "ngay_ct <= '".$this->sqlDate($this->pNgayCt2)." 23:59:59'";
            }
            if ('' !== trim($this->pSoCt1) && '' !== trim($this->pSoCt2)) {
                $keyPh[] = "(so_ct between N'".$this->sqlStr($this->pSoCt1)."' and N'".$this->sqlStr($this->pSoCt2)."')";
            } elseif ('' !== trim($this->pSoCt1)) {
                $keyPh[] = "so_ct >= N'".$this->sqlStr($this->pSoCt1)."'";
            } elseif ('' !== trim($this->pSoCt2)) {
                $keyPh[] = "so_ct <= N'".$this->sqlStr($this->pSoCt2)."'";
            }
            // DLL: `((Control)txtSo_tien1).Tag = "t_tien_nt"` (INVchIN3 frmInVchIN3Find.cs:989)
            if ('' !== trim($this->pSoTien1) && '' !== trim($this->pSoTien2)) {
                $keyPh[] = '(t_tien_nt between '.(float) $this->pSoTien1.' and '.(float) $this->pSoTien2.')';
            } elseif ('' !== trim($this->pSoTien1)) {
                $keyPh[] = 't_tien_nt >= '.(float) $this->pSoTien1;
            } elseif ('' !== trim($this->pSoTien2)) {
                $keyPh[] = 't_tien_nt <= '.(float) $this->pSoTien2;
            }
            if ('' !== trim($this->pMaGd)) {
                $keyPh[] = "ma_gd like N'".$this->sqlStr($this->pMaGd)."%'";
            }
            if ('' !== trim($this->pNguoiGd)) {
                $keyPh[] = "nguoi_gd like N'%".$this->sqlStr($this->pNguoiGd)."%'";
            }
            if ('' !== trim($this->pDienGiai)) {
                $keyPh[] = "dien_giai like N'%".$this->sqlStr($this->pDienGiai)."%'";
            }

            // Thông tin chi tiết → INCT3.
            $ctFilter = "ma_cty = '{$maCty}'";
            foreach ([
                'ma_khox' => $this->pMaKhoX,
                'ma_khon' => $this->pMaKhoN,
                'ma_lo' => $this->pMaLo,
                'ma_vt' => $this->pMaVt,
                'tk_no' => $this->pTkNo,
                'tk_vt' => $this->pTkCo,
                'ma_hd' => $this->pMaHd,
                'ma_bp' => $this->pMaBp,
                'ma_phi' => $this->pMaPhi,
                'ma_spct' => $this->pMaSpct,
            ] as $col => $val) {
                $val = trim((string) $val);
                if ('' === $val) {
                    continue;
                }
                $ctFilter .= " and {$col} like N'".$this->sqlStr($val)."%'";
            }

            $rows = AsINFilt3::call([
                'pKeyPh' => implode(' and ', $keyPh),
                'pKeyCt' => $ctFilter,
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được phiếu xuất điều chuyển: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'stt_rec' => $item->stt_rec ?? '',
            'ma_ct' => $item->ma_ct ?? '',
            'so_ct' => $item->so_ct ?? '',
            'ngay_ct' => isset($item->ngay_ct) ? substr((string) $item->ngay_ct, 0, 10) : '',
            'ma_kh' => $item->ma_kh ?? '',
            'ten_kh' => $item->ten_kh ?? '',
            'dien_giai' => $item->dien_giai ?? '',
            't_so_luong' => $item->t_so_luong ?? 0,
            't_tien' => $item->t_tien ?? 0,
        ]);

        $chiTiet = collect();
        $sttRec = $this->selectedSttRec ?: ($items->first()->stt_rec ?? null);
        if (null !== $sttRec && '' !== $sttRec) {
            try {
                $chiTiet = collect(AsINGetCt3::call([
                    'pMa_cty' => $maCty,
                    'pStt_rec' => $sttRec,
                ]))->map(static fn ($r) => (object) [
                    // Task 605 — ảnh `in3-phieu-xuat-dieu-chuyen-kho.webp` lưới chi tiết
                    // 10 cột: Mã hàng, Tên hàng, Đvt, Kho xuất, Kho nhập, Số lượng,
                    // Giá VND, Thành tiền VND, Tk nợ, Tk có.
                    'stt_rec0' => $r->stt_rec0 ?? '',
                    'ma_vt' => $r->ma_vt ?? '',
                    'ten_vt' => $r->ten_vt ?? '',
                    'dvt' => $r->dvt ?? '',
                    'ma_khox' => $r->ma_khox ?? '',
                    'ten_khox' => $r->ten_khox ?? '',
                    'ma_khon' => $r->ma_khon ?? '',
                    'ten_khon' => $r->ten_khon ?? '',
                    'so_luong' => $r->so_luong ?? 0,
                    'gia' => $r->gia ?? 0,
                    'tien' => $r->tien ?? 0,
                    'tk_no' => $r->tk_no ?? '',
                    'tk_vt' => $r->tk_vt ?? '',
                ])->slice(0, 300)->values();
            } catch (\Throwable $e) {
                report($e);
            }
        }

        $total = $items->count();
        // Du lieu rat lon (22.898 dong) -> chi hien 300 dong dau (giu tong so).
        $items = $items->slice(0, 300)->values();

        return view('catalog::in.vch.invchin3', [
            'items' => $items,
            'total' => $total,
            'shown' => $items->count(),
            'chiTiet' => $chiTiet,
            'hasFilter' => $this->hasFilter(),
        ])->layout('catalog::layouts.app');
    }

    private function sqlStr(string $value): string
    {
        return str_replace("'", "''", trim($value));
    }

    private function sqlDate(string $value): string
    {
        try {
            return \Illuminate\Support\Carbon::parse($value)->format('Y-m-d');
        } catch (\Throwable) {
            return $value;
        }
    }
}
