<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\In\Proc;

use Diepxuan\Simba\StoredProcedures\AsINGetCDFIFO;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 529 — IN: Nhập tồn kho đầu kỳ NTXT (INCDFIFO), menu 14.10.23
 * (type=6, active=1).
 *
 * Route: `in.proc.incdfifo`.
 *
 * Danh mục `InCdFifo` ("Công nợ định mức FIFO" / "Nhập tồn kho đầu kỳ NTXT").
 * SP đọc: **`asINGetCDFIFO`** (**6 tham số** `@pMa_cty, @pNam, @pMa_kho,
 * @pMa_vt, @pStt_rec_nt, @pStt_rec0`) →
 * `SELECT a.ma_cty, a.nam, a.thang, a.stt_rec_nt, a.stt_rec0, a.ma_ct,
 *  a.stt_ntxt, a.ngay_ct, a.so_ct, a.ma_kho, a.ma_vt, vt.ten_vt, vt.dvt,
 *  a.so_luong, a.so_luong_qd, a.ma_nt, a.tien, a.tien_nt, a.tien_cp,
 *  a.tien_cp_nt, a.ton_kho, a.so_du, a.so_du_nt, a.tat_toan
 *  FROM dbo.InCdFifo a INNER JOIN dbo.InDmVt vt ON a.ma_cty = vt.ma_cty ...`
 * → cty 001 & 002: **0 dòng** (`InCdFifo` = 0 dòng).
 *
 * Form gốc: `frmINCDFIFO`.
 */
class Incdfifo extends Component
{
    public ?int $pNam = null;

    public string $pMa_kho = '';

    public string $pMa_vt = '';

    public ?string $errorMessage = null;

    public function mount(): void
    {
        $this->pNam ??= (int) now()->year;
    }

    public function render(): View
    {
        try {
            $rows = AsINGetCDFIFO::call([
                'pMa_cty' => (string) \CatalogService::company()->id,
                'pNam' => (int) $this->pNam,
                'pMa_kho' => $this->pMa_kho,
                'pMa_vt' => $this->pMa_vt,
                'pStt_rec_nt' => '',
                'pStt_rec0' => '',
            ]);
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = collect();
            $this->errorMessage = 'Không tải được tồn kho đầu kỳ NTXT: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'nam' => $item->nam ?? 0,
            'thang' => $item->thang ?? 0,
            'so_ct' => $item->so_ct ?? '',
            'ngay_ct' => $item->ngay_ct ?? null,
            'ma_kho' => $item->ma_kho ?? '',
            'ma_vt' => $item->ma_vt ?? '',
            'ten_vt' => $item->ten_vt ?? '',
            'dvt' => $item->dvt ?? '',
            'so_luong' => $item->so_luong ?? 0,
            'so_luong_qd' => $item->so_luong_qd ?? 0,
            'ma_nt' => $item->ma_nt ?? '',
            'tien' => $item->tien ?? 0,
            'tien_nt' => $item->tien_nt ?? 0,
            'ton_kho' => (bool) ($item->ton_kho ?? false),
            'tat_toan' => (bool) ($item->tat_toan ?? false),
        ]);

        if ('' !== $this->pMa_vt) {
            $s = mb_strtolower($this->pMa_vt);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->ma_vt), $s)
                || str_contains(mb_strtolower((string) $it->ten_vt), $s))->values();
        }

        return view('catalog::in.proc.incdfifo', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
