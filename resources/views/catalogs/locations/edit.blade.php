<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
                {{ __('Editar Ubicación') }}: {{ $location->code }}
            </h2>
            <a href="{{ route('locations.index') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:underline">
                &larr; Volver a Ubicaciones
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('locations.update', $location) }}" class="space-y-6">
                    @csrf
                    @method('PUT')

                    <div>
                        <x-input-label for="code" :value="__('Código de Ubicación')" />
                        <x-text-input id="code" class="block mt-1 w-full font-mono uppercase" type="text" name="code" :value="old('code', $location->code)" required autofocus />
                        <x-input-error :messages="$errors->get('code')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="description" :value="__('Descripción o Referencia Física (Opcional)')" />
                        <textarea id="description" name="description" rows="3" class="block mt-1 w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 focus:border-indigo-500 dark:focus:border-indigo-600 focus:ring-indigo-500 dark:focus:ring-indigo-600 rounded-md shadow-sm">{{ old('description', $location->description) }}</textarea>
                        <x-input-error :messages="$errors->get('description')" class="mt-2" />
                    </div>

                    <div class="flex items-center justify-end gap-4">
                        <a href="{{ route('locations.index') }}" class="text-sm text-gray-600 dark:text-gray-400 hover:underline">
                            Cancelar
                        </a>
                        <x-primary-button>
                            {{ __('Actualizar Ubicación') }}
                        </x-primary-button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
