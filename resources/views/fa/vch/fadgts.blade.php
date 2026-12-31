{{-- FADGTS — Thay đổi nguyên giá TSCĐ (task 124 + 563). Menu 20.10.05.
     DLL frmFADGTS : frmDMComplexView — ẩn cmdChgCode/cmdPrint/cmdSearch/cboFilter
     → chỉ Mới/Sửa/Xoá. SP asFaGetDMTS1 / asFaInsDmTs1 / asFaUpdDmTs1 / asFaDelDMTS1. --}}
<div class="fa-fadgts-container w-full">
    <x-head-title>{{ 'Thay đổi nguyên giá TSCĐ' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Thay đổi nguyên giá TSCĐ</h2>
            <p class="text-sm text-gray-600">FADGTS — menu 20.10.05</p>
        </div>
    </x-slot>

    <div class="mt-4 flex flex-wrap items-center gap-3">
        <span class="text-xs text-gray-500">{{ $total }} kết quả</span>
        <div class="ml-auto flex flex-wrap items-center gap-2">
            <button type="button" wire:click="openCreate"
                class="rounded-md bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">Mới</button>
        </div>
    </div>

    @if ($statusMessage)
        <div class="mt-3 rounded border border-green-200 bg-green-50 p-3 text-sm text-green-700">{{ $statusMessage }}</div>
    @endif
    @if ($errorMessage)
        <div class="mt-3 rounded border border-red-200 bg-red-50 p-3 text-sm text-red-700">{{ $errorMessage }}</div>
    @endif

    <div class="mt-4 overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã TS</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Tên tài sản</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã đánh giá</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Diễn giải</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-center font-medium text-gray-500">Tăng/Giảm</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Lý do</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Số CT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Ngày CT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Ngày TG</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Số lượng</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Tổng NG giá</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">cdate</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">cuser</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">ldate</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">luser</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="hover:bg-sky-50" wire:key="fadgts-{{ $item->ma_ts }}-{{ $item->ma_ts_tgng }}">
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_ts }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-medium text-gray-900">{{ $item->ten_ts }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_ts_tgng }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->dien_giai }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-center">{{ $item->tang_giam ? 'x' : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_ldtg }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->so_ct }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->ngay_ct ? \Illuminate\Support\Carbon::parse($item->ngay_ct)->format('d/m/Y') : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->ngay_tg ? \Illuminate\Support\Carbon::parse($item->ngay_tg)->format('d/m/Y') : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right">{{ $item->so_luong }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $item->t_ng_gia, 0) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->cdate ? \Illuminate\Support\Carbon::parse($item->cdate)->format('d/m/Y') : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->cuser }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->ldate ? \Illuminate\Support\Carbon::parse($item->ldate)->format('d/m/Y') : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->luser }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right">
                            <div class="inline-flex gap-1">
                                <button type="button" wire:click="openEdit('{{ $item->ma_ts }}','{{ $item->ma_ts_tgng }}')"
                                    class="rounded border border-gray-300 px-2 py-1 text-xs text-gray-700 hover:bg-gray-50">Sửa</button>
                                <button type="button" wire:click="confirmDelete('{{ $item->ma_ts }}','{{ $item->ma_ts_tgng }}')"
                                    class="rounded border border-red-300 px-2 py-1 text-xs text-red-700 hover:bg-red-50">Xoá</button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="16" class="px-3 py-8 text-center text-gray-500">Không có thay đổi nguyên giá nào (FaDmTs1 cty 001 = 0 dòng).</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($showForm)
        <div class="mt-4 max-w-4xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
            <h3 class="text-base font-semibold text-gray-900">{{ $isEditing ? 'Thay đổi nguyên giá [Sửa]' : 'Thay đổi nguyên giá [Mới]' }}</h3>
            <div class="mt-3 grid gap-3 sm:grid-cols-3">
                <label class="block text-sm">
                    <span class="text-gray-600">Mã tài sản</span>
                    <input type="text" wire:model="form.ma_ts"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                    @error('form.ma_ts') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Mã đánh giá</span>
                    <input type="text" wire:model="form.ma_ts_tgng"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                    @error('form.ma_ts_tgng') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Lý do tăng/giảm</span>
                    <input type="text" wire:model="form.ma_ldtg"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                    @error('form.ma_ldtg') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                </label>
                <label class="block text-sm sm:col-span-3">
                    <span class="text-gray-600">Diễn giải</span>
                    <input type="text" wire:model="form.dien_giai"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Số chứng từ</span>
                    <input type="text" wire:model="form.so_ct"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                    @error('form.so_ct') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Ngày chứng từ</span>
                    <input type="date" wire:model="form.ngay_ct"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Ngày tăng/giảm</span>
                    <input type="date" wire:model="form.ngay_tg"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Ngày bắt đầu KH</span>
                    <input type="date" wire:model="form.ngay_bdkh"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Ngày GTCL</span>
                    <input type="date" wire:model="form.ngay_gt_cl"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Ngày tăng KH</span>
                    <input type="date" wire:model="form.ngay_tkh"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Ngày giảm</span>
                    <input type="date" wire:model="form.ngay_giam"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Số tháng KH</span>
                    <input type="number" wire:model="form.st_kh"
                        class="mt-1 w-24 rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Tỷ lệ KH tháng</span>
                    <input type="number" step="0.01" wire:model="form.tl_kh"
                        class="mt-1 w-24 rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Số lượng</span>
                    <input type="number" wire:model="form.so_luong"
                        class="mt-1 w-24 rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Nguyên giá n1</span>
                    <input type="number" step="0.01" wire:model="form.ng_gia_n1"
                        class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Nguyên giá n2</span>
                    <input type="number" step="0.01" wire:model="form.ng_gia_n2"
                        class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Nguyên giá n3</span>
                    <input type="number" step="0.01" wire:model="form.ng_gia_n3"
                        class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Nguyên giá n4</span>
                    <input type="number" step="0.01" wire:model="form.ng_gia_n4"
                        class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Tổng nguyên giá</span>
                    <input type="number" step="0.01" wire:model="form.t_ng_gia"
                        class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Giá trị đã KH</span>
                    <input type="number" step="0.01" wire:model="form.t_gt_kh"
                        class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Giá trị còn lại</span>
                    <input type="number" step="0.01" wire:model="form.t_gt_cl"
                        class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Khấu hao tháng</span>
                    <input type="number" step="0.01" wire:model="form.t_kh_th"
                        class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
                </label>
                <div class="flex flex-wrap items-center gap-4 text-sm text-gray-700 sm:col-span-3">
                    <label class="inline-flex items-center">
                        <input type="checkbox" wire:model="form.tang_giam" class="rounded border-gray-300" />
                        <span class="pl-2">Tăng nguyên giá</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="checkbox" wire:model="form.tinh_kh" class="rounded border-gray-300" />
                        <span class="pl-2">Tính khấu hao</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="checkbox" wire:model="form.sua_kh" class="rounded border-gray-300" />
                        <span class="pl-2">Sửa khấu hao</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="checkbox" wire:model="form.is_giam" class="rounded border-gray-300" />
                        <span class="pl-2">Đánh giá giảm</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="checkbox" wire:model="form.is_tkh" class="rounded border-gray-300" />
                        <span class="pl-2">Tính KH</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="checkbox" wire:model="form.ksd" class="rounded border-gray-300" />
                        <span class="pl-2">Không sử dụng</span>
                    </label>
                </div>
            </div>
            <div class="mt-4 flex gap-2 border-t border-gray-100 pt-3">
                <button type="button" wire:click="save"
                    class="rounded-md bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">Nhận</button>
                <button type="button" wire:click="cancelForm"
                    class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Huỷ bỏ</button>
            </div>
        </div>
    @endif

    @if ($showDeleteConfirm)
        <div class="mt-4 max-w-xl rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            <p>Xóa thay đổi nguyên giá <strong>{{ $deleteRow['ma_ts_tgng'] ?? '' }}</strong> (TS {{ $deleteRow['ma_ts'] ?? '' }})?</p>
            <div class="mt-3 flex gap-2">
                <button type="button" wire:click="deleteItem"
                    class="rounded-md bg-red-600 px-3 py-2 text-sm font-medium text-white hover:bg-red-700">Xoá</button>
                <button type="button" wire:click="cancelDelete"
                    class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Huỷ bỏ</button>
            </div>
        </div>
    @endif
</div>
