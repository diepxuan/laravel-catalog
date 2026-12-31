{{-- Biến động TSCĐ — menu 20.20.26 (FARptBCTS04).
     Thứ tự field theo form gốc frmFARptBCTS04.cs (FA chưa có ảnh simba-docs):
     Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Nhóm cấp 1/2/3 | Mã TS
     | Mã nhóm TS1/2/3 | Mã BPSD | Mã phí | Mã SPCT
     | Mã ngoại tệ + radio VND/Ngoại tệ. --}}

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mẫu báo cáo</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMau" placeholder="01" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tiêu đề</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[420px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTieu_de" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Kỳ báo cáo</label>
    <div class="col-span-2 flex flex-wrap items-center gap-2">
        <input type="date" class="w-[150px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pNgay_dk" />
        <span class="text-sm text-gray-500">-</span>
        <input type="date" class="w-[150px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pNgay_ck" />
        <x-input-error for="pNgay_dk" class="mt-1" />
        <x-input-error for="pNgay_ck" class="mt-1" />
    </div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Nhóm theo cấp</h4>

@foreach ([['1', 'pGroup1'], ['2', 'pGroup2'], ['3', 'pGroup3']] as [$cap, $prop])
    <div class="grid grid-cols-3 items-center gap-4">
        <label class="text-right text-sm text-gray-700">Nhóm cấp {{ $cap }}</label>
        <div class="col-span-2">
            <select wire:model="{{ $prop }}" class="w-full max-w-[240px] rounded-md border-gray-300 py-1 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500">
                <option value="">(Không nhóm)</option>
                <option value="Ma_bpsd">Bộ phận sử dụng</option>
                <option value="ma_phi">Phí</option>
                <option value="ma_spct">Sản phẩm công trình</option>
                <option value="ma_nhts1">Nhóm tài sản 1</option>
                <option value="ma_nhts2">Nhóm tài sản 2</option>
                <option value="ma_nhts3">Nhóm tài sản 3</option>
            </select>
        </div>
    </div>
@endforeach

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Tài sản</h4>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã TS</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_ts" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã nhóm TS1</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_Nhts1" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã nhóm TS2</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_Nhts2" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã nhóm TS3</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_Nhts3" />
    </div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Điều kiện khác</h4>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã BPSD</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_bpsd" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã phí</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_phi" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã SPCT</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_spct" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Loại tiền</label>
    <div class="col-span-2 flex items-center gap-4">
        <span class="flex items-center gap-3 text-sm text-gray-700">
            <label class="inline-flex items-center gap-1"><input type="radio" wire:model="pLoaiNt" value="VND" class="text-blue-600" /> VND</label>
            <label class="inline-flex items-center gap-1"><input type="radio" wire:model="pLoaiNt" value="NT" class="text-blue-600" /> Ngoại tệ</label>
        </span>
    </div>
</div>
