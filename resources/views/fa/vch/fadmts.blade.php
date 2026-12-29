<div class="fa-fadmts-container w-full">
    <x-head-title>{{ 'Sổ tài sản cố định' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Sổ tài sản cố định</h2>
            <p class="text-sm text-gray-600">FADMTS — menu 20.10.02</p>
        </div>
    </x-slot>

    <div class="mt-4 flex flex-wrap items-end gap-3">
        <div class="w-full max-w-xs">
            <label class="block text-xs font-medium text-gray-600">Mã tài sản</label>
            <input type="text" wire:model.live.debounce.300ms="pMa_ts" placeholder="TS001..."
                class="mt-1 w-full rounded-md border-gray-300 py-2 pl-3 pr-10 text-sm shadow-sm" />
        </div>
        <span class="ml-auto text-xs text-gray-500">{{ $total }} kết quả</span>
        <a href="{{ simbaroute('fa.vch.fadmts.create') }}"
            class="rounded-md bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">Mới</a>
    </div>

    @if ($errorMessage)
        <div class="mt-3 rounded border border-red-200 bg-red-50 p-3 text-sm text-red-700">{{ $errorMessage }}</div>
    @endif

    <div class="mt-4 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">#</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã TS</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Tên tài sản</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">ĐVT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Số lượng</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Nước SX</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Năm SX</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Ngày SD</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Bộ phận SD</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">TK TS</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="hover:bg-sky-50" wire:key="fadmts-{{ $item->ma_ts }}">
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_ts }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-medium text-gray-900">{{ $item->ten_ts }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->dvt }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ $item->so_luong }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->nuoc_sx }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->nam_sx }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->ngay_dvsd }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_bpsd }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->tk_ts }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right">
                            <div class="inline-flex gap-1">
                                <a href="{{ simbaroute('fa.vch.fadmts.edit', ['id' => $item->ma_ts]) }}"
                                    class="rounded border border-gray-300 px-2 py-1 text-xs text-gray-700 hover:bg-gray-50">Sửa</a>
                                <a href="{{ simbaroute('fa.vch.fadmts.edit', ['id' => $item->ma_ts]) }}"
                                    class="rounded border border-red-300 px-2 py-1 text-xs text-red-700 hover:bg-red-50">Xoá</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="11" class="px-3 py-8 text-center text-gray-500">Không có tài sản cố định nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
