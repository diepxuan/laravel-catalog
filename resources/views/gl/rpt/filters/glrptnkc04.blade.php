{{-- Sổ nhật ký bán hàng — menu 02.25.14 (GLRptNKC04).
     Thứ tự field theo ảnh SimbaERP `glrptnkc04-so-nhat-ky-ban-hang-loc.webp`:
     Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | TKDT hàng hoá | TKDT thành phẩm
     | TKDT dịch vụ | TK phải thu | Mã ngoại tệ + radio VND/Ngoại tệ. --}}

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
        @livewire('catalog::component.timer', key('glrptnkc04-timer'))
        <x-input-error for="pNgay_Ct1" class="mt-1" />
        <x-input-error for="pNgay_ct2" class="mt-1" />
    </div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Tài khoản</h4>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">TKDT hàng hoá</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-taikhoan wire:model="pDs_Tk_Dt_Hh" multiple placeholder="Chọn tài khoản doanh thu hàng hoá..." />
        <x-input-error for="pDs_Tk_Dt_Hh" class="mt-1" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">TKDT thành phẩm</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-taikhoan wire:model="pDs_Tk_Dt_Tp" multiple placeholder="Chọn tài khoản doanh thu thành phẩm..." />
        <x-input-error for="pDs_Tk_Dt_Tp" class="mt-1" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">TKDT dịch vụ</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-taikhoan wire:model="pDs_Tk_Dt_Dv" multiple placeholder="Chọn tài khoản doanh thu dịch vụ..." />
        <x-input-error for="pDs_Tk_Dt_Dv" class="mt-1" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">TK phải thu</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-taikhoan wire:model="pDs_Tk_Pt" multiple placeholder="Chọn tài khoản phải thu..." />
        <x-input-error for="pDs_Tk_Pt" class="mt-1" />
    </div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Loại tiền</h4>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã ngoại tệ</label>
    <div class="col-span-2 flex flex-wrap items-center gap-4">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm disabled:bg-gray-100 disabled:text-gray-400" wire:model="pMa_Nt" :disabled="$wire.pLoaiNt === 'VND'" />
        <span class="flex items-center gap-3 text-sm text-gray-700">
            <label class="inline-flex items-center gap-1">
                <input type="radio" wire:model.live="pLoaiNt" value="VND" class="text-blue-600" />
                VND
            </label>
            <label class="inline-flex items-center gap-1">
                <input type="radio" wire:model.live="pLoaiNt" value="NT" class="text-blue-600" />
                Ngoại tệ
            </label>
        </span>
    </div>
</div>
