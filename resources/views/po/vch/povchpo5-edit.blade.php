{{-- PO5 — Phiếu xuất trả lại nhà cung cấp: Mới / Sửa (task 586). Menu 10.10.23.
     Ảnh SimbaERP po5-phieu-xuat-tra-lai-ncc.webp: header (Mã NCC, Địa chỉ, Người
     giao dịch, Mã số thuế, Diễn giải, Mã thanh toán, Ký hiệu mẫu, Số seri,
     Ngày ctừ/hóa đơn, Số ctừ/hóa đơn, Ngày lập, Tỷ giá) + lưới chi tiết (Mã hàng,
     Tên hàng, Đvt, Kho, Tồn, Số lượng, Đơn giá VND, Thành tiền VND, %VAT,
     VAT VND, Lô, Hợp đồng, Bộ phận, Phí, SPCT, Số HĐ) + checkbox Phiếu xuất giá
     đích danh + tổng + Mới/In/Sửa/Xoá.
     SP asPOInsPH5 (34) / asPOUpdPH5 (33) / asPOInsCT5 (40) / asPODelCT5 /
     AsPoDelPh5 / asPOGetPH5 / asPOGetCT5 / asGetSttRec / asGetSoCt. --}}
<div class="po-vchpo5-edit-container w-full">
    <x-head-title>{{ ('edit' === $mode ? 'Phiếu xuất trả lại NCC [Sửa]' : 'Phiếu xuất trả lại NCC [Mới]') }}</x-head-title>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    {{ 'edit' === $mode ? 'Sửa' : 'Thêm' }} phiếu xuất trả lại nhà cung cấp
                </h2>
                <p class="text-sm text-gray-600">POVchPO5 — menu 10.10.23</p>
            </div>
            <a href="{{ simbaroute('po.vch.povchpo5') }}"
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
                <span class="text-gray-600">Mã NCC</span>
                <input type="text" wire:model="pMa_kh" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                @error('pMa_kh') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Địa chỉ</span>
                <input type="text" wire:model="pDia_chi_vat" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Người giao dịch</span>
                <input type="text" wire:model="pNguoi_gd" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Mã số thuế</span>
                <input type="text" wire:model="pMa_so_thue" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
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
                <span class="text-gray-600">Số ctừ/hóa đơn</span>
                <input type="text" wire:model="pSo_ct" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Ngày ctừ/hóa đơn</span>
                <input type="date" wire:model="pNgay_ct" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                @error('pNgay_ct') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Ngày lập</span>
                <input type="date" wire:model="pNgay_lct" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Mã thanh toán</span>
                <input type="text" wire:model="pMa_httt" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">TK phải trả</span>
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
                        <th class="border-b border-gray-200 px-2 py-2 text-right font-medium text-gray-500">Đơn giá VND</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-right font-medium text-gray-500">Thành tiền VND</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-right font-medium text-gray-500">%VAT</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-right font-medium text-gray-500">VAT VND</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">Lô</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">Hợp đồng</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">Bộ phận</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">Phí</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">SPCT</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">Số HĐ</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-right font-medium text-gray-500"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pChiTiet as $i => $row)
                        <tr wire:key="po5-ct-{{ $i }}">
                            <td class="border-b border-gray-100 px-2 py-1 text-gray-500">{{ $i + 1 }}</td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.ma_vt" class="w-28 rounded border-gray-300 text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.ten_vt" class="w-40 rounded border-gray-300 text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.dvt" class="w-14 rounded border-gray-300 text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.ma_kho" class="w-16 rounded border-gray-300 text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="number" step="0.0001" wire:model="pChiTiet.{{ $i }}.so_luong" class="w-20 rounded border-gray-300 text-right text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="number" step="0.0001" wire:model="pChiTiet.{{ $i }}.gia" class="w-24 rounded border-gray-300 text-right text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1 text-right tabular-nums">{{ number_format((float) ($row['tien'] ?? 0), 2) }}</td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="number" step="0.01" wire:model="pChiTiet.{{ $i }}.ts_gtgt" class="w-16 rounded border-gray-300 text-right text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1 text-right tabular-nums">{{ number_format((float) ($row['thue_gtgt'] ?? 0), 2) }}</td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.ma_lo" class="w-16 rounded border-gray-300 text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.ma_hd" class="w-16 rounded border-gray-300 text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.ma_bp" class="w-16 rounded border-gray-300 text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.ma_phi" class="w-16 rounded border-gray-300 text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.ma_spct" class="w-16 rounded border-gray-300 text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.so_hd" class="w-20 rounded border-gray-300 text-xs" />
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

        <div class="mt-4 flex flex-wrap items-center justify-between gap-4">
            <label class="inline-flex items-center text-sm text-gray-700">
                <input type="checkbox" wire:model="pGia_dd" class="rounded border-gray-300" />
                <span class="pl-2">Phiếu xuất giá đích danh</span>
            </label>
            <div class="flex flex-wrap gap-6">
                <div class="text-sm"><span class="text-gray-600">Số lượng:</span> <strong>{{ $pT_so_luong }}</strong></div>
                <div class="text-sm"><span class="text-gray-600">Tiền hàng:</span> <strong>{{ number_format($pT_tien, 2) }}</strong></div>
                <div class="text-sm"><span class="text-gray-600">Thuế GTGT:</span> <strong>{{ number_format($pT_thue, 2) }}</strong></div>
                <div class="text-sm"><span class="text-gray-600">Tổng cộng:</span> <strong>{{ number_format($pT_tt, 2) }}</strong></div>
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
        <a href="{{ simbaroute('po.vch.povchpo5') }}"
            class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Huỷ bỏ</a>
    </div>
</div>
