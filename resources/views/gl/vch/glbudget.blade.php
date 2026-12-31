{{-- GLBUDGET — Khai báo kế hoạch ngân sách (task 254 + 558). Menu 02.10.24.
     Ảnh SimbaERP: TK | Tên TK | TK đ/ư | Mã BP | Mã phi | Mã SPCT | Tháng 01..12
     + Mới/Sửa/Xoá/In (KHÔNG Đổi mã — frmGLBudget ẩn cmdChgCode).
     SP asGLGetBudget / asGLInsBudget / asGLUpdBudget / asGLDelBudget. --}}
<div class="gl-glbudget-container w-full">
    <x-head-title>{{ 'Khai báo kế hoạch ngân sách' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Khai báo kế hoạch ngân sách</h2>
            <p class="text-sm text-gray-600">GLBUDGET — menu 02.10.24</p>
        </div>
    </x-slot>

    <div class="mt-4 flex flex-wrap items-end gap-3">
        <div class="w-full max-w-[110px]">
            <label class="block text-xs font-medium text-gray-600">Năm</label>
            <input type="number" wire:model.live.debounce.300ms="pNam" placeholder="2026"
                class="mt-1 w-full rounded-md border-gray-300 py-2 text-sm shadow-sm" />
        </div>
        <div class="w-full max-w-[160px]">
            <label class="block text-xs font-medium text-gray-600">Tài khoản</label>
            <input type="text" wire:model.live.debounce.300ms="pMa_tk" placeholder="642..."
                class="mt-1 w-full rounded-md border-gray-300 py-2 text-sm shadow-sm" />
        </div>
        <span class="ml-auto text-xs text-gray-500">{{ $total }} kết quả</span>
        <div class="flex flex-wrap items-center gap-2">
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
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">TK</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Tên TK</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">TK đ/ư</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã BP</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã phi</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã SPCT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Tháng 01</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Tháng 02</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Tháng 03</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Tháng 04</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Tháng 05</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Tháng 06</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Tháng 07</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Tháng 08</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Tháng 09</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Tháng 10</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Tháng 11</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Tháng 12</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="hover:bg-sky-50" wire:key="glbudget-{{ $item->stt_rec }}">
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->tk }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-medium text-gray-900">{{ $item->ten_tk }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->tk_du }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_bp }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_phi }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_spct }}</td>
                        @foreach ([1,2,3,4,5,6,7,8,9,10,11,12] as $m)
                            <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $item->{'t'.$m}, 0) }}</td>
                        @endforeach
                        <td class="border-b border-gray-100 px-3 py-2 text-right">
                            <div class="inline-flex gap-1">
                                <button type="button" wire:click="openEdit('{{ $item->stt_rec }}')"
                                    class="rounded border border-gray-300 px-2 py-1 text-xs text-gray-700 hover:bg-gray-50">Sửa</button>
                                <button type="button" wire:click="confirmDelete('{{ $item->stt_rec }}')"
                                    class="rounded border border-red-300 px-2 py-1 text-xs text-red-700 hover:bg-red-50">Xoá</button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="19" class="px-3 py-8 text-center text-gray-500">Không có kế hoạch ngân sách nào (GLBUDGET cty 001 = 0 dòng).</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($showForm)
        <div class="mt-4 max-w-4xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
            <h3 class="text-base font-semibold text-gray-900">{{ $isEditing ? 'Kế hoạch ngân sách [Sửa]' : 'Kế hoạch ngân sách [Mới]' }}</h3>
            <div class="mt-3 grid gap-3 sm:grid-cols-3">
                <label class="block text-sm">
                    <span class="text-gray-600">Năm</span>
                    <input type="number" wire:model="form.nam"
                        class="mt-1 w-24 rounded-md border-gray-300 text-sm shadow-sm" />
                    @error('form.nam') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Tài khoản</span>
                    <input type="text" wire:model="form.tk"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                    @error('form.tk') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">TK đ/ư</span>
                    <input type="text" wire:model="form.tk_du"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Mã BP</span>
                    <input type="text" wire:model="form.ma_bp"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Mã phi</span>
                    <input type="text" wire:model="form.ma_phi"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Mã SPCT</span>
                    <input type="text" wire:model="form.ma_spct"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Ttps nợ/có</span>
                    <select wire:model="form.ttps_no_co" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm">
                        <option value="N">Nợ</option>
                        <option value="C">Có</option>
                    </select>
                </label>
                @foreach ([1,2,3,4,5,6,7,8,9,10,11,12] as $m)
                    <label class="block text-sm">
                        <span class="text-gray-600">Tháng {{ sprintf('%02d', $m) }}</span>
                        <input type="number" step="0.01" wire:model="form.t{{ $m }}"
                            class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
                    </label>
                @endforeach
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
            <p>Xóa kế hoạch ngân sách <strong>{{ $deleteSttRec }}</strong>?</p>
            <div class="mt-3 flex gap-2">
                <button type="button" wire:click="deleteItem"
                    class="rounded-md bg-red-600 px-3 py-2 text-sm font-medium text-white hover:bg-red-700">Xoá</button>
                <button type="button" wire:click="cancelDelete"
                    class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Huỷ bỏ</button>
            </div>
        </div>
    @endif
</div>
