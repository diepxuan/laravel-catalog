<div class="co-copb-container w-full">
    <x-head-title>{{ 'Phân bổ chi phí tự động' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Phân bổ chi phí tự động</h2>
            <p class="text-sm text-gray-600">COPB — menu 18.10.05</p>
        </div>
    </x-slot>

    <div class="mt-4 flex flex-wrap items-end gap-3">
        <div>
            <label class="block text-xs font-medium text-gray-600">Module</label>
            <input type="text" wire:model.live.debounce.300ms="pModuleId"
                class="mt-1 w-24 rounded-md border-gray-300 py-2 text-sm shadow-sm" />
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600">Năm</label>
            <input type="number" wire:model.live.debounce.300ms="pNam" min="2000" max="2100"
                class="mt-1 w-24 rounded-md border-gray-300 py-2 text-sm shadow-sm" />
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
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">TK nhận PB</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Tên tài khoản</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã SPCT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã BP</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Hệ số</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Tiền nhận</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Kỳ</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="hover:bg-sky-50" wire:key="copb-{{ $item->id }}">
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->tk_nhan_pb }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-medium text-gray-900">{{ $item->ten_tk }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_spct }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_bp }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ $item->he_so }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $item->tien_nhan, 2) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right">{{ $item->thang }}/{{ $item->nam }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-3 py-8 text-center text-gray-500">Không có dữ liệu phân bổ chi phí.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <p class="mt-3 text-xs text-gray-500">
        SP thực thi phân bổ `asCOCalcPb` (CÓ INSERT/UPDATE) — <strong>chưa gắn nút</strong>
        vì là thao tác ghi dữ liệu.
    </p>
</div>
