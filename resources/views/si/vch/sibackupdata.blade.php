<div class="si-backupdata-container w-full">
    <x-head-title>{{ 'Sao lưu dữ liệu - Hệ thống' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Sao lưu / phục hồi dữ liệu</h2>
            <p class="text-sm text-gray-600">SiBackupData — menu 90.30.11</p>
        </div>
    </x-slot>

    <div class="mt-4 max-w-2xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm">
        <h3 class="text-sm font-semibold text-gray-800">Cấu hình hiện tại</h3>
        <dl class="mt-3 grid grid-cols-3 gap-y-2 text-sm">
            <dt class="text-gray-600">Database</dt>
            <dd class="col-span-2 font-mono text-gray-900">{{ $pDbName ?: '(chưa cấu hình)' }}</dd>
            <dt class="text-gray-600">Hệ điều hành</dt>
            <dd class="col-span-2 font-mono text-gray-900">{{ $pSysName }}</dd>
            <dt class="text-gray-600">Đường dẫn backup</dt>
            <dd class="col-span-2 font-mono text-gray-900">{{ $pLocalDB ?: '(trống — SP tự lấy theo DB)' }}</dd>
        </dl>

        <h3 class="mt-5 text-sm font-semibold text-gray-800">Stored Procedure (chưa gọi từ màn hình)</h3>
        <table class="mt-2 w-full text-xs">
            <thead class="bg-gray-50 text-gray-500">
                <tr>
                    <th class="px-2 py-1 text-left">SP</th>
                    <th class="px-2 py-1 text-left">Tham số</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($params as $sp => $ps)
                    <tr class="border-t border-gray-100">
                        <td class="px-2 py-1 font-mono">{{ $sp }}</td>
                        <td class="px-2 py-1 text-gray-600">{{ implode(', ', $ps) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <p class="mt-3 text-xs text-gray-500">
            Sao lưu là thao tác ghi dữ liệu — cần Sếp duyệt riêng trước khi gắn nút thực thi.
        </p>
    </div>
</div>
