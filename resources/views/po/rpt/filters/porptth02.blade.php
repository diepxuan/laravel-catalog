{{-- Tổng hợp mua hàng theo kỳ — menu 10.20.11/71/74/77/80 (PORptTH02).
     Thứ tự + nhãn theo ảnh SimbaERP `porptth02-tong-hop-theo-ky.webp`:
     Mẫu báo cáo | Tiêu đề | Loại (tháng/quý/năm) | Loại phiếu
     | Từ tháng | Năm | Số kỳ | Mã ngoại tệ + radio VND/Ngoại tệ. --}}

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mẫu báo cáo</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMau" placeholder="01" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tiêu đề</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[560px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTieu_de" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Loại</label>
    <div class="col-span-2">
        <select wire:model="pLoai" class="w-full max-w-[200px] rounded-md border-gray-300 py-1 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
            <option value="THANG">Theo tháng</option>
            <option value="QUY">Theo quý</option>
            <option value="NAM">Theo năm</option>
        </select>
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Loại phiếu</label>
    <div class="col-span-2">
        <select wire:model="pMa_ct" class="w-full max-w-[380px] rounded-md border-gray-300 py-1 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
            <option value="PO1">Đơn hàng mua</option>
            <option value="PO3">Hoá đơn mua hàng trong nước</option>
            <option value="PO4">Phiếu nhập chi phí mua hàng</option>
            <option value="PO5">Phiếu xuất trả lại nhà cung cấp</option>
            <option value="PO6">Hoá đơn mua dịch vụ</option>
            <option value="PO7">Hoá đơn mua hàng nhập khẩu</option>
            <option value="">(Tất cả)</option>
        </select>
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Từ tháng</label>
    <div class="col-span-2 flex items-center gap-3">
        <input type="number" min="1" max="12" class="w-[100px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pThang" />
        <span class="text-sm text-gray-700">Năm</span>
        <input type="number" min="1900" max="2100" class="w-[110px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pNam" />
        <x-input-error for="pThang" class="mt-1" />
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
    <label class="text-right text-sm text-gray-700">Mã ngoại tệ</label>
    <div class="col-span-2 flex items-center gap-4">
        <input type="text" class="w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_nt" />
        <span class="flex items-center gap-3 text-sm text-gray-700">
            <label class="inline-flex items-center gap-1"><input type="radio" wire:model="pIs_nt" value="0" class="text-blue-600" /> VND</label>
            <label class="inline-flex items-center gap-1"><input type="radio" wire:model="pIs_nt" value="1" class="text-blue-600" /> Ngoại tệ</label>
        </span>
    </div>
</div>
