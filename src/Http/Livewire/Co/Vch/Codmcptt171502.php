<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Co\Vch;

use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 504 — CO: Cập nhật chi phí trả trước (CoDMCPTT), menu 17.15.02
 * (type=1 DV, active=1) — menu active chưa có component.
 *
 * Route: `co.vch.codmcptt171502` (auto-register — 2 menu cùng DLL nên có suffix).
 *
 * SP `asCoGetDMCPTT` (pMa_cty, pMa_cptt, pThoi_kh) — **3 tham số**;
 * form gốc `LoadData()` = (CompanyID, '', 0). Default: `pThoi_kh=0`.
 *
 * Dữ liệu thật (cty 001, pMa_cptt='', pThoi_kh=0) → **0 dòng**.
 *
 * Cột SELECT (36): ma_cty, ma_cptt, moduleid, tg, id, so_ct, ngay_ct, ten_cptt,
 * dvt, so_luong, don_gia, ng_gia, gt_da_kh, gt_cl, ky_pb, so_ky, kh_ky,
 * ngay_bdkh, ngay_tkh, kh_so_du, ngay_gt_cl, ngay_giam, tk_cptt, tk_cp, ma_bpsd,
 * ma_spct, ma_phi, cong_suat, tinh_kh, sua_kh, is_giam, is_het_kh, cdate, cuser,
 * ldate, luser, ksd.
 *
 * SP CRUD: `asCoInsDMCPTT`, `asCoUpdDMCPTT`, `asCoDelDMCPTT` (chưa port).
 */
class Codmcptt171502 extends Component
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
                'pThoi_kh' => 0,
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được danh mục chi phí trả trước: '.$e->getMessage();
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
            'kh_ky' => $item->kh_ky ?? 0,
            'ngay_bdkh' => $item->ngay_bdkh ?? null,
            'ngay_tkh' => $item->ngay_tkh ?? null,
            'kh_so_du' => $item->kh_so_du ?? 0,
            'ngay_gt_cl' => $item->ngay_gt_cl ?? null,
            'ngay_giam' => $item->ngay_giam ?? null,
            'tk_cptt' => $item->tk_cptt ?? '',
            'tk_cp' => $item->tk_cp ?? '',
            'ma_bpsd' => $item->ma_bpsd ?? '',
            'ma_spct' => $item->ma_spct ?? '',
            'ma_phi' => $item->ma_phi ?? '',
            'cong_suat' => $item->cong_suat ?? 0,
            'ksd' => (bool) ($item->ksd ?? false),
            'cdate' => $item->cdate ?? null,
            'cuser' => $item->cuser ?? '',
            'ldate' => $item->ldate ?? null,
            'luser' => $item->luser ?? '',
        ]);

        if ('' !== $this->pMa_cptt) {
            $s = mb_strtolower($this->pMa_cptt);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_cptt), $s)
                || str_contains(mb_strtolower((string) $it->ten_cptt), $s))->values();
        }

        return view('catalog::co.vch.codmcptt171502', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
