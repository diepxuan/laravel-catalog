{{-- FAChuyenTS — Điều chuyển tài sản (task 238 + 565). Menu 20.10.17.
     DLL frmFAChuyenTS : frmDMComplexView — ẩn cmdChgCode/cboFilter/cmdSearch lblTen
     → Mới/Sửa/Xoá/In (KHÔNG Đổi mã, KHÔNG tìm kiếm).
     SP asFAGetDTSD / asFAInsDTSD / asFAUpdDTSD / asFADelDTSD (FADTSD, is_dmts=0). --}}
<div class="fa-fachuyents-container w-full">
    <x-head-title>{{ 'Điều chuyển tài sản' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Điều chuyển tài sản</h2>
            <p class="text-sm text-gray-600">FAChuyenTS — menu 20.10.17 (FADTSD)</p>
        </div>
    </x-slot>

    <div class="mt-4 flex flex-wrap items-center gap-3">
        <span class="text-xs text-gray-500">{{ $total }} kết quả</span>
        <div class="ml-auto flex flex-wrap items-center gap-2">
            <button type="button" wire:click="openCreate"
                class="rounded-md bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">Mới</button>
            <button type="button"
                class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 hover:bg-gray-50"
                onclick="window.print()">In</button>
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
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Ngày</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Loại đối tượng</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã BPSD</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã SPCT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã phí</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">TK tài sản</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">TK khấu hao</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">TK chi phí</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">cdate</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">cuser</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">ldate</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">luser</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="hover:bg-sky-50" wire:key="fachuyents-{{ $item->ma_ts }}-{{ $item->ngay }}-{{ $item->loai_dt }}">
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_ts }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->ngay ? \Illuminate\Support\Carbon::parse($item->ngay)->format('d/m/Y') : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->loai_dt }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_bpsd }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_spct }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_phi }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->tk_ts }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->tk_kh }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->tk_cp }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->cdate ? \Illuminate\Support\Carbon::parse($item->cdate)->format('d/m/Y') : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->cuser }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->ldate ? \Illuminate\Support\Carbon::parse($item->ldate)->format('d/m/Y') : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->luser }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right">
                            <div class="inline-flex gap-1">
                                <button type="button" wire:click="openEdit('{{ $item->ma_ts }}','{{ $item->ngay }}','{{ $item->loai_dt }}')"
                                    class="rounded border border-gray-300 px-2 py-1 text-xs text-gray-700 hover:bg-gray-50">Sửa</button>
                                <button type="button" wire:click="confirmDelete('{{ $item->ma_ts }}','{{ $item->ngay }}','{{ $item->loai_dt }}')"
                                    class="rounded border border-red-300 px-2 py-1 text-xs text-red-700 hover:bg-red-50">Xoá</button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="14" class="px-3 py-8 text-center text-gray-500">Không có điều chuyển tài sản nào (FADTSD is_dmts=0 — cty 001 = 0 dòng).</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($showForm)
        <div class="mt-4 max-w-2xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
            <h3 class="text-base font-semibold text-gray-900">{{ $isEditing ? 'Điều chuyển tài sản [Sửa]' : 'Điều chuyển tài sản [Mới]' }}</h3>
            <div class="mt-3 grid gap-3 sm:grid-cols-3">
                <label class="block text-sm">
                    <span class="text-gray-600">Mã tài sản</span>
                    <input type="text" wire:model="form.ma_ts" @disabled($isEditing)
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                    @error('form.ma_ts') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Ngày</span>
                    <input type="date" wire:model="form.ngay"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                    @error('form.ngay') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Loại đối tượng</span>
                    <select wire:model="form.loai_dt" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm">
                        <option value="MA_BPSD">MA_BPSD — Bộ phận sử dụng</option>
                        <option value="MA_SPCT">MA_SPCT — Sản phẩm công trình</option>
                        <option value="MA_PHI">MA_PHI — Khoản mục phí</option>
                    </select>
                    @error('form.loai_dt') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Mã BPSD</span>
                    <input type="text" wire:model="form.ma_bpsd"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Mã SPCT</span>
                    <input type="text" wire:model="form.ma_spct"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Mã phí</span>
                    <input type="text" wire:model="form.ma_phi"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">TK tài sản</span>
                    <input type="text" wire:model="form.tk_ts"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">TK khấu hao</span>
                    <input type="text" wire:model="form.tk_kh"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">TK chi phí</span>
                    <input type="text" wire:model="form.tk_cp"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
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
            <p>Xóa điều chuyển TS <strong>{{ $deleteRow['ma_ts'] ?? '' }}</strong> ({{ $deleteRow['ngay'] ?? '' }}, {{ $deleteRow['loai_dt'] ?? '' }})?</p>
            <div class="mt-3 flex gap-2">
                <button type="button" wire:click="deleteItem"
                    class="rounded-md bg-red-600 px-3 py-2 text-sm font-medium text-white hover:bg-red-700">Xoá</button>
                <button type="button" wire:click="cancelDelete"
                    class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Huỷ bỏ</button>
            </div>
        </div>
    @endif
</div>
