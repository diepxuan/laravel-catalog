{{-- Tổng hợp nhập xuất tồn — menu 14.20.08 (INRptCD01).
     ⚠️ Ảnh SimbaERP trong simba-docs bị đặt tên nhầm `inrptbk01-...` nhưng nội
     dung thực tế là báo cáo này (Mẫu báo cáo "Nhập xuất tồn: Số lượng và giá trị
     - cộng theo nhóm" = mau 01 của menu 14.20.08; INRptBK01 chỉ có Tháng/Năm/
     Mã vật tư/Mã kho).
     Thứ tự + nhãn theo ảnh `inrptbk01-nhap-xuat-ton-loc.webp` + form gốc
     frmINRptCD01.cs:
     Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Mã kho | Mã vật tư | Nhóm vật tư
     | Mã TKVT | Đơn vị tính | PS điều chuyển (checkbox). --}}

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mẫu báo cáo</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMau" placeholder="01" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tiêu đề</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[460px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTieu_de" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Kỳ báo cáo</label>
    <div class="col-span-2">
        @livewire('catalog::component.timer', key('inrptcd01-timer'))
        <x-input-error for="pNgay1" class="mt-1" />
        <x-input-error for="pNgay2" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã kho</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-indmkho wire:model="pMa_kho" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã vật tư</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-indmvt wire:model="pMa_vt" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Nhóm vật tư</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-indmnhvt wire:model="pMa_nhvt" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã TKVT</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTk_vt" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Đơn vị tính</label>
    <div class="col-span-2">
        {{-- form gốc cboDVT: 0/1/2 = "Đơn vị tính Kho"/"Mua"/"Bán" --}}
        <select wire:model="pDVT" class="w-full max-w-[200px] rounded-md border-gray-300 py-1 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
            <option value="0">Đơn vị tính Kho</option>
            <option value="1">Đơn vị tính Mua</option>
            <option value="2">Đơn vị tính Bán</option>
        </select>
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">PS điều chuyển</label>
    <div class="col-span-2">
        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
            <input type="checkbox" wire:model="pPSDC" value="1" class="rounded text-blue-600" />
            Tính phát sinh điều chuyển
        </label>
    </div>
</div>

{{-- Field form gốc/SP có nhưng ảnh chưa hiện --}}
<div class="hidden">
    <input type="text" wire:model="pMa_vitri" />
    <input type="text" wire:model="pLoai_bc" />
    <input type="text" wire:model="pma_plvt1" />
    <input type="text" wire:model="pma_plvt2" />
    <input type="text" wire:model="pma_plvt3" />
    <input type="text" wire:model="group1" />
    <input type="text" wire:model="group2" />
    <input type="text" wire:model="group3" />
    <input type="text" wire:model="pNgoai_te" />
</div>
