<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Equipment Details') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <dl class="grid grid-cols-1 gap-6 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Equipment Name</dt>
                            <dd class="mt-1 text-lg font-semibold text-gray-900">{{ $equipment->equipment_name }}</dd>
                        </div>

                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Category</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $equipment->category }}</dd>
                        </div>

                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Unit Price</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $equipment->formatted_unit_price }}</dd>
                        </div>

                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Availability</dt>
                            <dd class="mt-1 text-sm">
                                @if ($equipment->availability_status === 'available')
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Available</span>
                                @else
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Unavailable</span>
                                @endif
                            </dd>
                        </div>

                        <div>
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Date Added</dt>
                            <dd class="mt-1 text-sm text-gray-900">{{ $equipment->created_at?->format('M d, Y') }}</dd>
                        </div>

                        <div class="sm:col-span-2">
                            <dt class="text-xs font-medium text-gray-500 uppercase tracking-wider">Description</dt>
                            <dd class="mt-1 text-sm text-gray-900 whitespace-pre-line">{{ $equipment->description }}</dd>
                        </div>
                    </dl>

                    <div class="flex items-center gap-4 mt-8">
                        <a href="{{ route('equipment.edit', $equipment) }}"
                           class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                            Edit
                        </a>
                        <a href="{{ route('equipment.index') }}" class="text-sm text-gray-600 underline">Back to inventory</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
