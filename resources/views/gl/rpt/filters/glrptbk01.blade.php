{{-- Bảng kê chứng từ — menu 02.20.02 (GLRptBK01).
     Thứ tự + nhãn theo ảnh SimbaERP `glrptbk01-bang-ke-chung-tu-loc.webp`:
     Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Nhóm theo (8 lựa chọn)
     | Chứng từ số → đến số | Tài khoản | Nợ có (3) | Tài khoản đ/ư
     | Mã khách hàng | Mã lô | Mã bộ phận | Mã phí | Mã hợp đồng | Mã SPCT
     | Mã Ct | Diễn giải | Mã ngoại tệ + radio VND/Ngoại tệ. --}}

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
        @livewire('catalog::component.timer', key('glrptbk01-timer'))
        <x-input-error for="pngay_ct1" class="mt-1" />
        <x-input-error for="pngay_ct2" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Nhóm theo</label>
    <div class="col-span-2">
        <select wire:model="pGroupType" class="w-full max-w-[240px] rounded-md border-gray-300 py-1 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
            <option value="">(Không nhóm)</option>
            <option value="MA_KH">Khách hàng</option>
            <option value="TK">Tài khoản</option>
            <option value="TK_DU">Tài khoản đối ứng</option>
            <option value="MA_BP">Bộ phận</option>
            <option value="MA_HD">Hợp đồng</option>
            <option value="MA_PHI">Phí</option>
            <option value="MA_SPCT">Sản phẩm</option>
        </select>
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Chứng từ số</label>
    <div class="col-span-2 flex items-center gap-2">
        <input type="text" class="w-[140px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pso_ct1" />
        <span class="text-sm text-gray-500">đến số</span>
        <input type="text" class="w-[140px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pso_ct2" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tài khoản</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-taikhoan wire:model="ptk" />
        <x-input-error for="ptk" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Nợ có</label>
    <div class="col-span-2">
        <select wire:model="pNo_co" class="w-full max-w-[160px] rounded-md border-gray-300 py-1 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
            <option value="0">0 - Tất cả</option>
            <option value="1">1 - Nợ</option>
            <option value="2">2 - Có</option>
        </select>
    </div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Điều kiện lọc</h4>

@foreach ([['Tài khoản đ/ư','ptk_du'],['Mã khách hàng','pma_kh'],['Mã lô','pma_lo'],['Mã bộ phận','pma_bp'],['Mã phí','pma_phi'],['Mã hợp đồng','pma_hd'],['Mã SPCT','pma_spct'],['Mã Ct','pma_ct'],['Diễn giải','pdien_giai']] as [$label, $prop])
    <div class="grid grid-cols-3 items-center gap-4">
        <label class="text-right text-sm text-gray-700">{{ $label }}</label>
        <div class="col-span-2">
            <input type="text" class="w-full max-w-[220px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="{{ $prop }}" />
        </div>
    </div>
@endforeach

{{-- Field form gốc có nhưng ảnh chưa hiện --}}
<div class="hidden">
    <input type="text" wire:model="pMa_Nhkh" />
    <input type="text" wire:model="pma_ku" />
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã ngoại tệ</label>
    <div class="col-span-2 flex items-center gap-4">
        <input type="text" class="w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pma_nt" />
        <span class="flex items-center gap-3 text-sm text-gray-700">
            <label class="inline-flex items-center gap-1"><input type="radio" wire:model="pma_nt" value="" class="text-blue-600" /> VND</label>
            <label class="inline-flex items-center gap-1"><input type="radio" wire:model="pma_nt" value="USD" class="text-blue-600" /> Ngoại tệ</label>
        </span>
    </div>
</div>
