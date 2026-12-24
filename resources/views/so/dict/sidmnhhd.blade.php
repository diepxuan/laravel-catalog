<div class="so-dmnhhd-container w-full">
    <x-head-title>{{ $moduleTitle ?? 'Nhóm hợp đồng' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">{{ $moduleTitle ?? 'Nhóm hợp đồng' }}</h2>
            <p class="text-sm text-gray-600">SIDMNHHD — SiDmNhHd — menu 06.90.31 / 10.90.07 / 14.90.25</p>
        </div>
    </x-slot>

    <div class="mt-4 flex items-center gap-4">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Tìm theo mã, tên nhóm hợp đồng..."
            class="w-full max-w-md rounded-md border-gray-300 py-2 pl-3 pr-10 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" />
        <span class="text-xs text-gray-500">{{ $total }} kết quả</span>
    </div>

    <div class="mt-4 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">#</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã nhóm</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Tên nhóm hợp đồng</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-center font-medium text-gray-500">KSD</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="hover:bg-sky-50" wire:key="sidmnhhd-{{ $item->ma_nhhd }}">
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_nhhd }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-medium text-gray-900">{{ $item->ten_nhhd }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-center">{{ $item->ksd ? 'x' : '' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-3 py-8 text-center text-gray-500">Không tìm thấy nhóm hợp đồng nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
