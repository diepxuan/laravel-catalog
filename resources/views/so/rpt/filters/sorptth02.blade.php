{{-- Tổng hợp bán hàng theo kỳ — menu 06.20.11 / 06.20.71 / 06.20.74 (SORptTH02).
     Form gốc frmSORptTH02.cs:
     Mẫu báo cáo | Tiêu đề | Từ tháng | Năm | Số kỳ | Loại (tháng/quý/năm)
     | Loại chứng từ (asSIGetDmSo_ct) | Mã ngoại tệ + checkbox Ngoại tệ. --}}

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
    <label class="text-right text-sm text-gray-700">Từ tháng</label>
    <div class="col-span-2">
        <input type="number" min="1" max="12" class="w-[100px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pThang" />
        <x-input-error for="pThang" class="mt-1" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Năm</label>
    <div class="col-span-2">
        <input type="number" min="1900" max="2100" class="w-[110px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pNam" />
        <x-input-error for="pNam" class="mt-1" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Số kỳ</label>
    <div class="col-span-2">
        <input type="number" min="1" class="w-[100px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pSo_ky" />
        <x-input-error for="pSo_ky" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Loại</label>
    <div class="col-span-2">
        <select wire:model="pLoai" class="w-full max-w-[200px] rounded-md border-gray-300 py-1 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
            <option value="THANG">Theo tháng</option>
            <option value="QUY">Theo Quý</option>
            <option value="NAM">Theo Năm</option>
        </select>
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Loại chứng từ</label>
    <div class="col-span-2">
        <select wire:model="pLoai_CT" class="w-full max-w-[240px] rounded-md border-gray-300 py-1 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
            <option value="">(Tất cả)</option>
            <option value="SO1">Đơn đặt hàng</option>
            <option value="SO3">Hoá đơn bán hàng</option>
            <option value="SO4">Hàng bán bị trả lại</option>
            <option value="SO5">Hoá đơn dịch vụ</option>
        </select>
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã ngoại tệ</label>
    <div class="col-span-2 flex items-center gap-4">
        <input type="text" class="w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_nt" />
        <label class="inline-flex items-center gap-1 text-sm text-gray-700">
            <input type="checkbox" wire:model="pIs_NT" value="1" class="rounded text-blue-600" /> Ngoại tệ
        </label>
    </div>
</div>
