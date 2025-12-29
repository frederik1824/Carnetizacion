<x-guest-layout>
    <div class="sm:fixed sm:top-0 sm:right-0 p-6 text-right z-10">
        <a href="{{ route('login') }}"
            class="font-semibold text-gray-600 hover:text-gray-900 dark:text-gray-400 dark:hover:text-white focus:outline focus:outline-2 focus:rounded-sm focus:outline-indigo-500">Log
            in</a>
    </div>

    <div class="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-slate-100 dark:bg-slate-900">
        <!-- Logo -->
        <div class="mb-8">
            <x-application-logo class="w-20 h-20 fill-current text-indigo-600" />
            <h1 class="mt-4 text-3xl font-black text-slate-800 dark:text-slate-200 text-center">Rastreo de Carnets</h1>
        </div>

        <div
            class="w-full sm:max-w-md mt-6 px-6 py-8 bg-white dark:bg-slate-800 shadow-md overflow-hidden sm:rounded-xl border border-slate-200 dark:border-slate-700">
            <!-- Session Status -->
            <x-auth-session-status class="mb-4" :status="session('status')" />

            <!-- Validation Errors -->
            @if(session('error'))
                <div class="mb-4 bg-red-50 text-red-600 p-3 rounded-lg text-sm font-bold border border-red-200">
                    {{ session('error') }}
                </div>
            @endif

            <form method="POST" action="{{ route('tracking.search') }}">
                @csrf

                <!-- Tracking Input -->
                <div>
                    <x-input-label for="tracking" :value="__('Número de Tracking o Cédula')" class="text-lg mb-2" />
                    <x-text-input id="tracking"
                        class="block mt-1 w-full text-center text-xl font-mono tracking-wider py-3" type="text"
                        name="tracking" :value="old('tracking')" required autofocus
                        placeholder="EJ: K8S9D2A o 001-..." />
                    <x-input-error :messages="$errors->get('tracking')" class="mt-2" />
                </div>

                <div class="mt-8">
                    <button type="submit"
                        class="w-full justify-center py-4 bg-indigo-600 hover:bg-indigo-700 text-white rounded-lg font-bold text-lg shadow-lg shadow-indigo-200 dark:shadow-none transition-all hover:scale-[1.02]">
                        Rastrear Solicitud
                    </button>
                </div>
            </form>
        </div>

        <p class="mt-8 text-center text-sm text-slate-500">
            Sistema de Carnetización &copy; {{ date('Y') }}
        </p>
    </div>
</x-guest-layout>