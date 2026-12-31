<div class="w-full">
    <x-head-title>{{ 'Phân loại khách hàng - AR' }}</x-head-title>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-xl font-semibold text-gray-800">Danh sách phân loại khách hàng</h2>
                <p class="text-sm text-gray-500">Phân loại 3 cấp (PL1, PL2, PL3)</p>
            </div>
            <a href="{{ route('so.dict.ardmplkh.create') }}" class="rounded-md bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-700">+ Thêm</a>
        </div>
    </x-slot>
    <div class="mt-4 flex items-center gap-4">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Tìm theo mã, tên, ghi chú..." class="w-full max-w-md rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" />
        <select wire:model.live="filterLoai" class="rounded-md border-gray-300 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
            <option value="">Tất cả loại</option>
            <option value="1">PL1 - Chính</option>
            <option value="2">PL2 - Phụ</option>
            <option value="3">PL3 - Bổ sung</option>
        </select>
        <span class="text-xs text-gray-500">{{ $items->total() }} kết quả</span>
    </div>
    @if ($statusMessage ?? null)
        <div class="mt-3 rounded border border-green-200 bg-green-50 p-3 text-sm text-green-700">{{ $statusMessage }}</div>
    @endif
    <div class="mt-4 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="border-b px-3 py-2 text-left text-gray-500">#</th>
                    <th class="border-b px-3 py-2 text-left text-gray-500">Mã phân loại</th>
                    <th class="border-b px-3 py-2 text-left text-gray-500">Tên phân loại</th>
                    <th class="border-b px-3 py-2 text-left text-gray-500">Loại</th>
                    <th class="border-b px-3 py-2 text-center text-gray-500">KSD</th>
                    <th class="border-b px-3 py-2 text-left text-gray-500">Ngày tạo</th>
                    <th class="border-b px-3 py-2 text-left text-gray-500">Người tạo</th>
                    <th class="border-b px-3 py-2 text-left text-gray-500">Ngày sửa cuối</th>
                    <th class="border-b px-3 py-2 text-left text-gray-500">Người sửa cuối</th>
                    <th class="border-b px-3 py-2 text-right text-gray-500">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $index => $it)
                    <tr class="hover:bg-sky-50" wire:key="pl-{{ $it->ma_plkh }}">
                        <td class="border-b px-3 py-2">{{ $items->firstItem() + $index }}</td>
                        <td class="border-b px-3 py-2 font-mono text-xs">{{ $it->ma_plkh }}</td>
                        <td class="border-b px-3 py-2 font-medium">{{ $it->ten_plkh }}</td>
                        <td class="border-b px-3 py-2">{{ $it->loai }}</td>
                        <td class="border-b px-3 py-2 text-center">{{ $it->ksd ? 'x' : '' }}</td>
                        <td class="border-b px-3 py-2 text-gray-600">{{ $it->cdate ? \Illuminate\Support\Carbon::parse($it->cdate)->format('d/m/Y') : '' }}</td>
                        <td class="border-b px-3 py-2 text-gray-600">{{ $it->cuser }}</td>
                        <td class="border-b px-3 py-2 text-gray-600">{{ $it->ldate ? \Illuminate\Support\Carbon::parse($it->ldate)->format('d/m/Y') : '' }}</td>
                        <td class="border-b px-3 py-2 text-gray-600">{{ $it->luser }}</td>
                        <td class="border-b px-3 py-2 text-right">
                            <div class="flex justify-end gap-2">
                                <a href="{{ route('so.dict.ardmplkh.edit', $it->ma_plkh) }}" class="rounded bg-yellow-100 px-2 py-1 text-xs text-yellow-700 hover:bg-yellow-200">Sửa</a>
                                <button wire:click="deleteItem('{{ $it->ma_plkh }}', {{ $it->loai }})" wire:confirm="Bạn có chắc chắn muốn xóa phân loại {{ $it->ma_plkh }}?" class="rounded bg-red-100 px-2 py-1 text-xs text-red-700 hover:bg-red-200">Xóa</button>
                                <button type="button" wire:click="openRename('{{ $it->ma_plkh }}')" class="rounded bg-sky-100 px-2 py-1 text-xs text-sky-700 hover:bg-sky-200">Đổi mã</button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="10" class="px-3 py-8 text-center text-gray-500">Không tìm thấy.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $items->links() }}</div>

    @if ($showRenameModal ?? false)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">
            <div class="w-full max-w-md rounded-lg border border-gray-200 bg-white p-4 shadow-xl">
                <h3 class="text-base font-semibold text-gray-900">Doi ma / Change code</h3>
                @if ($renameError ?? null)
                    <div class="mt-2 rounded border border-red-200 bg-red-50 p-2 text-xs text-red-700">{{ $renameError }}</div>
                @endif
                <div class="mt-3 grid gap-2">
                    <label class="block text-sm">
                        <span class="text-gray-600">Mã cũ</span>
                        <input type="text" value="{{ $renameOldMa ?? '' }}" disabled
                            class="mt-1 w-full rounded-md border-gray-300 bg-gray-50 text-sm shadow-sm" />
                    </label>
                    <label class="block text-sm">
                        <span class="text-gray-600">Mã mới</span>
                        <input type="text" wire:model="renameNewMa"
                            class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                    </label>
                </div>
                <div class="mt-4 flex gap-2 border-t border-gray-100 pt-3">
                    <button type="button" wire:click="submitRename"
                        class="rounded-md bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">Nhận</button>
                    <button type="button" wire:click="closeRename"
                        class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Huỷ</button>
                </div>
            </div>
        </div>
    @endif
</div>
