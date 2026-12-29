{{-- Tờ khai quyết toán thuế TNDN — GLRptBCT05 (task 320).
     Nhãn + thứ tự theo ảnh SimbaERP
     `glrptbct05-to-khai-quyet-toan-thue-tndn-loc.webp`:
     Mẫu báo cáo | Tiêu đề ("TỜ KHAI QUYẾT TOÁN THUẾ THU NHẬP DOANH NGHIỆP") |
     Kỳ báo cáo (tháng + 01/12→31/12). --}}

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mẫu báo cáo</label>
    <div class="col-span-2">
        <input type="number" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMau" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tiêu đề</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[600px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTieu_de" />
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
