{{-- Bảng cân đối số phát sinh các tài khoản — menu 02.50.02 (GLRptBCTC01).
     Thứ tự field theo ảnh SimbaERP `glrptbctc01-bang-can-doi-so-phat-sinh-loc.webp`:
     Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Tài khoản [331] | In đến bậc [9]
     | Lên cho tk sổ cái (checkbox) | Mã ngoại tệ + radio VND/Ngoại tệ. --}}

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mẫu báo cáo</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMau" placeholder="01" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tiêu đề</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[440px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTieu_de" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Kỳ báo cáo</label>
    <div class="col-span-2">
        @livewire('catalog::component.timer', key('glrptbctc01-timer'))
        <x-input-error for="Ngay_ct1" class="mt-1" />
        <x-input-error for="Ngay_ct2" class="mt-1" />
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
    <label class="text-right text-sm text-gray-700">In đến bậc</label>
    <div class="col-span-2">
        <input type="number" min="1" max="9" class="w-full max-w-[100px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pBac_tk" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <span></span>
    <div class="col-span-2">
        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
            <input type="checkbox" wire:model="pTk_sc" value="1" class="rounded text-blue-600" />
            Lên cho tk sổ cái
        </label>
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã ngoại tệ</label>
    <div class="col-span-2 flex flex-wrap items-center gap-4">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm disabled:bg-gray-100 disabled:text-gray-400" wire:model="pMa_nt" :disabled="$wire.pLoaiNt === 'VND'" />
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
