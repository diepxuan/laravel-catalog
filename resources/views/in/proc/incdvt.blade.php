<div class="in-cdvt-container w-full">
    <x-head-title>{{ 'Nhập số tồn đầu kỳ' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Nhập số tồn đầu kỳ</h2>
            <p class="text-sm text-gray-600">InCdVt — menu 14.10.32</p>
        </div>
    </x-slot>

    <div class="mt-4 flex flex-wrap items-end gap-3">
        <div>
            <label class="block text-xs font-medium text-gray-600">Năm</label>
            <input type="number" wire:model.live.debounce.300ms="pNam" min="2000" max="2100"
                class="mt-1 w-28 rounded-md border-gray-300 py-2 text-sm shadow-sm" />
        </div>
        <div class="w-full max-w-xs">
            <label class="block text-xs font-medium text-gray-600">Mã vật tư</label>
            <input type="text" wire:model.live.debounce.300ms="pMa_vt" placeholder="Mã VT..."
                class="mt-1 w-full rounded-md border-gray-300 py-2 pl-3 pr-10 text-sm shadow-sm" />
        </div>
        <div class="w-full max-w-xs">
            <label class="block text-xs font-medium text-gray-600">Mã kho</label>
            <input type="text" wire:model.live.debounce.300ms="pMa_kho" placeholder="Mã kho..."
                class="mt-1 w-full rounded-md border-gray-300 py-2 pl-3 pr-10 text-sm shadow-sm" />
        </div>
        <div class="w-full max-w-xs">
            <label class="block text-xs font-medium text-gray-600">Tìm kiếm</label>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Tìm theo mã, tên vật tư..."
                class="mt-1 w-full rounded-md border-gray-300 py-2 pl-3 pr-10 text-sm shadow-sm" />
        </div>
        <span class="ml-auto text-xs text-gray-500">{{ number_format($total, 0, ',', '.') }} kết quả</span>
    </div>

    @if ($errorMessage)
        <div class="mt-3 rounded border border-red-200 bg-red-50 p-3 text-sm text-red-700">{{ $errorMessage }}</div>
    @endif

    <div class="mt-4 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">#</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã VT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Tên vật tư</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã kho</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">TK VT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Năm</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Số lượng</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Tiền</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="hover:bg-sky-50" wire:key="incdvt-{{ $loop->index }}">
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_vt }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-900">{{ $item->ten_vt }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_kho }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->tk_vt }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ $item->nam }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right font-mono tabular-nums">{{ number_format((float) $item->so_luong, 0, ',', '.') }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right font-mono tabular-nums">{{ number_format((float) $item->tien, 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-3 py-8 text-center text-gray-500">Không có số tồn đầu kỳ nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
