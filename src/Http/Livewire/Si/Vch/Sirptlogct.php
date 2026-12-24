<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Si\Vch;

use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 099 — SI: Thống kê cập nhật chứng từ (SIRptLOGCT), menu 90.30.20.
 *
 * Route: `si.vch.sirptlogct`.
 *
 * SP `asSIRptLogCt` (pMa_cty, pNgay1, pNgay2, pAction, pMa_ct, pUser) **NÉM LỖI**
 * `Invalid column name 'stt_rec'` → không dùng được.
 * → Màn hình đọc trực tiếp bảng `LogCt` (91.793 dòng cty 001) và lọc.
 */
class Sirptlogct extends Component
{
    public string $search = '';

    public string $pMa_ct = '';

    public string $pAction = '';

    public string $pDateFrom = '';

    public string $pDateTo = '';

    public ?string $errorMessage = null;

    public function render(): View
    {
        try {
            $q = DB::connection('sqlsrv')->table('LogCt')->where('ma_cty', (string) \CatalogService::company()->id);

            if ('' !== $this->pMa_ct) {
                $q->where('ma_ct', $this->pMa_ct);
            }
            if ('' !== $this->pAction) {
                $q->where('action', 'like', trim($this->pAction).'%');
            }
            if ('' !== $this->pDateFrom) {
                $q->where('date', '>=', $this->pDateFrom);
            }
            if ('' !== $this->pDateTo) {
                $q->where('date', '<=', $this->pDateTo.' 23:59:59');
            }
            if ('' !== $this->search) {
                $s = $this->search;
                $q->where(static function ($w) use ($s): void {
                    $w->where('stt_rec', 'like', "%{$s}%")
                        ->orWhere('ma_ct', 'like', "%{$s}%")
                        ->orWhere('user', 'like', "%{$s}%")
                        ->orWhere('content', 'like', "%{$s}%");
                });
            }

            $total = (clone $q)->count();
            $rows = $q->orderByDesc('date')->limit(300)->get();
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $total = 0;
            $this->errorMessage = 'Không tải được nhật ký cập nhật: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($r) => (object) [
            'stt_rec' => $r->stt_rec ?? '',
            'ma_ct' => $r->ma_ct ?? '',
            'action' => trim((string) ($r->action ?? '')),
            'user' => $r->user ?? '',
            'date' => isset($r->date) ? substr((string) $r->date, 0, 19) : '',
            'content' => mb_substr((string) ($r->content ?? ''), 0, 60),
        ]);

        return view('catalog::si.vch.sirptlogct', [
            'items' => $items,
            'total' => $total,
            'shown' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
