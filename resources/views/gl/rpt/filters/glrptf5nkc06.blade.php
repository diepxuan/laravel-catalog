{{-- F5 Sổ chi tiết một tài khoản — menu 02.80.05 (F5GLRptNKC06).
     Menu F5 là drilldown — không có form lọc riêng; Portal dựng filter theo
     6 tham số SP asF5GLRptNKC06: Kỳ báo cáo (pNgay_ct1..pNgay_ct2) |
     Tài khoản | Tài khoản đ/ư | Mã ngoại tệ. --}}

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tiêu đề</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[460px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTieu_de" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Kỳ báo cáo</label>
    <div class="col-span-2">
        @livewire('catalog::component.timer', key('glrptf5nkc06-timer'))
        <x-input-error for="Ngay_ct1" class="mt-1" />
        <x-input-error for="Ngay_ct2" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tài khoản</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-taikhoan wire:model="pTk" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tài khoản đ/ư</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-taikhoan wire:model="pTk_du" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã ngoại tệ</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[180px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_nt" />
    </div>
</div>
