{{-- Chứng từ ghi sổ — menu 02.30.02 (GLRptCTGS02).
     Thứ tự field theo ảnh SimbaERP frmGLRptCTGS02:
     Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Chứng từ từ số - đến số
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
        <input type="text" class="w-full max-w-[420px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTieu_de" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Kỳ báo cáo</label>
    <div class="col-span-2">
        @livewire('catalog::component.timer', key('glrptctgs02-timer'))
        <x-input-error for="pNgay_ct1" class="mt-1" />
        <x-input-error for="pNgay_ct2" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Chứng từ từ số</label>
    <div class="col-span-2 flex items-center gap-2">
        <input type="text" class="w-full max-w-[140px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pCtu1" />
        <span class="text-sm text-gray-500">đến số</span>
        <input type="text" class="w-full max-w-[140px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pCtu2" />
        <x-input-error for="pCtu2" class="mt-1" />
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
