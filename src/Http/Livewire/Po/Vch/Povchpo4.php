<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Po\Vch;

use Diepxuan\Simba\StoredProcedures\AsPOGetCt4;
use Diepxuan\Simba\StoredProcedures\AsPOFilt4;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 463 — PO: Phiếu chi phí mua hàng (POVchPO4), menu 10.10.20.
 *
 * Route: `po.vch.povchpo4`.
 *
 * SP danh sách: `asPOFilt4` (pKeyPh, pKeyCt) → **40 dòng** (cty 001, 44 cột).
 * SP chi tiết:  `asPOGetCT4` (pMa_cty, pStt_rec, pStruct) → 3 dòng.
 *
 * Lưu ý: `pKeyPh` / `pKeyCt` là **đoạn SQL WHERE** (wrapper có helper `keyPh`/`keyCt`),
 * không phải giá trị đơn.
 */
class Povchpo4 extends Component
{
    public const MA_CT = 'PO4';

    public string $pSearch = '';

    public string $pMa_kh = '';

    public ?string $selectedSttRec = null;

    public ?string $errorMessage = null;

    /**
     * Task 594 — hộp **Tìm kiếm** nâng cao theo `frmPOVchPO4Find : frmVoucherFind`
     * (ảnh `po4-tim-kiem.webp`): Thông tin chung (Chứng từ ngày, Chứng từ số,
     * Số tiền — tag `t_tt_nt`, Mã khách hàng, Người giao dịch, Diễn giải,
     * Mã thanh toán) + Thông tin chi tiết (Mã kho, Mã hàng, Tk vật tư, Mã lô,
     * Hợp đồng, Số phiếu nhập, Mã bộ phận, Mã SPCT, Mã phí).
     * DLL: `txt<Field>` → `and <field> like N'..%'`; 2 field `dien_giai`/`nguoi_gd`
     * dùng `%..%`; `txtMa_Httt` / `txtMa_Lo` dùng `Tag` uppercase (`MA_LO`).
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

    public string $pMaKho = '';

    public string $pMaVt = '';

    public string $pTk_vt = '';

    public string $pMaLo = '';

    public string $pMaHd = '';

    public string $pSo_pn = '';

    public string $pMaBp = '';

    public string $pMaSpct = '';

    public string $pMaPhi = '';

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
            'pMaHttt', 'pNguoiGd', 'pDienGiai', 'pMaKho', 'pMaVt', 'pTk_vt',
            'pMaLo', 'pMaHd', 'pSo_pn', 'pMaBp', 'pMaSpct', 'pMaPhi',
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
            'pMaHttt', 'pNguoiGd', 'pDienGiai', 'pMaKho', 'pMaVt', 'pTk_vt',
            'pMaLo', 'pMaHd', 'pSo_pn', 'pMaBp', 'pMaSpct', 'pMaPhi',
            'pMa_kh',
        ] as $field) {
            if ('' !== trim($this->{$field})) {
                return true;
            }
        }

        return false;
    }

    public function mount(): void
    {
        $this->selectedSttRec = null;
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
            $keyCt = "ma_cty = '{$maCty}'";

            // Task 594 — Tìm kiếm nâng cao (frmPOVchPO4Find + frmVoucherFind).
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
                $keyPh[] = "(t_tt_nt between ".(float) $this->pSoTien1.' and '.(float) $this->pSoTien2.')';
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

            // Thông tin chi tiết → POCT4 (SP lọc bằng `stt_rec in (select ... POCT4 where @pKeyCt)`).
            $ctFilter = "ma_cty = '{$maCty}'";
            foreach ([
                'ma_kho' => $this->pMaKho,
                'ma_vt' => $this->pMaVt,
                'tk_vt' => $this->pTk_vt,
                'ma_lo' => $this->pMaLo,
                'ma_hd' => $this->pMaHd,
                'so_pn' => $this->pSo_pn,
                'ma_bp' => $this->pMaBp,
                'ma_spct' => $this->pMaSpct,
                'ma_phi' => $this->pMaPhi,
            ] as $col => $val) {
                $val = trim((string) $val);
                if ('' === $val) {
                    continue;
                }
                $ctFilter .= " and {$col} like N'".$this->sqlStr($val)."%'";
            }
            $keyCt = $ctFilter;

            $rows = AsPOFilt4::call([
                'pKeyPh' => implode(' and ', $keyPh),
                'pKeyCt' => $keyCt,
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được phiếu chi phí mua hàng: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'stt_rec' => $item->stt_rec ?? '',
            'ma_ct' => $item->ma_ct ?? '',
            'stt_rec0' => $item->stt_rec0 ?? '',
            'ma_kh' => $item->ma_kh ?? '',
            'ten_kh' => $item->ten_kh ?? '',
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
                $chiTiet = collect(AsPOGetCt4::call([
                    'pMa_cty' => $maCty,
                    'pStt_rec' => $sttRec,
                    'pStruct' => '0',
                ]))->map(static fn ($r) => (object) [
                    // Task 601 — ảnh `po4-phieu-chi-phi-mua-hang.webp` lưới chi tiết
                    // 14 cột: Mã hàng, Tên hàng, Đvt, Kho, Số lượng, Mã NT,
                    // Thành tiền, Chi phí VND, Lô, Hợp đồng, Bộ phận, Phí, SPCT, Số PN.
                    'stt_rec0' => $r->stt_rec0 ?? '',
                    'ma_vt' => $r->ma_vt ?? '',
                    'ten_vt' => $r->ten_vt ?? '',
                    'dvt' => $r->dvt ?? '',
                    'ma_kho' => $r->ma_kho ?? '',
                    'so_luong' => $r->so_luong ?? 0,
                    'ma_nt' => $r->ma_nt ?? '',
                    'tien0' => $r->tien0 ?? 0,
                    'cp' => $r->cp ?? 0,
                    'ma_lo' => $r->ma_lo ?? '',
                    'ma_hd' => $r->ma_hd ?? '',
                    'ma_bp' => $r->ma_bp ?? '',
                    'ma_phi' => $r->ma_phi ?? '',
                    'ma_spct' => $r->ma_spct ?? '',
                    'so_pn' => $r->so_pn ?? '',
                ]);
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return view('catalog::po.vch.povchpo4', [
            'items' => $items,
            'total' => $items->count(),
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
