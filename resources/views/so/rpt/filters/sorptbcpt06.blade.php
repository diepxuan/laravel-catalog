<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Kỳ báo cáo</label>
    <div class="col-span-2">
        @livewire('catalog::component.timer', key('sorptbcpt06-timer'))
        <x-input-error for="pNgay1" class="mt-1" />
        <x-input-error for="pNgay2" class="mt-1" />
    </div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Khách hàng</h4>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã khách hàng</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[180px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_kh" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Nhóm khách hàng</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[180px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_nhkh" />
    </div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Vật tư / Kho</h4>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã vật tư</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[180px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_vt" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Nhóm vật tư</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[180px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_nhvt" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã kho</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[180px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_kho" />
    </div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Chứng từ</h4>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã hợp đồng</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[180px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_hd" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã ngoại tệ</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[180px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_NT" />
    </div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Chỉ tiêu</h4>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Nhóm / Chi tiết</label>
    <div class="col-span-2 flex items-center gap-2">
        <input type="text" class="w-full max-w-[180px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pGroup" placeholder="Nhóm" />
        <input type="text" class="w-full max-w-[180px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pDetail" placeholder="Chi tiết" />
    </div>
</div>
