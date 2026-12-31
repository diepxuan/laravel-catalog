{{-- Nhập phát sinh lũy kế từ khi khởi công — COLK (task 532, menu 18.10.14).
     SP asGetcolk (6 tham số) — bảng CoLk. --}}
<div class="co-colk-container w-full">
    <x-head-title>{{ 'Nhập phát sinh lũy kế từ khi khởi công' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Nhập phát sinh lũy kế từ khi khởi công</h2>
            <p class="text-sm text-gray-600">COLK — menu 18.10.14</p>
        </div>
    </x-slot>

    <div class="mt-4 flex flex-wrap items-end gap-3">
        <div class="w-24">
            <label class="block text-xs font-medium text-gray-600">Năm</label>
            <input type="number" wire:model.live.debounce.300ms="pNam"
                class="mt-1 w-full rounded-md border-gray-300 py-2 pl-3 text-sm shadow-sm" />
        </div>
        <div class="w-24">
            <label class="block text-xs font-medium text-gray-600">Tháng</label>
            <input type="number" wire:model.live.debounce.300ms="pThang" min="1" max="12"
                class="mt-1 w-full rounded-md border-gray-300 py-2 pl-3 text-sm shadow-sm" />
        </div>
        <div class="w-full max-w-xs">
            <label class="block text-xs font-medium text-gray-600">Mã SPCT</label>
            <input type="text" wire:model.live.debounce.300ms="pMa_spct" placeholder="Mã SPCT"
                class="mt-1 w-full rounded-md border-gray-300 py-2 pl-3 text-sm shadow-sm" />
        </div>
        <div class="w-full max-w-xs">
            <label class="block text-xs font-medium text-gray-600">Tài khoản</label>
            <input type="text" wire:model.live.debounce.300ms="pTk" placeholder="TK"
                class="mt-1 w-full rounded-md border-gray-300 py-2 pl-3 text-sm shadow-sm" />
        </div>
        <span class="ml-auto text-xs text-gray-500">{{ $total }} kết quả</span>
    </div>

    @if ($errorMessage)
        <div class="mt-3 rounded border border-red-200 bg-red-50 p-3 text-sm text-red-700">{{ $errorMessage }}</div>
    @endif

    <div class="mt-4 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">#</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã SPCT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">TK</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">TK đối ứng</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">PS Nợ</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">PS Nợ NT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">PS Có</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">PS Có NT</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="hover:bg-sky-50" wire:key="colk-{{ $item->ma_spct }}-{{ $item->tk }}-{{ $item->thang }}">
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_spct }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->tk }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->tk_du }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $item->ps_no, 0) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $item->ps_no_nt, 0) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $item->ps_co, 0) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $item->ps_co_nt, 0) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-3 py-8 text-center text-gray-500">Không có phát sinh lũy kế nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
