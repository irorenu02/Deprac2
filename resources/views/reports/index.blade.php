<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Equipment Reports') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('reports.pdf') }}"
                   class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500">
                    Download PDF
                </a>
                <a href="{{ route('reports.excel') }}"
                   class="inline-flex items-center px-4 py-2 bg-green-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-green-500">
                    Download Excel
                </a>
            </div>

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4">
                <div class="bg-white p-6 shadow-sm rounded-lg">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Items</p>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $totalItems }}</p>
                </div>
                <div class="bg-white p-6 shadow-sm rounded-lg">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Available</p>
                    <p class="mt-2 text-3xl font-semibold text-green-600">{{ $availableItems }}</p>
                </div>
                <div class="bg-white p-6 shadow-sm rounded-lg">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Unavailable</p>
                    <p class="mt-2 text-3xl font-semibold text-red-600">{{ $unavailableItems }}</p>
                </div>
                <div class="bg-white p-6 shadow-sm rounded-lg">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Inventory Value</p>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ number_format($totalValue, 2) }}</p>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-semibold mb-4">Summary by Category</h3>

                    @if ($byCategory->isEmpty())
                        <p class="text-gray-500">No equipment to report yet.</p>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Items</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Total Value</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($byCategory as $category => $summary)
                                        <tr>
                                            <td class="px-4 py-3 text-sm text-gray-900">{{ $category }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-600 text-right">{{ $summary['count'] }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-600 text-right">{{ number_format($summary['value'], 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
