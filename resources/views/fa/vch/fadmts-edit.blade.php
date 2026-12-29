{{-- FADMTS — Sổ tài sản cố định: Mới / Sửa / Xoá (task 591). Menu 20.10.02.
     DLL frmFADMTS : frmDMView ẩn cmdChgCode + cmdPrint → KHÔNG Đổi mã, KHÔNG In.
     SP asFaGetDMTS / asFaInsDMTS (56) / asFaUpdDMTS (56) / asFaDelDMTS (3).
     asFaDelDMTS xoá cả FaDmTs1, FaDmLk, FaDtSd (is_dmts=1). --}}
<div class="fa-fadmts-edit-container w-full">
    <x-head-title>{{ ('edit' === $mode ? 'Sổ tài sản cố định [Sửa]' : 'Sổ tài sản cố định [Mới]') }}</x-head-title>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    {{ 'edit' === $mode ? 'Sửa' : 'Thêm' }} tài sản cố định
                </h2>
                <p class="text-sm text-gray-600">FADMTS — menu 20.10.02</p>
            </div>
            <a href="{{ simbaroute('fa.vch.fadmts') }}"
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
        <h3 class="mb-3 border-b border-gray-100 pb-2 text-sm font-semibold text-gray-700">Thông tin tài sản</h3>
        <div class="grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
            <label class="block text-sm">
                <span class="text-gray-600">Mã tài sản</span>
                <input type="text" wire:model="pMa_ts" @disabled('edit' === $mode) class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Tên tài sản</span>
                <input type="text" wire:model="pTen_ts" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                @error('pTen_ts') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">ĐVT</span>
                <input type="text" wire:model="pDvt" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Số lượng</span>
                <input type="number" step="0.0001" wire:model="pSo_luong" class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Nhà cung cấp</span>
                <input type="text" wire:model="pNha_cc" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Nước sản xuất</span>
                <input type="text" wire:model="pNuoc_sx" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Năm sản xuất</span>
                <input type="text" wire:model="pNam_sx" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Ngày đưa vào sử dụng</span>
                <input type="date" wire:model="pNgay_dvsd" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Công suất</span>
                <input type="text" wire:model="pCong_suat" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Bộ phận sử dụng</span>
                <input type="text" wire:model="pMa_bpsd" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Mã SPCT</span>
                <input type="text" wire:model="pma_spct" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Mã phí</span>
                <input type="text" wire:model="pma_phi" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">TK tài sản</span>
                <input type="text" wire:model="pTk_ts" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">TK khấu hao</span>
                <input type="text" wire:model="pTk_kh" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">TK chi phí</span>
                <input type="text" wire:model="pTk_cp" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Nhóm TS 1</span>
                <input type="text" wire:model="pma_nhts1" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Nhóm TS 2</span>
                <input type="text" wire:model="pma_nhts2" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Nhóm TS 3</span>
                <input type="text" wire:model="pma_nhts3" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Mã tăng/giảm TS</span>
                <input type="text" wire:model="pMa_tg_ts" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Số CT</span>
                <input type="text" wire:model="pSo_ct" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Ngày CT</span>
                <input type="date" wire:model="pNgay_ct" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                @error('pNgay_ct') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Ngày tăng</span>
                <input type="date" wire:model="pNgay_tang" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Ngày bắt đầu KH</span>
                <input type="date" wire:model="pNgay_bdkh" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Ngày GTCL</span>
                <input type="date" wire:model="pNgay_gt_cl" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Ngày điều chuyển</span>
                <input type="date" wire:model="pNgay_dc" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Lý do điều chuyển</span>
                <input type="text" wire:model="pLd_dc" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="inline-flex items-center text-sm text-gray-700">
                <input type="checkbox" wire:model="pTinh_kh" class="rounded border-gray-300" />
                <span class="pl-2">Tính khấu hao</span>
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Số tháng khấu hao</span>
                <input type="text" wire:model="pSt_kh" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Tỷ lệ khấu hao</span>
                <input type="number" step="0.0001" wire:model="pTl_kh" class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Nguyên giá năm 1</span>
                <input type="number" step="0.0001" wire:model="pNg_gia_n1" class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Tổng nguyên giá</span>
                <input type="number" step="0.0001" wire:model="pT_ng_gia" class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Giá trị còn lại năm 1</span>
                <input type="number" step="0.0001" wire:model="pGt_cl_n1" class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Tổng giá trị còn lại</span>
                <input type="number" step="0.0001" wire:model="pT_gt_cl" class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">KH tháng năm 1</span>
                <input type="number" step="0.0001" wire:model="pKh_th_n1" class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Tổng KH tháng</span>
                <input type="number" step="0.0001" wire:model="pT_kh_th" class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
            </label>
            <label class="inline-flex items-center text-sm text-gray-700">
                <input type="checkbox" wire:model="pSua_kh" class="rounded border-gray-300" />
                <span class="pl-2">Sửa khấu hao</span>
            </label>
        </div>
    </div>

    <div class="mt-4 flex flex-wrap gap-2">
        <button type="button" wire:click="submit"
            class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Nhận</button>
        @if ('edit' === $mode)
            <button type="button" wire:click="deleteRecord"
                class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">Xoá</button>
        @endif
        <a href="{{ simbaroute('fa.vch.fadmts') }}"
            class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Huỷ bỏ</a>
    </div>
</div>
