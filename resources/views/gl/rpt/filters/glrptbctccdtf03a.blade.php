{{-- Thực hiện đầu tư theo dự án, công trình, hạng mục công trình — 02.55.03.
     Thứ tự field theo ảnh SimbaERP frmGLRptBctcCdtf03A:
     Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | TK xây lắp | TK thiết bị
     | TK bồi thường | TK QLDA | TK tư vấn | TK khác | Mã SPCT. --}}

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mẫu báo cáo</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMau" placeholder="01" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tiêu đề</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[580px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTieu_de" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Kỳ báo cáo</label>
    <div class="col-span-2">
        @livewire('catalog::component.timer', key('glrptbctccdtf03a-timer'))
        <x-input-error for="pNgay1" class="mt-1" />
        <x-input-error for="pNgay2" class="mt-1" />
    </div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Tài khoản</h4>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tk xây lắp</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-taikhoan wire:model="pTk_xl" />
        <x-input-error for="pTk_xl" class="mt-1" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tk thiết bị</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-taikhoan wire:model="pTk_tb" />
        <x-input-error for="pTk_tb" class="mt-1" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tk bồi thường</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-taikhoan wire:model="pTk_bt" />
        <x-input-error for="pTk_bt" class="mt-1" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tk QLDA</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-taikhoan wire:model="pTk_ql" />
        <x-input-error for="pTk_ql" class="mt-1" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tk tư vấn</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-taikhoan wire:model="pTk_tv" />
        <x-input-error for="pTk_tv" class="mt-1" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tk khác</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-taikhoan wire:model="pTk_khac" />
        <x-input-error for="pTk_khac" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã SPCT</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_SPCT" />
    </div>
</div>
