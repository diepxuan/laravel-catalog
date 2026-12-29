{{-- GL1 — Phiếu kế toán: Mới / Sửa (task 592). Menu 02.10.02.
     Ảnh SimbaERP glvchgl1-phieu-ke-toan.webp: header (Ngày chứng từ, Số chứng từ,
     Ngày lập, Ngoại tệ chung + mã NT + tỷ giá), tab Chi tiết / Thuế vào / Thuế ra,
     lưới (TK, Mã KH, Tên khách, Ps nợ VND, Ps có VND, Diễn giải, ĐK), tổng
     Phát sinh N/C / VAT vào-ra / Tổng; nút Mới/In/Sửa/Xoá/Copy.
     DLL frmGlVchGL1 : frmVoucher — cmdAdd/cmdEdit/cmdDelete/cmdCopy/cmdPrint visible.
     SP asGLGetPH1 / asGLInsPH1 (22) / asGLUpdPH1 (22) / asGLDelPh1 /
     asGLGetCT1 / asGLInsCT1 (20) / asGLDelCT1 / asGetSttRec / asGetSoCt. --}}
<div class="gl-vchgl1-edit-container w-full">
    <x-head-title>{{ ('edit' === $mode ? 'Phiếu kế toán [Sửa]' : 'Phiếu kế toán [Mới]') }}</x-head-title>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    {{ 'edit' === $mode ? 'Sửa' : 'Thêm' }} phiếu kế toán
                </h2>
                <p class="text-sm text-gray-600">GLVchGL1 — menu 02.10.02</p>
            </div>
            <a href="{{ simbaroute('gl.vch.glvchgl1') }}"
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
                <span class="text-gray-600">Ngày chứng từ</span>
                <input type="date" wire:model="pNgay_ct" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                @error('pNgay_ct') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Số chứng từ</span>
                <input type="text" wire:model="pSo_ct" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                @error('pSo_ct') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Ngày lập</span>
                <input type="date" wire:model="pNgay_lct" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Mã ngoại tệ</span>
                <input type="text" wire:model="pMa_nt" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Tỷ giá</span>
                <input type="number" step="0.0001" wire:model="pTy_gia" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Trạng thái</span>
                <input type="text" wire:model="pT_trang_thai" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Tổng tiền</span>
                <input type="number" step="0.0001" wire:model="pT_tien" class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Tổng tiền NT</span>
                <input type="number" step="0.0001" wire:model="pT_tien_nt" class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Thuế vào</span>
                <input type="number" step="0.0001" wire:model="pT_thue_vao" class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Thuế ra</span>
                <input type="number" step="0.0001" wire:model="pT_thue_ra" class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Thuế vào NT</span>
                <input type="number" step="0.0001" wire:model="pT_thue_vao_nt" class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Thuế ra NT</span>
                <input type="number" step="0.0001" wire:model="pT_thue_ra_nt" class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Tổng thanh toán</span>
                <input type="number" step="0.0001" wire:model="pT_tt" class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Tổng thanh toán NT</span>
                <input type="number" step="0.0001" wire:model="pT_tt_nt" class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
            </label>
        </div>
    </div>

    <div class="mt-4 rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
        <div class="mb-3 flex items-center justify-between border-b border-gray-100 pb-2">
            <h3 class="text-sm font-semibold text-gray-700">Chi tiết</h3>
            <div class="flex gap-2">
                <button type="button" wire:click="addRow"
                    class="rounded border border-gray-300 bg-white px-3 py-1.5 text-xs text-gray-700 hover:bg-gray-50">+ Thêm dòng</button>
                <button type="button" wire:click="recalcTotals"
                    class="rounded border border-gray-300 bg-white px-3 py-1.5 text-xs text-gray-700 hover:bg-gray-50">Tính lại</button>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">#</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">TK</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">TK công nợ</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">Mã KH</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">Tên khách</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-right font-medium text-gray-500">Ps nợ VND</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-right font-medium text-gray-500">Ps có VND</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">Diễn giải</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">ĐK</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">Ngoại tệ</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">Mã BP</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">Mã phí</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">Hợp đồng</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">SPCT</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">Lô</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">Mã KU</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-right font-medium text-gray-500"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pChiTiet as $i => $row)
                        <tr wire:key="gl1-ct-{{ $i }}">
                            <td class="border-b border-gray-100 px-2 py-1 text-gray-500">{{ $i + 1 }}</td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.tk" class="w-16 rounded border-gray-300 text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.ma_ku" class="w-16 rounded border-gray-300 text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.ma_kh" class="w-20 rounded border-gray-300 text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.ten_kh" class="w-28 rounded border-gray-300 text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="number" step="0.0001" wire:model="pChiTiet.{{ $i }}.ps_no" class="w-24 rounded border-gray-300 text-right text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="number" step="0.0001" wire:model="pChiTiet.{{ $i }}.ps_co" class="w-24 rounded border-gray-300 text-right text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.dien_giai" class="w-44 rounded border-gray-300 text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.nh_dk" class="w-10 rounded border-gray-300 text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.ma_nt" class="w-14 rounded border-gray-300 text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.ma_bp" class="w-14 rounded border-gray-300 text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.ma_phi" class="w-14 rounded border-gray-300 text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.ma_hd" class="w-14 rounded border-gray-300 text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.ma_spct" class="w-14 rounded border-gray-300 text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.ma_lo" class="w-14 rounded border-gray-300 text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.ma_ku" class="w-14 rounded border-gray-300 text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1 text-right">
                                <button type="button" wire:click="removeRow({{ $i }})"
                                    class="rounded border border-red-300 px-2 py-1 text-xs text-red-700 hover:bg-red-50">Xoá</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="17" class="px-3 py-6 text-center text-gray-500">Chưa có dòng chi tiết — bấm "+ Thêm dòng".</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 flex flex-wrap justify-end gap-6">
            <div class="text-sm"><span class="text-gray-600">Phát sinh Nợ:</span> <strong>{{ number_format($pT_tien, 2) }}</strong></div>
            <div class="text-sm"><span class="text-gray-600">Thuế vào/ra:</span> <strong>{{ number_format($pT_thue_vao, 2) }} / {{ number_format($pT_thue_ra, 2) }}</strong></div>
            <div class="text-sm"><span class="text-gray-600">Tổng:</span> <strong>{{ number_format($pT_tt, 2) }}</strong></div>
        </div>
    </div>

    <div class="mt-4 flex flex-wrap gap-2">
        <button type="button" wire:click="submit"
            class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Nhận</button>
        @if ('edit' === $mode)
            <button type="button" wire:click="deleteVoucher"
                class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">Xoá</button>
        @endif
        <a href="{{ simbaroute('gl.vch.glvchgl1') }}"
            class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Huỷ bỏ</a>
    </div>
</div>
