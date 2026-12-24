<div class="si-rptlogct-container w-full">
    <x-head-title>{{ 'Thống kê cập nhật chứng từ' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Thống kê cập nhật chứng từ</h2>
            <p class="text-sm text-gray-600">SIRptLOGCT — menu 90.30.20</p>
        </div>
    </x-slot>

    <div class="mt-4 flex flex-wrap items-end gap-3">
        <div>
            <label class="block text-xs font-medium text-gray-600">Mã CT</label>
            <input type="text" wire:model.live.debounce.300ms="pMa_ct" placeholder="vd: PO3"
                class="mt-1 w-28 rounded-md border-gray-300 py-2 pl-3 text-sm shadow-sm" />
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600">Hành động</label>
            <input type="text" wire:model.live.debounce.300ms="pAction" placeholder="INSERT / UPDATE / DELETE"
                class="mt-1 w-40 rounded-md border-gray-300 py-2 pl-3 text-sm shadow-sm" />
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600">Từ ngày</label>
            <input type="date" wire:model.live.debounce.300ms="pDateFrom"
                class="mt-1 w-40 rounded-md border-gray-300 py-2 text-sm shadow-sm" />
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600">Đến ngày</label>
            <input type="date" wire:model.live.debounce.300ms="pDateTo"
                class="mt-1 w-40 rounded-md border-gray-300 py-2 text-sm shadow-sm" />
        </div>
        <div class="w-full max-w-xs">
            <label class="block text-xs font-medium text-gray-600">Tìm kiếm</label>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Số CT, user, nội dung..."
                class="mt-1 w-full rounded-md border-gray-300 py-2 pl-3 text-sm shadow-sm" />
        </div>
        <span class="ml-auto text-xs text-gray-500">{{ number_format($total) }} kết quả (hiển thị {{ $shown }})</span>
    </div>

    @if ($errorMessage)
        <div class="mt-3 rounded border border-red-200 bg-red-50 p-3 text-sm text-red-700">{{ $errorMessage }}</div>
    @endif

    <div class="mt-4 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">#</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Số CT (stt_rec)</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã CT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Hành động</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Người dùng</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Thời điểm</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Nội dung</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="hover:bg-sky-50" wire:key="logct-{{ $item->stt_rec }}-{{ $item->date }}">
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->stt_rec }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_ct }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-medium text-gray-900">{{ $item->action }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->user }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->date }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->content }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-3 py-8 text-center text-gray-500">Không có nhật ký cập nhật nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
