{{-- PODMGIAMUA — Danh mục giá mua (task 431 + 574). Menu 10.90.12.
     PK phức hợp 4 cột (ma_cty, ma_vt, ngay_ad, ma_nt) — 13.858 dòng cty 001.
     DLL PODMGIAMUA.dll KHÔNG có decompiled → không có bằng chứng ẩn nút;
     port Mới/Sửa/Xoá (KHÔNG Đổi mã, KHÔNG In).
     SP asPOGetDmGiaMua / asPOInsDmGiaMua / asPOUpdDmGiaMua / asPODelDmGiaMua. --}}
<div class="po-dmgiamua-container w-full">
    <x-head-title>{{ 'Danh mục giá mua' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Danh mục giá mua</h2>
            <p class="text-sm text-gray-600">PODMGIAMUA — menu 10.90.12 — {{ $items->total() }} dòng</p>
        </div>
    </x-slot>

    <div class="mt-4 flex flex-wrap items-end gap-3">
        <div class="w-full max-w-md">
            <label class="block text-xs font-medium text-gray-600">Tìm kiếm</label>
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Mã / tên vật tư..."
                class="mt-1 w-full rounded-md border-gray-300 py-2 pl-3 pr-10 text-sm shadow-sm" />
        </div>
        <div class="w-full max-w-[140px]">
            <label class="block text-xs font-medium text-gray-600">Ngoại tệ</label>
            <input type="text" wire:model.live.debounce.300ms="maNt" placeholder="VND..."
                class="mt-1 w-full rounded-md border-gray-300 py-2 text-sm shadow-sm" />
        </div>
        <span class="ml-auto text-xs text-gray-500">{{ $items->total() }} kết quả</span>
        <button type="button" wire:click="openCreate"
            class="rounded-md bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">Mới</button>
    </div>

    @if ($statusMessage)
        <div class="mt-3 rounded border border-green-200 bg-green-50 p-3 text-sm text-green-700">{{ $statusMessage }}</div>
    @endif
    @if ($errorMessage)
        <div class="mt-3 rounded border border-red-200 bg-red-50 p-3 text-sm text-red-700">{{ $errorMessage }}</div>
    @endif

    <div class="mt-4 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">#</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã VT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Tên vật tư</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">ĐVT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Ngày áp dụng</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Ngoại tệ</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Giá ngoại tệ</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $index => $item)
                    <tr class="hover:bg-sky-50" wire:key="podmgiamua-{{ $item->ma_vt }}-{{ $item->ngay_ad }}-{{ $item->ma_nt }}">
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-500">{{ $items->firstItem() + $index }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_vt }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-medium text-gray-900">{{ $item->ten_vt }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->dvt }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->ngay_ad }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_nt }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $item->gia_nt0, 2) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right">
                            <div class="inline-flex gap-1">
                                <button type="button" wire:click="openEdit('{{ $item->ma_vt }}','{{ $item->ngay_ad }}','{{ $item->ma_nt }}')"
                                    class="rounded border border-gray-300 px-2 py-1 text-xs text-gray-700 hover:bg-gray-50">Sửa</button>
                                <button type="button" wire:click="confirmDelete('{{ $item->ma_vt }}','{{ $item->ngay_ad }}','{{ $item->ma_nt }}')"
                                    class="rounded border border-red-300 px-2 py-1 text-xs text-red-700 hover:bg-red-50">Xoá</button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-3 py-8 text-center text-gray-500">Không tìm thấy giá mua nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $items->links() }}</div>

    @if ($showForm)
        <div class="mt-4 max-w-2xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
            <h3 class="text-base font-semibold text-gray-900">{{ $isEditing ? 'Giá mua [Sửa]' : 'Giá mua [Mới]' }}</h3>
            <div class="mt-3 grid gap-3 sm:grid-cols-2">
                <label class="block text-sm">
                    <span class="text-gray-600">Mã vật tư</span>
                    <input type="text" wire:model="form.ma_vt" @disabled($isEditing)
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                    @error('form.ma_vt') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Ngày áp dụng</span>
                    <input type="date" wire:model="form.ngay_ad"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                    @error('form.ngay_ad') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Ngoại tệ</span>
                    <input type="text" wire:model="form.ma_nt"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                    @error('form.ma_nt') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Giá ngoại tệ</span>
                    <input type="number" step="0.0001" wire:model="form.gia_nt0"
                        class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
                    @error('form.gia_nt0') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                </label>
            </div>
            <div class="mt-4 flex gap-2 border-t border-gray-100 pt-3">
                <button type="button" wire:click="save"
                    class="rounded-md bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">Nhận</button>
                <button type="button" wire:click="cancelForm"
                    class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Huỷ bỏ</button>
            </div>
        </div>
    @endif

    @if ($showDeleteConfirm)
        <div class="mt-4 max-w-xl rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            <p>Xóa giá mua <strong>{{ $deleteRow['ma_vt'] ?? '' }}</strong> ({{ $deleteRow['ngay_ad'] ?? '' }}, {{ $deleteRow['ma_nt'] ?? '' }})?</p>
            <div class="mt-3 flex gap-2">
                <button type="button" wire:click="deleteItem"
                    class="rounded-md bg-red-600 px-3 py-2 text-sm font-medium text-white hover:bg-red-700">Xoá</button>
                <button type="button" wire:click="cancelDelete"
                    class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Huỷ bỏ</button>
            </div>
        </div>
    @endif
</div>
