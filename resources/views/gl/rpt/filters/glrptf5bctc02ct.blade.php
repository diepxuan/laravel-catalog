{{-- F5 Bảng cân đối kế toán - Sổ chi tiết chữ T một tài khoản — menu 02.80.14
     (GLRptF5BCTC02CT). Menu F5 là drilldown (frmDrilldownReport) — không có
     form lọc riêng; Portal dựng filter theo 4 tham số SP asGLRptF5BCTC02CT:
     Kỳ báo cáo (pNgay1..pNgay2) | Tài khoản. --}}

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tiêu đề</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[560px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTieu_de" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Kỳ báo cáo</label>
    <div class="col-span-2">
        @livewire('catalog::component.timer', key('glrptf5bctc02ct-timer'))
        <x-input-error for="pngay1" class="mt-1" />
        <x-input-error for="pngay2" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tài khoản</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-taikhoan wire:model="ptk" />
    </div>
</div>
