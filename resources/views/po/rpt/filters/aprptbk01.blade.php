<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mẫu báo cáo</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMau" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tiêu đề</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[560px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTieu_de" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Kỳ báo cáo</label>
    <div class="col-span-2">
        @livewire('catalog::component.timer', key('aprptbk01-timer'))
        <x-input-error for="pNgay1" class="mt-1" />
        <x-input-error for="pNgay2" class="mt-1" />
    </div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Chứng từ</h4>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Chứng từ số</label>
    <div class="col-span-2 flex items-center gap-2">
        <input type="text" class="w-full max-w-[180px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pSoct1" />
        <span class="text-sm text-gray-500">-</span>
        <label class="text-sm text-gray-700">Đến số</label>
        <input type="text" class="w-full max-w-[180px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pSoct2" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Số phiếu nhập</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[180px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pSo_PN" />
    </div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Nhà cung cấp</h4>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã NCC</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-khachhang mode="nhacungcap" wire:model="pMa_kh" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4"><label class="text-right text-sm text-gray-700">P loại NCC1</label><div class="col-span-2"><input type="text" class="w-full max-w-[260px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_plkh1" /></div></div>
<div class="grid grid-cols-3 items-center gap-4"><label class="text-right text-sm text-gray-700">P loại NCC2</label><div class="col-span-2"><input type="text" class="w-full max-w-[260px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_plkh2" /></div></div>
<div class="grid grid-cols-3 items-center gap-4"><label class="text-right text-sm text-gray-700">P loại NCC3</label><div class="col-span-2"><input type="text" class="w-full max-w-[260px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_plkh3" /></div></div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Hợp đồng</h4>

<div class="grid grid-cols-3 items-center gap-4"><label class="text-right text-sm text-gray-700">Mã hợp đồng</label><div class="col-span-2"><input type="text" class="w-full max-w-[260px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_hd" /></div></div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Vật tư</h4>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã vật tư</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-indmvt wire:model="pMa_vt" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã nhóm vật tư</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-indmnhvt wire:model="pMa_nhvt" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4"><label class="text-right text-sm text-gray-700">Mã SPCT</label><div class="col-span-2"><input type="text" class="w-full max-w-[260px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_spct" /></div></div>
<div class="grid grid-cols-3 items-center gap-4"><label class="text-right text-sm text-gray-700">Mã kho</label><div class="col-span-2"><input type="text" class="w-full max-w-[260px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_kho" /></div></div>
<div class="grid grid-cols-3 items-center gap-4"><label class="text-right text-sm text-gray-700">Mã lô</label><div class="col-span-2"><input type="text" class="w-full max-w-[260px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_lo" /></div></div>
<div class="grid grid-cols-3 items-center gap-4"><label class="text-right text-sm text-gray-700">Mã bộ phận</label><div class="col-span-2"><input type="text" class="w-full max-w-[260px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_bp" /></div></div>
<div class="grid grid-cols-3 items-center gap-4"><label class="text-right text-sm text-gray-700">Mã ngoại tệ</label><div class="col-span-2"><input type="text" class="w-full max-w-[260px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_nt" /></div></div>
<div class="grid grid-cols-3 items-center gap-4"><label class="text-right text-sm text-gray-700">Mã phi</label><div class="col-span-2"><input type="text" class="w-full max-w-[260px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_phi" /></div></div>
