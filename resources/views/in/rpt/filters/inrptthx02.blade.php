{{-- Tổng hợp hàng xuất theo hai chỉ tiêu — menu 14.20.20 / 18.20.20 (INRptTHX02).
     Thứ tự + nhãn theo ảnh SimbaERP `inrptthx02-tong-hop-hang-xuat-hai-chi-tieu-loc.webp`:
     Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Nhóm theo (5) | Chi tiết theo (5)
     | Loại phiếu xuất (7) | Loại giao dịch | Chứng từ số → đến số
     | Mã kho nhập | Mã kho xuất | Mã vật tư | Nhóm vật tư | TK vật tư | TK đối ứng
     | Mã khách hàng | Mã bộ phận | Mã hợp đồng | Mã SPCT | Mã phí | Mã lô
     | Theo ĐVT (4) | PS điều chuyển | Mã ngoại tệ + radio VND/Ngoại tệ. --}}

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
        @livewire('catalog::component.timer', key('inrptthx02-timer'))
        <x-input-error for="pNgay1" class="mt-1" />
        <x-input-error for="pNgay2" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Nhóm theo</label>
    <div class="col-span-2">
        <select wire:model="pGroup" class="w-full max-w-[220px] rounded-md border-gray-300 py-1 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
            <option value="MA_KH">Khách hàng</option>
            <option value="MA_NX">Dạng Nhập/Xuất</option>
            <option value="MA_HD">Hợp đồng</option>
            <option value="MA_SPCT">Sản phẩm công trình</option>
            <option value="MA_VT">Mặt hàng</option>
        </select>
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Chi tiết theo</label>
    <div class="col-span-2">
        <select wire:model="pDetail" class="w-full max-w-[220px] rounded-md border-gray-300 py-1 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
            <option value="MA_KH">Khách hàng</option>
            <option value="MA_NX">Dạng Nhập/Xuất</option>
            <option value="MA_HD">Hợp đồng</option>
            <option value="MA_SPCT">Sản phẩm công trình</option>
            <option value="MA_VT">Mặt hàng</option>
        </select>
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Loại phiếu xuất</label>
    <div class="col-span-2">
        {{-- Giá trị thật từ SP asGetVoucherInfoByNXT @pNxt='2' (form gốc
             GetDanhSachChungTuXuat) + "" = Tất cả. --}}
        <select wire:model="pLoai_px" class="w-full max-w-[280px] rounded-md border-gray-300 py-1 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
            <option value="">Tất cả</option>
            <option value="IN2">Phiếu xuất kho</option>
            <option value="IN3">Phiếu xuất điều chuyển kho</option>
            <option value="IN5">Phiếu xuất công cụ dụng cụ</option>
            <option value="PO5">Phiếu xuất trả lại nhà cung cấp</option>
            <option value="SO3">Hoá đơn bán hàng</option>
        </select>
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Loại giao dịch</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[180px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pLoai_gd" placeholder="Tất cả" />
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

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Kho / Vật tư</h4>

@foreach ([['Mã kho nhập','pMa_khon'],['Mã kho xuất','pMa_kho'],['Mã vật tư','pMa_vt'],['Nhóm vật tư','pNhom_VT'],['TK vật tư','pTK_VT'],['TK đối ứng','pTk_Du'],['Mã khách hàng','pMa_kh'],['Mã bộ phận','pMa_bp'],['Mã hợp đồng','pMa_Hd'],['Mã SPCT','pMa_spct'],['Mã phí','pMa_phi'],['Mã lô','pMa_lo']] as [$label, $prop])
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
            Tính phát sinh điều chuyển
        </label>
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã ngoại tệ</label>
    <div class="col-span-2 flex items-center gap-4">
        <input type="text" class="w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_NT" />
        <span class="flex items-center gap-3 text-sm text-gray-700">
            <label class="inline-flex items-center gap-1"><input type="radio" wire:model="pNgoai_te" value="0" class="text-blue-600" /> VND</label>
            <label class="inline-flex items-center gap-1"><input type="radio" wire:model="pNgoai_te" value="1" class="text-blue-600" /> Ngoại tệ</label>
        </span>
    </div>
</div>

{{-- Field form gốc có nhưng ảnh chưa hiện --}}
<div class="hidden">
    <input type="text" wire:model="pMa_nhkh" />
    <input type="text" wire:model="pMa_dangnx" />
    <input type="text" wire:model="pMa_vitri" />
</div>
