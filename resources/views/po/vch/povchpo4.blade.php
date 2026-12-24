<div class="po-vchpo4-container w-full">
    <x-head-title>{{ 'Phiếu chi phí mua hàng' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Phiếu chi phí mua hàng</h2>
            <p class="text-sm text-gray-600">POVchPO4 — menu 10.10.20</p>
        </div>
    </x-slot>

    <div class="mt-4 flex flex-wrap items-end gap-3">
        <div class="w-full max-w-xs">
            <label class="block text-xs font-medium text-gray-600">Mã nhà cung cấp</label>
            <input type="text" wire:model.live.debounce.300ms="pMa_kh" placeholder="Mã NCC"
                class="mt-1 w-full rounded-md border-gray-300 py-2 pl-3 text-sm shadow-sm" />
        </div>
        <div class="w-full max-w-md">
            <label class="block text-xs font-medium text-gray-600">Tìm kiếm</label>
            <input type="text" wire:model.live.debounce.300ms="pSearch" placeholder="Số CT, số HĐ, mã NCC..."
                class="mt-1 w-full rounded-md border-gray-300 py-2 pl-3 pr-10 text-sm shadow-sm" />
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
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã NCC</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Tên NCC</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Diễn giải</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Tiền</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Thuế</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Tổng TT</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="cursor-pointer hover:bg-sky-50 {{ $selectedSttRec === $item->stt_rec ? 'bg-sky-50' : '' }}"
                        wire:key="povchpo4-{{ $item->stt_rec }}-{{ $item->stt_rec0 ?? '' }}"
                        wire:click="selectVoucher('{{ $item->stt_rec }}')">
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->so_ct }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->ngay_ct }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_kh }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-medium text-gray-900">{{ $item->ten_kh }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->dien_giai }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $item->t_tien, 2) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $item->t_thue, 2) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $item->t_tt, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="px-3 py-8 text-center text-gray-500">Không tìm thấy phiếu chi phí mua hàng nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 bg-gray-50 px-3 py-2 text-sm font-semibold text-gray-700">Chi tiết phiếu chi phí</div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-3 py-2 text-left font-medium text-gray-500">#</th>
                    <th class="px-3 py-2 text-left font-medium text-gray-500">Mã VT</th>
                    <th class="px-3 py-2 text-left font-medium text-gray-500">Tên vật tư</th>
                    <th class="px-3 py-2 text-left font-medium text-gray-500">ĐVT</th>
                    <th class="px-3 py-2 text-right font-medium text-gray-500">Số lượng</th>
                    <th class="px-3 py-2 text-right font-medium text-gray-500">Thành tiền</th>
                    <th class="px-3 py-2 text-right font-medium text-gray-500">Chi phí</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($chiTiet as $ct)
                    <tr class="hover:bg-sky-50">
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $ct->ma_vt }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-medium text-gray-900">{{ $ct->ten_vt }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $ct->dvt }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ $ct->so_luong }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $ct->tien0, 2) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $ct->cp, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-3 py-6 text-center text-gray-500">Chọn một chứng từ để xem chi tiết.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
