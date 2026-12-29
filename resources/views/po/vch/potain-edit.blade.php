{{-- POTaIn — Vào các hoá đơn GTGT đầu vào: Mới / Xem-Xoá (task 589). Menu 10.10.53.
     DLL frmPOTaIn : frmDMComplexView ẩn txtValue/cboFilter/lblTen/cmdSearch/
     cmdChgCode → KHÔNG tìm kiếm, KHÔNG Đổi mã.
     SP asGetTain (2) / asInsTaIn (42) / asDelTain (3 by stt_rec). Không có SP update. --}}
<div class="po-vchpotain-edit-container w-full">
    <x-head-title>{{ ('edit' === $mode ? 'Hoá đơn GTGT đầu vào [Xem]' : 'Hoá đơn GTGT đầu vào [Mới]') }}</x-head-title>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    {{ 'edit' === $mode ? 'Xem hoá đơn GTGT đầu vào' : 'Thêm hoá đơn GTGT đầu vào' }}
                </h2>
                <p class="text-sm text-gray-600">POTaIn — menu 10.10.53</p>
            </div>
            <a href="{{ simbaroute('po.vch.potain') }}"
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
                <span class="text-gray-600">Ngày HĐ</span>
                <input type="date" wire:model="pNgay_ct0" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Số CT</span>
                <input type="text" wire:model="pSo_ct" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Số HĐ</span>
                <input type="text" wire:model="pSo_ct0" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                @error('pSo_ct0') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Ký hiệu mẫu</span>
                <input type="text" wire:model="pSo_seri_mhd" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Số seri HĐ</span>
                <input type="text" wire:model="pSo_seri0" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Mẫu báo cáo</span>
                <input type="text" wire:model="pMau_bc" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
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
                <span class="text-gray-600">Tên VT</span>
                <input type="text" wire:model="pTen_vt" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Số lượng</span>
                <input type="number" step="0.0001" wire:model="pSo_luong" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Giá NT</span>
                <input type="number" step="0.0001" wire:model="pGia_nt" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Giá VND</span>
                <input type="number" step="0.0001" wire:model="pGia" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Tiền hàng NT</span>
                <input type="number" step="0.0001" wire:model="pTien_hang_nt" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Tiền hàng</span>
                <input type="number" step="0.0001" wire:model="pTien_hang" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Thuế NK NT</span>
                <input type="number" step="0.0001" wire:model="pThue_nk_nt" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Thuế NK</span>
                <input type="number" step="0.0001" wire:model="pThue_nk" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Thuế TTĐB NT</span>
                <input type="number" step="0.0001" wire:model="pThue_ttdb_nt" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Thuế TTĐB</span>
                <input type="number" step="0.0001" wire:model="pThue_ttdb" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Tổng tiền NT</span>
                <input type="number" step="0.0001" wire:model="pT_tien_nt" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Tổng tiền</span>
                <input type="number" step="0.0001" wire:model="pT_tien" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Thuế suất (%)</span>
                <input type="number" step="0.01" wire:model="pThue_suat" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Tổng thuế NT</span>
                <input type="number" step="0.0001" wire:model="pT_thue_nt" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Tổng thuế</span>
                <input type="number" step="0.0001" wire:model="pT_thue" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Ngoại tệ</span>
                <input type="text" wire:model="pMa_nt" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Tỷ giá</span>
                <input type="number" step="0.0001" wire:model="pTy_gia" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">TK thuế nộp</span>
                <input type="text" wire:model="pTk_thue_no" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">TK đối ứng</span>
                <input type="text" wire:model="pTk_du" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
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
            <label class="block text-sm">
                <span class="text-gray-600">VAT nhập khẩu</span>
                <input type="text" wire:model="pVAT_NK" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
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
        <a href="{{ simbaroute('po.vch.potain') }}"
            class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Huỷ bỏ</a>
    </div>
</div>
