{{-- Bảng kê hoá đơn mua vào — menu 02.40.02 (GLRptBCT01).
     Thứ tự + nhãn theo ảnh SimbaERP `glrptbct01-bang-ke-hoa-don-mua-vao-loc.webp`
     + form gốc frmGLRptBCT01.cs:
     Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Thuế suất [0.00] | Tài khoản thuế [331]
     | Tài khoản đ/ư | Mã bộ phận. --}}

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mẫu báo cáo</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMau" placeholder="01" />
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
        @livewire('catalog::component.timer', key('glrptbct01-timer'))
        <x-input-error for="pNgay1" class="mt-1" />
        <x-input-error for="pNgay2" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Thuế suất</label>
    <div class="col-span-2">
        <input type="number" step="0.01" class="w-full max-w-[100px] rounded-md border-gray-300 px-2 py-1 text-right text-sm" wire:model="pThue_suat" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tài khoản thuế</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-taikhoan wire:model="pTk_thue" />
        <x-input-error for="pTk_thue" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tài khoản đ/ư</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-taikhoan wire:model="pTk_du" />
        <x-input-error for="pTk_du" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã bộ phận</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_bp" />
    </div>
</div>
