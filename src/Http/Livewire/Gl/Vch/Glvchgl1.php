<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Gl\Vch;

use Diepxuan\Simba\StoredProcedures\AsGLFilt1;
use Diepxuan\Simba\StoredProcedures\AsGLGetCt1;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 467 — GL: Phiếu kế toán (GLVchGL1), menu 02.10.02.
 *
 * Route: `gl.vch.glvchgl1`.
 *
 * SP danh sách: `asGLFilt1` (pKeyPh, pKeyCt — đoạn SQL WHERE) → **29 dòng**.
 * SP chi tiết:  `asGLGetCt1` (pMa_cty, pStt_rec, pStruct) → 2 dòng.
 *
 * Bảng: `GlPh1` (29 dòng cty 001), `GlCt1` (58 dòng).
 */
class Glvchgl1 extends Component
{
    public const MA_CT = 'GL1';

    public string $pSearch = '';

    public ?string $selectedSttRec = null;

    public ?string $errorMessage = null;

    /**
     * Task 597 — hộp **Tìm kiếm** nâng cao theo `frmGlVchGL1Find : frmVoucherFind`
     * (ảnh `glvchgl1-tim-kiem.webp`): Thông tin chung (Chứng từ ngày, Chứng từ số,
     * Số tiền — tag `t_tt_nt`) + Thông tin chi tiết (Mã khách hàng, Tài khoản,
     * Mã bộ phận, Mã phí, Mã hợp đồng, Mã SPCT, Mã lô, Diễn giải).
     * DLL: `txt<Field>` → `and <field> like N'..%'`; `Dien_giai` dùng `%..%`;
     * chi tiết lọc trên `GLCT1` (`asGLFilt1` dùng `pKeyCt` cho GLCT1).
     */
    public bool $showFilter = false;

    public string $pNgayCt1 = '';

    public string $pNgayCt2 = '';

    public string $pSoCt1 = '';

    public string $pSoCt2 = '';

    public string $pSoTien1 = '';

    public string $pSoTien2 = '';

    public string $pMaKh = '';

    public string $pTK = '';

    public string $pMaBp = '';

    public string $pMaPhi = '';

    public string $pMaHd = '';

    public string $pMaSpct = '';

    public string $pMaLo = '';

    public string $pDienGiai = '';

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
            'pMaKh', 'pTK', 'pMaBp', 'pMaPhi', 'pMaHd', 'pMaSpct', 'pMaLo',
            'pDienGiai',
        ] as $field) {
            $this->{$field} = '';
        }

        $this->showFilter = false;
    }

    public function hasFilter(): bool
    {
        foreach ([
            'pNgayCt1', 'pNgayCt2', 'pSoCt1', 'pSoCt2', 'pSoTien1', 'pSoTien2',
            'pMaKh', 'pTK', 'pMaBp', 'pMaPhi', 'pMaHd', 'pMaSpct', 'pMaLo',
            'pDienGiai',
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
                $keyPh[] = "so_ct like N'%{$s}%'";
            }

            // Task 597 — Tìm kiếm nâng cao (frmGlVchGL1Find + frmVoucherFind).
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

            // Thông tin chi tiết → GLCT1.
            $ctFilter = "ma_cty = '{$maCty}'";
            foreach ([
                'ma_kh' => $this->pMaKh,
                'tk' => $this->pTK,
                'ma_bp' => $this->pMaBp,
                'ma_phi' => $this->pMaPhi,
                'ma_hd' => $this->pMaHd,
                'ma_spct' => $this->pMaSpct,
                'ma_lo' => $this->pMaLo,
            ] as $col => $val) {
                $val = trim((string) $val);
                if ('' === $val) {
                    continue;
                }
                $ctFilter .= " and {$col} like N'".$this->sqlStr($val)."%'";
            }
            if ('' !== trim($this->pDienGiai)) {
                $ctFilter .= " and dien_giai like N'%".$this->sqlStr($this->pDienGiai)."%'";
            }

            $rows = AsGLFilt1::call([
                'pKeyPh' => implode(' and ', $keyPh),
                'pKeyCt' => $ctFilter,
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được phiếu kế toán: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'stt_rec' => $item->stt_rec ?? '',
            'ma_ct' => $item->ma_ct ?? '',
            'so_ct' => $item->so_ct ?? '',
            'ngay_ct' => isset($item->ngay_ct) ? substr((string) $item->ngay_ct, 0, 10) : '',
            'ma_nt' => $item->ma_nt ?? '',
            't_tien' => $item->t_tien ?? 0,
            't_thue_vao' => $item->t_thue_vao ?? 0,
            't_thue_ra' => $item->t_thue_ra ?? 0,
            't_tt' => $item->t_tt ?? 0,
        ]);

        $chiTiet = collect();
        $sttRec = $this->selectedSttRec ?: ($items->first()->stt_rec ?? null);
        if (null !== $sttRec && '' !== $sttRec) {
            try {
                $chiTiet = collect(AsGLGetCt1::call([
                    'pMa_cty' => $maCty,
                    'pStt_rec' => $sttRec,
                    'pStruct' => '0',
                ]))->map(static fn ($r) => (object) [
                    // Task 604 — ảnh `glvchgl1-phieu-ke-toan.webp` lưới chi tiết 7 cột:
                    // TK, Mã KH, Tên khách, Ps nợ VND, Ps có VND, Diễn giải, ĐK.
                    'stt_rec0' => $r->stt_rec0 ?? '',
                    'tk' => $r->tk ?? '',
                    'tk_cn' => $r->tk_cn ?? '',
                    'dien_giai' => $r->dien_giai ?? '',
                    'ps_no' => $r->ps_no ?? 0,
                    'ps_co' => $r->ps_co ?? 0,
                    'ma_nt' => $r->ma_nt ?? '',
                    'ma_kh' => $r->ma_kh ?? '',
                    'ten_kh' => $r->ten_kh ?? '',
                    'nh_dk' => $r->nh_dk ?? '',
                ]);
            } catch (\Throwable $e) {
                report($e);
            }
        }

        return view('catalog::gl.vch.glvchgl1', [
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
