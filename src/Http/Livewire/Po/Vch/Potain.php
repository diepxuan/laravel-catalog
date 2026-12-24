<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Po\Vch;

use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 079 — PO: Vào các hóa đơn GTGT đầu vào (POTaIn), menu 10.10.53.
 *
 * Route: `po.vch.potain`.
 *
 * SP `asGetTain` (pMa_cty, pStt_rec) lọc `where a.Ma_cty=@pMa_cty and
 * a.Stt_rec=@pStt_rec` → **bắt buộc** stt_rec; để trống = 0 dòng.
 * → Màn hình đọc trực tiếp bảng `Tain` (79 dòng cty 001) để liệt kê.
 */
class Potain extends Component
{
    public string $search = '';

    public ?string $selectedSttRec = null;

    public ?string $errorMessage = null;

    public function render(): View
    {
        try {
            $q = DB::connection('sqlsrv')->table('Tain')->where('ma_cty', (string) \CatalogService::company()->id);
            if ('' !== $this->search) {
                $s = $this->search;
                $q->where(static function ($w) use ($s): void {
                    $w->where('so_ct', 'like', "%{$s}%")
                        ->orWhere('so_ct0', 'like', "%{$s}%")
                        ->orWhere('ma_kh', 'like', "%{$s}%")
                        ->orWhere('ten_kh', 'like', "%{$s}%");
                });
            }
            $rows = $q->orderByDesc('ngay_ct')->get();
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được hoá đơn đầu vào: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($r) => (object) [
            'stt_rec' => $r->stt_rec ?? '',
            'ma_ct' => $r->ma_ct ?? '',
            'so_ct' => $r->so_ct ?? '',
            'so_ct0' => $r->so_ct0 ?? '',
            'ngay_ct' => isset($r->ngay_ct) ? substr((string) $r->ngay_ct, 0, 10) : '',
            'ma_kh' => $r->ma_kh ?? '',
            'ten_kh' => $r->ten_kh ?? '',
            'ten_vt' => $r->ten_vt ?? '',
            'so_luong' => $r->so_luong ?? 0,
            't_tien' => $r->t_tien ?? 0,
            't_thue' => $r->t_thue ?? 0,
            'thue_suat' => $r->thue_suat ?? 0,
            'ma_nt' => $r->ma_nt ?? '',
        ]);

        return view('catalog::po.vch.potain', [
            'items' => $items->slice(0, 500)->values(),
            'total' => $items->count(),
            'shown' => min($items->count(), 500),
        ])->layout('catalog::layouts.app');
    }
}
