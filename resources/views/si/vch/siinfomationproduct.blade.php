<div class="si-infoproduct-container w-full">
    <x-head-title>{{ 'Thông tin sản phẩm' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Thông tin sản phẩm</h2>
            <p class="text-sm text-gray-600">SiInfomationProduct — menu 90.30.32</p>
        </div>
    </x-slot>

    <div class="mt-4 grid grid-cols-1 gap-4 md:grid-cols-2">
        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
            <h3 class="text-sm font-semibold text-gray-800">Sản phẩm Asia Enterprise</h3>
            <ul class="mt-3 divide-y divide-gray-100 text-sm">
                @forelse ($products as $p)
                    <li class="flex justify-between gap-4 py-2">
                        <span class="font-mono text-gray-700">{{ $p->ProductName }}</span>
                        <span class="text-xs text-gray-500">{{ $p->Description ?? '' }}</span>
                    </li>
                @empty
                    <li class="py-2 text-gray-500">Không có dữ liệu sản phẩm.</li>
                @endforelse
            </ul>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
            <h3 class="text-sm font-semibold text-gray-800">Thông tin hệ thống</h3>
            <dl class="mt-3 grid grid-cols-2 gap-y-2 text-sm">
                <dt class="text-gray-600">Ứng dụng</dt>
                <dd class="font-mono text-gray-900">{{ $appName }}</dd>
                <dt class="text-gray-600">Laravel</dt>
                <dd class="font-mono text-gray-900">{{ $laravel }}</dd>
                <dt class="text-gray-600">PHP</dt>
                <dd class="font-mono text-gray-900">{{ $php }}</dd>
                <dt class="text-gray-600">Công ty</dt>
                <dd class="text-gray-900">{{ $company ?: '(chưa chọn)' }}</dd>
            </dl>
        </div>
    </div>
</div>
