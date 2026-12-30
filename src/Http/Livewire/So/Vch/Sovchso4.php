<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\So\Vch;

use Diepxuan\Simba\StoredProcedures\AsSOGetCT4;
use Diepxuan\Simba\StoredProcedures\AsSoFilt4;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 465 — SO: Phiếu nhập hàng bán bị trả lại (SOVchSO4), menu 06.10.11.
 *
 * Route: `so.vch.sovchso4`.
 *
 * SP danh sách: `asSoFilt4` (pKeyPh, pKeyCt — đoạn SQL WHERE) → **4.127 dòng**.
 * SP chi tiết:  `asSOGetCT4` (pMa_cty, pStt_rec, pStruct) → 2 dòng / 76 cột.
 */
class Sovchso4 extends Component
{
    public const MA_CT = 'SO4';

    public string $pSearch = '';

    public string $pMa_kh = '';

    public ?string $selectedSttRec = null;

    public ?string $errorMessage = null;

    /**
     * Task 596 — hộp **Tìm kiếm** nâng cao theo `frmSoVchSO4Find : frmVoucherFind`
     * (ảnh `so4-tim-kiem.webp`): Thông tin chung (Chứng từ ngày, Chứng từ số,
     * Số tiền — tag `t_tt_nt`, Mã khách hàng, Người giao dịch, Diễn giải,
     * Mã thanh toán) + Thông tin chi tiết (Mã lô `Tag MA_LO`, Tk tl, Tk gv,
     * Mã NVKD, Mã hàng, Hợp đồng, Mã kho, Tk vật tư, Mã bộ phận).
     * DLL: `txt<Field>` → `and <field> like N'..%'`; `dien_giai`/`nguoi_gd` dùng
     * `%..%`; chi tiết lọc trên `SOCT4`.
     */
    public bool $showFilter = false;

    public string $pNgayCt1 = '';

    public string $pNgayCt2 = '';

    public string $pSoCt1 = '';

    public string $pSoCt2 = '';

    public string $pSoTien1 = '';

    public string $pSoTien2 = '';

    public string $pMaHttt = '';

    public string $pNguoiGd = '';

    public string $pDienGiai = '';

    public string $pMaLo = '';

    public string $pTk_tl = '';

    public string $pTk_gv = '';

    public string $pMaNvkd = '';

    public string $pMaVt = '';

    public string $pMaHd = '';

    public string $pMaKho = '';

    public string $pTk_vt = '';

    public string $pMaBp = '';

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
            'pMaHttt', 'pNguoiGd', 'pDienGiai', 'pMaLo', 'pTk_tl', 'pTk_gv',
            'pMaNvkd', 'pMaVt', 'pMaHd', 'pMaKho', 'pTk_vt', 'pMaBp', 'pMa_kh',
        ] as $field) {
            $this->{$field} = '';
        }

        $this->showFilter = false;
    }

    public function hasFilter(): bool
    {
        foreach ([
            'pNgayCt1', 'pNgayCt2', 'pSoCt1', 'pSoCt2', 'pSoTien1', 'pSoTien2',
            'pMaHttt', 'pNguoiGd', 'pDienGiai', 'pMaLo', 'pTk_tl', 'pTk_gv',
            'pMaNvkd', 'pMaVt', 'pMaHd', 'pMaKho', 'pTk_vt', 'pMaBp', 'pMa_kh',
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

            // Task 596 — Tìm kiếm nâng cao (frmSoVchSO4Find + frmVoucherFind).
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
            if ('' !== trim($this->pSoTien1) && '' !== trim($this->pSoTien2)) {
                $keyPh[] = '(t_tt_nt between '.(float) $this->pSoTien1.' and '.(float) $this->pSoTien2.')';
            } elseif ('' !== trim($this->pSoTien1)) {
                $keyPh[] = 't_tt_nt >= '.(float) $this->pSoTien1;
            } elseif ('' !== trim($this->pSoTien2)) {
                $keyPh[] = 't_tt_nt <= '.(float) $this->pSoTien2;
            }
            if ('' !== trim($this->pMaHttt)) {
                $keyPh[] = "ma_httt like N'".$this->sqlStr($this->pMaHttt)."%'";
            }
            if ('' !== trim($this->pNguoiGd)) {
                $keyPh[] = "nguoi_gd like N'%".$this->sqlStr($this->pNguoiGd)."%'";
            }
            if ('' !== trim($this->pDienGiai)) {
                $keyPh[] = "dien_giai like N'%".$this->sqlStr($this->pDienGiai)."%'";
            }

            // Thông tin chi tiết → SOCT4.
            $ctFilter = "ma_cty = '{$maCty}'";
            foreach ([
                'ma_lo' => $this->pMaLo,
                'tk_tl' => $this->pTk_tl,
                'tk_gv' => $this->pTk_gv,
                'ma_nvkd' => $this->pMaNvkd,
                'ma_vt' => $this->pMaVt,
                'ma_hd' => $this->pMaHd,
                'ma_kho' => $this->pMaKho,
                'tk_vt' => $this->pTk_vt,
                'ma_bp' => $this->pMaBp,
            ] as $col => $val) {
                $val = trim((string) $val);
                if ('' === $val) {
                    continue;
                }
                $ctFilter .= " and {$col} like N'".$this->sqlStr($val)."%'";
            }

            $rows = AsSoFilt4::call([
                'pKeyPh' => implode(' and ', $keyPh),
                'pKeyCt' => $ctFilter,
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được phiếu nhập hàng bán trả lại: '.$e->getMessage();
        }

        // ⚠️ cty 001 có 4.130 chứng từ → render 4130 dòng + 2 link mỗi dòng vượt
        // 30s (max_execution_time). Cắt hiển thị 300 dòng đầu (giống cap report
        // F5 task 486); vẫn hiển thị tổng số để user biết.
        $allRows = collect($rows);
        $fullTotal = $allRows->count();
        $rows = $allRows->take(300);

        $items = collect($rows)->map(static fn ($item) => (object) [
            'stt_rec' => $item->stt_rec ?? '',
            'ma_ct' => $item->ma_ct ?? '',
            'ma_kh' => $item->ma_kh ?? '',
            'ten_kh' => $item->ten_kh ?? $item->ten_kh_vat ?? '',
            'so_hd' => $item->so_hd ?? '',
            'so_ct' => $item->so_ct ?? '',
            'ngay_ct' => isset($item->ngay_ct) ? substr((string) $item->ngay_ct, 0, 10) : '',
            'dien_giai' => $item->dien_giai ?? '',
            't_tien' => $item->t_tien ?? 0,
            't_thue' => $item->t_thue ?? 0,
            't_tt' => $item->t_tt ?? 0,
        ]);

        $chiTiet = collect();
        $sttRec = $this->selectedSttRec ?: ($items->first()->stt_rec ?? null);
        if (null !== $sttRec && '' !== $sttRec) {
            try {
                $chiTiet = collect(AsSOGetCT4::call([
                    'pMa_cty' => $maCty,
                    'pStt_rec' => $sttRec,
                    'pStruct' => '0',
                ]))->map(static fn ($r) => (object) [
                    'stt_rec0' => $r->stt_rec0 ?? '',
                    'ma_vt' => $r->ma_vt ?? '',
                    'ten_vt' => $r->ten_vt ?? '',
                    'dvt' => $r->dvt ?? '',
                    'ma_kho' => $r->ma_kho ?? '',
                    'ten_kho' => $r->ten_kho ?? '',
                    'ton_kho' => $r->ton_kho ?? 0,
                    'so_luong' => $r->so_luong ?? 0,
                    'gia' => $r->gia2 ?? $r->gia ?? 0,
                    'tien' => $r->tien2 ?? $r->tien ?? 0,
                    'tl_ck' => $r->tl_ck ?? 0,
                    'tien_ck' => $r->tien_ck ?? 0,
                    'ts_gtgt' => $r->ts_gtgt ?? 0,
                    'thue_gtgt' => $r->thue_gtgt ?? 0,
                    'tk_gv' => $r->tk_gv ?? '',
                    'ten_tk_gv' => $r->ten_tk_gv ?? '',
                    'ma_nvkd' => $r->ma_nvkd ?? '',
                    'ten_nvkd' => $r->ten_nvkd ?? '',
                ]);
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return view('catalog::so.vch.sovchso4', [
            'items' => $items,
            'total' => $fullTotal,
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
