<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Equipment Inventory') }}
            </h2>

            <a href="{{ route('equipment.create') }}"
               class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700 transition">
                + Add Equipment
            </a>
        </div>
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
                    <form method="GET" action="{{ route('equipment.index') }}" class="grid grid-cols-1 gap-4 sm:grid-cols-4">
                        <div class="sm:col-span-2">
                            <x-input-label for="search" :value="__('Search')" />
                            <x-text-input
                                id="search"
                                name="search"
                                type="search"
                                class="block mt-1 w-full"
                                :value="$filters['search']"
                                placeholder="Name, category or description"
                            />
                        </div>

                        <div>
                            <x-input-label for="category" :value="__('Category')" />
                            <select id="category" name="category" class="border-gray-300 rounded-md shadow-sm block mt-1 w-full">
                                <option value="">All categories</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category }}" @selected($filters['category'] === $category)>{{ $category }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <x-input-label for="availability_status" :value="__('Availability')" />
                            <select id="availability_status" name="availability_status" class="border-gray-300 rounded-md shadow-sm block mt-1 w-full">
                                <option value="">All statuses</option>
                                @foreach ($statuses as $status)
                                    <option value="{{ $status }}" @selected($filters['availability_status'] === $status)>{{ ucfirst($status) }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="sm:col-span-4 flex gap-3">
                            <x-primary-button type="submit">Filter</x-primary-button>
                            <a href="{{ route('equipment.index') }}" class="inline-flex items-center px-4 py-2 text-sm text-gray-600 hover:text-gray-900 underline">
                                Clear filters
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if ($equipment->isEmpty())
                        <div class="text-center py-10">
                            <p class="text-gray-500">No equipment found.</p>
                            <a href="{{ route('equipment.create') }}" class="mt-2 inline-block text-indigo-600 underline">
                                Add your first item
                            </a>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-200">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Equipment</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Category</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Unit Price</th>
                                        <th class="px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach ($equipment as $item)
                                        <tr>
                                            <td class="px-4 py-3">
                                                <a href="{{ route('equipment.show', $item) }}" class="font-medium text-gray-900 hover:text-indigo-600">
                                                    {{ $item->equipment_name }}
                                                </a>
                                                <div class="text-xs text-gray-500 truncate max-w-xs">{{ $item->description }}</div>
                                            </td>
                                            <td class="px-4 py-3 text-sm text-gray-600">{{ $item->category }}</td>
                                            <td class="px-4 py-3 text-sm text-gray-600 text-right">{{ $item->formatted_unit_price }}</td>
                                            <td class="px-4 py-3 text-sm">
                                                @if ($item->availability_status === 'available')
                                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-green-100 text-green-800">Available</span>
                                                @else
                                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full bg-red-100 text-red-800">Unavailable</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 text-sm whitespace-nowrap text-right">
                                                <a href="{{ route('equipment.edit', $item) }}" class="text-indigo-600 hover:text-indigo-900">Edit</a>
                                                <form method="POST" action="{{ route('equipment.destroy', $item) }}" class="inline" onsubmit="return confirm('Delete this equipment?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="ml-3 text-red-600 hover:text-red-900">Delete</button>
                                                </form>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="mt-4">
                            {{ $equipment->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
