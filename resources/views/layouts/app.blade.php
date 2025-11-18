<php?
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>CRUD Personas Laravel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Incluyendo Tailwind CSS para estilos básicos -->
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-100">
    <!-- Barra de Navegación Simple -->
    <nav class="bg-white shadow-md p-4 mb-6">
        <div class="container mx-auto flex justify-between items-center">
            <a href="{{ url('/') }}" class="text-xl font-semibold text-gray-800">
                CRUD Laravel Docker
            </a>
            <div>
                <a href="{{ route('personas.index') }}" class="text-gray-600 hover:text-blue-500">Personas</a>
            </div>
        </div>
    </nav>

    <!-- Contenido Principal -->
    <main>
        <!-- Aquí se inyectará el contenido de las vistas (como personas/index.blade.php) -->
        @yield('content') 
    </main>

    <!-- Pie de página (opcional) -->
    <footer class="mt-10 p-4 text-center text-gray-500 text-sm">
        &copy; {{ date('Y') }} CRUD App. Todos los derechos reservados.
    </footer>
</body>
</html>
