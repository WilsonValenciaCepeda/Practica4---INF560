<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Notas App - @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body {
            background-color: #0a0a0a;
            font-family: 'Inter', system-ui, -apple-system, sans-serif;
        }
        .card-hover {
            transition: all 0.2s ease;
        }
        .card-hover:hover {
            transform: translateY(-2px);
            background-color: #1f1f1f;
        }
        ::-webkit-scrollbar {
            width: 8px;
        }
        ::-webkit-scrollbar-track {
            background: #1a1a1a;
        }
        ::-webkit-scrollbar-thumb {
            background: #3a3a3a;
            border-radius: 4px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #555;
        }
    </style>
</head>
<body class="antialiased">

    <div class="max-w-5xl mx-auto px-4 py-8">
        <!-- Header elegante -->
        <div class="text-center mb-10">
            <h1 class="text-4xl font-light tracking-wide text-white mb-2">
                📓 <span class="bg-gradient-to-r from-gray-300 to-gray-500 bg-clip-text text-transparent">Notas App</span>
            </h1>
            <p class="text-gray-500 text-sm font-light">Organiza tus ideas con claridad</p>
            <div class="w-24 h-px bg-gradient-to-r from-transparent via-gray-600 to-transparent mx-auto mt-4"></div>
        </div>

        <!-- Mensajes flash -->
        @if(session('success'))
            <div class="mb-6 p-4 rounded-lg border border-green-800 bg-green-950/30 text-green-300 text-sm text-center backdrop-blur-sm">
                ✨ {{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>

</body>
</html>