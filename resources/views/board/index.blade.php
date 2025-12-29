<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-slate-800 dark:text-slate-200 leading-tight">
                {{ __('Tablero de Gestión') }}
            </h2>
            <div class="text-sm text-slate-500">
                Arrastra las tarjetas para cambiar su estado
            </div>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-100 dark:bg-slate-900 min-h-screen">
        <div class="max-w-full mx-auto sm:px-6 lg:px-8">
            <!-- Kanban Container -->
            <div class="flex overflow-x-auto pb-8 space-x-6">
                
                <!-- Status Columns -->
                @foreach(['SOLICITADO', 'EN PROCESO', 'EN RUTA', 'ENTREGADO'] as $status)
                    <div class="flex-shrink-0 w-80 flex flex-col bg-slate-200 dark:bg-slate-800 rounded-xl max-h-[calc(100vh-12rem)]">
                        <!-- Column Header -->
                        <div class="p-4 flex items-center justify-between border-b border-slate-300 dark:border-slate-700">
                            <h3 class="font-bold text-slate-700 dark:text-slate-200 text-sm uppercase tracking-wide">
                                {{ $status }}
                            </h3>
                            <span class="bg-indigo-100 text-indigo-800 text-xs font-semibold px-2.5 py-0.5 rounded dark:bg-indigo-900 dark:text-indigo-300">
                                {{ $carnets->get($status)?->count() ?? 0 }}
                            </span>
                        </div>

                        <!-- Cards Container -->
                        <div class="p-3 flex-1 overflow-y-auto space-y-3 kanban-column" data-status="{{ $status }}">
                            @forelse($carnets->get($status) ?? [] as $carnet)
                                <div class="bg-white dark:bg-slate-700 p-4 rounded-lg shadow-sm border border-slate-200 dark:border-slate-600 cursor-move hover:shadow-md transition-shadow group relative"
                                     data-id="{{ $carnet->id }}">
                                    <!-- Card Content -->
                                    <div class="flex justify-between items-start mb-2">
                                        <span class="text-xs font-mono text-slate-400">#{{ $carnet->id }}</span>
                                        @if($carnet->paid)
                                            <span class="text-green-500" title="Pagado">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                            </span>
                                        @endif
                                    </div>
                                    
                                    <h4 class="font-semibold text-slate-900 dark:text-white mb-1">
                                        {{ $carnet->name }}
                                    </h4>
                                    <p class="text-xs text-slate-500 dark:text-slate-400 mb-3 truncate">
                                        {{ $carnet->company_name ?? 'Sin Empresa' }}
                                    </p>

                                    <div class="flex items-center justify-between pt-3 border-t border-slate-100 dark:border-slate-600">
                                        <div class="flex items-center space-x-2">
                                            @if($carnet->messenger)
                                                <div class="w-6 h-6 rounded-full bg-indigo-500 flex items-center justify-center text-xs text-white" title="{{ $carnet->messenger->name }}">
                                                    {{ substr($carnet->messenger->name, 0, 1) }}
                                                </div>
                                            @else
                                                 <div class="w-6 h-6 rounded-full bg-slate-300 dark:bg-slate-500 flex items-center justify-center text-xs text-white">?</div>
                                            @endif
                                        </div>
                                        <div class="text-[10px] text-slate-400">
                                            {{ $carnet->updated_at->diffForHumans() }}
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <div class="text-center py-4 text-slate-400 text-xs italic opacity-50">
                                    Sin items
                                </div>
                            @endforelse
                        </div>
                    </div>
                @endforeach

            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const columns = document.querySelectorAll('.kanban-column');
            
            columns.forEach(column => {
                new Sortable(column, {
                    group: 'kanban', // set both lists to same group
                    animation: 150,
                    ghostClass: 'bg-indigo-50',
                    onEnd: function (evt) {
                        const itemEl = evt.item;
                        const newStatus = evt.to.getAttribute('data-status');
                        const carnetId = itemEl.getAttribute('data-id');
                        const oldStatus = evt.from.getAttribute('data-status');

                        if (newStatus === oldStatus) return;

                        // Optimistic UI update already happened via Sortable
                        // Send request to backend
                        fetch('{{ route('board.updateStatus') }}', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                            },
                            body: JSON.stringify({
                                carnet_id: carnetId,
                                status: newStatus
                            })
                        })
                        .then(response => response.json())
                        .then(data => {
                            if (!data.success) {
                                // Revert move if failed
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Error',
                                    text: data.message || 'No se pudo actualizar el estado.',
                                    toast: true,
                                    position: 'top-end',
                                    showConfirmButton: false,
                                    timer: 3000
                                });
                                // Logic to revert DOM change could go here, but reload is safer for sync
                                setTimeout(() => location.reload(), 1000); 
                            } else {
                                const Toast = Swal.mixin({
                                    toast: true,
                                    position: 'top-end',
                                    showConfirmButton: false,
                                    timer: 3000,
                                    timerProgressBar: true
                                });
                                Toast.fire({
                                    icon: 'success',
                                    title: 'Estado actualizado'
                                });
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            // Revert
                            setTimeout(() => location.reload(), 1000);
                        });
                    }
                });
            });
        });
    </script>
</x-app-layout>