{{-- Phiếu chi (tiền mặt) — CAVchCA2 (task 525, menu 04.10.05).
     Voucher list CA2 (CAPH2/CACT2) — ảnh `cavchca2-phieu-chi.webp`. --}}
<div class="ca-cavchca2-container w-full">
    <x-head-title>{{ 'Phiếu chi' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Phiếu chi</h2>
            <p class="text-sm text-gray-600">CAVchCA2 — menu 04.10.05 · Tiền mặt</p>
        </div>
    </x-slot>

    <div class="mt-4 flex flex-wrap items-end gap-3">
        <div class="w-full max-w-xs">
            <label class="block text-xs font-medium text-gray-600">Mã khách hàng</label>
            <input type="text" wire:model.live.debounce.300ms="pMa_kh" placeholder="Mã KH"
                class="mt-1 w-full rounded-md border-gray-300 py-2 pl-3 text-sm shadow-sm" />
        </div>
        <div class="w-full max-w-md">
            <label class="block text-xs font-medium text-gray-600">Tìm kiếm</label>
            <input type="text" wire:model.live.debounce.300ms="pSearch" placeholder="Số CT, mã KH, diễn giải..."
                class="mt-1 w-full rounded-md border-gray-300 py-2 pl-3 pr-10 text-sm shadow-sm" />
        </div>
        <div class="flex items-center gap-2">
            <button type="button" class="rounded-md bg-blue-600 px-3 py-2 text-sm text-white hover:bg-blue-700"
                wire:click="submit">Tìm</button>
            <a href="{{ simbaroute('ca.vch.cavchca2.create') }}"
                class="rounded-md border border-gray-300 px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Thêm mới</a>
        </div>
        <span class="ml-auto text-xs text-gray-500">{{ $total }} kết quả</span>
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
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã KH</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Tên khách hàng</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Diễn giải</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">TK có</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Tổng tiền</th>
                    <th class="border-b border-gray-200 px-3 py-2"></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="cursor-pointer hover:bg-sky-50 {{ $selectedSttRec === $item->stt_rec ? 'bg-sky-50' : '' }}"
                        wire:key="cavchca2-{{ $item->stt_rec }}" wire:click="selectVoucher('{{ $item->stt_rec }}')">
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->so_ct }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->ngay_ct }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_kh }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->ten_kh }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->dien_giai }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->tk_co }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $item->t_tien, 0) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2">
                            <a href="{{ simbaroute('ca.vch.cavchca2.edit', $item->stt_rec) }}"
                                class="rounded bg-yellow-100 px-2 py-1 text-xs text-yellow-700 hover:bg-yellow-200">Sửa</a>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="px-3 py-8 text-center text-gray-500">Không có phiếu chi nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-3 py-2 text-left font-medium text-gray-500">#</th>
                    <th class="px-3 py-2 text-left font-medium text-gray-500">TK</th>
                    <th class="px-3 py-2 text-left font-medium text-gray-500">Tên tài khoản</th>
                    <th class="px-3 py-2 text-left font-medium text-gray-500">Mã KH</th>
                    <th class="px-3 py-2 text-left font-medium text-gray-500">Tên khách hàng</th>
                    <th class="px-3 py-2 text-left font-medium text-gray-500">Diễn giải</th>
                    <th class="px-3 py-2 text-left font-medium text-gray-500">B. phận</th>
                    <th class="px-3 py-2 text-left font-medium text-gray-500">Phí</th>
                    <th class="px-3 py-2 text-left font-medium text-gray-500">H. đồng</th>
                    <th class="px-3 py-2 text-left font-medium text-gray-500">SPCT</th>
                    <th class="px-3 py-2 text-right font-medium text-gray-500">Ps nợ VND</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($chiTiet as $ct)
                    <tr class="hover:bg-sky-50">
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $ct->tk }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $ct->ten_tk }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $ct->ma_kh }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $ct->ten_kh }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $ct->dien_giai }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $ct->ma_bp }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $ct->ma_phi }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $ct->ma_hd }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $ct->ma_spct }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $ct->ps_no, 0) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="11" class="px-3 py-6 text-center text-gray-500">Chọn một chứng từ để xem chi tiết.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
