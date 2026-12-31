{{-- GLDMKC — Bút toán kết chuyển tự động (task 470 + 551). Menu 02.90.05 (GL) / 18.90.17 (CO).
     Ảnh SimbaERP: 11 cột + Mới/Sửa/Xoá/In (KHÔNG Đổi mã — frmGLDMKC ẩn cmdChgCode).
     SP asGLGetDMKC / asGLInsDMKC / asGLUpdDMKC / asGLDelDMKC (pMa_ct=GL3). --}}
<div class="gl-gldmkc-container w-full">
    <x-head-title>{{ 'Bút toán kết chuyển tự động' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Bút toán kết chuyển tự động</h2>
            <p class="text-sm text-gray-600">GLDMKC — menu 18.90.17 / 02.90.05</p>
        </div>
    </x-slot>

    <div class="mt-4 flex flex-wrap items-end gap-3">
        <div class="w-full max-w-[140px]">
            <label class="block text-xs font-medium text-gray-600">Module</label>
            <input type="text" wire:model.live.debounce.300ms="pModuleid" placeholder="GL"
                class="mt-1 w-full rounded-md border-gray-300 py-2 text-sm shadow-sm" />
        </div>
        <span class="ml-auto text-xs text-gray-500">{{ $total }} kết quả</span>
        <div class="flex items-center gap-2">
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

    <div class="mt-4 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">STT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Tên bút toán</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-center font-medium text-gray-500">Loại KC</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Tài khoản</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">TK đ/ư</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-center font-medium text-gray-500">KC bộ</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-center font-medium text-gray-500">KC hợp</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-center font-medium text-gray-500">KC</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-center font-medium text-gray-500">KC phí</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-center font-medium text-gray-500">KSD</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Số CT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="hover:bg-sky-50" wire:key="gldmkc-{{ $item->id }}">
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->stt }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-medium text-gray-900">{{ $item->ten_bt }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-center">{{ $item->loai_kc }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->tk }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->tk_du }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-center">{{ $item->kc_bp ? 'x' : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-center">{{ $item->kc_hd ? 'x' : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-center">{{ $item->kc_spct ? 'x' : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-center">{{ $item->kc_phi ? 'x' : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-center">{{ $item->ksd ? 'x' : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->so_ct }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right">
                            <div class="inline-flex gap-1">
                                <button type="button" wire:click="openEdit('{{ $item->id }}')"
                                    class="rounded border border-gray-300 px-2 py-1 text-xs text-gray-700 hover:bg-gray-50">Sửa</button>
                                <button type="button" wire:click="confirmDelete('{{ $item->id }}','{{ $item->tk }}','{{ $item->tk_du }}','{{ $item->stt }}')"
                                    class="rounded border border-red-300 px-2 py-1 text-xs text-red-700 hover:bg-red-50">Xoá</button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="12" class="px-3 py-8 text-center text-gray-500">Không tìm thấy bút toán kết chuyển nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($showForm)
        <div class="mt-4 max-w-3xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
            <h3 class="text-base font-semibold text-gray-900">{{ $isEditing ? 'Bút toán kết chuyển [Sửa]' : 'Bút toán kết chuyển [Mới]' }}</h3>
            <div class="mt-3 grid gap-3 sm:grid-cols-2">
                <label class="block text-sm">
                    <span class="text-gray-600">STT</span>
                    <input type="number" wire:model="form.stt" min="1"
                        class="mt-1 w-24 rounded-md border-gray-300 text-sm shadow-sm" />
                    @error('form.stt') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Loại KC</span>
                    <select wire:model="form.loai_kc" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm">
                        <option value="1">1</option>
                        <option value="2">2</option>
                        <option value="3">3</option>
                        <option value="4">4</option>
                    </select>
                    @error('form.loai_kc') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                </label>
                <label class="block text-sm sm:col-span-2">
                    <span class="text-gray-600">Tên bút toán</span>
                    <input type="text" wire:model="form.ten_bt"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                    @error('form.ten_bt') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Tài khoản</span>
                    <input type="text" wire:model="form.tk"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                    @error('form.tk') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">TK đối ứng</span>
                    <input type="text" wire:model="form.tk_du"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Số CT</span>
                    <input type="text" wire:model="form.so_ct"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <div class="flex flex-wrap items-center gap-4 text-sm text-gray-700 sm:col-span-2">
                    <label class="inline-flex items-center">
                        <input type="checkbox" wire:model="form.kc_bp" class="rounded border-gray-300" />
                        <span class="pl-2">KC theo bộ phận</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="checkbox" wire:model="form.kc_hd" class="rounded border-gray-300" />
                        <span class="pl-2">KC theo hợp đồng</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="checkbox" wire:model="form.kc_spct" class="rounded border-gray-300" />
                        <span class="pl-2">KC theo SPCT</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="checkbox" wire:model="form.kc_phi" class="rounded border-gray-300" />
                        <span class="pl-2">KC theo phí</span>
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

    @if ($showDeleteConfirm)
        <div class="mt-4 max-w-xl rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            <p>Xóa bút toán kết chuyển #<strong>{{ $deleteStt }}</strong> (TK {{ $deleteTk }} / {{ $deleteTkDu }})?</p>
            <div class="mt-3 flex gap-2">
                <button type="button" wire:click="deleteItem"
                    class="rounded-md bg-red-600 px-3 py-2 text-sm font-medium text-white hover:bg-red-700">Xoá</button>
                <button type="button" wire:click="cancelDelete"
                    class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Huỷ bỏ</button>
            </div>
        </div>
    @endif
</div>
