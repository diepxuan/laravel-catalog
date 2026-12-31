{{-- Bảng cân đối kế toán — menu 02.50.05 (GLRptBCTC02).
     Thứ tự field theo ảnh SimbaERP frmGlRptBctc02:
     Mẫu báo cáo | Tiêu đề | Kỳ báo cáo (1 ngày) | [ ] Chỉ lên cho các chỉ tiêu có số liệu. --}}

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mẫu báo cáo</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMau" placeholder="01" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tiêu đề</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[420px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTieu_de" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Kỳ báo cáo</label>
    <div class="col-span-2">
        @livewire('catalog::component.timer', key('glrptbctc02-timer'))
        <x-input-error for="pNgay" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <span></span>
    <div class="col-span-2">
        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
            <input type="checkbox" wire:model="pChiTieuCoSoLieu" value="1" class="rounded text-blue-600" />
            Chỉ lên cho các chỉ tiêu có số liệu
        </label>
    </div>
</div>
