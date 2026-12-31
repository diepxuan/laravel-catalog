{{-- Báo cáo kết quả hoạt động kinh doanh — menu 02.50.08 (GLRptBCTC03).
     Thứ tự field theo ảnh SimbaERP frmGlRptBctc03:
     Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Kỳ trước | Mã bộ phận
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
        <input type="text" class="w-full max-w-[480px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTieu_de" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Kỳ báo cáo</label>
    <div class="col-span-2 flex flex-wrap items-center gap-2">
        <input type="date" class="w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pNgay_Ct1" />
        <span class="text-sm text-gray-500">-</span>
        <input type="date" class="w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pNgay_Ct2" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Kỳ trước</label>
    <div class="col-span-2 flex flex-wrap items-center gap-2">
        <input type="date" class="w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pNgay_Ct01" />
        <span class="text-sm text-gray-500">-</span>
        <input type="date" class="w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pNgay_Ct02" />
    </div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Bộ lọc khác</h4>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã bộ phận</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-bophan wire:model="pMa_bp" />
        <x-input-error for="pMa_bp" class="mt-1" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã ngoại tệ</label>
    <div class="col-span-2 flex flex-wrap items-center gap-4">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm disabled:bg-gray-100 disabled:text-gray-400" wire:model="pMa_Nt" :disabled="$wire.pLoaiNt === 'VND'" />
        <span class="flex items-center gap-3 text-sm text-gray-700">
            <label class="inline-flex items-center gap-1">
                <input type="radio" wire:model.live="pLoaiNt" value="VND" class="text-blue-600" />
                VND
            </label>
            <label class="inline-flex items-center gap-1">
                <input type="radio" wire:model.live="pLoaiNt" value="NT" class="text-blue-600" />
                Ngoại tệ
            </label>
        </span>
    </div>
</div>
