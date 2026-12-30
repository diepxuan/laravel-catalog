{{-- F5 Báo cáo KQHĐ SXKD theo kỳ - chi tiết — menu 02.80.23 (GLRptF5BCPT04CT).
     Menu F5 là drilldown — không có form lọc riêng; Portal dựng filter theo
     7 tham số SP asGLRptF5BCPT04CT:
     Năm | Tháng 1..2 | Danh sách tài khoản | Danh sách TK đối ứng | Nợ/Có.
     ⚠️ SP dùng dbo.Fn_InList → pTk & pTk_du PHẢI không rỗng (rỗng = 0 dòng). --}}

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tiêu đề</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[620px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTieu_de" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Năm</label>
    <div class="col-span-2">
        <input type="number" min="1990" max="2100" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pNam" />
        <x-input-error for="pNam" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tháng từ</label>
    <div class="col-span-2">
        <select class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pThang1">
            @for ($m = 1; $m <= 12; $m++)
                <option value="{{ $m }}">{{ $m }}</option>
            @endfor
        </select>
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tháng đến</label>
    <div class="col-span-2">
        <select class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pThang2">
            @for ($m = 1; $m <= 12; $m++)
                <option value="{{ $m }}">{{ $m }}</option>
            @endfor
        </select>
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Danh sách tài khoản</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[400px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="ptk" placeholder="vd: 1111" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Danh sách TK đối ứng</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[400px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="ptk_du" placeholder="vd: 131" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Nợ / Có</label>
    <div class="col-span-2">
        <select class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pno_co">
            <option value="0">0 - PS Có</option>
            <option value="1">1 - PS Nợ</option>
        </select>
    </div>
</div>
