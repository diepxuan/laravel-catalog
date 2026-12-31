<div class="co-codmspct-container w-full">
    <x-head-title>{{ 'Danh mục sản phẩm / công trình' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Danh mục sản phẩm / công trình</h2>
            <p class="text-sm text-gray-600">CODMSPCT — menu 18.90.02 (sản phẩm) / 18.90.05 (công trình)</p>
        </div>
    </x-slot>

    <div class="mt-4 flex flex-wrap items-end gap-3">
        <div class="w-full max-w-xs">
            <label class="block text-xs font-medium text-gray-600">Mã SPCT</label>
            <input type="text" wire:model.live.debounce.300ms="pMa_spct" placeholder="Mã sản phẩm / công trình"
                class="mt-1 w-full rounded-md border-gray-300 py-2 pl-3 pr-10 text-sm shadow-sm" />
        </div>
        <span class="ml-auto text-xs text-gray-500">{{ $total }} kết quả</span>
        <button type="button"
            class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 hover:bg-gray-50"
            onclick="window.print()">In</button>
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
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Tên SPCT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">ĐVT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã nhóm</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Tên nhóm</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-center font-medium text-gray-500">SP</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Ngày tạo</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Người tạo</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Ngày sửa cuối</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Người sửa cuối</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="hover:bg-sky-50" wire:key="codmspct-{{ $item->ma_spct }}">
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_spct }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-medium text-gray-900">{{ $item->ten_spct }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->dvt }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_nhspct }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->ten_nhspct }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-center">{{ $item->san_pham }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->cdate ? \Illuminate\Support\Carbon::parse($item->cdate)->format('d/m/Y') : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->cuser }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->ldate ? \Illuminate\Support\Carbon::parse($item->ldate)->format('d/m/Y') : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->luser }}</td>
                    </tr>
                @empty
                    <tr><td colspan="11" class="px-3 py-8 text-center text-gray-500">Không tìm thấy sản phẩm / công trình nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
