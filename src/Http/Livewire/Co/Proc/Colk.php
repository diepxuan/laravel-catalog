<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Co\Proc;

use Diepxuan\Simba\StoredProcedures\AsGetcolk;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 532 — CO: Nhập phát sinh lũy kế từ khi khởi công (COLK), menu 18.10.14
 * (type=6, active=1).
 *
 * Route: `co.proc.colk`.
 *
 * 🔑 Nguồn binding: `sysDAOInfo` table `COLK` → get_sp **`asGetcolk`**
 * (**6 tham số** `@pMa_cty, @pNam, @pThang, @pMa_spct, @pTk, @pTk_du`) →
 * `Select ma_cty, thang, nam, ma_spct, tk, tk_du, ps_no, ps_no_nt, ps_co,
 *  ps_co_nt from colk where Ma_cty = @pMa_cty and Thang = @pThang and
 *  Nam = @pNam and Ma_spct like @pMa_spct + '%' and Tk like @pTk + '%'`
 * → cty 001 & 002: **0 dòng** (`CoLk` = 0 dòng).
 *
 * Form gốc: `frmCoLk` (frmDMComplexView) + `frmCoLkEdit`.
 * `frmCoLk.GetData()` = (CompanyID, FinancialYear, **0**, "", "", "").
 * SP khác (sysDAOInfo): `asinscolk`, `asupdcolk`, `asdelcolk`.
 */
class Colk extends Component
{
    public ?int $pNam = null;

    public ?int $pThang = null;

    public string $pMa_spct = '';

    public string $pTk = '';

    public string $pTk_du = '';

    public ?string $errorMessage = null;

    public function mount(): void
    {
        $this->pNam ??= (int) session('year', now()->year);
        $this->pThang ??= (int) now()->month;
    }

    public function render(): View
    {
        try {
            $rows = AsGetcolk::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
                'pNam' => (int) $this->pNam,
                'pThang' => (int) $this->pThang,
                'pMa_spct' => $this->pMa_spct,
                'pTk' => $this->pTk,
                'pTk_du' => $this->pTk_du,
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được phát sinh lũy kế: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'thang' => $item->thang ?? 0,
            'nam' => $item->nam ?? 0,
            'ma_spct' => $item->ma_spct ?? '',
            'tk' => $item->tk ?? '',
            'tk_du' => $item->tk_du ?? '',
            'ps_no' => $item->ps_no ?? 0,
            'ps_no_nt' => $item->ps_no_nt ?? 0,
            'ps_co' => $item->ps_co ?? 0,
            'ps_co_nt' => $item->ps_co_nt ?? 0,
        ]);

        if ('' !== $this->pMa_spct) {
            $s = mb_strtolower($this->pMa_spct);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_spct), $s))->values();
        }

        return view('catalog::co.proc.colk', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
