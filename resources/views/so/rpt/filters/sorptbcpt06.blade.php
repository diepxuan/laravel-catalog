{{-- Báo cáo bán hàng theo hai chỉ tiêu — menu 06.20.xx (SORptBCPT06).
     Thứ tự + nhãn theo ảnh SimbaERP
     `sorptbcpt06-ban-hang-hai-chi-tieu-loc.webp`
     + form gốc frmSORptBCPT06.cs:
     Mẫu báo cáo | Tiêu đề | Kỳ báo cáo
     | Nhóm theo (6) + Chi tiết theo (6) | Mã khách hàng | P.loại KH 1/2/3
     | Mã hợp đồng | Nhóm hợp đồng | Mã HTTT | Mã kho | Mã bộ phận | Mã NVKD
     | Mã vật tư | Nhóm vật tư | Trừ: Hàng bán trả lại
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
        <input type="text" class="w-full max-w-[460px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTieu_de" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Kỳ báo cáo</label>
    <div class="col-span-2">
        @livewire('catalog::component.timer', key('sorptbcpt06-timer'))
        <x-input-error for="pNgay1" class="mt-1" />
        <x-input-error for="pNgay2" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Nhóm theo</label>
    <div class="col-span-2 flex items-center gap-3">
        {{-- form goc cboNhom_Theo: Items 6 + ValueMember=Key --}}
        <select wire:model="pGroup" class="w-full max-w-[200px] rounded-md border-gray-300 py-1 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
            <option value="Ma_KH">Khách hàng</option>
            <option value="MA_BP">Bộ phận</option>
            <option value="Ma_HD">Hợp đồng</option>
            <option value="Ma_HTTT">Hình thức thanh toán</option>
            <option value="MA_NVKD">Nhân viên kinh doanh</option>
            <option value="MA_VT">Vật tư</option>
        </select>
        <span class="whitespace-nowrap text-sm text-gray-700">Chi tiết theo</span>
        {{-- form goc cboChi_Tiet_Theo: Items 6 + ValueMember=key --}}
        <select wire:model="pDetail" class="w-full max-w-[200px] rounded-md border-gray-300 py-1 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
            <option value="Ma_VT">Vật tư</option>
            <option value="Ma_KH">Khách hàng</option>
            <option value="MA_BP">Bộ phận</option>
            <option value="MA_HD">Hợp đồng</option>
            <option value="MA_HTTT">HTTT</option>
            <option value="MA_NVKD">NVKD</option>
        </select>
    </div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Điều kiện lọc</h4>

@foreach ([['Mã khách hàng','pMa_kh'],['P.loại KH 1','pMa_plkh1'],['P.loại KH 2','pMa_plkh2'],['P.loại KH 3','pMa_plkh3'],['Mã hợp đồng','pMa_hd'],['Nhóm hợp đồng','pMa_nhhd'],['Mã HTTT','pMa_HTTT'],['Mã kho','pMa_kho'],['Mã bộ phận','pMa_Bp'],['Mã NVKD','pMa_nvkd'],['Mã vật tư','pMa_vt'],['Nhóm vật tư','pMa_nhvt']] as [$label, $prop])
    <div class="grid grid-cols-3 items-center gap-4">
        <label class="text-right text-sm text-gray-700">{{ $label }}</label>
        <div class="col-span-2">
            <input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="{{ $prop }}" />
        </div>
    </div>
@endforeach

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Trừ</label>
    <div class="col-span-2">
        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
            <input type="checkbox" wire:model="pTra_lai" value="1" class="rounded text-blue-600" />
            Hàng bán trả lại
        </label>
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã ngoại tệ</label>
    <div class="col-span-2 flex items-center gap-4">
        <input type="text" class="w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_NT" />
        <span class="flex items-center gap-3 text-sm text-gray-700">
            <label class="inline-flex items-center gap-1"><input type="radio" wire:model.live="pLoaiNt" value="VND" class="text-blue-600" /> VND</label>
            <label class="inline-flex items-center gap-1"><input type="radio" wire:model.live="pLoaiNt" value="NT" class="text-blue-600" /> Ngoại tệ</label>
        </span>
    </div>
</div>

{{-- 3 checkbox an tren form goc (Visible=false, Checked=true) + field khac co
     trong LoadData nhung anh chua hien -> hidden de payload du 26 tham so. --}}
<div class="hidden">
    <input type="checkbox" wire:model="pHang_ban" />
    <input type="checkbox" wire:model="pkhuyen_mai" />
    <input type="checkbox" wire:model="pTra_ck" />
    <input type="text" wire:model="pMa_nhkh" />
    <input type="text" wire:model="pMa_plvt1" />
    <input type="text" wire:model="pMa_plvt2" />
    <input type="text" wire:model="pMa_plvt3" />
</div>
