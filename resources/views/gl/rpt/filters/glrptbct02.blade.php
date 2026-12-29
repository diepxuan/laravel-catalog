{{-- Bảng kê hoá đơn, chứng từ hàng hoá, dịch vụ bán ra — GLRptBCT02 (task 293).
     Nhãn + thứ tự theo ảnh SimbaERP
     `glrptbct02-bang-ke-hoa-don-ban-ra-loc.webp` + form gốc
     `frmGLRptBCT02.cs`:
     Mẫu báo cáo | Tiêu đề ("BẢNG KÊ HOÁ ĐƠN, CHỨNG TỪ HÀNG HOÁ, DỊCH VỤ BÁN RA")
     | Kỳ báo cáo (01/12→31/12) | Thuế suất (0.00) | Tài khoản thuế (331) |
     Tài khoản đ/ư. --}}

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mẫu báo cáo</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMau" /></div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tiêu đề</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[600px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTieu_de" /></div>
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
    <label class="text-right text-sm text-gray-700">Thuế suất</label>
    <div class="col-span-2"><input type="number" step="0.01" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pThue_suat" /></div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tài khoản thuế</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTk" /></div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tài khoản đ/ư</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTk_du" /></div>
</div>
