{{-- Quyết toán đầu tư theo dự án công trình — menu 02.55.11 (GLRptBCTCCDTf03B).
     Thứ tự field theo form gốc frmGLRptBCTCCDTf03B.cs:
     Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Tk xây lắp | Tk thiết bị
     | Tk bồi thường | Tk QLDA | Tk tư vấn | Tk khác | Mã SPCT.
     Default 6 TK từ sysMenu.par1..par6 (2411/2412/2413/2414/2415/2418). --}}

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mẫu báo cáo</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMau" placeholder="01" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tiêu đề</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[520px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTieu_de" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Kỳ báo cáo</label>
    <div class="col-span-2 flex flex-wrap items-center gap-2">
        <input type="date" class="w-[150px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pNgay1" />
        <span class="text-sm text-gray-500">-</span>
        <input type="date" class="w-[150px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pNgay2" />
        <x-input-error for="pNgay1" class="mt-1" />
        <x-input-error for="pNgay2" class="mt-1" />
    </div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Tài khoản</h4>

@foreach ([['Tk xây lắp', 'pTk_xl'], ['Tk thiết bị', 'pTk_tb'], ['Tk bồi thường', 'pTk_bt'], ['Tk QLDA', 'pTk_ql'], ['Tk tư vấn', 'pTk_tv'], ['Tk khác', 'pTk_khac']] as [$label, $prop])
    <div class="grid grid-cols-3 items-center gap-4">
        <label class="text-right text-sm text-gray-700">{{ $label }}</label>
        <div class="col-span-2">
            <livewire:catalog::component.input-taikhoan wire:model="{{ $prop }}" />
        </div>
    </div>
@endforeach

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã SPCT</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_spct" />
    </div>
</div>
