{{-- IN3 — Phiếu xuất điều chuyển kho: Mới / Sửa (task 590). Menu 14.10.08.
     Ảnh SimbaERP in3-phieu-xuat-dieu-chuyen-kho.webp: header (Mã khách hàng,
     Địa chỉ, Người giao dịch, Diễn giải, Ngày phiếu xuất, Số phiếu xuất,
     Số phiếu nhập, Ngày lập, Tỷ giá) + lưới chi tiết (Mã hàng, Tên hàng, Đvt,
     Kho xuất, Kho nhập, Số lượng, Giá VND, Thành tiền VND, Tk nợ, Tk có) +
     checkbox Phieu xuat gia dich danh + tổng + Mới/In/Sửa/Xoá.
     SP asINInsPH3 (25) / asINUpdPH3 (25) / asINInsCT3 (26) / AsINDelCt3 /
     asINDelPH3 / asINGetPH3 / asINGetCT3 / asGetSttRec / asGetSoCt. --}}
<div class="in-vchin3-edit-container w-full">
    <x-head-title>{{ ('edit' === $mode ? 'Phiếu xuất điều chuyển kho [Sửa]' : 'Phiếu xuất điều chuyển kho [Mới]') }}</x-head-title>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold leading-tight text-gray-800">
                    {{ 'edit' === $mode ? 'Sửa' : 'Thêm' }} phiếu xuất điều chuyển kho
                </h2>
                <p class="text-sm text-gray-600">INVchIN3 — menu 14.10.08</p>
            </div>
            <a href="{{ simbaroute('in.vch.invchin3') }}"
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
                <input type="text" wire:model="pTen_kh" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Địa chỉ</span>
                <input type="text" wire:model="pDia_chi" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Người giao dịch</span>
                <input type="text" wire:model="pNguoi_gd" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Ngày phiếu xuất</span>
                <input type="date" wire:model="pNgay_ct" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                @error('pNgay_ct') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Ngày lập</span>
                <input type="date" wire:model="pNgay_lct" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Số phiếu xuất</span>
                <input type="text" wire:model="pSo_ct" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Số phiếu nhập</span>
                <input type="text" wire:model="pSo_pn" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
            </label>
            <label class="block text-sm">
                <span class="text-gray-600">Mã ngoại tệ</span>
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
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">Kho xuất</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">Kho nhập</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-right font-medium text-gray-500">Số lượng</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-right font-medium text-gray-500">Giá VND</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-right font-medium text-gray-500">Thành tiền VND</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">Tk nợ</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">Tk có</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">Lô</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">Bộ phận</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">Hợp đồng</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">Phí</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-left font-medium text-gray-500">SPCT</th>
                        <th class="border-b border-gray-200 px-2 py-2 text-right font-medium text-gray-500"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pChiTiet as $i => $row)
                        <tr wire:key="in3-ct-{{ $i }}">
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
                                <input type="text" wire:model="pChiTiet.{{ $i }}.ma_khox" class="w-16 rounded border-gray-300 text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.ma_khon" class="w-16 rounded border-gray-300 text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="number" step="0.0001" wire:model="pChiTiet.{{ $i }}.so_luong" class="w-16 rounded border-gray-300 text-right text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="number" step="0.0001" wire:model="pChiTiet.{{ $i }}.gia" class="w-20 rounded border-gray-300 text-right text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1 text-right tabular-nums">{{ number_format((float) ($row['tien'] ?? 0), 2) }}</td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.tk_no" class="w-14 rounded border-gray-300 text-xs" />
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
                                <input type="text" wire:model="pChiTiet.{{ $i }}.ma_hd" class="w-14 rounded border-gray-300 text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.ma_phi" class="w-14 rounded border-gray-300 text-xs" />
                            </td>
                            <td class="border-b border-gray-100 px-2 py-1">
                                <input type="text" wire:model="pChiTiet.{{ $i }}.ma_spct" class="w-14 rounded border-gray-300 text-xs" />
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
                <input type="checkbox" wire:model="pPX_GDD" class="rounded border-gray-300" />
                <span class="pl-2">Phiếu xuất giá đích danh</span>
            </label>
            <div class="flex flex-wrap gap-6">
                <div class="text-sm"><span class="text-gray-600">Số lượng:</span> <strong>{{ $pT_so_luong }}</strong></div>
                <div class="text-sm"><span class="text-gray-600">Tiền xuất:</span> <strong>{{ number_format($pT_tien, 2) }}</strong></div>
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
        <a href="{{ simbaroute('in.vch.invchin3') }}"
            class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Huỷ bỏ</a>
    </div>
</div>
