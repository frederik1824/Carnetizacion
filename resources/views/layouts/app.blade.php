<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="icon" href="{{ asset('img/logo.png') }}">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- NProgress -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/nprogress/0.2.0/nprogress.min.css"
        integrity="sha512-42kB9yDlYiCEfx2xVwq0q7hT4uf26FUgSIZBK8uiaEnTdShXjwr8Ip1V4xGJMg3mHkUt9nNuTDxunHF0/EgxLQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        #nprogress .bar {
            background: #4f46e5 !important;
            height: 3px !important;
        }

        #nprogress .peg {
            box-shadow: 0 0 10px #4f46e5, 0 0 5px #4f46e5 !important;
        }
    </style>
    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body {
            font-family: 'Inter', sans-serif;
        }

        @media print {
            @page {
                margin: 0;
                size: auto;
            }

            body {
                margin: 1.6cm;
            }
        }

        [x-cloak] {
            display: none !important;
        }
    </style>
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('layoutData', () => ({
                commandOpen: false,
                term: '',
                items: [
                    { title: 'Dashboard', url: '{{ route('dashboard') }}', icon: 'ChartPieIcon' },
                    { title: 'Nueva Solicitud', url: '{{ route('carnets.create') }}', icon: 'PlusIcon' },
                    { title: 'Lista de Solicitudes', url: '{{ route('carnets.index') }}', icon: 'ListBulletIcon' },
                    { title: 'Mensajeros', url: '{{ route('messengers.index') }}', icon: 'UsersIcon' },
                    { title: 'Hojas de Ruta', url: '{{ route('routing-sheets.index') }}', icon: 'DocumentTextIcon' },
                    { title: 'Novedades / Roadmap', url: '#', action: 'showRoadmap', icon: 'SparklesIcon' },
                    @if(auth()->user()->role === 'admin')
                                { title: 'Usuarios', url: '{{ route('users.index') }}', icon: 'UserGroupIcon' },
                        { title: 'Configuración', url: '{{ route('settings.index') }}', icon: 'Cog6ToothIcon' },
                        { title: 'Logs de Actividad', url: '{{ route('activity.index') }}', icon: 'ClockIcon' },
                        { title: 'Cuadre', url: '{{ route('settlements.index') }}', icon: 'CalculatorIcon' },
                        { title: 'Pagos', url: '{{ route('payments.index') }}', icon: 'CurrencyDollarIcon' },
                        { title: 'Importar Solicitudes', url: '{{ route('carnets.import') }}', icon: 'ArrowUpTrayIcon' },
                    @endif
                ],
                get filteredItems() {
                    if (this.term === '') return this.items;
                    return this.items.filter(item => item.title.toLowerCase().includes(this.term.toLowerCase()));
                },
                select(item) {
                    if (item.action === 'showRoadmap') {
                        this.commandOpen = false;
                        this.showRoadmap();
                    } else {
                        window.location.href = item.url;
                    }
                },
                showRoadmap() {
                    Swal.fire({
                        title: '<span class="text-indigo-600">🚀 Roadmap & Novedades</span>',
                        html: `
                            <div class="text-left text-sm space-y-4">
                                <div class="p-3 bg-indigo-50 rounded-lg border border-indigo-100">
                                    <h4 class="font-bold text-indigo-700 mb-2">🎨 UI/UX Profesional</h4>
                                    <ul class="list-disc pl-4 space-y-1 text-slate-600">
                                        <li><strong>Alertas Modernas:</strong> Notificaciones animadas con SweetAlert2.</li>
                                        <li><strong>Carga Fluida:</strong> Barra de progreso NProgress en navegación.</li>
                                        <li><strong>Command Palette:</strong> Presiona <kbd class="px-2 py-0.5 bg-white border border-slate-300 rounded text-xs font-mono">Ctrl + K</kbd> para acceso rápido.</li>
                                    </ul>
                                </div>
                                <div class="p-3 bg-emerald-50 rounded-lg border border-emerald-100">
                                    <h4 class="font-bold text-emerald-700 mb-2">⚙️ Sistema & Configuración</h4>
                                    <ul class="list-disc pl-4 space-y-1 text-slate-600">
                                        <li><strong>Ajustes Dinámicos:</strong> Gestión de precios y empresa desde el panel.</li>
                                        <li><strong>Seguridad:</strong> Logs de actividad detallados por usuario.</li>
                                        <li><strong>Respaldos:</strong> Copias de seguridad automáticas diarias (01:30 AM).</li>
                                    </ul>
                                </div>
                            </div>
                        `,
                        icon: null,
                        confirmButtonText: '¡Entendido!',
                        confirmButtonColor: '#4f46e5',
                        width: '600px',
                        padding: '2em',
                        backdrop: `rgba(0,0,123,0.1)`
                    });
                }
            }));
        });
    </script>
</head>

<body
    class="font-sans antialiased text-slate-600 dark:text-slate-300 bg-slate-50 dark:bg-slate-900 transition-colors duration-300"
    x-data="layoutData" @keydown.window.ctrl.k.prevent="commandOpen = !commandOpen"
    @keydown.escape.window="commandOpen = false">

    <!-- NProgress Script -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/nprogress/0.2.0/nprogress.min.js"
        integrity="sha512-bUg5gaqB9lvXAH9eWhPzxrXlqJ9G5MD+i4sRmeHoA8yB1u+2DoDphj437gw2cAS7/9tZ3j02XL9E6kl1w=="
        crossorigin="anonymous" referrerpolicy="no-referrer"></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => { NProgress.done(); });
        window.addEventListener('beforeunload', () => { NProgress.start(); });
    </script>

    <div class="min-h-screen bg-slate-50 dark:bg-slate-900 transition-colors duration-300">
        <div class="print:hidden">
            @include('layouts.navigation')
        </div>

        <!-- Page Heading -->
        @if (isset($header))
            <header class="bg-white dark:bg-slate-800 shadow print:hidden transition-colors duration-300">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    <div class="text-slate-800 dark:text-slate-200">
                        {{ $header }}
                    </div>
                </div>
            </header>
        @endif

        <!-- Page Content -->
        <main>
            {{ $slot }}
        </main>
    </div>
    @include('layouts.alerts')

    <!-- Command Palette Modal -->
    <div x-show="commandOpen" x-cloak class="relative z-50" aria-labelledby="modal-title" role="dialog"
        aria-modal="true">
        <div class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm transition-opacity" x-show="commandOpen"
            x-transition.opacity></div>

        <div class="fixed inset-0 z-10 overflow-y-auto p-4 sm:p-6 md:p-20">
            <div class="mx-auto max-w-2xl transform divide-y divide-slate-100 dark:divide-slate-700 overflow-hidden rounded-xl bg-white dark:bg-slate-800 shadow-2xl ring-1 ring-black ring-opacity-5 transition-all"
                x-show="commandOpen" x-transition.scale @click.away="commandOpen = false">

                <div class="relative">
                    <svg class="pointer-events-none absolute top-3.5 left-4 h-5 w-5 text-slate-400" viewBox="0 0 20 20"
                        fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd"
                            d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z"
                            clip-rule="evenodd" />
                    </svg>
                    <input type="text"
                        class="h-12 w-full border-0 bg-transparent pl-11 pr-4 text-slate-900 dark:text-white placeholder:text-slate-400 focus:ring-0 sm:text-sm"
                        placeholder="Buscar comando... (Esc para salir)" x-model="term" x-ref="searchInput"
                        @keydown.window.ctrl.k="$nextTick(() => $refs.searchInput.focus())">
                </div>

                <ul class="max-h-96 scroll-py-3 overflow-y-auto p-3" id="options" role="listbox">
                    <template x-for="item in filteredItems" :key="item.url">
                        <li class="group flex cursor-pointer select-none rounded-xl p-3 hover:bg-slate-100 dark:hover:bg-slate-700"
                            id="option-1" role="option" tabindex="-1" @click="select(item)">
                            <div
                                class="flex h-10 w-10 flex-none items-center justify-center rounded-lg bg-indigo-50 dark:bg-indigo-900/30 group-hover:bg-white dark:group-hover:bg-slate-600">
                                <svg class="h-6 w-6 text-indigo-600 dark:text-indigo-400" fill="none"
                                    viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
                                </svg>
                            </div>
                            <div class="ml-4 flex-auto">
                                <p class="text-sm font-medium text-slate-700 dark:text-slate-200" x-text="item.title">
                                </p>
                                <p class="text-sm text-slate-500 dark:text-slate-400" x-text="item.url"></p>
                            </div>
                        </li>
                    </template>

                    <div x-show="filteredItems.length === 0" class="py-14 px-6 text-center text-sm sm:px-14">
                        <svg class="mx-auto h-6 w-6 text-slate-400" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z" />
                        </svg>
                        <p class="mt-4 font-semibold text-slate-900 dark:text-white">No se encontraron resultados</p>
                        <p class="mt-2 text-slate-500 dark:text-slate-400">Intenta con 'Dashboard', 'Nueva',
                            'Usuarios'...</p>
                    </div>
                </ul>
            </div>
        </div>
    </div>
</body>

</html>