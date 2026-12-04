@php
    $selectedCategory = old('category', $equipment->category ?? '');
    $selectedStatus = old('availability_status', $equipment->availability_status ?? 'available');
@endphp

<form method="POST" action="{{ $action }}">
    @csrf
    @if (($method ?? 'POST') !== 'POST')
        @method($method)
    @endif

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">
        <!-- Equipment name -->
        <div class="sm:col-span-2">
            <x-input-label for="equipment_name" :value="__('Equipment Name')" />
            <x-text-input
                id="equipment_name"
                name="equipment_name"
                type="text"
                class="block mt-1 w-full"
                :value="old('equipment_name', $equipment->equipment_name ?? '')"
                required
                autofocus
            />
            <x-input-error :messages="$errors->get('equipment_name')" class="mt-2" />
        </div>

        <!-- Category -->
        <div>
            <x-input-label for="category" :value="__('Category')" />
            <select
                id="category"
                name="category"
                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full"
                required
            >
                <option value="">Select a category</option>
                @foreach ($categories as $category)
                    <option value="{{ $category }}" @selected($selectedCategory === $category)>{{ $category }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('category')" class="mt-2" />
        </div>

        <!-- Unit price -->
        <div>
            <x-input-label for="unit_price" :value="__('Unit Price')" />
            <x-text-input
                id="unit_price"
                name="unit_price"
                type="number"
                step="0.01"
                min="0"
                class="block mt-1 w-full"
                :value="old('unit_price', $equipment->unit_price ?? '')"
                required
            />
            <x-input-error :messages="$errors->get('unit_price')" class="mt-2" />
        </div>

        <!-- Availability -->
        <div class="sm:col-span-2">
            <x-input-label for="availability_status" :value="__('Availability')" />
            <select
                id="availability_status"
                name="availability_status"
                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full"
                required
            >
                @foreach ($statuses as $status)
                    <option value="{{ $status }}" @selected($selectedStatus === $status)>{{ ucfirst($status) }}</option>
                @endforeach
            </select>
            <x-input-error :messages="$errors->get('availability_status')" class="mt-2" />
        </div>

        <!-- Description -->
        <div class="sm:col-span-2">
            <x-input-label for="description" :value="__('Description')" />
            <textarea
                id="description"
                name="description"
                rows="4"
                class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full"
                required
            >{{ old('description', $equipment->description ?? '') }}</textarea>
            <x-input-error :messages="$errors->get('description')" class="mt-2" />
        </div>
    </div>

    <div class="flex items-center gap-4 mt-6">
        <x-primary-button>{{ $buttonLabel }}</x-primary-button>
        <a href="{{ route('equipment.index') }}" class="text-sm text-gray-600 hover:text-gray-900 underline">
            Cancel
        </a>
    </div>
</form>
