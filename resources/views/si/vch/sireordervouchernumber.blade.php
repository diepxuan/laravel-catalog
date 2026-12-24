<div class="si-reorder-container w-full">
    <x-head-title>{{ 'Sắp xếp lại số chứng từ - Hệ thống' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Sắp xếp lại số chứng từ</h2>
            <p class="text-sm text-gray-600">SiReOrderVoucherNumber — menu 90.30.17</p>
        </div>
    </x-slot>

    <div class="mt-4 flex flex-wrap items-end gap-3">
        <div>
            <label class="block text-xs font-medium text-gray-600">Từ ngày</label>
            <input type="date" wire:model="pNgay1" class="mt-1 rounded-md border-gray-300 py-2 text-sm shadow-sm" />
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600">Đến ngày</label>
            <input type="date" wire:model="pNgay2" class="mt-1 rounded-md border-gray-300 py-2 text-sm shadow-sm" />
        </div>
        <div>
            <label class="block text-xs font-medium text-gray-600">Ngôn ngữ</label>
            <select wire:model="pLanguage" class="mt-1 rounded-md border-gray-300 py-2 text-sm shadow-sm">
                <option value="vi-VN">Tiếng Việt</option>
                <option value="en-US">English</option>
            </select>
        </div>
        <button type="button" wire:click="submit"
            class="rounded-md bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">
            Thực hiện
        </button>
        <span class="ml-auto text-xs text-gray-500">{{ count($rows) }} kết quả</span>
    </div>

    @if ($errorMessage)
        <div class="mt-3 rounded border border-red-200 bg-red-50 p-3 text-sm text-red-700">{{ $errorMessage }}</div>
    @endif

    <div class="mt-4 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="min-w-max text-left text-xs">
            <thead class="sticky top-0 z-10 bg-gray-50 text-gray-500">
                <tr>
                    @foreach ($columns as $col)
                        <th class="whitespace-nowrap border-b border-gray-200 px-2 py-2 font-medium">{{ $col }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse ($rows as $row)
                    <tr class="hover:bg-sky-50">
                        @foreach ($columns as $col)
                            <td class="whitespace-nowrap px-2 py-2 text-gray-700">{{ $row[$col] ?? '' }}</td>
                        @endforeach
                    </tr>
                @empty
                    <tr>
                        <td colspan="{{ max(1, count($columns)) }}" class="px-3 py-8 text-center text-gray-500">
                            Bấm "Thực hiện" để tải danh sách chứng từ.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
