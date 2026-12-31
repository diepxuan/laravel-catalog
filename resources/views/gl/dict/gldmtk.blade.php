{{-- GLDMTK — Tài khoản kế toán (task 146 + 552). Menu 02.90.02.
     Ảnh SimbaERP: 15 cột + Mới/Sửa/Xoá/Đổi mã/In + lọc "Tên chứa"; 154 dòng.
     SP asGLGetDMTK / asGLInsDMTK / asGLUpdDMTK / asGLDelDMTK + asDoiMa (TK). --}}
<div class="gl-gldmtk-container w-full">
    <x-head-title>{{ 'Tài khoản kế toán' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Tài khoản kế toán</h2>
            <p class="text-sm text-gray-600">GLDMTK — menu 02.90.02</p>
        </div>
    </x-slot>

    <div class="mt-4 flex flex-wrap items-center gap-3">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Số tài khoản..."
            class="w-full max-w-md rounded-md border-gray-300 py-2 pl-3 pr-10 text-sm shadow-sm" />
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
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">TK</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Tên tài khoản</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã ntệ</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">TK mẹ</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-center font-medium text-gray-500">TK công nợ</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-center font-medium text-gray-500">Kiểu SD</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-center font-medium text-gray-500">TK chi tiết</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-center font-medium text-gray-500">TK sổ cái</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-center font-medium text-gray-500">PP tính TGGS nợ</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-center font-medium text-gray-500">PP tính TGGS có</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-center font-medium text-gray-500">KSD</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Ngày tạo</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Người tạo</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Ngày sửa cuối</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Người sửa cuối</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Bậc TK</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($glDmTks as $row)
                    @php($r = (array) $row)
                    <tr class="hover:bg-sky-50" wire:key="gldmtk-{{ $r['tk'] ?? '' }}">
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs {{ ($r['bold'] ?? false) ? 'font-semibold text-sky-700' : '' }}">{{ $r['tk'] ?? '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2"><pre class="font-sans">{{ $r['ten_tk'] ?? '' }}</pre></td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $r['ma_nt'] ?? '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $r['tk_me'] ?? '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-center">{{ !empty($r['tk_cn']) ? 'x' : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-center">{{ $r['kieu_sd'] ?? '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-center">{{ !empty($r['chi_tiet']) ? 'x' : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-center">{{ !empty($r['tk_sc']) ? 'x' : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-center">{{ $r['pp_tinh_tggs_no'] ?? '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-center">{{ $r['pp_tinh_tggs_co'] ?? '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-center">{{ !empty($r['ksd']) ? 'x' : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ !empty($r['cdate']) ? \Illuminate\Support\Carbon::parse($r['cdate'])->format('d/m/Y') : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $r['cuser'] ?? '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ !empty($r['ldate']) ? \Illuminate\Support\Carbon::parse($r['ldate'])->format('d/m/Y') : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $r['luser'] ?? '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-center">{{ $r['bac_tk'] ?? '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right">
                            <div class="inline-flex gap-1">
                                <button type="button" wire:click="openEdit('{{ $r['tk'] ?? '' }}')"
                                    class="rounded border border-gray-300 px-2 py-1 text-xs text-gray-700 hover:bg-gray-50">Sửa</button>
                                <button type="button" wire:click="confirmDelete('{{ $r['tk'] ?? '' }}')"
                                    class="rounded border border-red-300 px-2 py-1 text-xs text-red-700 hover:bg-red-50">Xoá</button>
                                <button type="button" wire:click="openRename('{{ $r['tk'] ?? '' }}')"
                                    class="rounded border border-gray-300 px-2 py-1 text-xs text-gray-700 hover:bg-gray-50">Đổi mã</button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="18" class="px-3 py-8 text-center text-gray-500">Không tìm thấy tài khoản nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($showForm)
        <div class="mt-4 max-w-3xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
            <h3 class="text-base font-semibold text-gray-900">{{ $isEditing ? 'Tài khoản [Sửa]' : 'Tài khoản [Mới]' }}</h3>
            <div class="mt-3 grid gap-3 sm:grid-cols-2">
                <label class="block text-sm">
                    <span class="text-gray-600">Số tài khoản</span>
                    <input type="text" wire:model="form.tk" @disabled($isEditing)
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                    @error('form.tk') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Tên tài khoản</span>
                    <input type="text" wire:model="form.ten_tk"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                    @error('form.ten_tk') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Mã ngoại tệ</span>
                    <input type="text" wire:model="form.ma_nt"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">TK mẹ</span>
                    <input type="text" wire:model="form.tk_me"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Bậc TK</span>
                    <input type="number" wire:model="form.bac_tk" min="1"
                        class="mt-1 w-24 rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Kiểu SD</span>
                    <input type="text" wire:model="form.kieu_sd"
                        class="mt-1 w-24 rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">PP tính TGGS nợ</span>
                    <input type="text" wire:model="form.pp_tinh_tggs_no"
                        class="mt-1 w-24 rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">PP tính TGGS có</span>
                    <input type="text" wire:model="form.pp_tinh_tggs_co"
                        class="mt-1 w-24 rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Số tài khoản NH</span>
                    <input type="text" wire:model="form.so_tk"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Mã ngân hàng</span>
                    <input type="text" wire:model="form.ma_ngh"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <div class="flex flex-wrap items-center gap-4 text-sm text-gray-700 sm:col-span-2">
                    <label class="inline-flex items-center">
                        <input type="checkbox" wire:model="form.chi_tiet" class="rounded border-gray-300" />
                        <span class="pl-2">TK chi tiết</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="checkbox" wire:model="form.tk_sc" class="rounded border-gray-300" />
                        <span class="pl-2">TK sổ cái</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="checkbox" wire:model="form.tk_cn" class="rounded border-gray-300" />
                        <span class="pl-2">TK công nợ</span>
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
            <h3 class="text-base font-semibold text-gray-900">Đổi số tài khoản</h3>
            <p class="mt-1 text-xs text-gray-500">Dùng SP asDoiMa (code_name TK, table GLDMTK).</p>
            <div class="mt-3 grid gap-3 sm:grid-cols-2">
                <label class="block text-sm">
                    <span class="text-gray-600">Số cũ</span>
                    <input type="text" wire:model="renameForm.old_tk" disabled
                        class="mt-1 w-full rounded-md border-gray-300 bg-gray-50 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Số mới</span>
                    <input type="text" wire:model="renameForm.new_tk"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                    @error('renameForm.new_tk') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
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
            <p>Xóa tài khoản <strong>{{ $deleteTk }}</strong>?</p>
            <div class="mt-3 flex gap-2">
                <button type="button" wire:click="deleteItem"
                    class="rounded-md bg-red-600 px-3 py-2 text-sm font-medium text-white hover:bg-red-700">Xoá</button>
                <button type="button" wire:click="cancelDelete"
                    class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Huỷ bỏ</button>
            </div>
        </div>
    @endif
</div>
