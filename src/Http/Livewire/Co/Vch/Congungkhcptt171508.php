<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Co\Vch;

use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 505 — CO: Ngừng phân bổ chi phí trả trước (CoNgungKHCPTT), menu 17.15.08
 * (type=1, active=1).
 *
 * Route: `co.vch.congungkhcptt171508`.
 *
 * 🔑 CÙNG SP `asCoGetDMCPTT` với task 504 (CoDMCPTT) nhưng **`pThoi_kh=1`**
 * (form gốc `frmCoNgungKhCPTT.GetData()` = (CompanyID, "", **true**)) →
 * danh sách chi phí cần ngừng phân bổ.
 * Nhánh `@pThoi_kh=1` cũng **0 dòng** (cty 001).
 *
 * SP sửa: `asCoUpdNgungKH_CPTT`; xoá: `asCoDelNgungKH_CPTT`.
 *
 * Cột SELECT giống `asCoGetDMCPTT` 36 cột (task 504).
 */
class Congungkhcptt171508 extends Component
{
    public const MODULE_SLUG = 'co';

    public string $pMa_cptt = '';

    public ?string $errorMessage = null;

    public function render(): View
    {
        try {
            $rows = \Diepxuan\Simba\StoredProcedures\AsCoGetDMCPTT::call([
                'pMa_cty' => \Diepxuan\Catalog\Support\CompanyCode::current(),
                'pMa_cptt' => $this->pMa_cptt,
                'pThoi_kh' => 1,
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh sách ngừng phân bổ: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'ma_cptt' => $item->ma_cptt ?? '',
            'so_ct' => $item->so_ct ?? '',
            'ngay_ct' => $item->ngay_ct ?? null,
            'ten_cptt' => $item->ten_cptt ?? '',
            'dvt' => $item->dvt ?? '',
            'so_luong' => $item->so_luong ?? 0,
            'don_gia' => $item->don_gia ?? 0,
            'ng_gia' => $item->ng_gia ?? 0,
            'gt_da_kh' => $item->gt_da_kh ?? 0,
            'gt_cl' => $item->gt_cl ?? 0,
            'ky_pb' => $item->ky_pb ?? '',
            'so_ky' => $item->so_ky ?? 0,
            'ksd' => (bool) ($item->ksd ?? false),
        ]);

        if ('' !== $this->pMa_cptt) {
            $s = mb_strtolower($this->pMa_cptt);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_cptt), $s)
                || str_contains(mb_strtolower((string) $it->ten_cptt), $s))->values();
        }

        return view('catalog::co.vch.congungkhcptt171508', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
