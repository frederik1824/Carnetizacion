<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Crear Nuevo Despacho') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form method="POST" action="{{ route('batches.store') }}">
                        @csrf

                        <div class="mb-6">
                            <x-input-label for="messenger_id" :value="__('Mensajero Responsable')" />
                            <select id="messenger_id" name="messenger_id"
                                class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                required>
                                <option value="">Seleccione un mensajero</option>
                                @foreach($messengers as $messenger)
                                    <option value="{{ $messenger->id }}" {{ old('messenger_id') == $messenger->id ? 'selected' : '' }}>
                                        {{ $messenger->name }} ({{ $messenger->email }})
                                    </option>
                                @endforeach
                            </select>
                            <x-input-error :messages="$errors->get('messenger_id')" class="mt-2" />
                        </div>

                        <div class="mb-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Seleccionar Carnets Pendientes</h3>

                            @if($pendingCarnets->isEmpty())
                                <div class="bg-yellow-50 border-l-4 border-yellow-400 p-4">
                                    <div class="flex">
                                        <div class="ml-3">
                                            <p class="text-sm text-yellow-700">
                                                No hay carnets pendientes para despachar.
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="overflow-x-auto border rounded-lg">
                                    <table class="min-w-full divide-y divide-gray-200">
                                        <thead class="bg-gray-50">
                                            <tr>
                                                <th class="px-4 py-2 w-10">
                                                    <input type="checkbox" id="select-all"
                                                        class="rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                                </th>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">
                                                    Tracking</th>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">
                                                    Destinatario</th>
                                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500 uppercase">
                                                    Dirección</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            @foreach($pendingCarnets as $carnet)
                                                <tr>
                                                    <td class="px-4 py-2">
                                                        <input type="checkbox" name="carnet_ids[]" value="{{ $carnet->id }}"
                                                            class="carnet-check rounded border-gray-300 text-indigo-600 shadow-sm focus:ring-indigo-500">
                                                    </td>
                                                    <td class="px-4 py-2 text-sm">{{ $carnet->tracking_code }}</td>
                                                    <td class="px-4 py-2 text-sm">
                                                        <div class="font-bold">{{ $carnet->recipient_name }}</div>
                                                        <div class="text-xs text-gray-500">{{ $carnet->recipient_cedula }}</div>
                                                    </td>
                                                    <td class="px-4 py-2 text-sm text-gray-500">
                                                        {{ Str::limit($carnet->address_full, 50) }}</td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                <x-input-error :messages="$errors->get('carnet_ids')" class="mt-2" />
                            @endif
                        </div>

                        <div class="mb-6">
                            <x-input-label for="notes" :value="__('Notas del Despacho')" />
                            <textarea id="notes" name="notes"
                                class="block w-full mt-1 border-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500"
                                rows="2">{{ old('notes') }}</textarea>
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button class="ml-4" @disabled($pendingCarnets->isEmpty())>
                                {{ __('Crear Despacho') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>

    <script>
        document.getElementById('select-all')?.addEventListener('change', function () {
            var checkboxes = document.querySelectorAll('.carnet-check');
            for (var checkbox of checkboxes) {
                checkbox.checked = this.checked;
            }
        });
    </script>
</x-app-layout>