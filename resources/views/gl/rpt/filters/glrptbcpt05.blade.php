{{-- So sanh tinh hinh thuc hien ngan sach — menu 02.60.14 (GLRptBCPT05).
     Thu tu + nhan theo anh SimbaERP
     `glrptbcpt05-so-sanh-tinh-hinh-thuc-hien-ngan-sach-loc.webp`
     + form goc frmGLRptBCPT05.cs:
     Mau bao cao | Tieu de | Ky bao cao | Tai khoan [241] | Ma bo phan | Ma phi
     | Ma spct | Nhom cap 1..4 (5 lua chon) | Ma ngoai te + radio VND/Ngoai te.
     ⚠️ `Mã ngoại tệ` UI-only — SP asGLRptBCPT05 KHONG co tham so ngoai te. --}}

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mẫu báo cáo</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMau" placeholder="01" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tiêu đề</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[560px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTieu_de" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Kỳ báo cáo</label>
    <div class="col-span-2">
        @livewire('catalog::component.timer', key('glrptbcpt05-timer'))
        <x-input-error for="pNgay1" class="mt-1" />
        <x-input-error for="pNgay2" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tài khoản</label>
    <div class="col-span-2">
        <livewire:catalog::component.input-taikhoan wire:model="pTk" />
        <x-input-error for="pTk" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã bộ phận</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_bp" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã phí</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_phi" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã spct</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_spct" />
    </div>
</div>

@foreach ([['Nhóm cấp 1','pGroup1'],['Nhóm cấp 2','pGroup2'],['Nhóm cấp 3','pGroup3'],['Nhóm cấp 4','pGroup4']] as [$label, $prop])
    <div class="grid grid-cols-3 items-center gap-4">
        <label class="text-right text-sm text-gray-700">{{ $label }}</label>
        <div class="col-span-2">
            {{-- form goc DataSource4CBO: "" | TK | ma_bo | ma_phi | ma_spct --}}
            <select wire:model="{{ $prop }}" class="w-full max-w-[280px] rounded-md border-gray-300 py-1 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                <option value="">Tất cả</option>
                <option value="TK">Tài khoản</option>
                <option value="ma_bo">Mã bộ phận</option>
                <option value="ma_phi">Mã phí</option>
                <option value="ma_spct">Mã sản phẩm công trình</option>
            </select>
        </div>
    </div>
@endforeach

{{-- Anh co o Ma ngoai te + radio VND/Ngoai te nhung SP KHONG co tham so
     ngoai te → hien thi disable (UI-only, khong gui payload). --}}
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã ngoại tệ</label>
    <div class="col-span-2 flex items-center gap-4">
        <input type="text" class="w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" disabled />
        <span class="flex items-center gap-3 text-sm text-gray-500">
            <label class="inline-flex items-center gap-1"><input type="radio" checked disabled class="text-blue-600" /> VND</label>
            <label class="inline-flex items-center gap-1"><input type="radio" disabled class="text-blue-600" /> Ngoại tệ</label>
        </span>
    </div>
</div>
