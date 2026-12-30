{{-- F5 Báo cáo chi tiết lãi lỗ theo hợp đồng — menu 06.80.20
     (SORptLaiLoHopDong). Menu F5 là drilldown — không có form lọc riêng;
     Portal dựng filter theo 11 tham số SP asSORptLaiLoHopDong. --}}

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tiêu đề</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[520px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTieu_de" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Kỳ báo cáo</label>
    <div class="col-span-2">
        @livewire('catalog::component.timer', key('sorptlailohopdong-timer'))
        <x-input-error for="pngay1" class="mt-1" />
        <x-input-error for="pngay2" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã hợp đồng</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_hd" /></div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã khách hàng</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_kh" /></div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Doanh thu</h4>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">TK doanh thu</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTk_DT" /></div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">TK đối ứng DT</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTkDu_DT" /></div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">PS nợ/có DT</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[80px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pPsNc_DT" /></div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Chi phí</h4>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">TK chi phí</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTk_CP" /></div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">TK đối ứng CP</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTkDu_CP" /></div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">PS nợ/có CP</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[80px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pPsNc_CP" /></div>
</div>
