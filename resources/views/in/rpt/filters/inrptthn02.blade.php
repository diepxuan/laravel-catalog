{{-- Tổng hợp hàng nhập theo hai chỉ tiêu — menu 14.20.18 / 16.20.11 / 18.20.18
     (INRptTHN02). Thứ tự + nhãn theo ảnh SimbaERP
     `inrptthn02-tong-hop-hang-nhap-hai-chi-tieu-loc.webp` + form gốc:
     Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Nhóm theo (5) | Chi tiết theo (5)
     | Loại phiếu nhập | Loại giao dịch | Chứng từ số → đến số | Mã kho
     | Mã vật tư | Mã nhóm vật tư | TK vật tư | TK đối ứng | Mã nhà cung cấp
     | Mã hợp đồng | Mã bộ phận | Mã SPCT | Mã phí | Mã lô | Theo ĐVT (4)
     | PS điều chuyển. --}}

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
        @livewire('catalog::component.timer', key('inrptthn02-timer'))
        <x-input-error for="pNgay1" class="mt-1" />
        <x-input-error for="pNgay2" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Nhóm theo</label>
    <div class="col-span-2">
        <select wire:model="pGroup" class="w-full max-w-[220px] rounded-md border-gray-300 py-1 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
            <option value="MA_KH">Nhà cung cấp</option>
            <option value="MA_HD">Hợp đồng</option>
            <option value="MA_SPCT">Sản phẩm công trình</option>
            <option value="MA_NX">Dạng nhập xuất</option>
            <option value="MA_VT">Mặt hàng</option>
        </select>
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Chi tiết theo</label>
    <div class="col-span-2">
        <select wire:model="pDetail" class="w-full max-w-[220px] rounded-md border-gray-300 py-1 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
            <option value="MA_VT">Mặt hàng</option>
            <option value="MA_KH">Nhà cung cấp</option>
            <option value="MA_HD">Hợp đồng</option>
            <option value="MA_NX">Dạng nhập xuất</option>
            <option value="MA_SPCT">Sản phẩm công trình</option>
        </select>
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Loại phiếu nhập</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[180px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pLoai_pn" placeholder="Tất cả" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Loại giao dịch</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[180px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pLoai_gd" placeholder="0" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Chứng từ số</label>
    <div class="col-span-2 flex items-center gap-2">
        <input type="text" class="w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pCtu1" />
        <span class="text-sm text-gray-500">đến số</span>
        <input type="text" class="w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pCtu2" />
    </div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Điều kiện lọc</h4>

@foreach ([['Mã kho','pMa_kho'],['Mã vật tư','pMa_vt'],['Mã nhóm vật tư','pNhom_VT'],['TK vật tư','pTK_VT'],['TK đối ứng','pTk_Du'],['Mã nhà cung cấp','pMa_kh'],['Mã hợp đồng','pMa_Hd'],['Mã bộ phận','pMa_bp'],['Mã SPCT','pMa_spct'],['Mã phí','pMa_phi'],['Mã lô','pMa_lo']] as [$label, $prop])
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

{{-- Field form gốc có nhưng ảnh chưa hiện --}}
<div class="hidden">
    <input type="text" wire:model="pMa_NhKH" />
    <input type="text" wire:model="pMa_PLKH1" />
    <input type="text" wire:model="pMa_PLKH2" />
    <input type="text" wire:model="pMa_PLKH3" />
    <input type="text" wire:model="pMa_vitri" />
    <input type="text" wire:model="pMa_nx" />
    <input type="text" wire:model="pMa_NT" />
</div>
