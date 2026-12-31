{{-- CODMBOM — Định mức sản phẩm (task 039 + 546). Menu 18.90.11.
     Ảnh SimbaERP: master-detail — "Danh mục sản phẩm" (Mã SP, Tên SP) +
     "Thông tin chung" (Mã SP, Tên SP, Ngày bắt đầu, Ngày kết thúc, Đơn giá
     lương, Ghi chú) + "Chi tiết" (Mã VT, Tên VT, Số lượng, VT chính, Thêm/Xóa);
     nút Mới/Sửa/Xoá/Thoát.
     SP asCOGetDMCoBomPH/CT, asCOInsDMCoBomPH/CT, asCOUpdDMCoBomPH,
     asCODelDMCoBomPH/CT. --}}
<div class="co-codmbom-container w-full">
    <x-head-title>{{ 'Định mức sản phẩm' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Định mức sản phẩm</h2>
            <p class="text-sm text-gray-600">CODMBOM — menu 18.90.11</p>
        </div>
    </x-slot>

    <div class="mt-4 flex flex-wrap items-center gap-3">
        <input wire:model.live.debounce.300ms="search"
            class="w-full max-w-md rounded-md border-gray-300 py-2 pl-3 pr-10 text-sm shadow-sm"
            placeholder="Tìm mã/tên sản phẩm..." />
        <span class="text-xs text-gray-500">{{ $headers->total() }} kết quả</span>
        <div class="ml-auto flex flex-wrap items-center gap-2">
            <button type="button" wire:click="openCreate"
                class="rounded-md bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">Mới</button>
            @if ($selectedMaSpct)
                <button type="button" wire:click="openEdit('{{ $selectedMaSpct }}')"
                    class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Sửa</button>
                <button type="button" wire:click="confirmDelete('{{ $selectedMaSpct }}')"
                    class="rounded-md border border-red-300 bg-white px-3 py-2 text-sm text-red-700 hover:bg-red-50">Xoá</button>
            @endif
        </div>
    </div>

    @if ($statusMessage)
        <div class="mt-3 rounded border border-green-200 bg-green-50 p-3 text-sm text-green-700">{{ $statusMessage }}</div>
    @endif
    @if ($errorMessage)
        <div class="mt-3 rounded border border-red-200 bg-red-50 p-3 text-sm text-red-700">{{ $errorMessage }}</div>
    @endif

    <div class="mt-4 grid gap-4 lg:grid-cols-2">
        <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
            <div class="border-b border-gray-200 bg-gray-50 px-3 py-2 text-sm font-medium text-gray-700">Danh mục sản phẩm</div>
            <table class="w-full text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã SP</th>
                        <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Tên sản phẩm</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($headers as $row)
                        <tr wire:click="selectBom('{{ $row->ma_spct }}')"
                            class="cursor-pointer hover:bg-sky-50 {{ $selectedMaSpct === $row->ma_spct ? 'bg-sky-100' : '' }}">
                            <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $row->ma_spct }}</td>
                            <td class="border-b border-gray-100 px-3 py-2 font-medium text-gray-900">{{ $row->ten_spct }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="2" class="px-3 py-8 text-center text-gray-500">Không có BOM.</td></tr>
                    @endforelse
                </tbody>
            </table>
            <div class="p-3">{{ $headers->links() }}</div>
        </div>

        <div class="space-y-4">
            <div class="rounded-lg border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-200 bg-gray-50 px-3 py-2 text-sm font-medium text-gray-700">Thông tin chung</div>
                <div class="grid gap-2 p-3 text-sm">
                    <div class="flex justify-between gap-3"><span class="text-gray-500">Mã sản phẩm</span><span class="font-mono">{{ $selectedMaSpct ?: '—' }}</span></div>
                    @php($selHeader = $headers->firstWhere('ma_spct', $selectedMaSpct))
                    <div class="flex justify-between gap-3"><span class="text-gray-500">Tên sản phẩm</span><span>{{ $selHeader?->ten_spct ?? '—' }}</span></div>
                    <div class="flex justify-between gap-3"><span class="text-gray-500">Ngày bắt đầu</span><span>{{ $selHeader?->ngay1 ? \Illuminate\Support\Carbon::parse($selHeader->ngay1)->format('d/m/Y') : '—' }}</span></div>
                    <div class="flex justify-between gap-3"><span class="text-gray-500">Ngày kết thúc</span><span>{{ $selHeader?->ngay2 ? \Illuminate\Support\Carbon::parse($selHeader->ngay2)->format('d/m/Y') : '—' }}</span></div>
                    <div class="flex justify-between gap-3"><span class="text-gray-500">Đơn giá lương</span><span class="tabular-nums">{{ number_format($selHeader?->don_gia_luong ?? 0, 0, ',', '.') }}</span></div>
                    <div class="flex justify-between gap-3"><span class="text-gray-500">Ghi chú</span><span>{{ $selHeader?->ghi_chu ?: '—' }}</span></div>
                </div>
            </div>

            <div class="rounded-lg border border-gray-200 bg-white shadow-sm">
                <div class="border-b border-gray-200 bg-gray-50 px-3 py-2 text-sm font-medium text-gray-700">Chi tiết vật tư {{ $selectedMaSpct }}</div>
                <table class="w-full text-sm">
                    <thead>
                        <tr>
                            <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã vật tư</th>
                            <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Tên vật tư</th>
                            <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Số lượng</th>
                            <th class="border-b border-gray-200 px-3 py-2 text-center font-medium text-gray-500">VT chính</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($details as $row)
                            <tr>
                                <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $row->ma_vt ?? '' }}</td>
                                <td class="border-b border-gray-100 px-3 py-2">{{ $row->ten_vt ?? '' }}</td>
                                <td class="border-b border-gray-100 px-3 py-2 text-right tabular-nums">{{ number_format((float) ($row->so_luong ?? 0), 2, ',', '.') }}</td>
                                <td class="border-b border-gray-100 px-3 py-2 text-center">{{ ($row->vt_chinh ?? false) ? 'x' : '' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-3 py-8 text-center text-gray-500">Chọn BOM để xem chi tiết.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @if ($showForm)
        <div class="fixed inset-0 z-50 flex items-start justify-center overflow-y-auto bg-black/40 p-6">
            <div class="w-full max-w-3xl rounded-lg border border-gray-200 bg-white p-4 shadow-xl">
                <h3 class="text-base font-semibold text-gray-900">{{ $isEditing ? 'Định mức sản phẩm [Sửa]' : 'Định mức sản phẩm [Mới]' }}</h3>
                <div class="mt-3 rounded border border-gray-200 p-3">
                    <div class="text-sm font-medium text-gray-700">Thông tin chung</div>
                    <div class="mt-3 grid gap-3 sm:grid-cols-2">
                        <label class="block text-sm">
                            <span class="text-gray-600">Mã sản phẩm</span>
                            <input type="text" wire:model="form.ma_spct" @disabled($isEditing)
                                class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                            @error('form.ma_spct') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                        </label>
                        <label class="block text-sm">
                            <span class="text-gray-600">Tên sản phẩm</span>
                            <input type="text" wire:model="form.ten_spct"
                                class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                            @error('form.ten_spct') <span class="mt-1 block text-xs text-red-600">{{ $message }}</span> @enderror
                        </label>
                        <label class="block text-sm">
                            <span class="text-gray-600">Ngày bắt đầu</span>
                            <x-catalog::input-date wire:model="form.ngay1"
                                class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm" />
                        </label>
                        <label class="block text-sm">
                            <span class="text-gray-600">Ngày kết thúc</span>
                            <x-catalog::input-date wire:model="form.ngay2"
                                class="mt-1 block w-full rounded-md border-gray-300 text-sm shadow-sm" />
                        </label>
                        <label class="block text-sm">
                            <span class="text-gray-600">Đơn giá lương</span>
                            <input type="number" step="0.0001" wire:model="form.don_gia_luong"
                                class="mt-1 w-full rounded-md border-gray-300 text-right text-sm shadow-sm" />
                        </label>
                        <label class="block text-sm">
                            <span class="text-gray-600">Ghi chú</span>
                            <input type="text" wire:model="form.ghi_chu"
                                class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                        </label>
                    </div>
                </div>

                <div class="mt-3 rounded border border-gray-200 p-3">
                    <div class="text-sm font-medium text-gray-700">Chi tiết</div>
                    <div class="mt-2 flex flex-wrap items-end gap-2">
                        <label class="block text-sm">
                            <span class="text-gray-600">Mã vật tư</span>
                            <input type="text" wire:model="newMa_vt"
                                class="mt-1 w-40 rounded-md border-gray-300 text-sm shadow-sm" />
                        </label>
                        <label class="block text-sm">
                            <span class="text-gray-600">Số lượng</span>
                            <input type="number" step="0.01" wire:model="newSo_luong"
                                class="mt-1 w-24 rounded-md border-gray-300 text-right text-sm shadow-sm" />
                        </label>
                        <label class="inline-flex items-center pb-2 text-sm text-gray-700">
                            <input type="checkbox" wire:model="newVt_chinh" class="rounded border-gray-300" />
                            <span class="pl-2">Vật tư chính</span>
                        </label>
                        <button type="button" wire:click="addDetailRow"
                            class="mb-0.5 rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm text-gray-700 hover:bg-gray-50">Thêm</button>
                    </div>
                    <table class="mt-3 w-full text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="border-b border-gray-200 px-3 py-1 text-left font-medium text-gray-500">Mã vật tư</th>
                                <th class="border-b border-gray-200 px-3 py-1 text-left font-medium text-gray-500">Tên vật tư</th>
                                <th class="border-b border-gray-200 px-3 py-1 text-right font-medium text-gray-500">Số lượng</th>
                                <th class="border-b border-gray-200 px-3 py-1 text-center font-medium text-gray-500">VT chính</th>
                                <th class="border-b border-gray-200 px-3 py-1"></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($detailRows as $idx => $d)
                                <tr wire:key="bom-detail-{{ $idx }}">
                                    <td class="border-b border-gray-100 px-3 py-1 font-mono text-xs">{{ $d['ma_vt'] }}</td>
                                    <td class="border-b border-gray-100 px-3 py-1">{{ $d['ten_vt'] ?? '' }}</td>
                                    <td class="border-b border-gray-100 px-3 py-1 text-right tabular-nums">{{ number_format((float) ($d['so_luong'] ?? 0), 2, ',', '.') }}</td>
                                    <td class="border-b border-gray-100 px-3 py-1 text-center">{{ !empty($d['vt_chinh']) ? 'x' : '' }}</td>
                                    <td class="border-b border-gray-100 px-3 py-1 text-right">
                                        <button type="button" wire:click="removeDetailRow({{ $idx }})"
                                            class="rounded border border-red-300 px-2 py-0.5 text-xs text-red-700 hover:bg-red-50">Xóa</button>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="px-3 py-4 text-center text-xs text-gray-400">Chưa có vật tư chi tiết.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="mt-4 flex gap-2 border-t border-gray-100 pt-3">
                    <button type="button" wire:click="save"
                        class="rounded-md bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">Nhận</button>
                    <button type="button" wire:click="cancelForm"
                        class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Huỷ bỏ</button>
                </div>
            </div>
        </div>
    @endif

    @if ($showDeleteConfirm)
        <div class="mt-4 max-w-xl rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-800">
            <p>Xóa định mức sản phẩm <strong>{{ $deleteMaSpct }}</strong>?</p>
            <div class="mt-3 flex gap-2">
                <button type="button" wire:click="deleteItem"
                    class="rounded-md bg-red-600 px-3 py-2 text-sm font-medium text-white hover:bg-red-700">Xoá</button>
                <button type="button" wire:click="cancelDelete"
                    class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Huỷ bỏ</button>
            </div>
        </div>
    @endif
</div>
