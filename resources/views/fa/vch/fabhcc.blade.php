{{-- FABHCC — Báo hỏng công cụ dụng cụ (task 131 + 568). Menu 20.15.05.
     DLL frmFABHCC : frmDMView — ẩn cmdChgCode + cmdPrint → Mới/Sửa/Xoá
     (KHÔNG Đổi mã, KHÔNG In). SP asFaGetBHCC / asFaInsBHCC / asFaUpdBHCC /
     asFaDelBHCC (FADMCC, tg=0). --}}
<div class="fa-fabhcc-container w-full">
    <x-head-title>{{ 'Báo hỏng công cụ dụng cụ' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Báo hỏng công cụ dụng cụ</h2>
            <p class="text-sm text-gray-600">FABHCC — menu 20.15.05 (FADMCC tg=0)</p>
        </div>
    </x-slot>

    <div class="mt-4 flex flex-wrap items-center gap-3">
        <input type="text" wire:model.live.debounce.300ms="pMa_cc" placeholder="Mã / tên CCDC..."
            class="w-full max-w-[220px] rounded-md border-gray-300 py-2 pl-3 pr-10 text-sm shadow-sm" />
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
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã CCDC</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Tên CCDC</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Số CT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Ngày CT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">ĐVT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Số lượng</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Đơn giá</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Ngày giảm</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">GT đã KH</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">TK CCDC</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">TK chi phí</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã BPSD</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">cdate</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">cuser</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">ldate</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">luser</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="hover:bg-sky-50" wire:key="fabhcc-{{ $item->ma_cc }}-{{ $item->id }}">
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_cc }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-medium text-gray-900">{{ $item->ten_cc }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->so_ct }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->ngay_ct ? \Illuminate\Support\Carbon::parse($item->ngay_ct)->format('d/m/Y') : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2">{{ $item->dvt }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right">{{ number_format((float) $item->so_luong, 0) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $item->don_gia, 0) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->ngay_giam ? \Illuminate\Support\Carbon::parse($item->ngay_giam)->format('d/m/Y') : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $item->gt_da_kh, 0) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->tk_cc }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->tk_cp }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_bpsd }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->cdate ? \Illuminate\Support\Carbon::parse($item->cdate)->format('d/m/Y') : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->cuser }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->ldate ? \Illuminate\Support\Carbon::parse($item->ldate)->format('d/m/Y') : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->luser }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right">
                            <div class="inline-flex gap-1">
                                <button type="button" wire:click="openEdit('{{ $item->ma_cc }}','{{ $item->id }}')"
                                    class="rounded border border-gray-300 px-2 py-1 text-xs text-gray-700 hover:bg-gray-50">Sửa</button>
                                <button type="button" wire:click="confirmDelete('{{ $item->ma_cc }}','{{ $item->id }}')"
                                    class="rounded border border-red-300 px-2 py-1 text-xs text-red-700 hover:bg-red-50">Xoá</button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="17" class="px-3 py-8 text-center text-gray-500">Không có báo hỏng CCDC nào (FADMCC tg=0 — cty 001 = 0 dòng).</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($showForm)
        <div class="mt-4 max-w-3xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
            <h3 class="text-base font-semibold text-gray-900">{{ $isEditing ? 'Báo hỏng CCDC [Sửa]' : 'Báo hỏng CCDC [Mới]' }}</h3>
            <div class="mt-3 grid gap-3 sm:grid-cols-3">
                <label class="block text-sm">
                    <span class="text-gray-600">Mã CCDC</span>
                    <input type="text" wire:model="form.ma_cc" @disabled($isEditing)
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                    @error('form.ma_cc') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Số CT</span>
                    <input type="text" wire:model="form.so_ct"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                    @error('form.so_ct') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Ngày CT</span>
                    <input type="date" wire:model="form.ngay_ct"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm sm:col-span-2">
                    <span class="text-gray-600">Tên CCDC</span>
                    <input type="text" wire:model="form.ten_cc"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                    @error('form.ten_cc') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">ĐVT</span>
                    <input type="text" wire:model="form.dvt"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Số lượng</span>
                    <input type="number" step="0.01" wire:model="form.so_luong"
                        class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Đơn giá</span>
                    <input type="number" step="0.01" wire:model="form.don_gia"
                        class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Ngày giảm</span>
                    <input type="date" wire:model="form.ngay_giam"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">GT đã KH</span>
                    <input type="number" step="0.01" wire:model="form.gt_da_kh"
                        class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">TK CCDC</span>
                    <input type="text" wire:model="form.tk_cc"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">TK chi phí</span>
                    <input type="text" wire:model="form.tk_cp"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Mã BPSD</span>
                    <input type="text" wire:model="form.ma_bpsd"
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
            <p>Xóa báo hỏng CCDC <strong>{{ $deleteRow['ma_cc'] ?? '' }}</strong>?</p>
            <div class="mt-3 flex gap-2">
                <button type="button" wire:click="deleteItem"
                    class="rounded-md bg-red-600 px-3 py-2 text-sm font-medium text-white hover:bg-red-700">Xoá</button>
                <button type="button" wire:click="cancelDelete"
                    class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Huỷ bỏ</button>
            </div>
        </div>
    @endif
</div>
