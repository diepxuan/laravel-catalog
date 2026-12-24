<div class="si-imexdata-container w-full">
    <x-head-title>{{ 'Chuyển số liệu vào sổ cái (Import/Export)' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Chuyển số liệu vào sổ cái</h2>
            <p class="text-sm text-gray-600">SiImExData — menu 90.30.05</p>
        </div>
    </x-slot>

    <div class="mt-4 flex flex-wrap items-end gap-3">
        <div class="w-full max-w-xs">
            <label class="block text-xs font-medium text-gray-600">Mã chứng từ</label>
            <input type="text" wire:model.live.debounce.300ms="pCodeName" placeholder="Mã CT (vd: CA1)"
                class="mt-1 w-full rounded-md border-gray-300 py-2 pl-3 pr-10 text-sm shadow-sm" />
        </div>
        <div class="w-full max-w-xs">
            <label class="block text-xs font-medium text-gray-600">Tìm kiếm</label>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Tìm theo mã CT, mô tả..."
                class="mt-1 w-full rounded-md border-gray-300 py-2 pl-3 pr-10 text-sm shadow-sm" />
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
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Loại</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã CT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mô tả</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Bảng 1</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Bảng 2</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Bảng 3</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="hover:bg-sky-50" wire:key="imexdata-{{ $item->code_name }}">
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->type }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->code_name }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-medium text-gray-900">{{ $item->description }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs text-gray-600">{{ $item->table1 }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs text-gray-600">{{ $item->table2 }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs text-gray-600">{{ $item->table3 }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-3 py-8 text-center text-gray-500">Không tìm thấy dữ liệu chuyển số liệu nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
