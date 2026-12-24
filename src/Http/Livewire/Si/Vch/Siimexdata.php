<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Si\Vch;

use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 219 — SI: Chuyển số liệu import/export (SiImExData), menu 90.30.05.
 *
 * SP đọc: `asSiGetImExDataInfo` (pMa_Cty, pCodeName) → 25 dòng (cty 001).
 * SP ghi: `asSiInsertImExData` (pXmlData, pTable_name, pWs_id, pNgay1, pNgay2,
 *         pProc, pMa_cty, pDel, pMa_ct) — KHÔNG gọi từ màn hình này.
 */
class Siimexdata extends Component
{
    public string $pCodeName = '';

    public string $search = '';

    public ?string $errorMessage = null;

    public function render(): View
    {
        try {
            $rows = DB::connection('sqlsrv')->select(
                "EXEC asSiGetImExDataInfo @pMa_Cty=?, @pCodeName=?",
                [(string) \CatalogService::company()->id, $this->pCodeName]
            );
            $this->errorMessage = null;
        } catch (\Throwable $e) {
            report($e);
            $rows = [];
            $this->errorMessage = 'Không tải được danh sách chuyển số liệu: '.$e->getMessage();
        }

        $items = collect($rows)->map(static fn ($item) => (object) [
            'type' => $item->Type ?? $item->type ?? '',
            'code_name' => $item->code_name ?? '',
            'description' => $item->description ?? '',
            'table1' => $item->table1 ?? '',
            'table2' => $item->table2 ?? '',
            'table3' => $item->table3 ?? '',
        ]);

        if ('' !== $this->search) {
            $s = mb_strtolower($this->search);
            $items = $items->filter(static fn ($it) => str_contains(mb_strtolower((string) $it->code_name), $s)
                || str_contains(mb_strtolower((string) $it->description), $s))->values();
        }

        return view('catalog::si.vch.siimexdata', [
            'items' => $items,
            'total' => $items->count(),
        ])->layout('catalog::layouts.app');
    }
}
