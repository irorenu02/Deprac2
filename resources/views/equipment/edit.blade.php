<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Equipment') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @include('equipment._form', [
                        'equipment' => $equipment,
                        'action' => route('equipment.update', $equipment),
                        'method' => 'PUT',
                        'buttonLabel' => 'Save Changes',
                    ])
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
