<div class="po-potain-container w-full">
    <x-head-title>{{ 'Vào các hoá đơn GTGT đầu vào' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Vào các hoá đơn GTGT đầu vào</h2>
            <p class="text-sm text-gray-600">POTaIn — menu 10.10.53</p>
        </div>
    </x-slot>

    <div class="mt-4 flex flex-wrap items-end gap-3">
        <div class="w-full max-w-md">
            <label class="block text-xs font-medium text-gray-600">Tìm kiếm</label>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Tìm theo số CT, mã KH, tên KH..."
                class="mt-1 w-full rounded-md border-gray-300 py-2 pl-3 pr-10 text-sm shadow-sm" />
        </div>
        <span class="ml-auto text-xs text-gray-400">{{ $total }} kết quả (hiển thị {{ $shown }})</span>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ simbaroute('po.vch.potain.create') }}"
                class="rounded-md bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">Mới</a>
            <button type="button"
                class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 hover:bg-gray-50"
                onclick="window.print()">In</button>
        </div>
    </div>

    @if ($errorMessage)
        <div class="mt-3 rounded border border-red-200 bg-red-50 p-3 text-sm text-red-700">{{ $errorMessage }}</div>
    @endif

    <div class="mt-4 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">#</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Số CT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Số HĐ</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Ngày CT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã KH</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Tên khách hàng</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Diễn giải</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-center font-medium text-gray-500">Thuế suất</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Tổng tiền</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Tổng thuế</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="hover:bg-sky-50" wire:key="potain-{{ $item->stt_rec }}-{{ $item->so_ct0 }}">
                        <td class="border-b border-gray-100 px-3 py-3 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="border-b border-gray-100 px-3 py-3 font-mono text-xs">{{ $item->so_ct }}</td>
                        <td class="border-b border-gray-100 px-3 py-3 font-mono text-xs">{{ $item->so_ct0 }}</td>
                        <td class="border-b border-gray-100 px-3 py-3 text-gray-600">{{ $item->ngay_ct }}</td>
                        <td class="border-b border-gray-100 px-3 py-3 font-mono text-xs">{{ $item->ma_kh }}</td>
                        <td class="border-b border-gray-100 px-3 py-3 font-medium text-gray-900">{{ $item->ten_kh }}</td>
                        <td class="border-b border-gray-100 px-3 py-3 text-gray-600">{{ $item->ten_vt }}</td>
                        <td class="border-b border-gray-100 px-3 py-3 text-center">{{ $item->thue_suat }}</td>
                        <td class="border-b border-gray-100 px-3 py-3 text-right tabular-nums">{{ number_format((float) $item->t_tien, 2) }}</td>
                        <td class="border-b border-gray-100 px-3 py-3 text-right tabular-nums">{{ number_format((float) $item->t_thue, 2) }}</td>
                        <td class="border-b border-gray-100 px-3 py-3 text-right">
                            <div class="inline-flex gap-1">
                                <a href="{{ simbaroute('po.vch.potain.edit', ['id' => $item->stt_rec]) }}"
                                    class="rounded border border-gray-300 px-2 py-1 text-xs text-gray-700 hover:bg-gray-50">Xem/Xoá</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="11" class="px-3 py-8 text-center text-gray-500">Không có hoá đơn đầu vào nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
