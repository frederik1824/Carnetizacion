@if (session('success'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'success',
                title: '¡Éxito!',
                text: "{{ session('success') }}",
                confirmButtonColor: '#4F46E5', // Indigo-600
                background: '#F8FAFC', // Slate-50
                color: '#1E293B', // Slate-800
                iconColor: '#10B981', // Emerald-500
                timer: 3000,
                timerProgressBar: true
            });
        });
    </script>
@endif

@if (session('error'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'error',
                title: 'Error',
                text: "{{ session('error') }}",
                confirmButtonColor: '#EF4444', // Red-500
                background: '#FEF2F2', // Red-50
                color: '#991B1B' // Red-800
            });
        });
    </script>
@endif

@if (session('warning'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'warning',
                title: 'Advertencia',
                text: "{{ session('warning') }}",
                confirmButtonColor: '#F59E0B', // Amber-500
                background: '#FFFBEB', // Amber-50
                color: '#92400E' // Amber-800
            });
        });
    </script>
@endif

@if (session('info'))
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'info',
                title: 'Información',
                text: "{{ session('info') }}",
                confirmButtonColor: '#3B82F6', // Blue-500
                background: '#EFF6FF', // Blue-50
                color: '#1E40AF' // Blue-800
            });
        });
    </script>
@endif

@if ($errors->any())
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            Swal.fire({
                icon: 'error',
                title: 'Hay errores en el formulario',
                html: '<ul class="text-left text-sm space-y-1 list-disc pl-4 text-red-600">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>',
                confirmButtonColor: '#EF4444',
            });
        });
    </script>
@endif