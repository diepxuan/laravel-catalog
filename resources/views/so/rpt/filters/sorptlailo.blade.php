{{-- Báo cáo lãi lỗ theo hợp đồng — menu 06.20.47 / 06.20.89 (SORptLaiLo).
     Thứ tự + nhãn theo ảnh SimbaERP `sorptlailo-lai-lo-hop-dong-loc.webp`
     + form gốc frmSORptLaiLo.cs:
     Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Mã HĐ | Mã KH
     | DS TK doanh thu [511] + Phát sinh Nợ/Có | DS TK đối ứng
     | DS TK chi phí [632] + Phát sinh Nợ/Có | DS TK đối ứng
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
        <input type="text" class="w-full max-w-[560px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTieu_de" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Kỳ báo cáo</label>
    <div class="col-span-2">
        @livewire('catalog::component.timer', key('sorptlailo-timer'))
        <x-input-error for="pNgay1" class="mt-1" />
        <x-input-error for="pNgay2" class="mt-1" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã HĐ</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[180px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_hd" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã KH</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[180px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_kh" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">DS TK doanh thu</label>
    <div class="col-span-2 flex items-center gap-4">
        <input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTk_DT" />
        <span class="flex items-center gap-3 whitespace-nowrap text-sm text-gray-700">
            <span class="text-gray-500">Phát sinh</span>
            <label class="inline-flex items-center gap-1"><input type="radio" wire:model="pPsNc_DT" value="0" class="text-blue-600" /> Nợ</label>
            <label class="inline-flex items-center gap-1"><input type="radio" wire:model="pPsNc_DT" value="1" class="text-blue-600" /> Có</label>
        </span>
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">DS TK đối ứng</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTkDu_DT" />
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">DS TK chi phí</label>
    <div class="col-span-2 flex items-center gap-4">
        <input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTk_CP" />
        <span class="flex items-center gap-3 whitespace-nowrap text-sm text-gray-700">
            <span class="text-gray-500">Phát sinh</span>
            <label class="inline-flex items-center gap-1"><input type="radio" wire:model="pPsNc_CP" value="0" class="text-blue-600" /> Nợ</label>
            <label class="inline-flex items-center gap-1"><input type="radio" wire:model="pPsNc_CP" value="1" class="text-blue-600" /> Có</label>
        </span>
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">DS TK đối ứng</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTkDu_CP" />
    </div>
</div>

{{-- Mã ngoại tệ: ảnh có hiển thị (ô + radio VND/Ngoại tệ) nhưng SP
     asSORptLaiLoHopDong KHÔNG có tham số ngoại tệ và frmSORptLaiLo.LoadData()
     cũng không gửi (chỉ 11 tham số) → UI-only, không gửi payload. --}}
