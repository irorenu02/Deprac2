<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="p-4 bg-green-100 border border-green-200 text-green-800 rounded-lg">
                    {{ session('status') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <p class="text-lg font-medium">Welcome back, {{ Auth::user()->name }}!</p>
                    <p class="mt-1 text-sm text-gray-600">Manage your pickleball gear and review your inventory reports here.</p>
                </div>
            </div>

            @php
                $equipment = Auth::user()->equipment()->get();
                $totalValue = (float) $equipment->sum('unit_price');
            @endphp

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
                <div class="bg-white p-6 shadow-sm rounded-lg">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Total Equipment</p>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ $equipment->count() }}</p>
                </div>
                <div class="bg-white p-6 shadow-sm rounded-lg">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Available</p>
                    <p class="mt-2 text-3xl font-semibold text-green-600">{{ $equipment->where('availability_status', 'available')->count() }}</p>
                </div>
                <div class="bg-white p-6 shadow-sm rounded-lg">
                    <p class="text-xs font-medium text-gray-500 uppercase tracking-wider">Inventory Value</p>
                    <p class="mt-2 text-3xl font-semibold text-gray-900">{{ number_format($totalValue, 2) }}</p>
                </div>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('equipment.index') }}"
                   class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    View Inventory
                </a>
                <a href="{{ route('equipment.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50">
                    Add Equipment
                </a>
                <a href="{{ route('reports.index') }}"
                   class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50">
                    View Reports
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
