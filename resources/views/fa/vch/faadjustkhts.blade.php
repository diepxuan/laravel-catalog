{{-- FAAdjustKHTS — Điều chỉnh khấu hao tài sản (task 240 + 566). Menu 20.10.26.
     DLL frmFAAdjustKHTS : frmDMComplexView — ẩn cmdChgCode/cmdAdd/cmdDel/cmdPrint/
     cmdSearch/cboFilter → CHỈ nút Sửa (đổi nhãn "Điều chỉnh").
     SP asFAGetKhTs / asFAUpdKhTs (FAKHTS). --}}
<div class="fa-faadjustkhts-container w-full">
    <x-head-title>{{ 'Điều chỉnh khấu hao tài sản' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Điều chỉnh khấu hao tài sản</h2>
            <p class="text-sm text-gray-600">FAAdjustKHTS — menu 20.10.26 (FAKHTS)</p>
        </div>
    </x-slot>

    <div class="mt-4 flex flex-wrap items-end gap-3">
        <div class="w-full max-w-[100px]">
            <label class="block text-xs font-medium text-gray-600">Năm</label>
            <input type="number" wire:model.live.debounce.300ms="pNam" placeholder="2026"
                class="mt-1 w-full rounded-md border-gray-300 py-2 text-sm shadow-sm" />
        </div>
        <div class="w-full max-w-[100px]">
            <label class="block text-xs font-medium text-gray-600">Tháng</label>
            <input type="number" wire:model.live.debounce.300ms="pThang" placeholder="1"
                class="mt-1 w-full rounded-md border-gray-300 py-2 text-sm shadow-sm" />
        </div>
        <span class="ml-auto text-xs text-gray-500">{{ $total }} kết quả</span>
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
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã đánh giá</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">KH nguồn 1</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">KH nguồn 2</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">KH nguồn 3</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">KH nguồn 4</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã BPSD</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã phi</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã SPCT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">TK khấu hao</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">TK chi phí</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-center font-medium text-gray-500">Sửa KH</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="hover:bg-sky-50" wire:key="faadjustkhts-{{ $item->ma_ts }}-{{ $item->nam }}-{{ $item->thang }}">
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_ts }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_ts_tgng }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $item->kh_n1, 0) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $item->kh_n2, 0) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $item->kh_n3, 0) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $item->kh_n4, 0) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_bpsd }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_phi }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_spct }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->tk_kh }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->tk_cp }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-center">{{ $item->sua_kh ? 'x' : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right">
                            <button type="button" wire:click="openEdit('{{ $item->ma_ts }}')"
                                class="rounded border border-gray-300 px-2 py-1 text-xs text-gray-700 hover:bg-gray-50">Điều chỉnh</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="13" class="px-3 py-8 text-center text-gray-500">Không có khấu hao tài sản nào (FAKHTS cty 001 = 0 dòng).</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($showForm)
        <div class="mt-4 max-w-2xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
            <h3 class="text-base font-semibold text-gray-900">Điều chỉnh khấu hao [Sửa]</h3>
            <div class="mt-3 grid gap-3 sm:grid-cols-3">
                <label class="block text-sm">
                    <span class="text-gray-600">Mã tài sản</span>
                    <input type="text" wire:model="form.ma_ts" disabled
                        class="mt-1 w-full rounded-md border-gray-300 bg-gray-50 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Năm</span>
                    <input type="number" wire:model="form.nam"
                        class="mt-1 w-24 rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Tháng</span>
                    <input type="number" wire:model="form.thang" min="1" max="12"
                        class="mt-1 w-20 rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">KH nguồn 1</span>
                    <input type="number" step="0.01" wire:model="form.kh_n1"
                        class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">KH nguồn 2</span>
                    <input type="number" step="0.01" wire:model="form.kh_n2"
                        class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">KH nguồn 3</span>
                    <input type="number" step="0.01" wire:model="form.kh_n3"
                        class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">KH nguồn 4</span>
                    <input type="number" step="0.01" wire:model="form.kh_n4"
                        class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Mã BPSD</span>
                    <input type="text" wire:model="form.ma_bpsd"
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
                    <span class="text-gray-600">TK khấu hao</span>
                    <input type="text" wire:model="form.tk_kh"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">TK chi phí</span>
                    <input type="text" wire:model="form.tk_cp"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="inline-flex items-center text-sm text-gray-700">
                    <input type="checkbox" wire:model="form.sua_kh" class="rounded border-gray-300" />
                    <span class="pl-2">Sửa khấu hao</span>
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
</div>
