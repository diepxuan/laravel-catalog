{{-- SOTaOut — Vào các hoá đơn GTGT đầu ra: Mới / Xoá (task 588). Menu 06.10.35.
     Ảnh SimbaERP sotaout-vao-hoa-don-gtgt-dau-ra.webp: lưới (Ngày ct, Số ct,
     Số Serial, Tên KH, Địa chỉ, Mã số thuế, Tên hàng, Tổng tiền NT, Tổng thuế NT,
     Mã nte, Tỷ giá, Tổng tiền) + Mới/Sửa/Xoá/In.
     DLL frmSOTaOut : frmDMView ẩn cmdSearch, cmdChgCode (KHONG tim kiem/Doi ma).
     SP asInsTAOUT (37), asDelTAOUT (3 by stt_rec), asGetTAOUT (4).
     KHONG co SP update (asUpdTAOUT) -> chi Moi + Xoa. --}}
<div class="so-vchsotaout-edit-container w-full">
    <x-head-title>{{ ('edit' === $mode ? 'Hoá đơn GTGT đầu ra [Xem]' : 'Hoá đơn GTGT đầu ra [Mới]') }}</x-head-title>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    {{ 'edit' === $mode ? 'Xem hoá đơn GTGT đầu ra' : 'Thêm hoá đơn GTGT đầu ra' }}
                </h2>
                <p class="text-sm text-gray-600">SOTaOut — menu 06.10.35</p>
            </div>
            <a href="{{ simbaroute('so.vch.sotaout') }}"
                class="inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">← Quay lại</a>
        </div>
    </x-slot>

    @if ($successMessage)
        <div class="mt-3 rounded border border-green-200 bg-green-50 p-3 text-sm text-green-700">{{ $successMessage }}</div>
    @endif
    @if ($errorMessage)
        <div class="mt-3 rounded border border-red-200 bg-red-50 p-3 text-sm text-red-700">{{ $errorMessage }}</div>
    @endif

    <div class="mt-4 rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
        <h3 class="mb-3 border-b border-gray-100 pb-2 text-sm font-semibold text-gray-700">Thông tin chung</h3>
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <label class="block text-sm">
                <span class="text-gray-600">Ngày CT</span>
                <input type="date" wire:model="pNgay_ct" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                @error('pNgay_ct') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Ngày lập CT</span>
                <input type="date" wire:model="pNgay_lct" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Số CT</span>
                <input type="text" wire:model="pSo_ct" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Số Sêri</span>
                <input type="text" wire:model="pSo_seri" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Ký hiệu mẫu</span>
                <input type="text" wire:model="pSo_seri_mhd" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Mã KH</span>
                <input type="text" wire:model="pMa_kh" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                @error('pMa_kh') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Tên KH</span>
                <input type="text" wire:model="pTen_kh" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Địa chỉ</span>
                <input type="text" wire:model="pDia_chi" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Mã số thuế</span>
                <input type="text" wire:model="pMa_so_thue" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Mã VT</span>
                <input type="text" wire:model="pMa_vt" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Tên hàng</span>
                <input type="text" wire:model="pTen_vt" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Mã nte</span>
                <input type="text" wire:model="pMa_nt" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Tỷ giá</span>
                <input type="number" step="0.0001" wire:model="pTy_gia" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Số lượng</span>
                <input type="number" step="0.0001" wire:model="pSo_luong" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Đơn giá</span>
                <input type="number" step="0.0001" wire:model="pGia" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Đơn giá NT</span>
                <input type="number" step="0.0001" wire:model="pGia_nt" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Mã thuế</span>
                <input type="text" wire:model="pMa_thue" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Thuế suất (%)</span>
                <input type="number" step="0.01" wire:model="pThue_suat" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Tổng tiền</span>
                <input type="number" step="0.0001" wire:model="pT_tien" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Tổng tiền NT</span>
                <input type="number" step="0.0001" wire:model="pT_tien_nt" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Tổng thuế</span>
                <input type="number" step="0.0001" wire:model="pT_thue" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Tổng thuế NT</span>
                <input type="number" step="0.0001" wire:model="pT_thue_nt" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">TK thuế</span>
                <input type="text" wire:model="pTk_thue" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">TK đối ứng</span>
                <input type="text" wire:model="pTk_du" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Mã HĐ</span>
                <input type="text" wire:model="pMa_hd" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Mã BP</span>
                <input type="text" wire:model="pMa_bp" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Mã SPCT</span>
                <input type="text" wire:model="pMa_spct" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Mã lô</span>
                <input type="text" wire:model="pMa_lo" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm sm:col-span-2">
                <span class="text-gray-600">Ghi chú</span>
                <input type="text" wire:model="pGhi_chu" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
        </div>
    </div>

    <div class="mt-4 flex flex-wrap gap-2">
        @if ('create' === $mode)
            <button type="button" wire:click="submit"
                class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Nhận</button>
        @endif
        @if ('edit' === $mode)
            <button type="button" wire:click="deleteRecord"
                class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">Xoá</button>
        @endif
        <a href="{{ simbaroute('so.vch.sotaout') }}"
            class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Huỷ bỏ</a>
    </div>
</div>
