<div>
    <x-nav-tabs default-tab="filter">
        <x-slot:nav>
            <li class="mr-2">
                <a href="#" x-on:click.prevent="activeTab = 'filter'"
                    :class="{ 'border-blue-500 text-blue-600': activeTab === 'filter', 'border-transparent hover:text-gray-600 hover:border-gray-300': activeTab !== 'filter' }"
                    class="inline-block rounded-t-lg border-b-2 p-4">
                    Điều kiện lọc
                </a>
            </li>
            <li class="mr-2">
                <a href="#" x-on:click.prevent="activeTab = 'content'"
                    :class="{ 'border-blue-500 text-blue-600': activeTab === 'content', 'border-transparent hover:text-gray-600 hover:border-gray-300': activeTab !== 'content' }"
                    class="inline-block rounded-t-lg border-b-2 p-4">
                    Kết quả
                </a>
            </li>
        </x-slot:nav>

        <x-slot:content>
            <div x-show="activeTab === 'filter'" class="space-y-3 pt-2">
                {{-- Thu tu + nhan theo anh SimbaERP `sorptbk01-bang-ke-ban-hang-loc.webp`
                     + form goc frmSORptBK01.cs (7 field VISIBLE=false trong form:
                     Trang thai, Nhom KH, P.loai VT1/2/3, Ma vi tri, Dieu khoan TT
                     -> giu hidden de payload du 28 tham so). --}}

                <div class="grid grid-cols-3 items-center gap-4">
                    <label class="text-right text-sm text-gray-700">Mẫu báo cáo</label>
                    <div class="col-span-2">
                        <input class="w-full max-w-[120px] rounded-md border-gray-300 py-1 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" wire:model="pMau" placeholder="03" />
                    </div>
                </div>

                <div class="grid grid-cols-3 items-center gap-4">
                    <label class="text-right text-sm text-gray-700">Tiêu đề</label>
                    <div class="col-span-2 rounded-md border border-gray-200 bg-gray-50 px-3 py-1.5 text-sm text-gray-700">
                        {{ $pTieu_de }}
                    </div>
                </div>

                <div class="grid grid-cols-3 items-center gap-4">
                    <label class="text-right text-sm text-gray-700">Kỳ báo cáo</label>
                    <div class="col-span-2">
                        @livewire('catalog::component.timer', key('sorptbk01-timer'))
                        <x-input-error for="pNgay1" class="mt-1" />
                        <x-input-error for="pNgay2" class="mt-1" />
                    </div>
                </div>

                <div class="grid grid-cols-3 items-center gap-4">
                    <label class="text-right text-sm text-gray-700">Chứng từ số</label>
                    <div class="col-span-2 flex items-center gap-2">
                        <input class="w-[140px] rounded-md border-gray-300 py-1 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" wire:model="pSoct1" />
                        <span class="text-sm text-gray-500">đến số</span>
                        <input class="w-[140px] rounded-md border-gray-300 py-1 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" wire:model="pSoct2" />
                    </div>
                </div>

                <div class="grid grid-cols-3 items-center gap-4">
                    <label class="text-right text-sm text-gray-700">Loại phiếu</label>
                    <div class="col-span-2">
                        {{-- form goc cboLoaiPhieu.SelectedValue = MyReportInfo.par0
                             (06.20.02 -> SO3; alias 06.20.53 -> SO4, 06.20.56 -> SO5) --}}
                        <select wire:model="pMa_ct" class="w-full max-w-[260px] rounded-md border-gray-300 py-1 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Tất cả</option>
                            @foreach ($voucherTypes as $voucherType)
                                <option value="{{ $voucherType['ma_ct'] }}">{{ $voucherType['ten_ct'] }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-3 items-center gap-4">
                    <label class="text-right text-sm text-gray-700">Mã khách hàng</label>
                    <div class="col-span-2">
                        <livewire:catalog::component.input-khachhang mode="khachhang" wire:model="pMa_kh" />
                    </div>
                </div>

                @foreach ([['P.loại KH1','pMa_plkh1'],['P.loại KH2','pMa_plkh2'],['P.loại KH3','pMa_plkh3'],['Mã hợp đồng','pMa_hd'],['Nhóm hợp đồng','pMa_nhhd'],['Mã vật tư','pMa_vt'],['Nhóm vật tư','pMa_nhvt'],['Mã bộ phận','pMa_bp'],['Mã NVKD','pMa_nvkd'],['Hình thức TT','pMa_httt'],['Mã SPCT','pMa_spct'],['Mã kho','pMa_kho'],['Mã lô','pMa_lo']] as [$label, $prop])
                    <div class="grid grid-cols-3 items-center gap-4">
                        <label class="text-right text-sm text-gray-700">{{ $label }}</label>
                        <div class="col-span-2">
                            <input class="w-full max-w-[200px] rounded-md border-gray-300 py-1 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" wire:model="{{ $prop }}" />
                        </div>
                    </div>
                @endforeach

                <div class="grid grid-cols-3 items-center gap-4">
                    <label class="text-right text-sm text-gray-700">Mã ngoại tệ</label>
                    <div class="col-span-2 flex items-center gap-4">
                        <input class="w-[120px] rounded-md border-gray-300 py-1 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" wire:model="pMa_nt" />
                        <span class="flex items-center gap-3 text-sm text-gray-700">
                            <label class="inline-flex items-center gap-1"><input type="radio" wire:model.live="pLoaiNt" value="VND" class="text-blue-600" /> VND</label>
                            <label class="inline-flex items-center gap-1"><input type="radio" wire:model.live="pLoaiNt" value="NT" class="text-blue-600" /> Ngoại tệ</label>
                        </span>
                    </div>
                </div>

                {{-- 7 field VISIBLE=false trong form goc -> hidden, payload du 28 tham so. --}}
                <div class="hidden">
                    <input wire:model="pTrang_thai" />
                    <input wire:model="pMa_nhkh" />
                    <input wire:model="pMa_plvt1" />
                    <input wire:model="pMa_plvt2" />
                    <input wire:model="pMa_plvt3" />
                    <input wire:model="pMa_vitri" />
                    <input wire:model="pMa_dktt" />
                </div>

                <div class="grid grid-cols-3 items-center gap-4 pt-1">
                    <span></span>
                    <div class="col-span-2 flex flex-wrap items-center gap-2">
                        <x-button-loading
                            class="rounded-md bg-blue-600 px-3 py-1.5 text-sm text-white hover:bg-blue-700"
                            wire:click="submit">
                            Thực hiện
                        </x-button-loading>
                        @if ($hasData)
                            <x-button-loading
                                class="rounded-md bg-gray-700 px-3 py-1.5 text-sm text-white hover:bg-gray-800"
                                wire:click="exportCsv">
                                Xuất Excel
                            </x-button-loading>
                        @endif
                    </div>
                </div>
            </div>

            <div x-show="activeTab === 'content'"
                x-data="sorptbk01Report(@js($editUrlTemplate))"
                @sorptbk01-report-loaded.window="onLoaded($event.detail)"
                @sorptbk01-voucher-deleted.window="onDeleted($event.detail)"
                class="w-full overflow-x-auto py-2">
                @if ($errorMessage)
                    <div class="mb-3 rounded border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                        {{ $errorMessage }}
                    </div>
                @endif

                <div x-show="!loaded" class="rounded border border-gray-200 bg-gray-50 p-4 text-sm text-gray-600">
                    Chưa có dữ liệu. Nhập điều kiện lọc rồi bấm Thực hiện.
                </div>

                <div x-show="loaded" class="space-y-4">
                    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                        <div class="border-b border-gray-200 bg-gray-50 px-3 py-2 text-sm font-medium text-gray-700">
                            Danh sách phiếu
                        </div>
                        <div class="max-h-[calc(100vh-300px)] overflow-y-auto">
                            <table class="min-w-max text-left text-xs">
                                <thead class="sticky top-0 z-10 bg-gray-50 text-gray-500">
                                    <tr>
                                        <th class="border-b border-gray-200 px-2 py-2 text-right font-medium">#</th>
                                        <template x-for="column in phieuColumns" :key="column.key">
                                            <th :class="column.class" class="border-b border-gray-200 px-2 py-2 font-medium" x-text="column.label"></th>
                                        </template>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    <template x-for="(phieu, index) in phieuRows" :key="phieu.stt_rec">
                                        <tr @click="selectPhieu(index)"
                                            :class="selectedIndex === index ? 'bg-sky-50' : 'cursor-pointer hover:bg-sky-50'">
                                            <td class="px-2 py-2 text-right tabular-nums text-gray-400" x-text="index + 1"></td>
                                            <template x-for="(cell, ci) in phieu.cells" :key="ci">
                                                <td :class="[phieuColumns[ci].class, cell.c]" class="px-2 py-2" x-text="cell.v"></td>
                                            </template>
                                        </tr>
                                    </template>
                                </tbody>
                            </table>
                        </div>
                        <div class="flex items-center justify-between border-t border-gray-200 bg-gray-50 px-3 py-2 text-xs text-gray-500">
                            <span x-text="phieuRows.length.toLocaleString('vi-VN') + ' phiếu'"></span>
                            <x-button-loading
                                class="rounded-md bg-gray-700 px-2.5 py-1 text-xs text-white hover:bg-gray-800"
                                wire:click="exportCsv">
                                Xuất Excel
                            </x-button-loading>
                        </div>
                    </div>

                    <template x-if="selectedPhieu">
                        <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                            <div class="flex items-center justify-between border-b border-gray-200 bg-gray-50 px-3 py-2">
                                <span class="text-sm font-medium text-gray-700" x-text="'Chi tiết phiếu #' + ((selectedIndex ?? 0) + 1)"></span>
                                <span class="font-mono text-xs text-gray-500" x-text="selectedPhieu.so_ct"></span>
                            </div>
                            <template x-if="chiTietFiltered.length > 0">
                                <div>
                                    <div class="max-h-[calc(100vh-420px)] overflow-y-auto">
                                        <table class="min-w-max text-left text-xs">
                                            <thead class="sticky top-0 z-10 bg-gray-50 text-gray-500">
                                                <tr>
                                                    <th class="border-b border-gray-200 px-2 py-2 text-right font-medium">#</th>
                                                    <template x-for="column in chiTietColumns" :key="column.key">
                                                        <th :class="column.class" class="border-b border-gray-200 px-2 py-2 font-medium" x-text="column.label"></th>
                                                    </template>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-gray-100">
                                                <template x-for="(chiTiet, index) in chiTietFiltered" :key="chiTiet.stt_rec + '-' + index">
                                                    <tr class="hover:bg-sky-50">
                                                        <td class="px-2 py-2 text-right tabular-nums text-gray-400" x-text="index + 1"></td>
                                                        <template x-for="(cell, ci) in chiTiet.cells" :key="ci">
                                                            <td :class="[chiTietColumns[ci].class, cell.c]" class="px-2 py-2" x-text="cell.v"></td>
                                                        </template>
                                                    </tr>
                                                </template>
                                            </tbody>
                                        </table>
                                    </div>
                                    <div class="flex items-center justify-between border-t border-gray-200 bg-gray-50 px-3 py-2 text-xs text-gray-500">
                                        <span x-text="chiTietFiltered.length.toLocaleString('vi-VN') + ' dòng chi tiết'"></span>
                                        <template x-if="selectedPhieu.ma_ct === 'SO3' && selectedPhieu.stt_rec">
                                            <div class="flex items-center gap-2">
                                                <a :href="editUrlFor(selectedPhieu)"
                                                    class="rounded bg-yellow-100 px-2 py-1 text-xs text-yellow-700 hover:bg-yellow-200">
                                                    Sửa
                                                </a>
                                                <button type="button"
                                                    @click="confirmDelete(selectedPhieu)"
                                                    class="rounded bg-red-100 px-2 py-1 text-xs text-red-700 hover:bg-red-200">
                                                    Xóa
                                                </button>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </template>
                            <template x-if="chiTietFiltered.length === 0">
                                <div class="p-4 text-sm text-gray-600">Phiếu không có chi tiết.</div>
                            </template>
                        </div>
                    </template>

                    <template x-if="!selectedPhieu">
                        <div class="rounded border border-gray-200 bg-gray-50 p-4 text-sm text-gray-600">
                            Chọn một phiếu ở bảng trên để xem chi tiết.
                        </div>
                    </template>
                </div>
            </div>
        </x-slot:content>
    </x-nav-tabs>
</div>

@once
@push('scripts')
<script>
    (function () {
        if (typeof window.sorptbk01Report !== 'undefined') {
            return;
        }

        window.sorptbk01Report = function (editUrlTemplate) {
            return {
                loaded: false,
                phieuColumns: [],
                chiTietColumns: [],
                phieuRows: [],
                chiTietRows: [],
                selectedIndex: null,
                selectedPhieu: null,
                chiTietFiltered: [],
                editUrlTemplate: editUrlTemplate || '#',

                onLoaded(detail) {
                    this.phieuColumns = detail.phieuColumns || [];
                    this.chiTietColumns = detail.chiTietColumns || [];
                    this.phieuRows = detail.phieu || [];
                    this.chiTietRows = detail.chiTiet || [];
                    this.loaded = this.phieuRows.length > 0;
                    this.selectPhieu(this.loaded ? 0 : null);
                },

                onDeleted(detail) {
                    const sttRec = detail.sttRec;
                    this.phieuRows = this.phieuRows.filter((row) => row.stt_rec !== sttRec);
                    this.chiTietRows = this.chiTietRows.filter((row) => row.stt_rec !== sttRec);
                    this.loaded = this.phieuRows.length > 0;
                    this.selectPhieu(this.loaded ? 0 : null);
                },

                selectPhieu(index) {
                    if (index === null || !this.phieuRows[index]) {
                        this.selectedIndex = null;
                        this.selectedPhieu = null;
                        this.chiTietFiltered = [];

                        return;
                    }

                    this.selectedIndex = index;
                    this.selectedPhieu = this.phieuRows[index];
                    const sttRec = this.selectedPhieu.stt_rec;
                    this.chiTietFiltered = this.chiTietRows.filter((row) => row.stt_rec === sttRec);
                },

                editUrlFor(phieu) {
                    if (!phieu || !phieu.stt_rec) {
                        return '#';
                    }

                    return this.editUrlTemplate.replace('__STT_REC__', encodeURIComponent(phieu.stt_rec));
                },

                confirmDelete(phieu) {
                    if (!confirm('Bạn có chắc chắn muốn xóa chứng từ ' + phieu.so_ct + '?')) {
                        return;
                    }

                    this.$wire.deleteVoucher(phieu.stt_rec);
                },
            };
        };
    })();
</script>
@endpush
@endonce
