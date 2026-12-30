{{-- Bảng kê phiếu nhập — menu 14.20.14 (INRptBKN04).
     Thứ tự + nhãn theo ảnh SimbaERP `inrptbkn04-bang-ke-phieu-nhap-loc.webp`
     + form gốc frmINRptBKN04.cs:
     Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Loại phiếu nhập | Loại giao dịch
     | Theo nhóm (8) | Chứng từ số → Đến số | Mã kho | Mã vật tư | Nhóm vật tư
     | Tài khoản vật tư | Tài khoản ĐƯ | Mã khách | Mã bộ phận | Mã hợp đồng
     | Mã phí | Mã SPCT | Mã lô | Theo ĐVT (4) | Mã ngoại tệ + radio VND/Ngoại tệ. --}}

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mẫu báo cáo</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMau" placeholder="01" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tiêu đề</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[480px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTieu_de" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Kỳ báo cáo</label>
    <div class="col-span-2">
        @livewire('catalog::component.timer', key('inrptbkn04-timer'))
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
    <label class="text-right text-sm text-gray-700">Loại giao dịch</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[180px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pLoai_gd" placeholder="0" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Theo nhóm</label>
    <div class="col-span-2">
        <select wire:model="pGroupType" class="w-full max-w-[240px] rounded-md border-gray-300 py-1 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
            <option value="">(Không nhóm)</option>
            <option value="Ma_KH">Nhà cung cấp</option>
            <option value="MA_BP">Bộ phận</option>
            <option value="Ma_HD">Hợp đồng</option>
            <option value="Ma_SPCT">Sản phẩm, công trình</option>
            <option value="MA_NX">Dạng nhập xuất</option>
            <option value="MA_VT">Vật tư</option>
            <option value="STT_REC">Chứng từ</option>
        </select>
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Chứng từ số</label>
    <div class="col-span-2 flex items-center gap-2">
        <input type="text" class="w-[130px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pSoct1" />
        <span class="text-sm text-gray-500">Đến số</span>
        <input type="text" class="w-[130px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pSoct2" />
    </div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Điều kiện lọc</h4>

@foreach ([['Mã kho','pMa_kho'],['Mã vật tư','pMa_vt'],['Nhóm vật tư','pMa_NhVT'],['Tài khoản vật tư','pTK_VT'],['Tài khoản ĐƯ','pTK_Du'],['Mã khách','pMa_kh'],['Mã bộ phận','pMa_bp'],['Mã hợp đồng','pMa_Hd'],['Mã phí','pMa_phi'],['Mã SPCT','pMa_spct'],['Mã lô','pMa_lo']] as [$label, $prop])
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
        <select wire:model="pDVT" class="w-full max-w-[170px] rounded-md border-gray-300 py-1 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
            <option value="0">Chứng từ</option>
            <option value="1">Tồn Kho</option>
            <option value="2">Mua</option>
            <option value="3">Bán</option>
        </select>
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã ngoại tệ</label>
    <div class="col-span-2 flex items-center gap-4">
        <input type="text" class="w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_NT" />
        <span class="flex items-center gap-3 text-sm text-gray-700">
            <label class="inline-flex items-center gap-1"><input type="radio" wire:model="pMa_NT" value="VND" class="text-blue-600" /> VND</label>
            <label class="inline-flex items-center gap-1"><input type="radio" wire:model="pMa_NT" value="USD" class="text-blue-600" /> Ngoại tệ</label>
        </span>
    </div>
</div>

{{-- Field form gốc có trong payload nhưng ảnh chưa hiện --}}
<div class="hidden">
    <input type="text" wire:model="pMa_vitri" />
    <input type="text" wire:model="pMa_nx" />
</div>
