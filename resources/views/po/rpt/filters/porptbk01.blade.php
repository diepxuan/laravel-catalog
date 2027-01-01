{{-- Bảng kê mua hàng — menu 10.20.02/35/38/41/44 (PORptBK01).
     Thứ tự + nhãn theo ảnh SimbaERP `porptbk01-bang-ke-mua-hang.webp`:
     Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Chứng từ số → Đến số | Loại phiếu
     | Mã NCC | P loại NCC1/2/3 | Mã hợp đồng | Nhóm hợp đồng | Hình thức TT
     | Mã kho | Mã lô | Mã phí | Mã SPCT | Mã vật tư | Mã nhóm vật tư
     | Mã ngoại tệ + radio VND/Ngoại tệ. --}}

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mẫu báo cáo</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMau" placeholder="01" />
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
    <div class="col-span-2">
        @livewire('catalog::component.timer', key('porptbk01-timer'))
        <x-input-error for="pNgay1" class="mt-1" />
        <x-input-error for="pNgay2" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Chứng từ số</label>
    <div class="col-span-2 flex items-center gap-2">
        <input type="text" class="w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pSoct1" />
        <span class="text-sm text-gray-500">Đến số</span>
        <input type="text" class="w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pSoct2" />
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

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Nhà cung cấp / Hợp đồng</h4>

@foreach ([['Mã NCC','pMa_kh'],['P loại NCC1','pMa_plkh1'],['P loại NCC2','pMa_plkh2'],['P loại NCC3','pMa_plkh3'],['Mã hợp đồng','pMa_hd'],['Nhóm hợp đồng','pMa_nhhd'],['Hình thức TT','pMa_httt']] as [$label, $prop])
    <div class="grid grid-cols-3 items-center gap-4">
        <label class="text-right text-sm text-gray-700">{{ $label }}</label>
        <div class="col-span-2">
            <input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="{{ $prop }}" />
        </div>
    </div>
@endforeach

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Vật tư / Kho</h4>

@foreach ([['Mã kho','pMa_kho'],['Mã lô','pMa_lo'],['Mã phí','pMa_Phi'],['Mã SPCT','pMa_spct'],['Mã vật tư','pMa_vt'],['Mã nhóm vật tư','pMa_nhvt']] as [$label, $prop])
    <div class="grid grid-cols-3 items-center gap-4">
        <label class="text-right text-sm text-gray-700">{{ $label }}</label>
        <div class="col-span-2">
            <input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="{{ $prop }}" />
        </div>
    </div>
@endforeach

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Điều kiện khác</h4>

{{-- Field form gốc có nhưng ảnh chưa hiện --}}
<div class="hidden">
    <input type="text" wire:model="pTrang_thai" />
    <input type="text" wire:model="pMa_nhkh" />
    <input type="text" wire:model="pMa_vitri" />
    <input type="text" wire:model="pMa_nvkd" />
    <input type="text" wire:model="pMa_TT" />
    <input type="text" wire:model="pMa_bp" />
    <input type="text" wire:model="pMa_plvt1" />
    <input type="text" wire:model="pMa_plvt2" />
    <input type="text" wire:model="pMa_plvt3" />
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã ngoại tệ</label>
    <div class="col-span-2 flex items-center gap-4">
        <input type="text" class="w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_nt" />
        <span class="flex items-center gap-3 text-sm text-gray-700">
            <label class="inline-flex items-center gap-1"><input type="radio" wire:model="pMa_nt" value="" class="text-blue-600" /> VND</label>
            <label class="inline-flex items-center gap-1"><input type="radio" wire:model="pMa_nt" value="USD" class="text-blue-600" /> Ngoại tệ</label>
        </span>
    </div>
</div>
