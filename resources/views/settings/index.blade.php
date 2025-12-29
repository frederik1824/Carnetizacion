<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 dark:text-slate-200 leading-tight">
            {{ __('Configuración del Sistema') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-slate-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-slate-900 dark:text-slate-100" x-data="{ isEditing: false }">

                    <form action="{{ route('settings.update') }}" method="POST">
                        @csrf
                        @method('PUT')

                        @foreach($settings as $group => $groupSettings)
                            <div class="mb-8 last:mb-0">
                                <h3
                                    class="text-lg font-bold text-indigo-600 dark:text-indigo-400 border-b border-indigo-100 dark:border-indigo-900/50 pb-2 mb-4 capitalize">
                                    {{ __('Configuración ' . $group) }}
                                </h3>

                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    @foreach($groupSettings as $setting)
                                        <div>
                                            <label for="{{ $setting->key }}"
                                                class="block text-sm font-medium text-slate-700 dark:text-slate-300 mb-1">
                                                {{ $setting->label }}
                                            </label>

                                            @if($setting->type === 'boolean')
                                                <select name="{{ $setting->key }}" id="{{ $setting->key }}"
                                                    :disabled="!isEditing"
                                                    :class="{'opacity-60 cursor-not-allowed bg-slate-100 dark:bg-slate-800': !isEditing, 'bg-white dark:bg-slate-700': isEditing}"
                                                    class="block w-full rounded-lg border-slate-300 dark:border-slate-600 text-slate-900 dark:text-slate-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                                    <option value="1" {{ $setting->value ? 'selected' : '' }}>Sí</option>
                                                    <option value="0" {{ !$setting->value ? 'selected' : '' }}>No</option>
                                                </select>
                                            @elseif($setting->type === 'integer')
                                                <input type="number" name="{{ $setting->key }}" id="{{ $setting->key }}"
                                                    value="{{ $setting->value }}"
                                                    :disabled="!isEditing"
                                                    :class="{'opacity-60 cursor-not-allowed bg-slate-100 dark:bg-slate-800': !isEditing, 'bg-white dark:bg-slate-700': isEditing}"
                                                    class="block w-full rounded-lg border-slate-300 dark:border-slate-600 text-slate-900 dark:text-slate-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                            @else
                                                <input type="text" name="{{ $setting->key }}" id="{{ $setting->key }}"
                                                    value="{{ $setting->value }}"
                                                    :disabled="!isEditing"
                                                    :class="{'opacity-60 cursor-not-allowed bg-slate-100 dark:bg-slate-800': !isEditing, 'bg-white dark:bg-slate-700': isEditing}"
                                                    class="block w-full rounded-lg border-slate-300 dark:border-slate-600 text-slate-900 dark:text-slate-100 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 sm:text-sm">
                                            @endif
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach

                        <div class="flex justify-end mt-6 pt-6 border-t border-slate-200 dark:border-slate-700 gap-3">
                            <button type="button" 
                                x-show="!isEditing" 
                                @click="isEditing = true"
                                class="bg-indigo-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-indigo-700 transition-colors shadow-lg shadow-indigo-200 dark:shadow-none inline-flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                Editar Configuración
                            </button>
                            
                            <button type="button" 
                                x-show="isEditing" 
                                @click="isEditing = false; window.location.reload()"
                                class="bg-white dark:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-300 dark:border-slate-600 px-6 py-2 rounded-lg font-bold hover:bg-slate-50 dark:hover:bg-slate-600 transition-colors">
                                Cancelar
                            </button>

                            <button type="submit"
                                x-show="isEditing"
                                class="bg-emerald-600 text-white px-6 py-2 rounded-lg font-bold hover:bg-emerald-700 transition-colors shadow-lg shadow-emerald-200 dark:shadow-none inline-flex items-center gap-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Guardar Cambios
                            </button>
                        </div>
                    </form>

                    <!-- System Actions & History -->
                    <div class="mt-10 pt-8 border-t border-slate-200 dark:border-slate-700">
                        <div class="md:flex md:items-start md:justify-between gap-8">
                            <!-- Manual Backup Action -->
                            <div class="w-full md:w-1/3 mb-8 md:mb-0">
                                <h3 class="text-lg font-bold text-slate-800 dark:text-slate-200 mb-4">Acciones del
                                    Sistema</h3>
                                <div
                                    class="bg-indigo-50 dark:bg-indigo-900/20 p-6 rounded-xl border border-indigo-100 dark:border-indigo-900/50">
                                    <h4 class="font-bold text-indigo-700 dark:text-indigo-400 flex items-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4">
                                            </path>
                                        </svg>
                                        Respaldo Manual
                                    </h4>
                                    <p class="text-sm text-indigo-600/80 dark:text-indigo-400/80 mt-2 mb-4">
                                        Generar una copia de seguridad completa (DB + Archivos) inmediatamente. El
                                        proceso puede tardar unos minutos.
                                    </p>
                                    <button type="button" onclick="runBackup()"
                                        class="w-full bg-white dark:bg-slate-800 text-indigo-600 dark:text-indigo-400 border border-indigo-200 dark:border-indigo-700 px-4 py-2 rounded-lg font-bold hover:bg-indigo-50 dark:hover:bg-slate-700 transition-colors shadow-sm flex items-center justify-center gap-2">
                                        <span>Generar Respaldo Ahora</span>
                                    </button>
                                </div>
                            </div>

                            <!-- History Table -->
                            <div class="w-full md:w-2/3">
                                <h3 class="text-lg font-bold text-slate-800 dark:text-slate-200 mb-4">Historial de
                                    Respaldos ({{ count($backups) }})</h3>
                                <div
                                    class="bg-white dark:bg-slate-800 border border-slate-200 dark:border-slate-700 rounded-xl overflow-hidden shadow-sm">
                                    <div class="overflow-x-auto">
                                        <table class="min-w-full divide-y divide-slate-200 dark:divide-slate-700">
                                            <thead class="bg-slate-50 dark:bg-slate-900">
                                                <tr>
                                                    <th scope="col"
                                                        class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                                        Fecha</th>
                                                    <th scope="col"
                                                        class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                                        Archivo</th>
                                                    <th scope="col"
                                                        class="px-6 py-3 text-left text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                                        Tamaño</th>
                                                    <th scope="col"
                                                        class="px-6 py-3 text-right text-xs font-medium text-slate-500 dark:text-slate-400 uppercase tracking-wider">
                                                        Acciones</th>
                                                </tr>
                                            </thead>
                                            <tbody
                                                class="bg-white dark:bg-slate-800 divide-y divide-slate-200 dark:divide-slate-700">
                                                @forelse($backups as $backup)
                                                    <tr
                                                        class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
                                                        <td
                                                            class="px-6 py-4 whitespace-nowrap text-sm text-slate-900 dark:text-slate-300">
                                                            {{ \Carbon\Carbon::parse($backup['date'])->diffForHumans() }}
                                                            <div class="text-xs text-slate-500">{{ $backup['date'] }}</div>
                                                        </td>
                                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-slate-500 dark:text-slate-400"
                                                            title="{{ $backup['name'] }}">
                                                            ...{{ substr($backup['name'], -15) }}
                                                        </td>
                                                        <td
                                                            class="px-6 py-4 whitespace-nowrap text-sm text-slate-900 dark:text-slate-300 font-mono">
                                                            {{ $backup['size'] }}
                                                        </td>
                                                        <td
                                                            class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                            <div class="flex justify-end items-center gap-3">
                                                                <a href="{{ route('settings.backup.download', ['path' => $backup['path']]) }}"
                                                                    class="text-indigo-600 hover:text-indigo-900 dark:text-indigo-400 dark:hover:text-indigo-300"
                                                                    title="Descargar">
                                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                                        viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                                            stroke-width="2"
                                                                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4">
                                                                        </path>
                                                                    </svg>
                                                                </a>
                                                                <form action="{{ route('settings.backup.delete') }}"
                                                                    method="POST"
                                                                    onsubmit="return confirm('¿Eliminar este respaldo permanentemente?');">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <input type="hidden" name="path"
                                                                        value="{{ $backup['path'] }}">
                                                                    <button type="submit"
                                                                        class="text-red-600 hover:text-red-900 dark:text-red-400 dark:hover:text-red-300"
                                                                        title="Eliminar">
                                                                        <svg class="w-5 h-5" fill="none"
                                                                            stroke="currentColor" viewBox="0 0 24 24">
                                                                            <path stroke-linecap="round"
                                                                                stroke-linejoin="round" stroke-width="2"
                                                                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                                            </path>
                                                                        </svg>
                                                                    </button>
                                                                </form>
                                                                <button
                                                                    onclick="confirmRestore('{{ $backup['path'] }}', '{{ $backup['date'] }}')"
                                                                    class="text-emerald-600 hover:text-emerald-900 dark:text-emerald-400 dark:hover:text-emerald-300"
                                                                    title="Restaurar Base de Datos">
                                                                    <svg class="w-5 h-5" fill="none" stroke="currentColor"
                                                                        viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                                            stroke-width="2"
                                                                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15">
                                                                        </path>
                                                                    </svg>
                                                                </button>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="4"
                                                            class="px-6 py-10 text-center text-slate-500 dark:text-slate-400">
                                                            No hay respaldos disponibles aún.
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <script>
                        function runBackup() {
                            Swal.fire({
                                title: 'Generando Respaldo...',
                                html: 'Por favor espere, esto puede tardar unos momentos.<br><br> <span class="text-xs text-slate-500">No cierre esta ventana.</span>',
                                allowOutsideClick: false,
                                showConfirmButton: false,
                                didOpen: () => {
                                    Swal.showLoading();

                                    fetch('{{ route('settings.backup') }}', {
                                        method: 'POST',
                                        headers: {
                                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                            'Accept': 'application/json'
                                        }
                                    })
                                        .then(response => response.json())
                                        .then(data => {
                                            if (data.success) {
                                                Swal.fire({
                                                    icon: 'success',
                                                    title: '¡Completado!',
                                                    text: 'El respaldo se ha generado correctamente.',
                                                    timer: 2000,
                                                    showConfirmButton: false
                                                }).then(() => {
                                                    window.location.reload();
                                                });
                                            } else {
                                                throw new Error(data.message || 'Error desconocido');
                                            }
                                        })
                                        .catch(error => {
                                            Swal.fire({
                                                icon: 'error',
                                                title: 'Error',
                                                text: error.message,
                                            });
                                        });
                                }
                            });
                        }

                        function confirmRestore(path, date) {
                            Swal.fire({
                                title: '¿Restaurar Base de Datos?',
                                html: `
                                    <div class="text-left text-sm text-slate-600 dark:text-slate-300">
                                        <p class="mb-2">Estás a punto de restaurar la base de datos al estado del: <strong>\${date}</strong>.</p>
                                        <p class="mb-4 text-red-600 font-bold">⚠️ ¡CUIDADO! Esto eliminará todos los datos actuales y los reemplazará con los del respaldo.</p>
                                        <p>Para confirmar, escribe <strong>RESTAURAR</strong> en el campo de abajo:</p>
                                    </div>
                                `,
                                input: 'text',
                                inputAttributes: {
                                    autocapitalize: 'off',
                                    placeholder: 'Escribe RESTAURAR para confirmar'
                                },
                                showCancelButton: true,
                                confirmButtonText: 'Restaurar Base de Datos',
                                confirmButtonColor: '#dc2626',
                                showLoaderOnConfirm: true,
                                preConfirm: (inputValue) => {
                                    if (inputValue !== 'RESTAURAR') {
                                        Swal.showValidationMessage('Debes escribir "RESTAURAR" exactamente para continuar.')
                                        return false
                                    }

                                    return fetch('{{ route('settings.backup.restore') }}', {
                                        method: 'POST',
                                        headers: {
                                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                                            'Content-Type': 'application/json',
                                            'Accept': 'application/json'
                                        },
                                        body: JSON.stringify({ path: path })
                                    })
                                        .then(response => response.json())
                                        .then(data => {
                                            if (!data.success) {
                                                throw new Error(data.message || 'Error desconocido');
                                            }
                                            return data;
                                        })
                                        .catch(error => {
                                            Swal.showValidationMessage(`Error: \${error.message}`);
                                        });
                                },
                                allowOutsideClick: () => !Swal.isLoading()
                            }).then((result) => {
                                if (result.isConfirmed) {
                                    Swal.fire({
                                        title: '¡Restaurado!',
                                        text: 'La base de datos ha sido restaurada correctamente.',
                                        icon: 'success'
                                    }).then(() => {
                                        window.location.reload();
                                    });
                                }
                            });
                        }
                    </script>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>