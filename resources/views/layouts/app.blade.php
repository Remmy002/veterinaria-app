<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'Inicio') — Veterinaria MQCR</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">

  <nav class="bg-emerald-800 text-white px-6 py-3 flex items-center justify-between">
    <a href="{{ route('mascotas.index') }}" class="font-bold text-lg">🐾 Veterinaria MQCR</a>
    <a href="{{ route('mascotas.create') }}"
       class="bg-white text-emerald-800 hover:bg-emerald-100 px-3 py-1 rounded text-sm font-medium">
      + Nueva Mascota
    </a>
  </nav>

  @if(session('success'))
    <div class="bg-green-100 border-l-4 border-green-500 text-green-800 px-4 py-3 m-4 rounded">
      {{ session('success') }}
    </div>
  @endif

  <main class="container mx-auto px-4 py-8 flex-grow">
    @yield('content')
  </main>

  <footer class="bg-emerald-800 text-emerald-200 text-center py-4 text-sm mt-8">
    &copy; {{ date('Y') }} UATF — INF560 Desarrollo Web Backend — Veterinaria MQCR
  </footer>
</body>
</html>