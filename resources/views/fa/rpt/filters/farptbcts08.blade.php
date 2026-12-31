{{-- Tình hình TSCĐ 08 — menu 20.20.31 (FARptBCTS08).
     Thứ tự field theo form gốc frmFARptBCTS08.cs (FA chưa có ảnh):
     Báo cáo | Tiêu đề | Kỳ báo cáo | Mã tài sản | Mã nhóm tài sản
     | Mã bộ phận sử dụng | radio VND/Ngoại tệ. --}}

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Báo cáo</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMau" placeholder="01" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tiêu đề</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[400px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTieu_de" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Kỳ báo cáo</label>
    <div class="col-span-2 flex flex-wrap items-center gap-2">
        <input type="date" class="w-[150px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pNgay1" />
        <span class="text-sm text-gray-500">-</span>
        <input type="date" class="w-[150px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pNgay2" />
        <x-input-error for="pNgay1" class="mt-1" />
        <x-input-error for="pNgay2" class="mt-1" />
    </div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Điều kiện lọc</h4>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã tài sản</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_tscd" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã nhóm tài sản</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_nhts" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã bộ phận sử dụng</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_bpsd" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Loại tiền</label>
    <div class="col-span-2 flex items-center gap-4">
        <span class="flex items-center gap-3 text-sm text-gray-700">
            <label class="inline-flex items-center gap-1"><input type="radio" wire:model="pLoaiNt" value="VND" class="text-blue-600" /> VND</label>
            <label class="inline-flex items-center gap-1"><input type="radio" wire:model="pLoaiNt" value="NT" class="text-blue-600" /> Ngoại tệ</label>
        </span>
    </div>
</div>
