{{-- Tổng hợp hàng nhập kho — menu 14.20.01 / 16.20.11 / 18.20.01 (INRptTHN01).
     Thứ tự + nhãn theo ảnh SimbaERP `inrptthn01-tong-hop-hang-nhap-loc.webp`
     + form gốc frmINRptTHN01.cs:
     Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Loại phiếu nhập (6)
     | Chứng từ số → Đến số | Mã NCC | Mã vật tư | Mã nhóm vật tư | TK vật tư
     | Mã Kho | Mã vị trí | Mã bộ phận | Mã hợp đồng | Mã dạng NX | Tài khoản ĐƯ
     | Theo ĐVT (4) | PS điều chuyển. --}}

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
        @livewire('catalog::component.timer', key('inrptthn01-timer'))
        <x-input-error for="pNgay1" class="mt-1" />
        <x-input-error for="pNgay2" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Loại phiếu nhập</label>
    <div class="col-span-2">
        {{-- SP asGetVoucherInfoByNXT @pNxt='1' + "" = Tất cả --}}
        <select wire:model="pLoai_pn" class="w-full max-w-[260px] rounded-md border-gray-300 py-1 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
            <option value="">Tất cả</option>
            <option value="IN1">Phiếu nhập kho</option>
            <option value="IN4">Phiếu nhập chuyển kho</option>
            <option value="PO3">Hoá đơn mua hàng trong nước</option>
            <option value="PO7">Hoá đơn mua hàng nhập khẩu</option>
            <option value="SO4">Phiếu nhập hàng bán bị trả lại</option>
        </select>
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Chứng từ số</label>
    <div class="col-span-2 flex items-center gap-2">
        <input type="text" class="w-[130px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pCtu1" />
        <span class="text-sm text-gray-500">Đến số</span>
        <input type="text" class="w-[130px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pCtu2" />
    </div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Điều kiện lọc</h4>

@foreach ([['Mã NCC','pMa_kh'],['Mã vật tư','pMa_vt'],['Mã nhóm vật tư','pNhom_VT'],['TK vật tư','pTK_VT'],['Mã Kho','pMa_kho'],['Mã vị trí','pMa_vitri'],['Mã bộ phận','pMa_bp'],['Mã hợp đồng','pMa_Hd'],['Mã dạng NX','pMa_nx'],['Tài khoản ĐƯ','pTk_Du']] as [$label, $prop])
    <div class="grid grid-cols-3 items-center gap-4">
        <label class="text-right text-sm text-gray-700">{{ $label }}</label>
        <div class="col-span-2">
            <input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="{{ $prop }}" />
        </div>
    </div>
@endforeach

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Điều kiện khác</h4>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Theo ĐVT</label>
    <div class="col-span-2">
        <select wire:model="pDVT" class="w-full max-w-[160px] rounded-md border-gray-300 py-1 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
            <option value="0">Chứng từ</option>
            <option value="1">Kho</option>
            <option value="2">Mua</option>
            <option value="3">Bán</option>
        </select>
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">PS điều chuyển</label>
    <div class="col-span-2">
        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
            <input type="checkbox" wire:model="pPSDC" value="1" class="rounded text-blue-600" />
            Tính các PS điều chuyển kho
        </label>
    </div>
</div>

{{-- Field form gốc có trong payload nhưng không có ô nhập (form gốc gửi "") --}}
<div class="hidden">
    <input type="text" wire:model="pMa_NhKH" />
    <input type="text" wire:model="pMa_PLKH1" />
    <input type="text" wire:model="pMa_PLKH2" />
    <input type="text" wire:model="pMa_PLKH3" />
    <input type="text" wire:model="pLoai_gd" />
    <input type="text" wire:model="pMa_spct" />
    <input type="text" wire:model="pMa_lo" />
    <input type="text" wire:model="pMa_phi" />
    <input type="text" wire:model="pMa_NT" />
</div>
