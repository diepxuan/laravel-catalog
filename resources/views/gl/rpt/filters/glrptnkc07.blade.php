{{-- Sổ chữ T của một tài khoản — GLRptNKC07 (task 337).
     Nhãn + thứ tự theo ảnh SimbaERP
     `glrptnkc07-so-chi-tiet-cua-mot-tai-khoan-loc.webp` + form gốc:
     Mẫu báo cáo | Tiêu đề ("SỔ CHỮ T CỦA MỘT TÀI KHOẢN") | Kỳ báo cáo (01/..→../..)
     | Tài khoản (331) | Mã ngoại tệ (VND/Ngoại tệ).
     ⚠️ `Tài khoản` BẮT BUỘC (ValidData = ChkEmtyTextBox(txtTk)).
     ⚠️ Đã BỎ field `pNhom_tk` — SP asGLRptNKC07 chỉ 5 tham số. --}}

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mẫu báo cáo</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMau" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tiêu đề</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[520px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTieu_de" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Kỳ báo cáo</label>
    <div class="col-span-2 flex items-center gap-2">
        <x-input-date class="w-full max-w-[200px] px-2 py-1 text-sm" wire:model="Ngay_ct1" />
        <span class="text-gray-500">-</span>
        <x-input-date class="w-full max-w-[200px] px-2 py-1 text-sm" wire:model="Ngay_ct2" />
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
    <label class="text-right text-sm text-gray-700">Mã ngoại tệ</label>
    <div class="col-span-2 flex items-center gap-3">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_nt" />
        <span class="text-sm text-gray-600">VND / Ngoại tệ (radio — cột ma_nt)</span>
    </div>
</div>
