{{-- Bảng cân đối phát sinh công nợ — ARRptBCCN02 (task 009).
     Nhãn + thứ tự theo ảnh SimbaERP
     `arrptbccn02-bang-can-doi-phat-sinh-cong-no-loc.webp`:
     Mẫu báo cáo | Tiêu đề | Kỳ báo cáo (tháng + 01/.. → ../..) | Tài khoản |
     Mã khách hàng | P Loại KH 1/2/3 | Thứ tự phân loại (3 ô) | Mã ngoại tệ |
     radio VND / Ngoại tệ.
     ⚠️ Đã BỎ 2 field `pSysMsg1`/`pSysMsg2` — SP asARRptBCCN02 chỉ có 12 tham số. --}}

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mẫu báo cáo</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMau" />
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
    <div class="col-span-2 flex items-center gap-2">
        <x-input-date class="w-full max-w-[200px] px-2 py-1 text-sm" wire:model="pNgay1" />
        <span class="text-gray-500">-</span>
        <x-input-date class="w-full max-w-[200px] px-2 py-1 text-sm" wire:model="pNgay2" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tài khoản</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-taikhoan wire:model="pTk" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã khách hàng</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_kh" /></div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">P loại KH 1</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_plkh1" /></div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">P loại KH 2</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_plkh2" /></div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">P loại KH 3</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_plkh3" /></div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Thứ tự phân loại</label>
    <div class="col-span-2 flex items-center gap-2">
        <input type="text" class="w-[70px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pGroup1" />
        <input type="text" class="w-[70px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pGroup2" />
        <input type="text" class="w-[70px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pGroup3" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã ngoại tệ</label>
    <div class="col-span-2 flex items-center gap-3">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_nt" />
        <span class="text-sm text-gray-600">VND / Ngoại tệ (radio — cột ma_nt)</span>
    </div>
</div>
