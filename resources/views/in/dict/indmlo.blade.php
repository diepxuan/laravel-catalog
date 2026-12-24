<div class="in-dmlo-container w-full">
    <x-head-title>{{ 'Lô hàng - Hàng tồn kho' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Lô hàng</h2>
            <p class="text-sm text-gray-600">InDmLo — menu 14.90.20</p>
        </div>
    </x-slot>

    <div class="mt-4 flex items-center gap-4">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Tìm theo mã, tên lô..."
            class="w-full max-w-md rounded-md border-gray-300 py-2 pl-3 pr-10 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" />
        <span class="text-xs text-gray-500">{{ $items->count() }} kết quả</span>
    </div>

    <div class="mt-4 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">#</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã lô</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Tên lô</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Hạn dùng</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Trạng thái</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-center font-medium text-gray-500">KSD</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="hover:bg-sky-50" wire:key="indmlo-{{ $item->ma_lo }}">
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_lo }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-medium text-gray-900">{{ $item->ten_lo }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->han_dung }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->trang_thai }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-center">{{ $item->ksd ? 'x' : '' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-3 py-8 text-center text-gray-500">Không tìm thấy lô hàng nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
