{{-- Tổng hợp hàng xuất kho — menu 14.20.23 / 18.20.23 / 20.30.17 (INRptTHX01).
     Thứ tự + nhãn theo ảnh SimbaERP `inrptthx01-tong-hop-hang-xuat-loc.webp`
     + form gốc frmINRptTHX01.cs:
     Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Loại phiếu xuất (6)
     | Chứng từ số → đến số | Mã khách hàng | Mã vật tư | Nhóm vật tư
     | Tài khoản VT | Tài khoản đ/ư | Mã bộ phận | Mã hợp đồng | Mã dạng N/X
     | Mã kho nhập | Mã kho xuất | Mã lô | ☑ Tính phát sinh điều chuyển. --}}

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
        @livewire('catalog::component.timer', key('inrptthx01-timer'))
        <x-input-error for="pNgay1" class="mt-1" />
        <x-input-error for="pNgay2" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Loại phiếu xuất</label>
    <div class="col-span-2">
        {{-- SP asGetVoucherInfoByNXT @pNxt='2' (form gốc
             cboLoai_px.DataSource = Environment.GetDanhSachChungTuXuat()) + "" Tất cả --}}
        <select wire:model="pLoai_px" class="w-full max-w-[260px] rounded-md border-gray-300 py-1 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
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
    <label class="text-right text-sm text-gray-700">Chứng từ số</label>
    <div class="col-span-2 flex items-center gap-2">
        <input type="text" class="w-[130px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pCtu1" />
        <span class="text-sm text-gray-500">đến số</span>
        <input type="text" class="w-[130px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pCtu2" />
    </div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Điều kiện lọc</h4>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã khách hàng</label>
    <div class="col-span-2"><livewire:catalog::component.input-khachhang wire:model="pMa_kh" /></div>
</div>

@foreach ([['Mã vật tư','pMa_vt'],['Nhóm vật tư','pNhom_VT'],['Tài khoản VT','pTK_VT'],['Tài khoản đ/ư','pTk_Du'],['Mã bộ phận','pMa_bp'],['Mã hợp đồng','pMa_Hd'],['Mã dạng N/X','pMa_nx'],['Mã kho nhập','pMa_kho_nhap'],['Mã kho xuất','pMa_kho_xuat'],['Mã lô','pMa_lo']] as [$label, $prop])
    <div class="grid grid-cols-3 items-center gap-4">
        <label class="text-right text-sm text-gray-700">{{ $label }}</label>
        <div class="col-span-2">
            <input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="{{ $prop }}" />
        </div>
    </div>
@endforeach

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Điều kiện khác</h4>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">PS điều chuyển</label>
    <div class="col-span-2">
        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
            <input type="checkbox" wire:model="pPSDC" value="1" class="rounded text-blue-600" />
            Tính phát sinh điều chuyển
        </label>
    </div>
</div>

{{-- Field form gốc/SP có trong payload nhưng ảnh chưa hiện --}}
<div class="hidden">
    <input type="text" wire:model="pMa_NT" />
    <input type="text" wire:model="pDVT" />
    <input type="text" wire:model="pNgoai_te" />
</div>
