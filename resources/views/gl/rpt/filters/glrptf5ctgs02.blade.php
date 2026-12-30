{{-- F5 Chứng từ ghi sổ — menu 02.80.38 (GLRptF5CTGS02).
     Menu F5 là drilldown (frmDrilldownReport) — không có form lọc riêng;
     Portal dựng filter theo 5 tham số SP asGLRptF5CTGS02:
     Kỳ báo cáo (pNgay1..pNgay2) | Ngày lô | Số lô. --}}

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tiêu đề</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[460px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTieu_de" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Kỳ báo cáo</label>
    <div class="col-span-2">
        @livewire('catalog::component.timer', key('glrptf5ctgs02-timer'))
        <x-input-error for="pngay1" class="mt-1" />
        <x-input-error for="pngay2" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Ngày lô</label>
    <div class="col-span-2">
        <x-input-date class="w-full max-w-[200px] px-2 py-1 text-sm" wire:model="pngay_lo" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Số lô</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pso_lo" />
    </div>
</div>
