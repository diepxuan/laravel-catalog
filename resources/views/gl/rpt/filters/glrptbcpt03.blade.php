{{-- Bảng cân đối kế toán theo kỳ — GLRptBCPT03 (task 289).
     Nhãn + thứ tự theo ảnh SimbaERP
     `glrptbcpt03-bang-can-doi-ke-toan-theo-ky-loc.webp` + form gốc
     `frmGLRptBCPT03.cs`:
     Mẫu báo cáo | Tiêu đề | Loại (combo) | Từ tháng (1) | Số kỳ (1).
     ⚠️ Đã BỎ field `pGroup` — SP asGLRptBCPT03 chỉ 6 tham số
     (@pmau, @pma_cty, @pThang, @pNam, @pSo_ky, @pLoai) → pGroup KHÔNG tồn tại.
     Đã THÊM combo **Loại** (`pLoai`) — form gốc `cboLoai_bc`. --}}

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
    <label class="text-right text-sm text-gray-700">Loại</label>
    <div class="col-span-2">
        <select class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pLoai">
            <option value="1">Theo tháng</option>
            <option value="2">Theo quý</option>
            <option value="3">Theo năm</option>
        </select>
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Từ tháng</label>
    <div class="col-span-2">
        <select class="w-full max-w-[100px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pThang">
            @for ($m = 1; $m <= 12; $m++)
                <option value="{{ $m }}">{{ $m }}</option>
            @endfor
        </select>
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Số kỳ</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[100px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pSo_ky" />
    </div>
</div>
