{{-- Bảng kê bán hàng nhóm theo chỉ tiêu — menu 06.20.05 (SORptBK02).
     Thứ tự + nhãn theo ảnh SimbaERP `sorptbk02-bang-ke-ban-hang-nhom-chi-tieu-loc.webp`
     + form gốc frmSORptBK02.cs:
     Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Ctừ từ số / đến số | Nhóm theo (10)
     | Loại phiếu | Mã khách hàng | P.loại KH1/2/3 | Mã hợp đồng | Nhóm hợp đồng
     | Mã vật tư | Mã nhóm vật tư | Mã bộ phận | Mã NVKD | Hình thức TT | Mã kho
     | Mã lô | Mã SPCT | Mã ngoại tệ [radio VND/Ngoại tệ]. --}}

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mẫu báo cáo</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMau" placeholder="01" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tiêu đề</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[560px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTieu_de" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Kỳ báo cáo</label>
    <div class="col-span-2">
        @livewire('catalog::component.timer', key('sorptbk02-timer'))
        <x-input-error for="pNgay1" class="mt-1" />
        <x-input-error for="pNgay2" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Ctừ từ số</label>
    <div class="col-span-2 flex items-center gap-2">
        <input type="text" class="w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pSoct1" />
        <span class="text-sm text-gray-500">đến số</span>
        <input type="text" class="w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pSoct2" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Nhóm theo</label>
    <div class="col-span-2">
        <select wire:model="pGroupType" class="w-full max-w-[240px] rounded-md border-gray-300 py-1 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
            <option value="MA_KH">Khách hàng</option>
            <option value="MA_BP">Bộ phận</option>
            <option value="MA_HD">Hợp đồng</option>
            <option value="MA_HTTT">Hình thức thanh toán</option>
            <option value="MA_NVKD">Nhân viên kinh doanh</option>
            <option value="MA_SPCT">Sản phẩm công trình</option>
            <option value="MA_VT">Vật tư</option>
            <option value="MA_KHO">Kho</option>
            <option value="MA_LO">Lô</option>
            <option value="STT_REC">Chứng từ</option>
        </select>
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Loại phiếu</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[240px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_ct" placeholder="VD: SO:" />
    </div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Khách hàng / Hợp đồng</h4>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã khách hàng</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_kh" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">P. loại KH1</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_plkh1" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">P.loại KH2</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_plkh2" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">P.loại KH3</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_plkh3" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã hợp đồng</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_hd" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Nhóm hợp đồng</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_nhhd" />
    </div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Vật tư / Kho</h4>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã vật tư</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_vt" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã nhóm vật tư</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_nhvt" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã bộ phận</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_bp" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã NVKD</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_nvkd" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Hình thức TT</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_httt" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã kho</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_kho" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã lô</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_lo" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã SPCT</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_spct" />
    </div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Điều kiện khác</h4>

{{-- Các field form gốc có nhưng ảnh không hiện / chưa port điều kiện --}}
<div class="hidden">
    <input type="text" wire:model="pMa_nhkh" />
    <input type="text" wire:model="pMa_vitri" />
    <input type="text" wire:model="pMa_plvt1" />
    <input type="text" wire:model="pMa_plvt2" />
    <input type="text" wire:model="pMa_plvt3" />
    <input type="text" wire:model="pMa_TT" />
    <input type="text" wire:model="pTrang_thai" />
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
