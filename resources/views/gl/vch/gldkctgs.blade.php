<div class="gl-gldkctgs-container w-full">
    <div>
        <h2 class="text-xl font-semibold leading-tight text-gray-800">Đăng ký chứng từ ghi sổ</h2>
        <p class="text-sm text-gray-600">GLDKCTGS — menu 02.20.05</p>
    </div>

    <div class="mt-4 flex flex-wrap items-end gap-3">
        <div class="w-full max-w-[160px]">
            <label class="block text-xs font-medium text-gray-600">Kỳ báo cáo</label>
            <input type="text" wire:model="pKy_bc" placeholder="VD: 2026" class="mt-1 w-full rounded-md border-gray-300 py-2 pl-3 text-sm shadow-sm" />
        </div>
        <div class="w-full max-w-[170px]">
            <label class="block text-xs font-medium text-gray-600">Từ ngày</label>
            <x-input-date class="w-full px-2 py-1 text-sm" wire:model="pNgay1" />
        </div>
        <div class="w-full max-w-[170px]">
            <label class="block text-xs font-medium text-gray-600">Đến ngày</label>
            <x-input-date class="w-full px-2 py-1 text-sm" wire:model="pNgay2" />
        </div>
        <div class="w-full max-w-md">
            <label class="block text-xs font-medium text-gray-600">Tìm kiếm</label>
            <input type="text" wire:model.live.debounce.300ms="pSearch" placeholder="Mã CT, tên chứng từ, số hiệu..."
                class="mt-1 w-full rounded-md border-gray-300 py-2 pl-3 text-sm shadow-sm" />
        </div>
        <span class="ml-auto text-xs text-gray-500">{{ $total }} chứng từ</span>
    </div>

    @if ($errorMessage)
        <div class="mt-3 rounded border border-red-200 bg-red-50 p-3 text-sm text-red-700">{{ $errorMessage }}</div>
    @endif
    @if ($successMessage)
        <div class="mt-3 rounded border border-green-200 bg-green-50 p-3 text-sm text-green-700">{{ $successMessage }}</div>
    @endif

    <div class="mt-4 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Chọn</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã CT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">TK</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Tên chứng từ ghi sổ</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Số hiệu</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Ngày</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="hover:bg-sky-50" wire:key="gldkctgs-{{ $item->ma_ct }}">
                        <td class="border-b border-gray-100 px-3 py-2">
                            <input type="checkbox" wire:model="chon" value="{{ $item->ma_ct }}" class="rounded border-gray-300" />
                        </td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_ct }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->tk }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-medium text-gray-900">{{ $item->ten_ctgs }}</td>
                        <td class="border-b border-gray-100 px-3 py-2">{{ $item->so_hieu }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ $item->ngay }}</td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-3 py-8 text-center text-gray-500">Không có chứng từ ghi sổ nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        <button type="button" wire:click="dangKy" wire:loading.attr="disabled"
            class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700 disabled:opacity-50">
            Đăng Ký
        </button>
    </div>
</div>
