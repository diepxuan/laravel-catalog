{{-- Báo cáo phân tích TSCĐ/CCDC 10 — menu 20.20.29 (FARptBCPT10).
     Thứ tự field theo form gốc frmFARptBCPT10.cs (FA chưa có ảnh):
     Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Mã BPSD | Mã công cụ | Mã phí
     | Mã SPCT | TK phân bổ | TK chi phí.
     Combo "Theo nhóm" trong form gốc Visible=false — ẩn ở Portal. --}}

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mẫu báo cáo</label>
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
        <input type="date" class="w-[150px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pNgay_dk" />
        <span class="text-sm text-gray-500">-</span>
        <input type="date" class="w-[150px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pNgay_ck" />
        <x-input-error for="pNgay_dk" class="mt-1" />
        <x-input-error for="pNgay_ck" class="mt-1" />
    </div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Điều kiện lọc</h4>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã BPSD</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_bpsd" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã công cụ</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_cc" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã phí</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_phi" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã SPCT</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_spct" />
    </div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Tài khoản</h4>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">TK phân bổ</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-taikhoan wire:model="pTk_PB" />
        <x-input-error for="pTk_PB" class="mt-1" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">TK chi phí</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-taikhoan wire:model="PTk_CP" />
        <x-input-error for="PTk_CP" class="mt-1" />
    </div>
</div>
