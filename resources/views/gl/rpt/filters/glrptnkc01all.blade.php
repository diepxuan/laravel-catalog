{{-- Sổ cái tài khoản — menu 02.25.02 (GLRptNKC01All).
     Thứ tự field theo ảnh SimbaERP frmGlRptNKC01All (tab "Sổ cái"):
     Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Tài khoản [331] | In đến bậc [9]
     | Lên tk sổ cái | Đánh STT theo sổ NKC | Mã ngoại tệ + radio VND/Ngoại tệ. --}}

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mẫu báo cáo</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model.live="pMau" placeholder="01" />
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
        @livewire('catalog::component.timer', key('glrptnkc01all-timer'))
        <x-input-error for="Ngay_ct1" class="mt-1" />
        <x-input-error for="Ngay_ct2" class="mt-1" />
    </div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Tài khoản</h4>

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
        <input type="number" min="1" max="9" class="w-full max-w-[100px] rounded-md border-gray-300 px-2 py-1 text-sm disabled:bg-gray-100 disabled:text-gray-400" wire:model="pBac_tk" :disabled="$wire.pMau === '01'" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <span></span>
    <div class="col-span-2 flex flex-wrap items-center gap-6">
        <label class="inline-flex items-center gap-2 text-sm" :class="$wire.pMau === '01' ? 'text-gray-400' : 'text-gray-700'">
            <input type="checkbox" wire:model="pTk_sc" value="1" class="rounded text-blue-600 disabled:bg-gray-100" :disabled="$wire.pMau === '01'" />
            Lên tk sổ cái
        </label>
        <label class="inline-flex items-center gap-2 text-sm" :class="$wire.pMau === '01' ? 'text-gray-700' : 'text-gray-400'">
            <input type="checkbox" wire:model="pStt_dong_nkc" value="1" class="rounded text-blue-600 disabled:bg-gray-100" :disabled="$wire.pMau !== '01'" />
            Đánh STT theo sổ NKC
        </label>
    </div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Loại tiền</h4>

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
