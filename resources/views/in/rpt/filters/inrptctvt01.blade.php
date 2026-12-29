{{-- Sổ chi tiết vật tư / Thẻ kho — menu 14.20.29 / 14.20.02 (INRptCTVT01).
     Thứ tự + nhãn theo ảnh SimbaERP `inrptctvt01-so-chi-tiet-vat-tu-loc.webp`
     + form gốc frmINRptCTVT01.cs:
     Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Mã kho | Mã vật tư | TK VT
     | Đơn vị tính (3 lựa chọn).
     ⚠️ SP dùng '=' cho @pMa_vt và @pMa_kho → BẮT BUỘC nhập cả 2. --}}

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mẫu báo cáo</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMau" placeholder="01" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tiêu đề</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[460px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTieu_de" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Kỳ báo cáo</label>
    <div class="col-span-2">
        @livewire('catalog::component.timer', key('inrptctvt01-timer'))
        <x-input-error for="pNgay1" class="mt-1" />
        <x-input-error for="pNgay2" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã kho</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-indmkho wire:model="pMa_kho" />
        <x-input-error for="pMa_kho" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã vật tư</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-indmvt wire:model="pMa_vt" />
        <x-input-error for="pMa_vt" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">TK VT</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-taikhoan wire:model="pTK_vt" />
        <x-input-error for="pTK_vt" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Đơn vị tính</label>
    <div class="col-span-2">
        <select wire:model="pDVT" class="w-full max-w-[170px] rounded-md border-gray-300 py-1 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
            <option value="0">Đơn vị kho</option>
            <option value="1">Đơn vị mua</option>
            <option value="2">Đơn vị bán</option>
        </select>
    </div>
</div>

{{-- Field form gốc có nhưng ảnh chưa hiện --}}
<div class="hidden">
    <input type="text" wire:model="pMa_vitri" />
    <input type="text" wire:model="pMa_nt" />
    <input type="text" wire:model="pMau_bc" />
</div>
