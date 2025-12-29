<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-slate-800 dark:text-slate-200 leading-tight">
            {{ __('Importar Solicitudes Masivas') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-slate-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-slate-900 dark:text-slate-100">

                    <div
                        class="mb-8 p-4 bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800 rounded-lg">
                        <h3 class="font-bold text-blue-800 dark:text-blue-300 text-lg mb-2">Instrucciones</h3>
                        <p class="text-sm text-blue-700 dark:text-blue-400 mb-2">Suba un archivo Excel (.xlsx) con los
                            datos de las solicitudes. La primera fila debe ser el encabezado.</p>
                        <h4 class="font-bold text-sm text-blue-800 dark:text-blue-300 mt-4 mb-2">Columnas Requeridas:
                        </h4>
                        <ul class="list-disc list-inside text-sm text-blue-700 dark:text-blue-400 space-y-1 font-mono">
                            <li>nombre_destinatario</li>
                            <li>cedula (formato 000-0000000-0)</li>
                            <li>telefono</li>
                            <li>direccion</li>
                            <li>sector (opcional)</li>
                            <li>ciudad (opcional)</li>
                            <li>messenger_id (opcional, usar ID numérico)</li>
                            <li>notas (opcional)</li>
                        </ul>
                        <div class="mt-4">
                            <a href="{{ route('carnets.downloadTemplate') }}"
                                class="inline-flex items-center text-sm font-bold text-blue-700 hover:text-blue-900 underline">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                </svg>
                                Descargar Plantilla de Ejemplo
                            </a>
                        </div>
                    </div>

                    @if(session('error'))
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative"
                            role="alert">
                            <strong class="font-bold">Error!</strong>
                            <span class="block sm:inline">{{ session('error') }}</span>
                        </div>
                    @endif

                    <form action="{{ route('carnets.processImport') }}" method="POST" enctype="multipart/form-data"
                        class="space-y-6">
                        @csrf

                        <div>
                            <label class="block mb-2 text-sm font-medium text-slate-900 dark:text-white"
                                for="file_input">Seleccionar Archivo Excel</label>
                            <input
                                class="block w-full text-sm text-slate-900 border border-slate-300 rounded-lg cursor-pointer bg-slate-50 dark:text-slate-400 focus:outline-none dark:bg-slate-700 dark:border-slate-600 dark:placeholder-slate-400"
                                id="file_input" type="file" name="file" accept=".xlsx,.xls,.csv" required>
                        </div>

                        <div class="flex items-center gap-4">
                            <button type="submit"
                                class="px-5 py-2.5 text-sm font-medium text-white bg-indigo-600 rounded-lg hover:bg-indigo-700 focus:ring-4 focus:outline-none focus:ring-indigo-300 dark:focus:ring-indigo-800">
                                Importar Datos
                            </button>
                            <a href="{{ route('carnets.index') }}"
                                class="px-5 py-2.5 text-sm font-medium text-slate-900 focus:outline-none bg-white rounded-lg border border-slate-200 hover:bg-slate-100 hover:text-indigo-700 focus:z-10 focus:ring-4 focus:ring-gray-200 dark:focus:ring-gray-700 dark:bg-slate-800 dark:text-slate-400 dark:border-slate-600 dark:hover:text-white dark:hover:bg-slate-700">
                                Cancelar
                            </a>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>