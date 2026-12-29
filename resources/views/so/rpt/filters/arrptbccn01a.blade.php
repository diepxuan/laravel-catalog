{{-- Sổ chi tiết công nợ nhiều khách hàng — menu 06.30.17/41 + 10.30.14/27
     (ARRptBCCN01a).
     Thứ tự + nhãn theo ảnh SimbaERP
     `arrptbccn01a-so-chi-tiet-cong-no-nhieu-khach-hang-loc.webp`
     + form gốc frmARRptBCCN01a.cs:
     Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Tài khoản [131]
     | Mã ngoại tệ + radio VND/Ngoại tệ.
     ⚠️ `Mã khách hàng / NCC` KHÔNG có trên ảnh và form gốc gửi "" cố định
     cho ma_kh → hidden (payload đủ 6 tham số). --}}

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mẫu báo cáo</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMau" placeholder="01" />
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
    <div class="col-span-2">
        @livewire('catalog::component.timer', key('arrptbccn01a-timer'))
        <x-input-error for="pNgay1" class="mt-1" />
        <x-input-error for="pNgay2" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tài khoản</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-taikhoan wire:model="Tk" />
        <x-input-error for="Tk" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã ngoại tệ</label>
    <div class="col-span-2 flex items-center gap-4">
        <input type="text" class="w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="ma_nt" />
        <span class="flex items-center gap-3 text-sm text-gray-700">
            <label class="inline-flex items-center gap-1"><input type="radio" wire:model.live="pLoaiNt" value="VND" class="text-blue-600" /> VND</label>
            <label class="inline-flex items-center gap-1"><input type="radio" wire:model.live="pLoaiNt" value="NT" class="text-blue-600" /> Ngoại tệ</label>
        </span>
    </div>
</div>

{{-- Form goc gui "" co dinh cho ma_kh (khong co o nhap) -> hidden de payload
     du 6 tham so. --}}
<div class="hidden">
    <input type="text" wire:model="ma_kh" />
</div>
