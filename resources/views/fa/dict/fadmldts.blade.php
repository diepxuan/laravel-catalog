<div class="fa-dmldtg-container w-full">
    <x-head-title>{{ 'Lý do tăng giảm tài sản' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Lý do tăng giảm tài sản</h2>
            <p class="text-sm text-gray-600">FaDmLdtg — menu 20.90.05</p>
        </div>
    </x-slot>

    <div class="mt-4 flex items-center gap-4">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Tìm theo mã, tên lý do..."
            class="w-full max-w-md rounded-md border-gray-300 py-2 pl-3 pr-10 text-sm shadow-sm" />
        <span class="text-xs text-gray-500">{{ $total }} kết quả</span>
    </div>

    @if ($errorMessage)
        <div class="mt-3 rounded border border-red-200 bg-red-50 p-3 text-sm text-red-700">{{ $errorMessage }}</div>
    @endif

    <div class="mt-4 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">#</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã lý do</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Tên lý do</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-center font-medium text-gray-500">T/G</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-center font-medium text-gray-500">KSD</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="hover:bg-sky-50" wire:key="fadmldts-{{ $item->ma_ldtg }}">
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_ldtg }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-medium text-gray-900">{{ $item->ten_ldtg }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-center">{{ $item->tg }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-center">{{ $item->ksd ? 'x' : '' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-3 py-8 text-center text-gray-500">Không tìm thấy lý do tăng giảm nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
