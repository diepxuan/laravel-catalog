{{-- Sổ nhật ký mua hàng — GLRptNKC05 (task 335).
     Nhãn + default theo ảnh SimbaERP `glrptnkc05-so-nhat-ky-mua-hang-loc.webp`:
     Mẫu báo cáo | Tiêu đề ("SỔ NHẬT KÝ MUA HÀNG") | Kỳ báo cáo (01/..→../..) |
     TK hàng hoá (156) | TK NVL (152) | TK kho khác (153,151) |
     TK phải trả (331,111,112) | Mã ngoại tệ (VND/Ngoại tệ). --}}

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mẫu báo cáo</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMau" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tiêu đề</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[500px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTieu_de" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Kỳ báo cáo</label>
    <div class="col-span-2 flex items-center gap-2">
        <x-input-date class="w-full max-w-[200px] px-2 py-1 text-sm" wire:model="pNgay_Ct1" />
        <span class="text-gray-500">-</span>
        <x-input-date class="w-full max-w-[200px] px-2 py-1 text-sm" wire:model="pNgay_Ct2" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">TK hàng hoá</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[240px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pDs_Tk_hh" placeholder="156" />
        <x-input-error for="pDs_Tk_hh" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">TK NVL</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[240px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pDs_Tk_Nvl" placeholder="152" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">TK kho khác</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[240px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pDs_Tk_khac" placeholder="153,151" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">TK phải trả</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[240px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pDs_Tk_pt" placeholder="331,111,112" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã ngoại tệ</label>
    <div class="col-span-2 flex items-center gap-3">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_Nt" />
        <span class="text-sm text-gray-600">VND / Ngoại tệ (radio — cột ma_nt)</span>
    </div>
</div>
