{{-- Bảng kê chứng từ ghi sổ — menu 02.30.14 (GLRptCTGS05).
     Thứ tự field theo ảnh SimbaERP `glrptctgs05-bang-ke-chung-tu-ghi-so-loc.webp`
     + form gốc frmGLRptCTGS05.cs. --}}

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mẫu báo cáo</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMau" placeholder="01" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tiêu đề</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[440px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTieu_de" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Kỳ báo cáo</label>
    <div class="col-span-2">
        @livewire('catalog::component.timer', key('glrptctgs05-timer'))
        <x-input-error for="pngay_ct1" class="mt-1" />
        <x-input-error for="pngay_ct2" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Chứng từ số</label>
    <div class="col-span-2 flex items-center gap-2">
        <input type="text" class="w-full max-w-[140px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pso_ct1" />
        <span class="text-sm text-gray-500">đến số</span>
        <input type="text" class="w-full max-w-[140px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pso_ct2" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Ngày lô</label>
    <div class="col-span-2 flex flex-wrap items-center gap-2">
        <input type="date" class="w-[150px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pngay_lo1" />
        <span class="text-sm text-gray-500">-</span>
        <input type="date" class="w-[150px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pngay_lo2" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Số lô</label>
    <div class="col-span-2 flex items-center gap-2">
        <input type="text" class="w-full max-w-[140px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pso_lo1" />
        <span class="text-sm text-gray-500">đến số</span>
        <input type="text" class="w-full max-w-[140px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pso_lo2" />
    </div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Tài khoản</h4>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tài khoản</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-taikhoan wire:model="ptk" />
        <x-input-error for="ptk" class="mt-1" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tài khoản đ/ư</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-taikhoan wire:model="ptk_du" />
        <x-input-error for="ptk_du" class="mt-1" />
    </div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Khách hàng</h4>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã khách hàng</label>
    <div class="col-span-2"><livewire:catalog::component.input-khachhang wire:model="pma_kh" /></div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Nhóm KH</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[180px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pnhom_kh" /></div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">P.loại KH1</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[180px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pma_plkh1" /></div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">P.loại KH2</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[180px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pma_plkh2" /></div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">P.loại KH3</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[180px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pma_plkh3" /></div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Hạch toán</h4>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã bộ phận</label>
    <div class="col-span-2"><livewire:catalog::component.input-bophan wire:model="pma_bp" /></div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã phí</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[180px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pma_phi" /></div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã hợp đồng</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[180px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pma_hd" /></div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã khế ước</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[180px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pma_ku" /></div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã SPCT</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[180px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pma_spct" /></div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã Ct</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[280px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pma_ct" /></div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Diễn giải</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[380px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pdien_giai" /></div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã ngoại tệ</label>
    <div class="col-span-2 flex flex-wrap items-center gap-4">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm disabled:bg-gray-100 disabled:text-gray-400" wire:model="pma_nt" :disabled="$wire.pLoaiNt === 'VND'" />
        <span class="flex items-center gap-3 text-sm text-gray-700">
            <label class="inline-flex items-center gap-1"><input type="radio" wire:model.live="pLoaiNt" value="VND" class="text-blue-600" /> VND</label>
            <label class="inline-flex items-center gap-1"><input type="radio" wire:model.live="pLoaiNt" value="NT" class="text-blue-600" /> Ngoại tệ</label>
        </span>
    </div>
</div>
