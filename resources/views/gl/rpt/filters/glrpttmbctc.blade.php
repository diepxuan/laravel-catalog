<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Báo cáo</h4>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Báo cáo</label>
    <div class="col-span-2">
        <select class="w-full max-w-[240px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pMa_mau">
            <option value="I">I — Bảng cân đối kế toán</option>
            <option value="IX">IX — Lưu chuyển tiền tệ</option>
            <option value="VI01">VI.01</option>
            <option value="VI02a">VI.02a</option>
            <option value="VI02B">VI.02B</option>
            <option value="VI02c">VI.02c</option>
            <option value="VI03">VI.03</option>
            <option value="VI04">VI.04</option>
            <option value="VI05">VI.05</option>
            <option value="VI06">VI.06</option>
            <option value="VI0708">VI.07-08</option>
            <option value="VI08b">VI.08b</option>
            <option value="VI09">VI.09</option>
            <option value="VI10">VI.10</option>
            <option value="VI11">VI.11</option>
            <option value="VI12">VI.12</option>
            <option value="VI13">VI.13</option>
            <option value="VI15A">VI.15a</option>
            <option value="VI15c">VI.15c</option>
            <option value="VI15D">VI.15d</option>
            <option value="VI16">VI.16</option>
            <option value="VI17">VI.17</option>
            <option value="VI18">VI.18</option>
            <option value="VI211">VI.211</option>
            <option value="VI212">VI.212</option>
            <option value="VI23">VI.23</option>
            <option value="VI25a">VI.25a</option>
            <option value="VI25b">VI.25b</option>
            <option value="VI29B">VI.29B</option>
            <option value="VII">VII — Thuyết minh BCTC</option>
            <option value="VIII">VIII</option>
            <option value="X">X</option>
        </select>
    </div>
</div>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Tiêu đề</label>
    <div class="col-span-2">
        <input type="text" class="w-full max-w-[600px] rounded-md border-gray-300 px-2 py-1 text-sm" wire:model="pTieu_de" />
    </div>
</div>

<h4 class="border-t border-gray-200 pt-2 text-sm font-semibold text-gray-800">Kỳ báo cáo</h4>

<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">Kỳ báo cáo</label>
    <div class="col-span-2">
        <x-input-date class="w-full max-w-[200px] px-2 py-1 text-sm" wire:model="pNgay1" />
        <x-input-error for="pNgay1" class="mt-1" />
    </div>
</div>
<div class="grid grid-cols-3 items-center gap-4">
    <label class="text-right text-sm text-gray-700">&nbsp;</label>
    <div class="col-span-2">
        <x-input-date class="w-full max-w-[200px] px-2 py-1 text-sm" wire:model="pNgay2" />
        <x-input-error for="pNgay2" class="mt-1" />
    </div>
</div>
