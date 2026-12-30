{{-- F5 Báo cáo tồn kho cuối kỳ theo chỉ tiêu — menu 14.80.23
     (INRptF5CD05_kho). Menu F5 là drilldown — không có form lọc riêng; Portal
     dựng filter theo 10 tham số SP asINRptF5CD05_kho. --}}

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tiêu đề</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[460px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTieu_de" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Ngày</label>
    <div class="col-span-2">
        <x-input-date class="w-full max-w-[200px] px-2 py-1 text-sm" wire:model="pNgay" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã vật tư</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_vt" /></div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã kho</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_kho" /></div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã vị trí</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_vitri" /></div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">TK vật tư</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTk_vt" /></div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Nhóm vật tư</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_nhvt" /></div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã ngoại tệ</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_nt" /></div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Theo ĐVT</label>
    <div class="col-span-2">
        <select class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pdvt">
            <option value="0">0 - Kho</option>
            <option value="1">1 - Mua</option>
            <option value="2">2 - Bán</option>
        </select>
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã lô</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_lo" /></div>
</div>
