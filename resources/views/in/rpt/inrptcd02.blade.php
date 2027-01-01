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
                <div class="grid grid-cols-3 items-center gap-4">
                    <label class="text-right text-sm text-gray-700">Mẫu báo cáo</label>
                    <div class="col-span-2">
                        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMau" placeholder="01" />
                    </div>
                </div>

                <div class="grid grid-cols-3 items-center gap-4">
                    <label class="text-right text-sm text-gray-700">Tiêu đề</label>
                    <div class="col-span-2">
                        <input type="text" class="w-full max-w-[480px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTieu_de" />
                    </div>
                </div>

                <div class="grid grid-cols-3 items-center gap-4">
                    <label class="text-right text-sm text-gray-700">Tồn</label>
                    <div class="col-span-2 flex items-center gap-4 text-sm text-gray-700">
                        <label class="inline-flex items-center gap-1">
                            <input type="radio" wire:model="pDk_Ck" value="1" class="text-blue-600" /> Đầu kỳ
                        </label>
                        <label class="inline-flex items-center gap-1">
                            <input type="radio" wire:model="pDk_Ck" value="0" class="text-blue-600" /> Cuối kỳ
                        </label>
                    </div>
                </div>

                <div class="grid grid-cols-3 items-center gap-4">
                    <label class="text-right text-sm text-gray-700">Ngày</label>
                    <div class="col-span-2">
                        <x-input-date class="w-full max-w-[160px] px-2 py-1 text-sm" wire:model="pNgay" />
                        <x-input-error for="pNgay" class="mt-1" />
                    </div>
                </div>

                <div class="grid grid-cols-3 items-center gap-4">
                    <label class="text-right text-sm text-gray-700">Mã kho</label>
                    <div class="col-span-2">
                        <livewire:catalog::component.input-indmkho wire:model="pMa_kho" />
                        <x-input-error for="pMa_kho" class="mt-1" />
                    </div>
                </div>

                <div class="grid grid-cols-3 items-center gap-4">
                    <label class="text-right text-sm text-gray-700">Mã vật tư</label>
                    <div class="col-span-2">
                        <livewire:catalog::component.input-indmvt wire:model="pMa_vt" />
                        <x-input-error for="pMa_vt" class="mt-1" />
                    </div>
                </div>

                <div class="grid grid-cols-3 items-center gap-4">
                    <label class="text-right text-sm text-gray-700">Nhóm vật tư</label>
                    <div class="col-span-2">
                        <livewire:catalog::component.input-indmnhvt wire:model="pMa_nhvt" />
                        <x-input-error for="pMa_nhvt" class="mt-1" />
                    </div>
                </div>

                <div class="grid grid-cols-3 items-center gap-4">
                    <label class="text-right text-sm text-gray-700">Mã TKVT</label>
                    <div class="col-span-2">
                        <livewire:catalog::component.input-taikhoan wire:model="pTk_vt" />
                        <x-input-error for="pTk_vt" class="mt-1" />
                    </div>
                </div>

                <div class="grid grid-cols-3 items-center gap-4">
                    <label class="text-right text-sm text-gray-700">Mã lô</label>
                    <div class="col-span-2">
                        <input class="w-full max-w-[200px] rounded-md border-gray-300 py-1 text-sm shadow-sm" wire:model="pMa_lo" />
                        <x-input-error for="pMa_lo" class="mt-1" />
                    </div>
                </div>

                {{-- Field form gốc có nhưng ảnh chưa hiện --}}
                <div class="hidden">
                    <input wire:model="pMa_vitri" />
                </div>

                <div class="grid grid-cols-3 items-center gap-4">
                    <label class="text-right text-sm text-gray-700">Đơn vị tính</label>
                    <div class="col-span-2">
                        <x-select class="w-full max-w-[200px] rounded-md border-gray-300 py-1 text-sm shadow-sm" wire:model="pDVT"
                            :options="[
                                '0' => 'Đơn vị tính kho',
                                '1' => 'Đơn vị tính mua',
                                '2' => 'Đơn vị tính bán',
                            ]" />
                        <x-input-error for="pDVT" class="mt-1" />
                    </div>
                </div>

                <div class="grid grid-cols-3 items-center gap-4">
                    <span></span>
                    <div class="col-span-2 space-y-2 text-sm text-gray-700">
                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox" wire:model="pQuaToiThieu" value="1" class="rounded text-blue-600" />
                            <span>Tồn nhỏ hơn mức tối thiểu</span>
                        </label>
                        <label class="inline-flex items-center gap-2">
                            <input type="checkbox" wire:model="pQuaToiDa" value="1" class="rounded text-blue-600" />
                            <span>Tồn lớn hơn mức tối đa</span>
                        </label>
                    </div>
                </div>

                <div class="hidden">
                    <input type="checkbox" wire:model="pNgoai_te" value="1" />
                </div>

                <div class="grid grid-cols-3 items-center gap-4 pt-1">
                    <span></span>
                    <div class="col-span-2 flex flex-wrap items-center gap-2">
                        <x-button-loading class="rounded-md bg-blue-600 px-3 py-1.5 text-sm text-white hover:bg-blue-700"
                            wire:click="submit">
                            Thực hiện
                        </x-button-loading>
                        @if ([] !== $rows)
                            <x-button-loading class="rounded-md bg-gray-700 px-3 py-1.5 text-sm text-white hover:bg-gray-800"
                                wire:click="exportCsv">
                                Xuất Excel
                            </x-button-loading>
                        @endif
                    </div>
                </div>
            </div>

            <div x-show="activeTab === 'content'" class="w-full overflow-x-auto py-2">
                @if ($errorMessage)
                    <div class="mb-3 rounded border border-red-200 bg-red-50 p-3 text-sm text-red-700">
                        {{ $errorMessage }}
                    </div>
                @endif

                @if ([] === $rows)
                    <div class="rounded border border-gray-200 bg-gray-50 p-4 text-sm text-gray-600">
                        Chưa có dữ liệu. Nhập điều kiện lọc rồi bấm Thực hiện.
                    </div>
                @else
                    <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
                        <div class="border-b border-gray-200 bg-gray-50 px-3 py-2 text-sm font-medium text-gray-700">
                            Danh sách phiếu
                        </div>
                        <div class="max-h-[calc(100vh-320px)] overflow-x-auto overflow-y-auto">
                            <table class="min-w-max text-left text-xs">
                                <thead class="sticky top-0 z-10 bg-gray-50 text-gray-500">
                                    <tr>
                                        <th class="border-b border-gray-200 px-2 py-2 text-right font-medium">#</th>
                                        @foreach ($columns as $column)
                                            <th class="border-b border-gray-200 px-2 py-2 font-medium {{ $this->isNumericColumn($column) ? 'text-right' : 'text-left' }}"
                                                title="{{ $column }}">
                                                {{ $column }}
                                            </th>
                                        @endforeach
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-100">
                                    @foreach ($rows as $index => $row)
                                        @php
                                            $isSummaryRow = in_array((string) (data_get($row, 'bold') ?? '0'), ['1', 'true'], true);
                                        @endphp
                                        <tr @class([
                                            'cursor-pointer hover:bg-sky-50',
                                            'bg-sky-50' => ($selectedRowIndex ?? null) === $index,
                                            'bg-gray-100 font-semibold text-gray-900' => $isSummaryRow,
                                        ]) wire:click="selectRow({{ $index }})">
                                            <td class="px-2 py-2 text-right tabular-nums text-gray-400">{{ $index + 1 }}</td>
                                            @foreach ($columns as $column)
                                                <td @class([
                                                    'px-2 py-2',
                                                    'text-gray-700' => !$isSummaryRow,
                                                    'text-gray-900' => $isSummaryRow,
                                                    'text-right tabular-nums' => $this->isNumericColumn($column),
                                                    'text-left' => !$this->isNumericColumn($column),
                                                ])>
                                                    {{ $this->displayValue(data_get($row, $column)) }}
                                                </td>
                                            @endforeach
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        <div class="flex items-center justify-between border-t border-gray-200 bg-gray-50 px-3 py-2 text-xs text-gray-500">
                            <span>{{ number_format(count($rows)) }} dòng dữ liệu</span>
                            <x-button-loading class="rounded-md bg-gray-700 px-2.5 py-1 text-xs text-white hover:bg-gray-800"
                                wire:click="exportCsv">
                                Xuất Excel
                            </x-button-loading>
                        </div>
                    </div>
                @endif
            </div>
        </x-slot:content>
    </x-nav-tabs>
</div>
