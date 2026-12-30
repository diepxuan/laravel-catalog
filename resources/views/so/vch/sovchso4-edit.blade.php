{{-- SO4 — Phiếu nhập hàng bán bị trả lại: Mới / Sửa (task 587). Menu 06.10.11.
     Ảnh SimbaERP so4-phieu-nhap-hang-ban-tra-lai.webp: header (Mã KH, Địa chỉ,
     Người giao dịch, Mã số thuế, Diễn giải, Mã thanh toán, Ngày ctừ, Số ctừ,
     Ngày hoá đơn, Số hoá đơn, Ngày lập, Tỷ giá, Ký hiệu mẫu, Số seri, Giới hạn
     nợ, Dư hiện thời) + lưới chi tiết (Mã hàng, Tên hàng, Đvt, Kho, Tồn, Số lượng,
     Giá VND, Tiền bán VND, %CK, C.Khấu VND, %VAT, VAT VND, Giá vốn VND, Tiền
     vốn VND, NVKD) + checkbox Nhập theo giá trung bình + tổng + Mới/In/Sửa/Xoá.
     SP asSOInsPH4 (57) / asSOUpdPH4 (55) / asSOInsCT4 (52) / asSODelCT4 /
     asSODelPH4 / asSOGetPH4 / asSOGetCT4 / asGetSttRec / asGetSoCt. --}}
<div class="so-vchso4-edit-container w-full">
    <x-head-title>{{ ('edit' === $mode ? 'Phiếu nhập hàng bán trả lại [Sửa]' : 'Phiếu nhập hàng bán trả lại [Mới]') }}</x-head-title>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    {{ 'edit' === $mode ? 'Sửa' : 'Thêm' }} phiếu nhập hàng bán bị trả lại
                </h2>
                <p class="text-sm text-gray-600">SOVchSO4 — menu 06.10.11</p>
            </div>
            <a href="{{ simbaroute('so.vch.sovchso4') }}"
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
                <span class="text-gray-600">Mã khách hàng</span>
                <input type="text" wire:model="pMa_kh" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                @error('pMa_kh') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Tên khách hàng</span>
                <input type="text" wire:model="pTen_kh_vat" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Địa chỉ</span>
                <input type="text" wire:model="pDia_chi_vat" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Mã số thuế</span>
                <input type="text" wire:model="pMa_so_thue" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Người giao dịch</span>
                <input type="text" wire:model="pNguoi_gd" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Mã thanh toán</span>
                <input type="text" wire:model="pMa_httt" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Số ctừ</span>
                <input type="text" wire:model="pSo_ct" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Ngày ctừ</span>
                <input type="date" wire:model="pNgay_ct" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                @error('pNgay_ct') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Số hoá đơn</span>
                <input type="text" wire:model="pSo_hd" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Ngày hoá đơn</span>
                <input type="date" wire:model="pNgay_hd" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Ngày lập</span>
                <input type="date" wire:model="pNgay_lct" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Ký hiệu mẫu</span>
                <input type="text" wire:model="pSo_seri_mhd" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Số seri</span>
                <input type="text" wire:model="pSo_seri" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">TK phải thu</span>
                <input type="text" wire:model="pTk_pt" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">TK thuế</span>
                <input type="text" wire:model="pTk_thue" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Ngoại tệ</span>
                <input type="text" wire:model="pMa_nt" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Tỷ giá</span>
                <input type="number" step="0.0001" wire:model="pTy_gia" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm sm:col-span-2">
                <span class="text-gray-600">Diễn giải</span>
                <input type="text" wire:model="pDien_giai" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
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
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">Mã hàng</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">Tên hàng</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">Đvt</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">Kho</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-right font-medium text-gray-500">Số lượng</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-right font-medium text-gray-500">Giá VND</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-right font-medium text-gray-500">Tiền bán VND</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-right font-medium text-gray-500">%CK</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-right font-medium text-gray-500">C.Khấu VND</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-right font-medium text-gray-500">%VAT</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-right font-medium text-gray-500">VAT VND</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">TK giá vốn</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">TK vật tư</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">Lô</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">Bộ phận</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">NVKD</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">SPCT</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">Phí</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">Hợp đồng</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-right font-medium text-gray-500"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pChiTiet as $i => $row)
                        <tr wire:key="so4-ct-{{ $i }}">
                            <td class="border-b border-gray-100 px-2 py-1 text-gray-500">{{ $i + 1 }}</td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.ma_vt" class="w-24 rounded border-gray-300 text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.ten_vt" class="w-36 rounded border-gray-300 text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.dvt" class="w-12 rounded border-gray-300 text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.ma_kho" class="w-16 rounded border-gray-300 text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="number" step="0.0001" wire:model="pChiTiet.{{ $i }}.so_luong" class="w-16 rounded border-gray-300 text-right text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="number" step="0.0001" wire:model="pChiTiet.{{ $i }}.gia" class="w-20 rounded border-gray-300 text-right text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1 text-right tabular-nums">{{ number_format((float) ($row['tien'] ?? 0), 2) }}</td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="number" step="0.01" wire:model="pChiTiet.{{ $i }}.tl_ck" class="w-14 rounded border-gray-300 text-right text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1 text-right tabular-nums">{{ number_format((float) ($row['tien_ck'] ?? 0), 2) }}</td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="number" step="0.01" wire:model="pChiTiet.{{ $i }}.ts_gtgt" class="w-14 rounded border-gray-300 text-right text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1 text-right tabular-nums">{{ number_format((float) ($row['thue_gtgt'] ?? 0), 2) }}</td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.tk_gv" class="w-14 rounded border-gray-300 text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.tk_vt" class="w-14 rounded border-gray-300 text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.ma_lo" class="w-14 rounded border-gray-300 text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.ma_bp" class="w-14 rounded border-gray-300 text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.ma_nvkd" class="w-14 rounded border-gray-300 text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.ma_spct" class="w-14 rounded border-gray-300 text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.ma_phi" class="w-14 rounded border-gray-300 text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.ma_hd" class="w-14 rounded border-gray-300 text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1 text-right">
                                <button type="button" wire:click="removeRow({{ $i }})"
                                    class="rounded border border-red-300 px-2 py-1 text-xs text-red-700 hover:bg-red-50">Xoá</button>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="21" class="px-3 py-6 text-center text-gray-500">Chưa có dòng chi tiết — bấm "+ Thêm dòng".</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-4 flex flex-wrap items-center justify-between gap-4">
            <label class="inline-flex items-center text-sm text-gray-700">
                <input type="checkbox" wire:model="pGia_tb" class="rounded border-gray-300" />
                <span class="pl-2">Nhập theo giá trung bình</span>
            </label>
            <div class="flex flex-wrap gap-6">
                <div class="text-sm"><span class="text-gray-600">Số lượng:</span> <strong>{{ $pT_so_luong }}</strong></div>
                <div class="text-sm"><span class="text-gray-600">Tiền nhập:</span> <strong>{{ number_format($pT_tien, 2) }}</strong></div>
                <div class="text-sm"><span class="text-gray-600">Giảm giá CK:</span> <strong>{{ number_format($pT_ck, 2) }}</strong></div>
                <div class="text-sm"><span class="text-gray-600">Thuế GTGT:</span> <strong>{{ number_format($pT_thue, 2) }}</strong></div>
                <div class="text-sm"><span class="text-gray-600">Thanh toán:</span> <strong>{{ number_format($pT_tt, 2) }}</strong></div>
            </div>
        </div>
    </div>

    <div class="mt-4 flex flex-wrap gap-2">
        <button type="button" wire:click="submit"
            class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Nhận</button>
        @if ('edit' === $mode)
            <button type="button" wire:click="deleteVoucher"
                class="rounded-md bg-red-600 px-4 py-2 text-sm font-medium text-white hover:bg-red-700">Xoá</button>
        @endif
        <a href="{{ simbaroute('so.vch.sovchso4') }}"
            class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Huỷ bỏ</a>
    </div>
</div>
