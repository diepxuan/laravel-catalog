{{-- F5 Báo cáo doanh số bán hàng theo nhân viên/bộ phận — menu 06.80.11
     (SORptF5BCPT04). Menu F5 là drilldown (frmDrilldownReport) — không có form
     lọc riêng; Portal dựng filter theo 15 tham số SP asSORptF5BCPT04.
     ⚠️ @pNgay1/@pNgay2 nằm CUỐI danh sách tham số SP. --}}

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tiêu đề</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[560px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTieu_de" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Kỳ báo cáo</label>
    <div class="col-span-2">
        @livewire('catalog::component.timer', key('sorptf5bcpt04-timer'))
        <x-input-error for="pngay1" class="mt-1" />
        <x-input-error for="pngay2" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã khách hàng</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_kh" /></div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Nhóm khách hàng</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_nhkh" /></div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã vật tư</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_vt" /></div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Nhóm vật tư</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_nhvt" /></div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã kho</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_kho" /></div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã bộ phận</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_Bp" /></div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã nhân viên KD</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[160px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_Nvkd" /></div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã hợp đồng</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_Hd" /></div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Loại hàng bán</h4>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Hàng bán</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[80px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pHang_ban" /></div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Khuyến mại</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[80px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pkhuyen_mai" /></div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Trả chiết khấu</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[80px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTra_ck" /></div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Hàng trả lại</label>
    <div class="col-span-2"><input type="text" class="w-full max-w-[80px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTra_lai" /></div>
</div>
