@props([
    'rows'      => [],
    'module'    => 'PO',
    'createUrl' => null,
    'editUrl'   => 'po.dict.ardmkh.edit',
    'emptyMsg'  => 'Không tìm thấy đối tượng nào.',
    'showRenameModal' => false,
    'renameOldMa'     => '',
    'renameNewMa'     => '',
    'renameError'     => null,
])

@php
    $rowsJson = json_encode($rows, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_AMP | JSON_HEX_QUOT);
    $editUrlTemplate = simbaroute($editUrl, ['id' => '__MA_KH__']);
    $placeholder = match ($module) {
        'SO' => 'Tìm theo mã, tên, địa chỉ, điện thoại...',
        'CA' => 'Tìm theo mã, tên, địa chỉ, điện thoại, mã số thuế...',
        default => 'Tìm theo mã, tên, địa chỉ, điện thoại, mã số thuế...',
    };
    $createLabel = match ($module) {
        'SO' => '+ Thêm khách hàng',
        'CA' => '+ Thêm nhân viên',
        default => '+ Thêm nhà cung cấp',
    };
@endphp

<div class="ardmkh-list-container w-full"
     x-data="ardmkhListComponent(@js($editUrlTemplate))"
     x-init="initComponent($refs.payload)">
    <script type="application/json" x-ref="payload">{!! $rowsJson !!}</script>

    {{-- Thông báo redirect từ form edit (vd: đối tượng không còn thuộc module này).
         Nhận từ 2 nguồn: session flash và query string ?error= (do form không
         redirect được trong mount — xem ArdmkhForm::handleNotFound()). --}}
    @php
        $listError = session('error') ?: request()->query('error');
    @endphp
    @if ($listError)
        <div class="mb-4 mt-4 flex items-start justify-between gap-3 rounded border border-red-400 bg-red-100 px-4 py-2 text-xs text-red-700">
            <span>{{ $listError }}</span>
            <button type="button" onclick="this.parentElement.remove()"
                class="shrink-0 rounded px-1 text-red-500 hover:text-red-700" aria-label="Đóng">&times;</button>
        </div>
    @endif
    @if (session()->has('success'))
        <div class="mb-4 mt-4 flex items-start justify-between gap-3 rounded border border-green-400 bg-green-100 px-4 py-2 text-xs text-green-700">
            <span>{{ session('success') }}</span>
            <button type="button" onclick="this.parentElement.remove()"
                class="shrink-0 rounded px-1 text-green-600 hover:text-green-800" aria-label="Đóng">&times;</button>
        </div>
    @endif
    <div class="mt-4 flex flex-wrap items-center gap-4">
        <div class="relative w-full max-w-md">
            <input type="text" x-model="search" @input.debounce.150ms="onSearch()"
                placeholder="{{ $placeholder }}"
                class="w-full rounded-md border-gray-300 py-2 pl-3 pr-10 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" />
            <button type="button" x-show="search.length > 0" @click="clearSearch()"
                class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-gray-400 hover:text-gray-600"
                style="display: none;">Xóa</button>
        </div>
        <span class="text-xs text-gray-500" x-text="resultLabel"></span>
    </div>

    <div class="mb-3 flex justify-end">
        @if ($createUrl)
            <a href="{{ $createUrl }}" class="rounded-md bg-blue-600 px-4 py-2 text-sm text-white hover:bg-blue-700">{{ $createLabel }}</a>
        @endif
    </div>

    <div class="mt-4 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">#</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">
                        @if ($module === 'CA') Mã NV @elseif ($module === 'SO') Mã KH @else Mã NCC @endif
                    </th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">
                        @if ($module === 'CA') Tên nhân viên @elseif ($module === 'SO') Tên khách hàng @else Tên nhà cung cấp @endif
                    </th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Mã số thuế</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Địa chỉ</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">ĐT</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Fax</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Email</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Websites</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Người GD</th>
                    @if ($module !== 'CA')
                        <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">
                            @if ($module === 'SO') Nhóm KH @else HTTT mua @endif
                        </th>
                    @endif
                    <th class="border-b border-gray-200 px-3 py-2 text-right font-medium text-gray-500">Thao tác</th>
                </tr>
            </thead>
            <tbody>
                <template x-for="(row, index) in filtered" :key="row.ma_kh">
                    <tr class="hover:bg-sky-50">
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-500" x-text="index + 1"></td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs" x-text="row.ma_kh"></td>
                        <td class="border-b border-gray-100 px-3 py-2"><span class="font-medium text-gray-900" x-text="row.ten_kh"></span></td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600" x-text="row.ma_so_thue"></td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600" x-text="truncate(row.dia_chi, 40)"></td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600" x-text="row.tel"></td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600" x-text="row.fax"></td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600" x-text="row.email"></td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600" x-text="row.home_page"></td>
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-600" x-text="row.nguoi_gd"></td>
                        @if ($module !== 'CA')
                            <td class="border-b border-gray-100 px-3 py-2 text-gray-600" x-text="row.{{ $module === 'SO' ? 'ma_nhkh' : 'ma_httt_po' }}"></td>
                        @endif
                        <td class="border-b border-gray-100 px-3 py-2 text-right">
                            <div class="flex justify-end gap-2">
                                <a :href="editUrlFor(row)" class="rounded bg-yellow-100 px-2 py-1 text-xs text-yellow-700 hover:bg-yellow-200">Sửa</a>
                                {{-- Không dùng :wire:confirm: Livewire coi wire:confirm là biểu thức
                                     JS và generateEvaluatorFromString() fail với chuỗi nối
                                     ('Unexpected string'). Dùng confirm() của Alpine thay thế —
                                     nội dung xác nhận vẫn động theo row. --}}
                                <button type="button"
                                    @click="if (confirm('Bạn có chắc chắn muốn xóa ' + row.ten_kh + ' (' + row.ma_kh + ')?')) $wire.deleteDoiTuong(row.ma_kh)"
                                    class="rounded bg-red-100 px-2 py-1 text-xs text-red-700 hover:bg-red-200">Xóa</button>
                                <button type="button"
                                    @click="$wire.openRename(row.ma_kh)"
                                    class="rounded bg-sky-100 px-2 py-1 text-xs text-sky-700 hover:bg-sky-200">Đổi mã</button>
                            </div>
                        </td>
                    </tr>
                </template>
                <template x-if="filtered.length === 0">
                    <tr><td colspan="{{ $module === 'CA' ? 12 : 13 }}" class="px-3 py-8 text-center text-gray-500">{{ $emptyMsg }}</td></tr>
                </template>
            </tbody>
        </table>
    </div>

    {{-- Đổi mã (Doi ma / Change code) — theo ảnh SimbaERP ardmkh-doi-ma.webp. --}}
    @if ($showRenameModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-black/40">
            <div class="w-full max-w-md rounded-lg border border-gray-200 bg-white p-4 shadow-xl">
                <h3 class="text-base font-semibold text-gray-900">Doi ma / Change code</h3>
                @if ($renameError ?? null)
                    <div class="mt-2 rounded border border-red-200 bg-red-50 p-2 text-xs text-red-700">{{ $renameError }}</div>
                @endif
                <div class="mt-3 grid gap-2">
                    <label class="block text-sm">
                        <span class="text-gray-600">Mã cũ</span>
                        <input type="text" value="{{ $renameOldMa ?? '' }}" disabled
                            class="mt-1 w-full rounded-md border-gray-300 bg-gray-50 text-sm shadow-sm" />
                    </label>
                    <label class="block text-sm">
                        <span class="text-gray-600">Mã mới</span>
                        <input type="text" wire:model="renameNewMa"
                            class="mt-1 w-full rounded-md border-gray-300 text-sm shadow-sm" />
                    </label>
                </div>
                <div class="mt-4 flex gap-2 border-t border-gray-100 pt-3">
                    <button type="button" wire:click="submitRename"
                        class="rounded-md bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">Nhận</button>
                    <button type="button" wire:click="closeRename"
                        class="rounded-md border border-gray-300 bg-white px-3 py-2 text-sm text-gray-700 hover:bg-gray-50">Huỷ</button>
                </div>
            </div>
        </div>
    @endif

</div>

@once
@push('scripts')
<script>
    (function () {
        if (typeof window.ardmkhListComponent !== 'undefined') {
            return;
        }

        window.ardmkhListComponent = function (editUrlTemplate) {
            return {
                rows: [],
                editUrlTemplate: editUrlTemplate || '#',
                search: '',
                filtered: [],
                resultLabel: '0 kết quả',
                
                initComponent(payloadEl) {
                    const rows = JSON.parse((payloadEl && payloadEl.textContent) ? payloadEl.textContent : '[]');
                    this.rows = Array.isArray(rows) ? rows : [];
                    this.recompute();
                },

                onSearch() {
                    this.recompute();
                },

                clearSearch() {
                    this.search = '';
                    this.onSearch();
                },


                recompute() {
                    const needle = window.PortalSearch.normalize(this.search);
                    this.filtered = !needle
                        ? this.rows.slice()
                        : this.rows.filter((row) => {
                            const haystack = [
                                row.ma_kh, row.ten_kh, row.dia_chi,
                                row.tel, row.ma_so_thue, row.nguoi_gd,
                                row.fax, row.email, row.home_page,
                            ].map((v) => window.PortalSearch.normalize(v || '')).join(' ');
                            return window.PortalSearch.matchesSubsequence(haystack, needle);
                        });

                    const total = this.rows.length;
                    this.resultLabel = this.filtered.length === total
                        ? total + ' kết quả'
                        : this.filtered.length + ' / ' + total + ' kết quả';
                },

                truncate(value, max) {
                    const v = String(value || '');
                    return v.length > max ? v.slice(0, max - 1) + '…' : v;
                },

                editUrlFor(row) {
                    if (!row || !row.ma_kh) return '#';
                    return this.editUrlTemplate.replace('__MA_KH__', encodeURIComponent(row.ma_kh));
                },
            };
        };
    })();
</script>
@endpush
@endonce
