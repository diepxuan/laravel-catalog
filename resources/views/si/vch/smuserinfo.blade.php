<div class="si-smuserinfo-container w-full">
    <x-head-title>{{ 'Quản lý người dùng & phân quyền' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Quản lý người dùng</h2>
            <p class="text-sm text-gray-600">SMUserInfo — menu 90.20.02 / 90.20.08</p>
        </div>
    </x-slot>

    <div class="mt-4 flex items-center gap-4">
        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Tìm theo username, họ tên..."
            class="w-full max-w-md rounded-md border-gray-300 py-2 pl-3 pr-10 text-sm shadow-sm focus:border-blue-500 focus:ring-blue-500" />
        <span class="text-xs text-gray-500">{{ $total }} kết quả</span>
    </div>

    <div class="mt-4 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">#</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Username</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Họ tên</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-center font-medium text-gray-500">Admin</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-center font-medium text-gray-500">Bị khoá</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($items as $item)
                    <tr class="hover:bg-sky-50" wire:key="smuserinfo-{{ $item->username }}">
                        <td class="border-b border-gray-100 px-3 py-2 text-gray-500">{{ $loop->iteration }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-mono text-xs">{{ $item->username }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 font-medium text-gray-900">{{ $item->fullname }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-center">{{ $item->isadmin ? 'x' : '' }}</td>
                        <td class="border-b border-gray-100 px-3 py-2 text-center">{{ $item->disabled ? 'x' : '' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-3 py-8 text-center text-gray-500">Không tìm thấy người dùng nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
