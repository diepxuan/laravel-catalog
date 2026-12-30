{{-- F5 KQHĐ SXKD / LCTT - chi tiết — menu 02.80.32 (GLRptF5BCTC03CT).
     Menu F5 là drilldown (frmDrilldownReport) — không có form lọc riêng; Portal
     dựng filter theo 6 tham số SP asGLRptF5BCTC03CT:
     Kỳ báo cáo | Danh sách tài khoản | Danh sách TK đối ứng | Nợ/Có.
     ⚠️ SP dùng dbo.Fn_InList → pTk và pTk_du PHẢI không rỗng (rỗng = 0 dòng). --}}

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tiêu đề</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[620px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTieu_de" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Kỳ báo cáo</label>
    <div class="col-span-2">
        @livewire('catalog::component.timer', key('glrptf5bctc03ct-timer'))
        <x-input-error for="pngay1" class="mt-1" />
        <x-input-error for="pngay2" class="mt-1" />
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
            <option value="0">0 - Tất cả</option>
            <option value="1">1 - Lấy PS Nợ</option>
        </select>
    </div>
</div>
