{{-- Báo cáo doanh số theo bộ phận bán hàng — menu 06.20.23 (SORptBCPT04).
     Thứ tự + nhãn theo ảnh SimbaERP `sorptbcpt04-doanh-so-bo-phan-ban-hang-loc.webp`:
     Mẫu báo cáo | Tiêu đề | Kỳ báo cáo | Mã khách hàng | P loại KH1/2/3
     | Mã hợp đồng | Nhóm hợp đồng | Mã vật tư | Nhóm vật tư | Mã bộ phận
     | Mã NVKD | Hình thức TT | Mã kho | Mã lô | Mã SPCT
     | Trừ [x] Hàng bán trả lại | Mã ngoại tệ + radio VND/Ngoại tệ.
     Field ảnh chưa hiện → giữ trong khối hidden để payload đủ 28 tham số. --}}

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
    <div class="col-span-2">
        @livewire('catalog::component.timer', key('sorptbcpt04-timer'))
        <x-input-error for="pNgay1" class="mt-1" />
        <x-input-error for="pNgay2" class="mt-1" />
    </div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Khách hàng / Hợp đồng</h4>

@foreach ([['Mã khách hàng','pMa_kh'],['P loại KH1','pMa_plkh1'],['P loại KH2','pMa_plkh2'],['P loại KH3','pMa_plkh3'],['Mã hợp đồng','pMa_Hd'],['Nhóm hợp đồng','pMa_NhHd']] as [$label, $prop])
    <div class="grid grid-cols-3 items-center gap-4">
        <label class="text-right text-sm text-gray-700">{{ $label }}</label>
        <div class="col-span-2">
            <input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="{{ $prop }}" />
        </div>
    </div>
@endforeach

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Vật tư / Bộ phận</h4>

@foreach ([['Mã vật tư','pMa_vt'],['Nhóm vật tư','pMa_nhvt'],['Mã bộ phận','pMa_Bp'],['Mã NVKD','pMa_Nvkd'],['Hình thức TT','pMa_httt'],['Mã kho','pMa_kho'],['Mã lô','pMa_lo'],['Mã SPCT','pMa_spct']] as [$label, $prop])
    @if ('pMa_spct' === $prop)
        {{-- SP asSORptBCPT04 KHÔNG có tham số @pMa_spct — ảnh có ô "Mã SPCT"
             (giữ hiển thị, không truyền). --}}
        <div class="grid grid-cols-3 items-center gap-4">
            <label class="text-right text-sm text-gray-700">{{ $label }}</label>
            <div class="col-span-2">
                <input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" readonly placeholder="(không có tham số SP)" />
            </div>
        </div>
    @else
        <div class="grid grid-cols-3 items-center gap-4">
            <label class="text-right text-sm text-gray-700">{{ $label }}</label>
            <div class="col-span-2">
                <input type="text" class="w-full max-w-[200px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="{{ $prop }}" />
            </div>
        </div>
    @endif
@endforeach

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Điều kiện khác</h4>

<div class="hidden">
    <input type="text" wire:model="pMa_nhkh" />
    <input type="text" wire:model="pMa_plvt1" />
    <input type="text" wire:model="pMa_plvt2" />
    <input type="text" wire:model="pMa_plvt3" />
    <input type="text" wire:model="pkhuyen_mai" />
    <input type="text" wire:model="pTra_ck" />
    <input type="text" wire:model="pTra_lai" />
    <input type="text" wire:model="pMa_TT" />
    <input type="text" wire:model="pMa_vitri" />
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Trừ</label>
    <div class="col-span-2">
        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
            <input type="checkbox" wire:model="pHang_ban" value="1" class="rounded text-blue-600" />
            Hàng bán trả lại
        </label>
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Mã ngoại tệ</label>
    <div class="col-span-2 flex items-center gap-4">
        <input type="text" class="w-[120px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_NT" />
        <span class="flex items-center gap-3 text-sm text-gray-700">
            <label class="inline-flex items-center gap-1"><input type="radio" wire:model="pMa_NT" value="" class="text-blue-600" /> VND</label>
            <label class="inline-flex items-center gap-1"><input type="radio" wire:model="pMa_NT" value="USD" class="text-blue-600" /> Ngoại tệ</label>
        </span>
    </div>
</div>
