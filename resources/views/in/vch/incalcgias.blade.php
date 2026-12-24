<div class="in-incalcgias-container w-full">
    <x-head-title>{{ 'Tính giá' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Tính giá</h2>
            <p class="text-sm text-gray-600">INCalGia — menu {{ $menuid }}</p>
        </div>
    </x-slot>

    @if ($errorMessage)
        <div class="mt-3 rounded border border-red-200 bg-red-50 p-3 text-sm text-red-700">{{ $errorMessage }}</div>
    @endif

    <div class="mt-4 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">#</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Menu</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">SP tính giá</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mô tả</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="hover:bg-sky-50">
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item['menuid'] }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item['spname'] }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-medium text-gray-900">{{ $item['description'] }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="px-3 py-8 text-center text-gray-500">Không có thông tin tính giá.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4 rounded border border-yellow-200 bg-yellow-50 p-3 text-sm text-yellow-800">
        SP tính giá <strong>ghi dữ liệu</strong> (INSERT/UPDATE vào bảng giá) — màn hình chỉ
        hiển thị thông tin, <strong>chưa gắn nút gọi</strong> để tránh ghi dữ liệu thật.
    </div>
</div>
