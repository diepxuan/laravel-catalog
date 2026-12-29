<div class="gl-vchgl1-container w-full">
    <x-head-title>{{ 'Phiếu kế toán' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Phiếu kế toán</h2>
            <p class="text-sm text-gray-600">GLVchGL1 — menu 02.10.02</p>
        </div>
    </x-slot>

    <div class="mt-4 flex flex-wrap items-end gap-3">
        <div class="w-full max-w-md">
            <label class="block text-xs font-medium text-gray-600">Tìm kiếm</label>
            <input type="text" wire:model.live.debounce.300ms="pSearch" placeholder="Số chứng từ..."
                class="mt-1 w-full rounded-md border-gray-300 py-2 pl-3 pr-10 text-sm shadow-sm" />
        </div>
        <span class="ml-auto text-xs text-gray-500">{{ $total }} kết quả</span>
        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ simbaroute('gl.vch.glvchgl1.create') }}"
                class="rounded-md bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">Mới</a>
            <button type="button"
                class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 hover:bg-gray-50"
                onclick="window.print()">In</button>
        </div>
    </div>

    @if ($errorMessage)
        <div class="mt-3 rounded border border-red-200 bg-red-50 p-3 text-sm text-red-700">{{ $errorMessage }}</div>
    @endif

    <div class="mt-4 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">#</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Số CT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Ngày CT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã NT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Tổng tiền</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Thuế vào</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Thuế ra</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Tổng TT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="cursor-pointer hover:bg-sky-50 {{ $selectedSttRec === $item->stt_rec ? 'bg-sky-50' : '' }}"
                        wire:key="glvchgl1-{{ $item->stt_rec }}" wire:click="selectVoucher('{{ $item->stt_rec }}')">
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->so_ct }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->ngay_ct }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_nt }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $item->t_tien, 2) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $item->t_thue_vao, 2) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $item->t_thue_ra, 2) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $item->t_tt, 2) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right" wire:click.stop>
                            <div class="inline-flex gap-1">
                                <a href="{{ simbaroute('gl.vch.glvchgl1.edit', ['id' => $item->stt_rec]) }}"
                                    class="rounded border border-gray-300 px-2 py-1 text-xs text-gray-700 hover:bg-gray-50">Sửa</a>
                                <a href="{{ simbaroute('gl.vch.glvchgl1.edit', ['id' => $item->stt_rec]) }}"
                                    class="rounded border border-red-300 px-2 py-1 text-xs text-red-700 hover:bg-red-50">Xoá</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="px-3 py-8 text-center text-gray-500">Không tìm thấy phiếu kế toán nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 bg-gray-50 px-3 py-2 text-sm font-semibold text-gray-700">Chi tiết phiếu kế toán</div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-3 py-2 text-left font-medium text-gray-500">#</th>
                    <th class="px-3 py-2 text-left font-medium text-gray-500">TK</th>
                    <th class="px-3 py-2 text-left font-medium text-gray-500">Mã KH</th>
                    <th class="px-3 py-2 text-left font-medium text-gray-500">Tên khách</th>
                    <th class="px-3 py-2 text-right font-medium text-gray-500">Ps nợ VND</th>
                    <th class="px-3 py-2 text-right font-medium text-gray-500">Ps có VND</th>
                    <th class="px-3 py-2 text-left font-medium text-gray-500">Diễn giải</th>
                    <th class="px-3 py-2 text-left font-medium text-gray-500">ĐK</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($chiTiet as $ct)
                    <tr class="hover:bg-sky-50">
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $ct->tk }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $ct->ma_kh }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $ct->ten_kh }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $ct->ps_no, 2) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $ct->ps_co, 2) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $ct->dien_giai }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $ct->nh_dk }}</td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="px-3 py-6 text-center text-gray-500">Chọn một chứng từ để xem chi tiết.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
