
{{-- Ket qua hoat dong kinh doanh theo ky — menu 02.60.11 (GLRptBCPT04).
     Thu tu + nhan theo anh SimbaERP
     `glrptbcpt04-kqhd-kinh-doanh-theo-ky-loc.webp`
     + form goc frmGLRptBCPT04.cs:
     Mau bao cao | Tieu de | Tu thang -> den thang | Quy / Thang | Ma bo phan. --}}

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
    <label class="text-right text-sm text-gray-700">Từ tháng</label>
    <div class="col-span-2 flex items-center gap-2">
        <select class="w-[110px] rounded-md border-gray-300 px-2 py-1 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" wire:model="pThang1">
            @for ($m = 1; $m <= 12; $m++)
                <option value="{{ $m }}">{{ $m }}</option>
            @endfor
        </select>
        <span class="text-sm text-gray-500">đến tháng</span>
        <select class="w-[110px] rounded-md border-gray-300 px-2 py-1 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" wire:model="pThang2">
            @for ($m = 1; $m <= 12; $m++)
                <option value="{{ $m }}">{{ $m }}</option>
            @endfor
        </select>
    </div>
    <div class="col-span-3"><x-input-error for="pThang1" class="mt-1" /><x-input-error for="pThang2" class="mt-1" /></div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Quý / Tháng</label>
    <div class="col-span-2">
        <select class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" wire:model="pQuyThang">
            @foreach ($quyThangOptions as $value => $label)
                <option value="{{ $value }}">{{ $label }}</option>
            @endforeach
        </select>
        <x-input-error for="pQuyThang" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã bộ phận</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" wire:model="pMa_bp" />
        <x-input-error for="pMa_bp" class="mt-1" />
    </div>
</div>

{{-- Năm KHÔNG có trên ảnh: form gốc lấy SystemInformations.FinancialYear
     (chọn năm làm việc toàn cục) → giữ hidden để payload đủ 7 tham số. --}}
<div class="hidden">
    <input type="number" wire:model="pNam" />
</div>
