<x-app-layout>
    <x-slot name="header">
        <h2 class="font-bold text-2xl text-slate-800 dark:text-slate-200 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">

            <!-- Stats Grid -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Pending -->
                <div
                    class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-6 flex items-start justify-between relative overflow-hidden group hover:shadow-md transition-shadow">
                    <div class="relative z-10">
                        <div class="text-slate-500 dark:text-slate-400 text-xs font-bold uppercase tracking-wider mb-1">
                            Pendientes</div>
                        <div class="text-3xl font-black text-slate-800 dark:text-slate-200">{{ $stats['pending'] }}
                        </div>
                    </div>
                    <div
                        class="p-3 bg-yellow-50 dark:bg-yellow-900/20 rounded-lg text-yellow-600 dark:text-yellow-400 group-hover:bg-yellow-100 dark:group-hover:bg-yellow-900/30 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>

                <!-- Dispatched -->
                <div
                    class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-6 flex items-start justify-between relative overflow-hidden group hover:shadow-md transition-shadow">
                    <div class="relative z-10">
                        <div class="text-slate-500 dark:text-slate-400 text-xs font-bold uppercase tracking-wider mb-1">
                            En Ruta</div>
                        <div class="text-3xl font-black text-slate-800 dark:text-slate-200">{{ $stats['dispatched'] }}
                        </div>
                    </div>
                    <div
                        class="p-3 bg-blue-50 dark:bg-blue-900/20 rounded-lg text-blue-600 dark:text-blue-400 group-hover:bg-blue-100 dark:group-hover:bg-blue-900/30 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                        </svg>
                    </div>
                </div>

                <!-- Delivered -->
                <div
                    class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-6 flex items-start justify-between relative overflow-hidden group hover:shadow-md transition-shadow">
                    <div class="relative z-10">
                        <div class="text-slate-500 dark:text-slate-400 text-xs font-bold uppercase tracking-wider mb-1">
                            Entregados</div>
                        <div class="text-3xl font-black text-slate-800 dark:text-slate-200">{{ $stats['delivered'] }}
                        </div>
                    </div>
                    <div
                        class="p-3 bg-green-50 dark:bg-green-900/20 rounded-lg text-green-600 dark:text-green-400 group-hover:bg-green-100 dark:group-hover:bg-green-900/30 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7">
                            </path>
                        </svg>
                    </div>
                </div>

                <!-- Returned -->
                <div
                    class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-6 flex items-start justify-between relative overflow-hidden group hover:shadow-md transition-shadow">
                    <div class="relative z-10">
                        <div class="text-slate-500 dark:text-slate-400 text-xs font-bold uppercase tracking-wider mb-1">
                            Devueltos</div>
                        <div class="text-3xl font-black text-slate-800 dark:text-slate-200">{{ $stats['returned'] }}
                        </div>
                    </div>
                    <div
                        class="p-3 bg-red-50 dark:bg-red-900/20 rounded-lg text-red-600 dark:text-red-400 group-hover:bg-red-100 dark:group-hover:bg-red-900/30 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Charts Section -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Trend Chart -->
                <div
                    class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-6">
                    <h3 class="text-lg font-bold text-slate-800 dark:text-slate-200 mb-4">Solicitudes (Últimos 30 días)
                    </h3>
                    <div class="h-64">
                        <canvas id="trendChart"></canvas>
                    </div>
                </div>

                <!-- Status Chart -->
                <div
                    class="bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-6">
                    <h3 class="text-lg font-bold text-slate-800 dark:text-slate-200 mb-4">Distribución por Estado</h3>
                    <div class="h-64 flex justify-center">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>
            </div>

            <!-- Bottom Section -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Messenger Leaderboard -->
                <div
                    class="lg:col-span-1 bg-white dark:bg-slate-800 rounded-xl shadow-sm border border-slate-200 dark:border-slate-700 p-6">
                    <h3 class="text-lg font-bold text-slate-800 dark:text-slate-200 mb-4 flex items-center gap-2">
                        <span class="text-yellow-500">
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path
                                    d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                            </svg>
                        </span>
                        Top Mensajeros
                    </h3>
                    <div class="space-y-4">
                        @foreach($topMessengers as $index => $messenger)
                            <div
                                class="flex items-center justify-between p-3 rounded-lg {{ $index === 0 ? 'bg-yellow-50 dark:bg-yellow-900/10 border border-yellow-100 dark:border-yellow-900/30' : 'bg-slate-50 dark:bg-slate-700/50' }}">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-8 h-8 rounded-full flex items-center justify-center font-bold text-sm {{ $index === 0 ? 'bg-yellow-100/10 text-yellow-600' : 'bg-indigo-100 dark:bg-indigo-900 text-indigo-600 dark:text-indigo-400' }}">
                                        {{ substr($messenger->name, 0, 1) }}
                                    </div>
                                    <div class="font-medium text-slate-700 dark:text-slate-300">{{ $messenger->name }}</div>
                                </div>
                                <div class="text-sm font-bold text-slate-900 dark:text-slate-100">
                                    {{ $messenger->deliveries_count }} <span
                                        class="text-xs font-normal text-slate-500">entregas</span></div>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Expanded Quick Actions -->
                <div class="lg:col-span-2 space-y-6">
                    <!-- Payment Control Card -->
                    <div
                        class="bg-gradient-to-r from-indigo-600 to-indigo-800 rounded-xl shadow-lg shadow-indigo-200 dark:shadow-none p-8 text-white relative overflow-hidden">
                        <div class="absolute top-0 right-0 -mt-4 -mr-4 w-32 h-32 bg-white/10 rounded-full blur-2xl">
                        </div>
                        <div class="relative z-10 flex flex-col md:flex-row justify-between items-center gap-6">
                            <div>
                                <h3 class="text-indigo-100 text-sm font-bold uppercase tracking-wider mb-1">Pagos
                                    Pendientes a Mensajeros</h3>
                                <div class="text-4xl font-black">RD$ {{ number_format($stats['pending_payment'], 2) }}
                                </div>
                                <p class="text-indigo-200 text-sm mt-2">Monto total acumulado por entregar.</p>
                            </div>
                            <a href="{{ route('payments.index') }}"
                                class="group bg-white text-indigo-700 px-6 py-3 rounded-lg font-bold shadow-sm hover:bg-indigo-50 transition-all flex items-center whitespace-nowrap">
                                Gestión de Pagos
                                <svg class="w-4 h-4 ml-2 group-hover:translate-x-1 transition-transform" fill="none"
                                    stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                </svg>
                            </a>
                        </div>
                    </div>

                    <!-- Action Grid -->
                    <div class="grid grid-cols-2 gap-4">
                        <div
                            class="bg-white dark:bg-slate-800 p-6 rounded-xl border border-slate-200 dark:border-slate-700 flex flex-col justify-between">
                            <h4 class="font-bold text-slate-700 dark:text-slate-300">Solicitudes</h4>
                            <div class="flex gap-2 mt-4">
                                <a href="{{ route('carnets.create') }}"
                                    class="flex-1 text-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-bold transition-colors">+
                                    Nueva</a>
                                <a href="{{ route('carnets.index') }}"
                                    class="flex-1 text-center px-4 py-2 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-300 rounded-lg text-sm font-bold transition-colors">Ver
                                    Lista</a>
                            </div>
                        </div>
                        <div
                            class="bg-white dark:bg-slate-800 p-6 rounded-xl border border-slate-200 dark:border-slate-700 flex flex-col justify-between">
                            <h4 class="font-bold text-slate-700 dark:text-slate-300">Mensajeros</h4>
                            <div class="flex gap-2 mt-4">
                                <a href="{{ route('messengers.create') }}"
                                    class="flex-1 text-center px-4 py-2 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg text-sm font-bold transition-colors">+
                                    Nuevo</a>
                                <a href="{{ route('messengers.index') }}"
                                    class="flex-1 text-center px-4 py-2 bg-slate-100 dark:bg-slate-700 hover:bg-slate-200 dark:hover:bg-slate-600 text-slate-700 dark:text-slate-300 rounded-lg text-sm font-bold transition-colors">Ver
                                    Lista</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Chart.js -->
            <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
            <script>
                // Common config
                Chart.defaults.font.family = "'Inter', sans-serif";
                Chart.defaults.color = '#64748b';

                // Trend Chart
                const ctxTrend = document.getElementById('trendChart').getContext('2d');
                new Chart(ctxTrend, {
                    type: 'line',
                    data: {
                        labels: @json($chartTrend['labels']),
                        datasets: [{
                            label: 'Solicitudes',
                            data: @json($chartTrend['data']),
                            borderColor: '#4f46e5',
                            backgroundColor: 'rgba(79, 70, 229, 0.1)',
                            fill: true,
                            tension: 0.4
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { display: false }
                        },
                        scales: {
                            y: { beginAtZero: true, grid: { color: '#f1f5f9' } },
                            x: { grid: { display: false } }
                        }
                    }
                });

                // Status Chart
                const ctxStatus = document.getElementById('statusChart').getContext('2d');
                new Chart(ctxStatus, {
                    type: 'doughnut',
                    data: {
                        labels: @json($chartStatus['labels']),
                        datasets: [{
                            data: @json($chartStatus['data']),
                            backgroundColor: [
                                '#3b82f6', // En Proceso (Blue)
                                '#10b981', // Entregado (Green)
                                '#f59e0b', // En Ruta (Amber)
                                '#ef4444', // Devuelto (Red)
                                '#94a3b8'  // Default
                            ],
                            borderWidth: 0
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: { position: 'bottom' }
                        }
                    }
                });
            </script>

        </div>
    </div>
</x-app-layout>