<div class="si-website-container w-full">
    <x-head-title>{{ 'Quản lý website' }}</x-head-title>
    <x-slot name="header">
        <div>
            <h2 class="text-xl font-semibold leading-tight text-gray-800">Quản lý website</h2>
            <p class="text-sm text-gray-600">Magento Websites — Magento</p>
        </div>
    </x-slot>

    @if ($errorMessage)
        <div class="mt-3 rounded border border-red-200 bg-red-50 p-3 text-sm text-red-700">{{ $errorMessage }}</div>
    @endif

    <div class="mt-4 overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">
        <table class="w-full text-sm">
            <thead class="bg-gray-50">
                <tr>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Website</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">Store view</th>
                    <th class="border-b border-gray-200 px-3 py-2 text-left font-medium text-gray-500">URL</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($websites as $website)
                    <tr class="hover:bg-sky-50">
                        <td class="border-b border-gray-100 px-3 py-2 font-medium text-gray-900">{{ $website->name }}</td>
                        <td class="border-b border-gray-100 px-3 py-2"></td>
                        <td class="border-b border-gray-100 px-3 py-2"></td>
                    </tr>
                    @foreach ($website->storeViews as $storeView)
                        <tr class="hover:bg-sky-50">
                            <td class="border-b border-gray-100 px-3 py-2"></td>
                            <td class="border-b border-gray-100 px-3 py-2 text-gray-600">{{ $storeView->name }}</td>
                            <td class="border-b border-gray-100 px-3 py-2">
                                @isset($storeView->storeConfig)
                                    <a href="{{ $storeView->storeConfig->secure_base_url }}" target="_blank" class="text-blue-600 hover:underline">
                                        {{ str_replace('www.', '', parse_url($storeView->storeConfig->secure_base_url)['host'] ?? '') }}
                                    </a>
                                @else
                                    <span class="font-mono text-xs text-gray-500">{{ $storeView->code }}</span>
                                @endisset
                            </td>
                        </tr>
                    @endforeach
                @empty
                    <tr><td colspan="3" class="px-3 py-8 text-center text-gray-500">Không có website nào.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
