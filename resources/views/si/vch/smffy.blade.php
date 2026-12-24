<div class="si-smffy-container w-full">
    <x-head-title>{{ 'Ngày đầu năm tài chính' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Ngày đầu năm tài chính</h2>
            <p class="text-sm text-gray-600">SMFFY — menu 90.30.26</p>
        </div>
    </x-slot>

    <div class="mt-4 max-w-lg rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
        <dl class="grid grid-cols-3 gap-y-2 text-sm">
            <dt class="text-gray-600">Ngày đầu năm tài chính</dt>
            <dd class="col-span-2 font-mono text-gray-900">{{ $ngayDntc ?? '(chưa cấu hình)' }}</dd>
            <dt class="text-gray-600">Ngày khoá số liệu</dt>
            <dd class="col-span-2 font-mono text-gray-900">{{ $ngayKs ?? '(chưa cấu hình)' }}</dd>
        </dl>

        <p class="mt-3 text-xs text-gray-500">
            Dữ liệu đọc từ bảng <code>SiSetup</code> (ma_cty, ngay_dntc, ngay_ks).
        </p>
    </div>
</div>
