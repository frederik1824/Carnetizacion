<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Editar Solicitud #{{ $carnet->tracking_code }}
            </h2>
            <a href="{{ route('carnets.show', $carnet) }}"
                class="text-indigo-600 hover:text-indigo-900 font-medium text-sm">
                &larr; Volver
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    <form method="POST" action="{{ route('carnets.update', $carnet) }}">
                        @csrf
                        @method('PUT')

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Recipient Name -->
                            <div>
                                <x-input-label for="recipient_name" :value="__('Nombre Completo')" />
                                <x-text-input id="recipient_name" class="block mt-1 w-full" type="text"
                                    name="recipient_name" :value="old('recipient_name', $carnet->recipient_name)"
                                    required autofocus />
                                <x-input-error :messages="$errors->get('recipient_name')" class="mt-2" />
                            </div>

                            <!-- Cedula -->
                            <div>
                                <x-input-label for="recipient_cedula" :value="__('Cédula')" />
                                <x-text-input id="recipient_cedula" class="block mt-1 w-full" type="text"
                                    name="recipient_cedula" :value="old('recipient_cedula', $carnet->recipient_cedula)"
                                    placeholder="000-0000000-0" maxlength="13" x-data x-on:input="
                                        let v = $event.target.value.replace(/\D/g, '').slice(0, 11);
                                        if (v.length > 3) v = v.slice(0, 3) + '-' + v.slice(3);
                                        if (v.length > 11) v = v.slice(0, 11) + '-' + v.slice(11);
                                        $event.target.value = v;
                                    " />
                                <x-input-error :messages="$errors->get('recipient_cedula')" class="mt-2" />
                            </div>

                            <!-- Phone -->
                            <div>
                                <x-input-label for="recipient_phone" :value="__('Teléfonos')" />
                                <x-text-input id="recipient_phone" class="block mt-1 w-full" type="text"
                                    name="recipient_phone" :value="old('recipient_phone', $carnet->recipient_phone)" />
                                <x-input-error :messages="$errors->get('recipient_phone')" class="mt-2" />
                            </div>

                            <!-- Count -->
                            <div>
                                <x-input-label for="carnet_count" :value="__('Cantidad de Carnets')" />
                                <x-text-input id="carnet_count" class="block mt-1 w-full" type="number"
                                    name="carnet_count" :value="old('carnet_count', $carnet->carnet_count)" required />
                                <x-input-error :messages="$errors->get('carnet_count')" class="mt-2" />
                            </div>

                            <!-- Messenger Assignment -->
                            <div class="md:col-span-2">
                                <x-input-label for="messenger_id" :value="__('Asignar Mensajero')" />
                                <select id="messenger_id" name="messenger_id"
                                    class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                                    required>
                                    <option value="">Seleccione un mensajero...</option>
                                    @foreach($messengers as $messenger)
                                        <option value="{{ $messenger->id }}" {{ old('messenger_id', $carnet->messenger_id) == $messenger->id ? 'selected' : '' }}>
                                            {{ $messenger->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <x-input-error :messages="$errors->get('messenger_id')" class="mt-2" />
                            </div>

                            <!-- Address -->
                            <div class="md:col-span-2">
                                <x-input-label for="address_full" :value="__('Dirección Completa')" />
                                <textarea id="address_full" name="address_full"
                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full"
                                    rows="3" required>{{ old('address_full', $carnet->address_full) }}</textarea>
                                <x-input-error :messages="$errors->get('address_full')" class="mt-2" />
                            </div>

                            <!-- Notes -->
                            <div class="md:col-span-2">
                                <x-input-label for="notes" :value="__('Notas / Observaciones')" />
                                <textarea id="notes" name="notes"
                                    class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm block mt-1 w-full"
                                    rows="2">{{ old('notes', $carnet->notes) }}</textarea>
                                <x-input-error :messages="$errors->get('notes')" class="mt-2" />
                            </div>
                        </div>

                        <div class="flex items-center justify-end mt-4">
                            <x-primary-button class="ml-4">
                                {{ __('Actualizar Carnet') }}
                            </x-primary-button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>