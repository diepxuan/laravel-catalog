{{-- Bảng cân đối phát sinh một TK theo ngày — menu 02.60.05 (GLRptBCPT02).
     Thứ tự + nhãn theo ảnh SimbaERP
     `glrptbcpt02-bang-can-doi-phat-sinh-mot-tk-theo-ngay-loc.webp`
     + form gốc frmGLRptBCPT02.cs:
     Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Tài khoản [241]
     | Mã ngoại tệ + radio VND/Ngoại tệ. --}}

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
        @livewire('catalog::component.timer', key('glrptbcpt02-timer'))
        <x-input-error for="pNgay1" class="mt-1" />
        <x-input-error for="pNgay2" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tài khoản</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-taikhoan wire:model="pTk" />
        <x-input-error for="pTk" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã ngoại tệ</label>
    <div class="col-span-2 flex items-center gap-4">
        <input type="text" class="w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_Nt" />
        <span class="flex items-center gap-3 text-sm text-gray-700">
            <label class="inline-flex items-center gap-1"><input type="radio" wire:model="pLoaiNt" value="VND" class="text-blue-600" /> VND</label>
            <label class="inline-flex items-center gap-1"><input type="radio" wire:model="pLoaiNt" value="NT" class="text-blue-600" /> Ngoại tệ</label>
        </span>
    </div>
</div>
