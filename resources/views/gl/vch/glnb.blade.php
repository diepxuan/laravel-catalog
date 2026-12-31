{{-- GLNB — Chứng từ ngoại bảng (task 284 + 561). Menu 02.10.17.
     Ảnh SimbaERP: 14 cột (Số CT, Ngày CT, Tài khoản, Tỷ giá, Mã ntệ, PS nợ NT,
     PS có NT, PS nợ, PS có, Diễn giải, cdate, cuser, ldate, luser)
     + Mới/Sửa/Xoá/In (KHÔNG Đổi mã — DLL frmGLNB ẩn cmdChgCode).
     SP asGLGetNB / asGLInsNB / asGLUpdNB / asGLDelNB (voucher NB1). --}}
<div class="gl-glnb-container w-full">
    <x-head-title>{{ 'Chứng từ ngoại bảng' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Chứng từ ngoại bảng</h2>
            <p class="text-sm text-gray-600">GLNB — menu 02.10.17 (voucher NB1)</p>
        </div>
    </x-slot>

    <div class="mt-4 flex flex-wrap items-center gap-3">
        <input type="text" wire:model.live.debounce.300ms="pStt_rec" placeholder="Stt_rec..."
            class="w-full max-w-[200px] rounded-md border-gray-300 py-2 pl-3 pr-10 text-sm shadow-sm" />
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
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Số CT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Ngày CT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Tài khoản</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Tỷ giá</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã ntệ</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">PS nợ NT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">PS có NT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">PS nợ</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">PS có</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Diễn giải</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">cdate</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">cuser</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">ldate</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">luser</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="hover:bg-sky-50" wire:key="glnb-{{ $item->stt_rec }}">
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->so_ct }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->ngay_ct ? \Illuminate\Support\Carbon::parse($item->ngay_ct)->format('d/m/Y') : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->tk }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $item->ty_gia, 2) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_nt }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $item->ps_no_nt, 2) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $item->ps_co_nt, 2) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $item->ps_no, 0) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $item->ps_co, 0) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->dien_giai }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->cdate ? \Illuminate\Support\Carbon::parse($item->cdate)->format('d/m/Y') : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->cuser }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->ldate ? \Illuminate\Support\Carbon::parse($item->ldate)->format('d/m/Y') : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->luser }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right">
                            <div class="inline-flex gap-1">
                                <button type="button" wire:click="openEdit('{{ $item->stt_rec }}')"
                                    class="rounded border border-gray-300 px-2 py-1 text-xs text-gray-700 hover:bg-gray-50">Sửa</button>
                                <button type="button" wire:click="confirmDelete('{{ $item->stt_rec }}')"
                                    class="rounded border border-red-300 px-2 py-1 text-xs text-red-700 hover:bg-red-50">Xoá</button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="15" class="px-3 py-8 text-center text-gray-500">Không có chứng từ ngoại bảng nào (GLNB cty 001 = 0 dòng).</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($showForm)
        <div class="mt-4 max-w-2xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
            <h3 class="text-base font-semibold text-gray-900">{{ $isEditing ? 'Chứng từ ngoại bảng [Sửa]' : 'Chứng từ ngoại bảng [Mới]' }}</h3>
            <div class="mt-3 grid gap-3 sm:grid-cols-2">
                <label class="block text-sm">
                    <span class="text-gray-600">Số chứng từ</span>
                    <input type="text" wire:model="form.so_ct"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                    @error('form.so_ct') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Ngày chứng từ</span>
                    <input type="date" wire:model="form.ngay_ct"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                    @error('form.ngay_ct') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Tài khoản</span>
                    <input type="text" wire:model="form.tk"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                    @error('form.tk') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Ngoại tệ</span>
                    <input type="text" wire:model="form.ma_nt"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Tỷ giá</span>
                    <input type="number" step="0.01" wire:model="form.ty_gia"
                        class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Phát sinh nợ NT</span>
                    <input type="number" step="0.01" wire:model="form.ps_no_nt"
                        class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Phát sinh nợ</span>
                    <input type="number" step="0.01" wire:model="form.ps_no"
                        class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Phát sinh có NT</span>
                    <input type="number" step="0.01" wire:model="form.ps_co_nt"
                        class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Phát sinh có</span>
                    <input type="number" step="0.01" wire:model="form.ps_co"
                        class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
                </label>
                <label class="block text-sm sm:col-span-2">
                    <span class="text-gray-600">Diễn giải</span>
                    <textarea rows="3" wire:model="form.dien_giai"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm"></textarea>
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
            <p>Xóa chứng từ ngoại bảng <strong>{{ $deleteSttRec }}</strong>?</p>
            <div class="mt-3 flex gap-2">
                <button type="button" wire:click="deleteItem"
                    class="rounded-md bg-red-600 px-3 py-2 text-sm font-medium text-white hover:bg-red-700">Xoá</button>
                <button type="button" wire:click="cancelDelete"
                    class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Huỷ bỏ</button>
            </div>
        </div>
    @endif
</div>
