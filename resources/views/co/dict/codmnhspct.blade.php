{{-- CODMNHSPCT — Nhóm công trình (task 041 + 560). Menu 18.90.08.
     Ảnh SimbaERP: 12 cột (Mã nhóm, Tên nhóm, Cấp, Nhóm mẹ, STT nhóm, Tên nhóm SPCT,
     Ghi chú, KSD, Ngày tạo, Người tạo, Ngày sửa, Người sửa) + Mới/Sửa/Xoá/Đổi mã/In.
     SP asCOGetDMNHSPCT / asCOInsDMNHSPCT / asCOUpdDMNHSPCT / asCODelDMNHSPCT
     (afChkExistsCodeDict → pRet=50004). --}}
<div class="co-dmnhspct-container w-full">
    <x-head-title>{{ 'Nhóm công trình' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Nhóm công trình</h2>
            <p class="text-sm text-gray-600">CODMNHSPCT — menu 18.90.08</p>
        </div>
    </x-slot>

    <div class="mt-4 flex flex-wrap items-center gap-3">
        <input type="text" wire:model.live.debounce.300ms="pMa_nhspct" placeholder="Mã nhóm..."
            class="w-full max-w-[220px] rounded-md border-gray-300 py-2 pl-3 pr-10 text-sm shadow-sm" />
        <span class="text-xs text-gray-500">{{ $total }} kết quả</span>
        <div class="ml-auto flex flex-wrap items-center gap-2">
            <button type="button" wire:click="openCreate"
                class="rounded-md bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">Mới</button>
            <button type="button"
                class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 hover:bg-gray-50"
                onclick="window.print()">In</button>
        </div>
    </div>

    @if ($statusMessage)
        <div class="mt-3 rounded border border-green-200 bg-green-50 p-3 text-sm text-green-700">{{ $statusMessage }}</div>
    @endif
    @if ($errorMessage)
        <div class="mt-3 rounded border border-red-200 bg-red-50 p-3 text-sm text-red-700">{{ $errorMessage }}</div>
    @endif

    <div class="mt-4 overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">#</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã nhóm</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Tên nhóm</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Cấp</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Nhóm mẹ</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">STT nhóm</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Tên nhóm SPCT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Ghi chú</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-center font-medium text-gray-500">KSD</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Ngày tạo</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Người tạo</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Ngày sửa</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Người sửa</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="hover:bg-sky-50" wire:key="codmnhspct-{{ $item->ma_nhspct }}">
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_nhspct }}</td>
                        <td class="border-b border-gray-100 px-3 py-2"><pre class="font-sans">{{ $item->ten_nhspct_view }}</pre></td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right">{{ $item->cap }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->nhom_me }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->stt_nhom }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->ten_nhom_me }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->ghi_chu }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-center">{{ $item->ksd ? 'x' : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->cdate ? \Illuminate\Support\Carbon::parse($item->cdate)->format('d/m/Y') : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->cuser }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->ldate ? \Illuminate\Support\Carbon::parse($item->ldate)->format('d/m/Y') : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->luser }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right">
                            <div class="inline-flex gap-1">
                                <button type="button" wire:click="openEdit('{{ $item->ma_nhspct }}')"
                                    class="rounded border border-gray-300 px-2 py-1 text-xs text-gray-700 hover:bg-gray-50">Sửa</button>
                                <button type="button" wire:click="confirmDelete('{{ $item->ma_nhspct }}')"
                                    class="rounded border border-red-300 px-2 py-1 text-xs text-red-700 hover:bg-red-50">Xoá</button>
                                <button type="button" wire:click="openRename('{{ $item->ma_nhspct }}')"
                                    class="rounded border border-gray-300 px-2 py-1 text-xs text-gray-700 hover:bg-gray-50">Đổi mã</button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="14" class="px-3 py-8 text-center text-gray-500">Không có nhóm công trình nào (CODMNHSPCT cty 001 = 0 dòng).</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($showForm)
        <div class="mt-4 max-w-2xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
            <h3 class="text-base font-semibold text-gray-900">{{ $isEditing ? 'Nhóm công trình [Sửa]' : 'Nhóm công trình [Mới]' }}</h3>
            <div class="mt-3 grid gap-3 sm:grid-cols-2">
                <label class="block text-sm">
                    <span class="text-gray-600">Mã nhóm</span>
                    <input type="text" wire:model="form.ma_nhspct" @disabled($isEditing)
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                    @error('form.ma_nhspct') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Cấp</span>
                    <input type="number" wire:model="form.cap"
                        class="mt-1 w-20 rounded-md border-gray-300 text-sm shadow-sm" />
                    @error('form.cap') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                </label>
                <label class="block text-sm sm:col-span-2">
                    <span class="text-gray-600">Tên nhóm</span>
                    <input type="text" wire:model="form.ten_nhspct"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                    @error('form.ten_nhspct') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Nhóm mẹ</span>
                    <input type="text" wire:model="form.nhom_me"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">STT nhóm</span>
                    <input type="text" wire:model="form.stt_nhom"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm sm:col-span-2">
                    <span class="text-gray-600">Ghi chú</span>
                    <input type="text" wire:model="form.ghi_chu"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <div class="flex items-center gap-4 text-sm text-gray-700 sm:col-span-2">
                    <label class="inline-flex items-center">
                        <input type="checkbox" wire:model="form.cong_sl" class="rounded border-gray-300" />
                        <span class="pl-2">Cộng số lượng</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="checkbox" wire:model="form.ksd" class="rounded border-gray-300" />
                        <span class="pl-2">Không sử dụng</span>
                    </label>
                </div>
            </div>
            <div class="mt-4 flex gap-2 border-t border-gray-100 pt-3">
                <button type="button" wire:click="save"
                    class="rounded-md bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">Nhận</button>
                <button type="button" wire:click="cancelForm"
                    class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Huỷ bỏ</button>
            </div>
        </div>
    @endif

    @if ($showRenameForm)
        <div class="mt-4 max-w-2xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
            <h3 class="text-base font-semibold text-gray-900">Đổi mã nhóm công trình</h3>
            <p class="mt-1 text-xs text-gray-500">Dùng SP asDoiMa (code_name MA_NHSPCT, table CODMNHSPCT).</p>
            <div class="mt-3 grid gap-3 sm:grid-cols-2">
                <label class="block text-sm">
                    <span class="text-gray-600">Mã cũ</span>
                    <input type="text" wire:model="renameForm.old_ma_nhspct" disabled
                        class="mt-1 w-full rounded-md border-gray-300 bg-gray-50 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Mã mới</span>
                    <input type="text" wire:model="renameForm.new_ma_nhspct"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                    @error('renameForm.new_ma_nhspct') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                </label>
            </div>
            <div class="mt-4 flex gap-2 border-t border-gray-100 pt-3">
                <button type="button" wire:click="renameItem"
                    class="rounded-md bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">Nhận</button>
                <button type="button" wire:click="cancelRename"
                    class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Huỷ bỏ</button>
            </div>
        </div>
    @endif

    @if ($showDeleteConfirm)
        <div class="mt-4 max-w-xl rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            <p>Xóa nhóm công trình <strong>{{ $deleteMaNhspct }}</strong>?</p>
            <div class="mt-3 flex gap-2">
                <button type="button" wire:click="deleteItem"
                    class="rounded-md bg-red-600 px-3 py-2 text-sm font-medium text-white hover:bg-red-700">Xoá</button>
                <button type="button" wire:click="cancelDelete"
                    class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Huỷ bỏ</button>
            </div>
        </div>
    @endif
</div>
