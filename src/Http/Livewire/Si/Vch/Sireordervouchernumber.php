<?php

declare(strict_types=1);

namespace Diepxuan\Catalog\Http\Livewire\Si\Vch;

use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use Livewire\Component;

/**
 * Task 221 — SI: Sắp xếp lại số chứng từ (SiReOrderVoucherNumber), menu 90.30.17.
 *
 * SP đọc danh sách: `asSiGetDmCt4ReOrderVN` (pMa_cty, pNgay1, pNgay2, pLanguage)
 * → 31 dòng (cty 001).
 *
 * SP thực hiện (KHÔNG gọi trong hiển thị): `asSiReOrderVoucherNumber`
 * (pMa_cty, pMa_ct, pSo_ct, pNgay1, pNgay2, pUser) — đổi số chứng từ.
 */
class Sireordervouchernumber extends Component
{
    public ?string $pNgay1 = null;

    public ?string $pNgay2 = null;

    public string $pLanguage = 'vi-VN';

    public ?string $errorMessage = null;

    /** @var list<array<string,mixed>> */
    public array $rows = [];

    public ?int $selectedRowIndex = null;

    /** @var array<string,mixed> */
    public array $selectedRow = [];

    public function mount(): void
    {
        $timer = \CatalogService::timer();
        $this->pNgay1 = (string) ($timer['from'] ?? now()->startOfMonth()->toDateString());
        $this->pNgay2 = (string) ($timer['to'] ?? now()->toDateString());
    }

    public function submit(): void
    {
        $this->errorMessage = null;

        $this->validate([
            'pNgay1' => ['required', 'date'],
            'pNgay2' => ['required', 'date', 'after_or_equal:pNgay1'],
        ]);

        try {
            $raw = DB::connection('sqlsrv')->select(
                "EXEC asSiGetDmCt4ReOrderVN @pMa_cty=?, @pNgay1=?, @pNgay2=?, @pLanguage=?",
                [
                    (string) \CatalogService::company()->id,
                    $this->pNgay1,
                    $this->pNgay2,
                    $this->pLanguage,
                ]
            );
        } catch (\Throwable $e) {
            report($e);
            $this->rows = [];
            $this->errorMessage = 'Không tải được danh sách chứng từ: '.$e->getMessage();

            return;
        }

        $this->rows = array_map(static fn ($x) => (array) $x, $raw);
        $this->clearSelectedRow();
    }

    public function selectRow(int $index): void
    {
        if (!isset($this->rows[$index])) {
            $this->clearSelectedRow();

            return;
        }

        $this->selectedRowIndex = $index;
        $this->selectedRow = $this->rows[$index];
    }

    public function clearSelectedRow(): void
    {
        $this->selectedRowIndex = null;
        $this->selectedRow = [];
    }

    public function render(): View
    {
        return view('catalog::si.vch.sireordervouchernumber', [
            'rows' => $this->rows,
            'columns' => [] !== $this->rows ? array_keys($this->rows[0]) : [],
        ])->layout('catalog::layouts.app');
    }
}
