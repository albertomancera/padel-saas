<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Padel SaaS</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">

    <nav class="bg-white shadow mb-8">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            
            <div class="font-bold text-xl text-gray-800 flex items-center gap-2">
                🎾 Padel SaaS
            </div>
            
            <div>
                @if (Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="text-gray-700 hover:text-gray-900 font-medium">Mi Panel Privado</a>
                    @else
                        <a href="{{ route('login') }}" class="text-gray-700 hover:text-gray-900 font-medium mr-4">Iniciar Sesión</a>
                        <a href="{{ route('register') }}" class="bg-gray-900 text-white px-4 py-2 rounded-md font-medium hover:bg-gray-800">Registrarse</a>
                    @endauth
                @endif
            </div>

        </div>
    </nav>

    <livewire:pistas-disponibles />

</body>
</html>