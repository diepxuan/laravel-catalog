{{-- SIDMCT — Khai báo các màn hình nhập chứng từ (task 477 + 557). Menu 90.10.02.
     DLL frmSIDMCT: cmdAdd/cmdDel/cmdChgCode Visible=false → chỉ Sửa + Tìm + In.
     SP asSIGetDMCT / asSIUpdDMCT (32 param) — 31 dòng cty 001. --}}
<div class="si-sidmct-container w-full">
    <x-head-title>{{ 'Khai báo các màn hình nhập chứng từ' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Khai báo các màn hình nhập chứng từ</h2>
            <p class="text-sm text-gray-600">SIDMCT — menu 90.10.02</p>
        </div>
    </x-slot>

    <div class="mt-4 flex flex-wrap items-end gap-3">
        <div class="w-full max-w-[140px]">
            <label class="block text-xs font-medium text-gray-600">Phân hệ</label>
            <input type="text" wire:model.live.debounce.300ms="pPhan_he" placeholder="AP..."
                class="mt-1 w-full rounded-md border-gray-300 py-2 text-sm shadow-sm" />
        </div>
        <div class="w-full max-w-xs">
            <label class="block text-xs font-medium text-gray-600">Mã CT</label>
            <input type="text" wire:model.live.debounce.300ms="pMa_ct" placeholder="AP1..."
                class="mt-1 w-full rounded-md border-gray-300 py-2 text-sm shadow-sm" />
        </div>
        <span class="ml-auto text-xs text-gray-500">{{ $total }} kết quả</span>
        <button type="button"
            class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 hover:bg-gray-50"
            onclick="window.print()">In</button>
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
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã CT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Phân hệ</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Tên chứng từ</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">CT mẫu</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">TK nợ</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">TK có</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã NT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Số liên</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Tiền tố</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Số TT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Hậu tố</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mẫu số CT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Độ rộng</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Menu</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-center font-medium text-gray-500">SD</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">SP post</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">SP process</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Ph</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Nxt</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="hover:bg-sky-50" wire:key="sidmct-{{ $item->ma_ct }}">
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_ct }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->phan_he }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-medium text-gray-900">{{ $item->ten_ct }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_ct_me }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->tk_no }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->tk_co }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_nt }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right">{{ $item->so_lien }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->vn_prefix }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right">{{ $item->vn_sequence }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->vn_postfix }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->vn_pattern }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right">{{ $item->vn_width }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->menuid }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-center">{{ $item->sd ? 'x' : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->sp_post }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->sp_process }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ph }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->nxt }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right">
                            <button type="button" wire:click="openEdit('{{ $item->ma_ct }}')"
                                class="rounded border border-gray-300 px-2 py-1 text-xs text-gray-700 hover:bg-gray-50">Sửa</button>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="21" class="px-3 py-8 text-center text-gray-500">Không tìm thấy màn hình chứng từ nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($showForm)
        <div class="mt-4 max-w-4xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
            <h3 class="text-base font-semibold text-gray-900">Khai báo màn hình chứng từ [Sửa]</h3>
            <div class="mt-3 grid gap-3 sm:grid-cols-3">
                <label class="block text-sm">
                    <span class="text-gray-600">Mã CT</span>
                    <input type="text" wire:model="form.ma_ct" disabled
                        class="mt-1 w-full rounded-md border-gray-300 bg-gray-50 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Phân hệ</span>
                    <input type="text" wire:model="form.phan_he"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">CT mẫu</span>
                    <input type="text" wire:model="form.ma_ct_me"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm sm:col-span-3">
                    <span class="text-gray-600">Tên chứng từ</span>
                    <input type="text" wire:model="form.ten_ct"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                    @error('form.ten_ct') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">TK nợ</span>
                    <input type="text" wire:model="form.tk_no"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">TK có</span>
                    <input type="text" wire:model="form.tk_co"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Mã NT</span>
                    <input type="text" wire:model="form.ma_nt"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Số liên</span>
                    <input type="number" wire:model="form.so_lien"
                        class="mt-1 w-24 rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">STT nội tệ</span>
                    <input type="number" wire:model="form.stt_ntxt"
                        class="mt-1 w-24 rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">STT ngoại tệ</span>
                    <input type="number" wire:model="form.stt_nkc"
                        class="mt-1 w-24 rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Menu</span>
                    <input type="text" wire:model="form.menuid"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">SP post</span>
                    <input type="text" wire:model="form.sp_post"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">SP process</span>
                    <input type="text" wire:model="form.sp_process"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Ph</span>
                    <input type="text" wire:model="form.ph"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Nxt</span>
                    <input type="text" wire:model="form.nxt"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Tiền tố</span>
                    <input type="text" wire:model="form.vn_prefix"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Số TT</span>
                    <input type="number" wire:model="form.vn_sequence"
                        class="mt-1 w-24 rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Hậu tố</span>
                    <input type="text" wire:model="form.vn_postfix"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Mẫu số CT</span>
                    <input type="text" wire:model="form.vn_pattern"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Độ rộng</span>
                    <input type="number" wire:model="form.vn_width"
                        class="mt-1 w-24 rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Kiểu trùng số CT</span>
                    <select wire:model="form.kieu_trung_so_ct"
                        class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm">
                        <option value="0">0</option>
                        <option value="1">1</option>
                        <option value="2">2</option>
                    </select>
                </label>
                <div class="flex flex-wrap items-center gap-4 text-sm text-gray-700 sm:col-span-3">
                    <label class="inline-flex items-center">
                        <input type="checkbox" wire:model="form.ct_dc" class="rounded border-gray-300" />
                        <span class="pl-2">CT đối chiếu</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="checkbox" wire:model="form.loc_nsd" class="rounded border-gray-300" />
                        <span class="pl-2">Lọc người sử dụng</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="checkbox" wire:model="form.vv" class="rounded border-gray-300" />
                        <span class="pl-2">Dùng mã vụ việc</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="checkbox" wire:model="form.spct" class="rounded border-gray-300" />
                        <span class="pl-2">Dùng mã SPCT</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="checkbox" wire:model="form.phi" class="rounded border-gray-300" />
                        <span class="pl-2">Dùng mã phí</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="checkbox" wire:model="form.bp" class="rounded border-gray-300" />
                        <span class="pl-2">Dùng mã bộ phận</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="checkbox" wire:model="form.lo" class="rounded border-gray-300" />
                        <span class="pl-2">Dùng mã lô</span>
                    </label>
                    <label class="inline-flex items-center">
                        <input type="checkbox" wire:model="form.sd" class="rounded border-gray-300" />
                        <span class="pl-2">Sử dụng</span>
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
</div>
