@props([
    'disabled' => false,
    'class' => '',
    'placeholder' => 'Nhập mã tài khoản...',
    'filter' => '',
    'multiple' => false,
])

@php
    // Parse "key=value" filter expressions from Simba's LookupWhereCondition (e.g. "tk_cn=1").
    $parsedFilters = [];
    foreach (explode(' ', trim((string) $filter)) as $part) {
        if ('' === $part) {
            continue;
        }
        if (str_contains($part, '=')) {
            [$key, $value] = explode('=', $part, 2);
            $parsedFilters[trim($key)] = trim($value);
        }
    }
@endphp

<div class="relative" x-data="tkInputComponent(@js($glDmTks), @js($pTk ?: $value), @js($parsedFilters), @js((bool) $multiple))"
    x-init="initComponent()" @click.outside="showDropdown = false" @keydown.escape.window="showDropdown = false">

    <!-- Chips (chỉ ở chế độ multiple) + Input field -->
    <div @class([
        // Chieu cao co dinh 30px (= input single) de khong vo layout so voi
        // cac field khac. Chips wrap xuong dong khi qua nhieu -> min-h giu san.
        'flex min-h-[30px] flex-wrap items-center gap-1 rounded-md border border-gray-300 bg-white px-1 py-0 shadow-sm focus-within:border-indigo-500 focus-within:ring-1 focus-within:ring-indigo-500' => $multiple,
        'relative' => !$multiple,
    ])>
        <template x-if="isMultiple">
            <template x-for="code in selectedCodes" :key="code">
                <span class="inline-flex h-[22px] items-center gap-1 rounded bg-indigo-50 px-1.5 font-mono text-xs font-medium leading-none text-indigo-700">
                    <span x-text="code"></span>
                    <button type="button" @click.prevent="removeCode(code)"
                        class="text-indigo-500 hover:text-indigo-800" title="Bỏ chọn">&times;</button>
                </span>
            </template>
        </template>

        <div class="relative flex-1">
            <input {{ $disabled ? 'disabled' : '' }} type="text" placeholder="{{ $placeholder }}" x-model="search"
                @focus="openDropdown()" @click="openDropdown()" @change="commitSearch()"
                @keydown="handleKeydown($event)"
                class="{{ $multiple ? 'block h-[28px] w-full min-w-[100px] flex-1 rounded-none border-0 bg-transparent px-1 pr-8 text-sm leading-5 focus:ring-0' : $class . ' block w-full rounded-md border-gray-300 py-1 pr-8 text-sm shadow-sm focus:border-indigo-500 focus:ring-indigo-500' }}"
                role="combobox" aria-expanded="false" aria-haspopup="listbox" aria-autocomplete="list" />

            <!-- Search icon -->
            <div class="pointer-events-none absolute inset-y-0 right-0 flex items-center pr-2">
                <svg class="h-4 w-4 text-gray-400" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                    stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                </svg>
            </div>
        </div>
    </div>

    <!-- Dropdown -->
    <div x-show="showDropdown" x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="transform opacity-0 scale-95" x-transition:enter-end="transform opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75" x-transition:leave-start="transform opacity-100 scale-100"
        x-transition:leave-end="transform opacity-0 scale-95"
        class="absolute z-50 mt-1 max-h-60 w-full overflow-auto rounded-md border border-gray-200 bg-white shadow-lg"
        style="display: none;" role="listbox" aria-label="Danh sách tài khoản">

        <template x-if="filtered.length > 0">
            <ul class="py-1">
                <template x-for="(acc, index) in filtered">
                    <li>
                        <a href="#" @mousedown.prevent="selectAccount(acc)" @click.prevent @keydown.enter="selectAccount(acc)"
                            @mouseenter="highlightedIndex = index"
                            :class="{
                                'bg-indigo-50': highlightedIndex === index,
                                'hover:bg-gray-50': highlightedIndex !== index
                            }"
                            class="flex items-center justify-between px-4 py-2.5 text-sm cursor-pointer outline-none focus:bg-indigo-50"
                            role="option" :aria-selected="highlightedIndex === index" :id="'option-' + index">
                            <div class="flex items-center gap-3">
                                <!-- Checkbox (chỉ multiple) -->
                                <template x-if="isMultiple">
                                    <span class="inline-flex h-4 w-4 items-center justify-center rounded border"
                                        :class="isCodeSelected(acc.tk) ? 'border-indigo-600 bg-indigo-600 text-white' : 'border-gray-300 bg-white'">
                                        <svg x-show="isCodeSelected(acc.tk)" class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                        </svg>
                                    </span>
                                </template>
                                <!-- Account code badge -->
                                <span
                                    class="inline-flex items-center rounded-md bg-indigo-50 px-2 py-0.5 font-mono text-xs font-medium text-indigo-700"
                                    x-text="acc.tk"></span>
                                <!-- Account name -->
                                <span class="text-gray-700" x-text="acc.ten_tk"></span>
                            </div>
                        </a>
                    </li>
                </template>
            </ul>
            <template x-if="filtered.length >= 10">
                <div class="border-t border-gray-100 bg-gray-50 px-4 py-2">
                    <p class="text-xs text-gray-500">Hiển thị 10 kết quả đầu tiên. Vui lòng nhập cụ thể hơn...</p>
                </div>
            </template>
        </template>

        <template x-if="filtered.length === 0 && search.length > 0">
            <div class="px-4 py-8 text-center">
                <svg class="mx-auto h-10 w-10 text-gray-300" xmlns="http://www.w3.org/2000/svg" fill="none"
                    viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                </svg>
                <p class="mt-2 text-sm text-gray-500">Không tìm thấy tài khoản nào</p>
                <p class="text-xs text-gray-400">Thử tìm kiếm với từ khóa khác</p>
            </div>
        </template>
    </div>
</div>
@push('scripts')
    <script>
        (function() {
            // Guard: Only define once
            if (typeof window.tkInputComponent !== 'undefined') {
                return;
            }

            /**
             * Alpine.js component cho input tài khoản (chọn 1 hoặc nhiều).
             *
             * @param {Array}   accounts       - List of accounts [{tk, ten_tk, ...}]
             * @param {string}  initialSearch  - Initial value for the input
             * @param {Object}  filters        - Client-side filters parsed from `key=value`
             * @param {boolean} multiple       - Bật chế độ chọn nhiều (giá trị "111,112")
             * @returns {Object} Alpine component data
             */
            window.tkInputComponent = function(accounts, initialSearch = '', filters = {}, multiple = false) {
                return {
                    accounts: accounts,
                    filters: filters || {},
                    search: multiple ? '' : (initialSearch || ''),
                    showDropdown: false,
                    filtered: [],
                    highlightedIndex: -1,
                    filterTimer: null,
                    isMultiple: !!multiple,
                    selectedCodes: [],

                    /**
                     * Apply the static filters (e.g. tk_cn=1) declared by the parent form.
                     * Mirrors Simba's LookupWhereCondition so reports only show relevant accounts.
                     */
                    applyFilters(list) {
                        const filters = this.filters || {};
                        const keys = Object.keys(filters);
                        if (0 === keys.length) {
                            return list;
                        }
                        return list.filter((acc) => keys.every((k) => {
                            const expected = String(filters[k]);
                            const actual = String(acc[k] ?? '');
                            return actual === expected;
                        }));
                    },

                    initComponent() {
                        this.accounts = this.accounts.map((acc) => ({
                            ...acc,
                            _search: this.normalizeText([acc.tk, acc.ten_tk].join(' ')),
                        }));

                        if (this.isMultiple) {
                            this.selectedCodes = this.parseCodes(initialSearch);
                            this.search = '';
                        }

                        this.filtered = this.filterAccounts(this.search);

                        // Wait briefly after typing before filtering the client-side list.
                        this.$watch('search', (value) => {
                            clearTimeout(this.filterTimer);
                            this.filterTimer = setTimeout(() => {
                                this.filtered = this.filterAccounts(value);
                                this.highlightedIndex = -1; // Reset highlight khi filter thay đổi
                            }, 500);
                        });
                    },

                    /** "111, 112" -> ['111','112'] */
                    parseCodes(value) {
                        return String(value ?? '')
                            .split(',')
                            .map((c) => c.trim())
                            .filter((c) => '' !== c);
                    },

                    /** Ghi danh sách mã đã chọn về Livewire theo đúng định dạng SP (@pTk_List). */
                    syncToWire() {
                        this.$wire.set('pTk', this.selectedCodes.join(','));
                    },

                    isCodeSelected(code) {
                        return this.selectedCodes.includes(String(code));
                    },

                    toggleCode(code) {
                        const c = String(code);
                        const idx = this.selectedCodes.indexOf(c);
                        if (idx >= 0) {
                            this.selectedCodes.splice(idx, 1);
                        } else {
                            this.selectedCodes.push(c);
                        }
                        this.syncToWire();
                    },

                    removeCode(code) {
                        this.toggleCode(code);
                    },

                    normalizeText(value) {
                        return window.PortalSearch.normalize(value);
                    },

                    openDropdown() {
                        this.filtered = this.filterAccounts(this.search);
                        this.showDropdown = true;
                    },

                    commitSearch() {
                        // Multiple: ô search chỉ để tìm, KHÔNG tự chọn khi blur.
                        if (this.isMultiple) {
                            return;
                        }

                        const exact = this.accounts.find((acc) => String(acc.tk).toLowerCase() === this.search.toLowerCase());
                        if (exact) {
                            this.selectAccount(exact);
                            return;
                        }

                        const top = this.filterAccounts(this.search)[0];
                        if (top) {
                            this.selectAccount(top);
                            return;
                        }

                        this.$wire.set('pTk', this.search || null);
                    },

                    handleKeydown(event) {
                        if (!this.showDropdown) {
                            if (['ArrowDown', 'ArrowUp'].includes(event.key)) {
                                this.showDropdown = true;
                                this.highlightedIndex = 0;
                            }
                            return;
                        }

                        switch (event.key) {
                            case 'ArrowDown':
                                event.preventDefault();
                                this.highlightedIndex = Math.min(this.highlightedIndex + 1, this.filtered.length - 1);
                                this.scrollToHighlighted();
                                break;

                            case 'ArrowUp':
                                event.preventDefault();
                                this.highlightedIndex = Math.max(this.highlightedIndex - 1, 0);
                                this.scrollToHighlighted();
                                break;

                            case 'Enter':
                                event.preventDefault();
                                if (this.highlightedIndex >= 0 && this.filtered[this.highlightedIndex]) {
                                    this.selectAccount(this.filtered[this.highlightedIndex]);
                                } else {
                                    this.commitSearch();
                                    this.showDropdown = false;
                                }
                                break;

                            case 'Escape':
                                this.showDropdown = false;
                                break;
                        }
                    },

                    scrollToHighlighted() {
                        this.$nextTick(() => {
                            const el = document.getElementById('option-' + this.highlightedIndex);
                            if (el) {
                                el.scrollIntoView({ block: 'nearest' });
                            }
                        });
                    },

                    selectAccount(acc) {
                        // Multiple: giữ dropdown mở để chọn tiếp, reset ô search.
                        if (this.isMultiple) {
                            this.toggleCode(acc.tk);
                            this.search = '';
                            this.filtered = this.filterAccounts('');
                            this.highlightedIndex = -1;
                            return;
                        }

                        this.search = acc.tk;
                        this.showDropdown = false;
                        this.$wire.set('pTk', acc.tk);
                    },

                    filterAccounts(query) {
                        const base = this.applyFilters(this.accounts);
                        if (!query) return base.slice(0, 10);

                        const q = this.normalizeText(query);
                        return base.filter(acc => window.PortalSearch.matchesSubsequence(acc._search, q)).slice(0, 10);
                    }
                }
            }
        })();
    </script>
@endpush
