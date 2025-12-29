<x-guest-layout>
    <div class="min-h-screen flex flex-col items-center pt-6 sm:pt-12 bg-slate-100 dark:bg-slate-900">

        <div class="w-full sm:max-w-xl px-6">
            <a href="{{ route('tracking.index') }}"
                class="inline-flex items-center text-indigo-600 dark:text-indigo-400 font-bold hover:underline mb-6">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                Volver al buscador
            </a>

            <div
                class="bg-white dark:bg-slate-800 shadow-xl overflow-hidden sm:rounded-2xl border border-slate-200 dark:border-slate-700">
                <!-- Header -->
                <div
                    class="px-8 py-6 bg-slate-50 dark:bg-slate-900 border-b border-slate-100 dark:border-slate-700 flex justify-between items-center">
                    <div>
                        <div class="text-sm font-bold text-slate-400 uppercase tracking-widest">Solicitud</div>
                        <div class="text-2xl font-black text-indigo-600 dark:text-indigo-400 font-mono">
                            {{ $carnet->tracking_code }}</div>
                    </div>
                    @php
                        $statusConfig = [
                            'EN PROCESO' => ['icon' => 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z', 'color' => 'text-blue-500', 'bg' => 'bg-blue-50', 'label' => 'En Preparación'],
                            'EN RUTA' => ['icon' => 'M13 10V3L4 14h7v7l9-11h-7z', 'color' => 'text-amber-500', 'bg' => 'bg-amber-50', 'label' => 'En Camino'],
                            'ENTREGADO' => ['icon' => 'M5 13l4 4L19 7', 'color' => 'text-emerald-500', 'bg' => 'bg-emerald-50', 'label' => 'Entregado'],
                            'DEVUELTO' => ['icon' => 'M6 18L18 6M6 6l12 12', 'color' => 'text-rose-500', 'bg' => 'bg-rose-50', 'label' => 'No Entregado'],
                        ];
                        // Fallback logic loosely based on logic elsewhere if needed, but for now exact match
                        $status = $statusConfig[$carnet->status] ?? $statusConfig['EN PROCESO'];
                    @endphp
                    <div class="{{ $status['bg'] }} p-3 rounded-full">
                        <svg class="w-8 h-8 {{ $status['color'] }}" fill="none" stroke="currentColor"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="{{ $status['icon'] }}"></path>
                        </svg>
                    </div>
                </div>

                <!-- Content -->
                <div class="p-8 space-y-6">
                    <div class="text-center mb-8">
                        <h2 class="text-3xl font-bold text-slate-800 dark:text-slate-200 mb-2">{{ $carnet->status }}
                        </h2>
                        <p class="text-slate-500 dark:text-slate-400">Estado actual de tu solicitud</p>
                    </div>

                    <!-- Progress Bar -->
                    <div class="relative">
                        <div class="absolute top-1/2 left-0 w-full h-1 bg-slate-100 dark:bg-slate-700 -z-10 rounded">
                        </div>
                        <div class="flex justify-between w-full max-w-xs mx-auto">
                            <!-- Step 1 -->
                            <div class="flex flex-col items-center gap-2">
                                <div class="w-4 h-4 rounded-full bg-indigo-600 ring-4 ring-white dark:ring-slate-800">
                                </div>
                                <span class="text-xs font-bold text-indigo-600">Recibido</span>
                            </div>
                            <!-- Step 2 -->
                            <div class="flex flex-col items-center gap-2">
                                <div
                                    class="w-4 h-4 rounded-full {{ in_array($carnet->status, ['EN RUTA', 'ENTREGADO', 'DEVUELTO']) ? 'bg-indigo-600' : 'bg-slate-300' }} ring-4 ring-white dark:ring-slate-800">
                                </div>
                                <span
                                    class="text-xs font-bold {{ in_array($carnet->status, ['EN RUTA', 'ENTREGADO', 'DEVUELTO']) ? 'text-indigo-600' : 'text-slate-400' }}">En
                                    Ruta</span>
                            </div>
                            <!-- Step 3 -->
                            <div class="flex flex-col items-center gap-2">
                                <div
                                    class="w-4 h-4 rounded-full {{ in_array($carnet->status, ['ENTREGADO', 'DEVUELTO']) ? ($carnet->status == 'DEVUELTO' ? 'bg-rose-500' : 'bg-indigo-600') : 'bg-slate-300' }} ring-4 ring-white dark:ring-slate-800">
                                </div>
                                <span
                                    class="text-xs font-bold {{ in_array($carnet->status, ['ENTREGADO', 'DEVUELTO']) ? ($carnet->status == 'DEVUELTO' ? 'text-rose-600' : 'text-indigo-600') : 'text-slate-400' }}">Final</span>
                            </div>
                        </div>
                    </div>

                    <!-- Details -->
                    <div class="grid grid-cols-2 gap-4 pt-6 border-t border-slate-100 dark:border-slate-700">
                        <div>
                            <div class="text-xs text-slate-400 font-bold uppercase">Destinatario</div>
                            <div class="text-slate-800 dark:text-slate-200 font-medium">{{ $carnet->recipient_name }}
                            </div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-400 font-bold uppercase">Fecha Solicitud</div>
                            <div class="text-slate-800 dark:text-slate-200 font-medium">
                                {{ $carnet->created_at->format('d M Y') }}</div>
                        </div>
                        <div>
                            <div class="text-xs text-slate-400 font-bold uppercase">Ciudad</div>
                            <div class="text-slate-800 dark:text-slate-200 font-medium">{{ $carnet->city ?? 'N/A' }}
                            </div>
                        </div>
                        @if($carnet->status == 'ENTREGADO' && $carnet->delivered_at)
                            <div>
                                <div class="text-xs text-emerald-500 font-bold uppercase">Entregado el</div>
                                <div class="text-emerald-700 dark:text-emerald-400 font-bold">
                                    {{ $carnet->delivered_at->format('d/m/Y h:i A') }}</div>
                            </div>
                        @endif
                        @if($carnet->status == 'DEVUELTO')
                            <div
                                class="col-span-2 bg-rose-50 dark:bg-rose-900/20 p-3 rounded-lg border border-rose-100 dark:border-rose-900/30">
                                <div class="text-xs text-rose-500 font-bold uppercase">Motivo Devolución</div>
                                <div class="text-rose-700 dark:text-rose-400 font-bold">{{ $carnet->motivo_no_entrega }}
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>