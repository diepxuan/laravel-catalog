<div class="po-vchpo1-container w-full">
    <x-head-title>{{ 'Đơn đặt hàng mua' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Đơn đặt hàng mua</h2>
            <p class="text-sm text-gray-600">POVchPO1 — menu 10.10.05</p>
        </div>
    </x-slot>

    <div class="mt-4 flex items-center gap-4">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Tìm theo số CT, mã NCC, diễn giải..."
            class="w-full max-w-md rounded-md border-gray-300 py-2 pl-3 pr-10 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" />
        <span class="text-xs text-gray-500">{{ $total }} kết quả</span>
        <button type="button" wire:click="toggleFilter"
            class="ml-auto rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Tìm kiếm</button>
    </div>

    @if ($showFilter)
        <div class="mt-3 rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
            <div class="flex items-center justify-between border-b border-gray-100 pb-2">
                <h3 class="text-sm font-semibold text-gray-700">Tìm kiếm</h3>
                <button type="button" wire:click="toggleFilter" class="text-xs text-gray-500 hover:text-gray-700">Đóng</button>
            </div>

            <div class="mt-3 text-xs font-semibold uppercase tracking-wide text-gray-500">Thông tin chung</div>
            <div class="mt-2 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <label class="block text-sm">
                    <span class="text-gray-600">Chứng từ ngày</span>
                    <div class="mt-1 flex items-center gap-2">
                        <input type="date" wire:model="pNgayCt1" class="w-full rounded-md border-gray-300 text-sm shadow-sm" />
                        <span class="text-xs text-gray-500">đến ngày</span>
                        <input type="date" wire:model="pNgayCt2" class="w-full rounded-md border-gray-300 text-sm shadow-sm" />
                    </div>
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Chứng từ số</span>
                    <div class="mt-1 flex items-center gap-2">
                        <input type="text" wire:model="pSoCt1" class="w-full rounded-md border-gray-300 text-sm shadow-sm" />
                        <span class="text-xs text-gray-500">đến số</span>
                        <input type="text" wire:model="pSoCt2" class="w-full rounded-md border-gray-300 text-sm shadow-sm" />
                    </div>
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Số tiền từ</span>
                    <div class="mt-1 flex items-center gap-2">
                        <input type="number" step="0.01" wire:model="pSoTien1" class="w-full rounded-md border-gray-300 text-sm shadow-sm" />
                        <span class="text-xs text-gray-500">đến</span>
                        <input type="number" step="0.01" wire:model="pSoTien2" class="w-full rounded-md border-gray-300 text-sm shadow-sm" />
                    </div>
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Mã khách hàng</span>
                    <input type="text" wire:model="pMaKh" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Người giao dịch</span>
                    <input type="text" wire:model="pNguoiGd" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm sm:col-span-2">
                    <span class="text-gray-600">Diễn giải</span>
                    <input type="text" wire:model="pDienGiai" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
            </div>

            <div class="mt-4 text-xs font-semibold uppercase tracking-wide text-gray-500">Thông tin chi tiết</div>
            <div class="mt-2 grid gap-3 sm:grid-cols-2 lg:grid-cols-4">
                <label class="block text-sm">
                    <span class="text-gray-600">Mã kho</span>
                    <input type="text" wire:model="pMaKho" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Mã hàng</span>
                    <input type="text" wire:model="pMaVt" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Hợp đồng</span>
                    <input type="text" wire:model="pMaHd" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Bộ phận</span>
                    <input type="text" wire:model="pMaBp" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Mã phí</span>
                    <input type="text" wire:model="pMaPhi" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Mã SPCT</span>
                    <input type="text" wire:model="pMaSpct" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
                <label class="block text-sm">
                    <span class="text-gray-600">Số phiếu ĐN</span>
                    <input type="text" wire:model="pSoPdn" class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                </label>
            </div>

            <div class="mt-4 flex flex-wrap gap-2">
                <button type="button" wire:click="applyFilter"
                    class="rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">Nhận</button>
                <button type="button" wire:click="clearFilter"
                    class="rounded-md border border-gray-300 bg-white px-4 py-2 text-sm text-gray-700 hover:bg-gray-50">Xoá điều kiện</button>
            </div>
        </div>
    @endif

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
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Người GD</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Diễn giải</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Tổng tiền</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Tổng thuế</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">TT</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="cursor-pointer hover:bg-sky-50 {{ $selectedSttRec === $item->stt_rec ? 'bg-sky-50' : '' }}"
                        wire:key="povchpo1-{{ $item->stt_rec }}"
                        wire:click="selectVoucher('{{ $item->stt_rec }}')">
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->so_ct }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->ngay_ct }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->ma_kh }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->nguoi_gd }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $item->dien_giai }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $item->t_tien0, 2) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $item->t_thue, 2) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $item->t_tt, 2) }}</td>
                    </tr>
                @empty
                    <tr><td colspan="9" class="px-3 py-8 text-center text-gray-500">Không tìm thấy đơn đặt hàng mua nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <div class="border-b border-gray-200 bg-gray-50 px-3 py-2 text-sm font-semibold text-gray-700">
            Chi tiết đơn đặt hàng
        </div>
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-3 py-2 text-left font-medium text-gray-500">#</th>
                    <th class="px-3 py-2 text-left font-medium text-gray-500">Mã hàng</th>
                    <th class="px-3 py-2 text-left font-medium text-gray-500">Tên hàng</th>
                    <th class="px-3 py-2 text-left font-medium text-gray-500">Đvt</th>
                    <th class="px-3 py-2 text-left font-medium text-gray-500">Kho</th>
                    <th class="px-3 py-2 text-left font-medium text-gray-500">Vị trí</th>
                    <th class="px-3 py-2 text-right font-medium text-gray-500">Tồn</th>
                    <th class="px-3 py-2 text-right font-medium text-gray-500">Số lượng</th>
                    <th class="px-3 py-2 text-right font-medium text-gray-500">Đơn giá VND</th>
                    <th class="px-3 py-2 text-right font-medium text-gray-500">Thành tiền VND</th>
                    <th class="px-3 py-2 text-right font-medium text-gray-500">%VAT</th>
                    <th class="px-3 py-2 text-right font-medium text-gray-500">VAT VND</th>
                    <th class="px-3 py-2 text-left font-medium text-gray-500">Bộ phận</th>
                    <th class="px-3 py-2 text-left font-medium text-gray-500">Phí</th>
                    <th class="px-3 py-2 text-left font-medium text-gray-500">SPCT</th>
                    <th class="px-3 py-2 text-left font-medium text-gray-500">Lô</th>
                    <th class="px-3 py-2 text-left font-medium text-gray-500">Hợp đồng</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($chiTiet as $ct)
                    <tr class="hover:bg-sky-50">
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $ct->ma_vt }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-medium text-gray-900">{{ $ct->ten_vt }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $ct->dvt }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $ct->ma_kho }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $ct->ma_vitri }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ $ct->ton_kho }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ $ct->so_luong }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $ct->gia0, 2) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $ct->tien0, 2) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ $ct->ts_gtgt }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) $ct->thue_gtgt, 2) }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $ct->ma_bp }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $ct->ma_phi }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $ct->ma_spct }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $ct->ma_lo }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $ct->ma_hd }}</td>
                    </tr>
                @empty
                    <tr><td colspan="17" class="px-3 py-6 text-center text-gray-500">Chọn một chứng từ để xem chi tiết.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
