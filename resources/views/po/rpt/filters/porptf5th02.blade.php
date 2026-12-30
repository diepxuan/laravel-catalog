{{-- F5 Tổng hợp mua hàng theo kỳ — menu 10.80.08 (PORptF5TH02).
     Menu F5 là drilldown — không có form lọc riêng; Portal dựng filter theo
     8 tham số SP asPORptF5TH02: Loại kỳ | Mã CT | Tháng | Năm | Số kỳ | Mã NT | Mã VT. --}}

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tiêu đề</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[460px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTieu_de" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Loại kỳ</label>
    <div class="col-span-2">
        <select class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pLoai">
            <option value="THANG">THANG — Theo tháng</option>
            <option value="QUY">QUY — Theo quý</option>
            <option value="NAM">NAM — Theo năm</option>
        </select>
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã chứng từ</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_ct" placeholder="vd: PO2" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tháng</label>
    <div class="col-span-2">
        <select class="w-full max-w-[110px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pThang">
            @for ($m = 1; $m <= 12; $m++)
                <option value="{{ $m }}">{{ $m }}</option>
            @endfor
        </select>
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Năm</label>
    <div class="col-span-2">
        <input type="number" min="1990" max="2100" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pNam" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Số kỳ</label>
    <div class="col-span-2">
        <input type="number" min="1" max="12" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pSo_ky" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã ngoại tệ</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_nt" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã vật tư</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_vt" />
    </div>
</div>
