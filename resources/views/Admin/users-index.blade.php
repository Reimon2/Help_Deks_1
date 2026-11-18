<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Personal - Administrador UPTECMS</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        html {
            font-size: 18.5px;
        }
        body {
            background: linear-gradient(rgba(0, 0, 0, 0.25), rgba(0, 0, 0, 0.25)), url("{{ asset('img/fondo1.jpg') }}") no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
        }
    </style>
</head>
<body class="min-h-screen font-sans antialiased text-black p-4 md:p-6 flex items-center justify-center">

    <div class="absolute inset-0 bg-cover bg-center bg-no-repeat z-0" style="background-image: url('/img/fondo1.jpg');"></div>
    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-xs z-0"></div>

    <div class="w-full max-w-[1400px] mx-auto bg-white rounded-3xl shadow-xl p-6 md:p-8 relative z-10 flex flex-col min-h-[80vh]">
        
        <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6 border-b border-slate-100 pb-5">
            <div>
                <h1 class="text-2xl font-black tracking-tight text-black">Gestión de Cuentas (Técnicos y Analistas)</h1>
                <p class="text-xs text-slate-500 font-medium">Control general del personal registrado en la plataforma.</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.dashboard') }}" class="bg-slate-100 hover:bg-slate-200 text-slate-700 px-4 py-2 rounded-xl text-xs font-bold transition">
                    <i class="fa-solid fa-house mr-1"></i> Dashboard Admin
                </a>
                <a href="{{ route('admin.users.create') }}" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl text-xs font-bold transition shadow-sm">
                    <i class="fa-solid fa-user-plus mr-1"></i> Nuevo Usuario
                </a>
            </div>
        </header>

        <!-- Tarjetas de Resumen de Roles -->
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mb-6">
            <div class="bg-blue-50 border border-blue-100 p-4 rounded-2xl flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-blue-500">Total Analistas</span>
                    <h3 class="text-2xl font-black text-blue-700 mt-0.5">{{ $totalAnalistas }}</h3>
                </div>
                <div class="w-10 h-10 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center font-bold">
                    <i class="fa-solid fa-user-tie"></i>
                </div>
            </div>
            <div class="bg-orange-50 border border-orange-100 p-4 rounded-2xl flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider text-orange-500">Total Técnicos</span>
                    <h3 class="text-2xl font-black text-orange-700 mt-0.5">{{ $totalTecnicos }}</h3>
                </div>
                <div class="w-10 h-10 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center font-bold">
                    <i class="fa-solid fa-screwdriver-wrench"></i>
                </div>
            </div>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold rounded-xl p-4 mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="w-full border border-slate-100 rounded-2xl overflow-hidden shadow-xs flex-1">
            <table class="w-full text-left border-collapse bg-white">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-100 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                        <th class="p-4">Nombre</th>
                        <th class="p-4">Correo Electrónico</th>
                        <th class="p-4">Rol Asignado</th>
                        <th class="p-4 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="text-xs divide-y divide-slate-100 font-medium">
                    @foreach($usuarios as $user)
                    <tr class="hover:bg-slate-50/80 transition-colors">
                        <td class="p-4 font-bold text-black">{{ $user->name }}</td>
                        <td class="p-4 text-slate-500">{{ $user->email }}</td>
                        <td class="p-4">
                            @if($user->rol == 'admin')
                                <span class="bg-red-100 text-red-800 text-[9px] font-black px-2 py-0.5 rounded-md uppercase">Administrador</span>
                            @elseif($user->rol == 'analista')
                                <span class="bg-blue-100 text-blue-800 text-[9px] font-black px-2 py-0.5 rounded-md uppercase">Analista</span>
                            @else
                                <span class="bg-orange-100 text-orange-800 text-[9px] font-black px-2 py-0.5 rounded-md uppercase">Técnico</span>
                            @endif
                        </td>
                        <td class="p-4 text-center">
                            @if(auth()->id() !== $user->id)
                            <form action="{{ route('admin.users.destroy', $user->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" onclick="return confirm('¿Estás seguro de eliminar esta cuenta?')" class="bg-red-50 text-red-600 hover:bg-red-600 hover:text-white px-3 py-1.5 rounded-xl font-bold transition-all text-[11px] cursor-pointer shadow-2xs inline-flex items-center gap-1">
                                    <i class="fa-solid fa-trash"></i> Eliminar
                                </button>
                            </form>
                            @else
                            <span class="text-slate-400 text-[10px] italic">Cuenta actual</span>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

    </div>

    <script>
            let tiempoInactividad;
            const DOS_HORAS = 120 * 60 * 1000; // 2 horas en milisegundos

            function reiniciarTemporizador() {
                clearTimeout(tiempoInactividad);
                tiempoInactividad = setTimeout(() => {
                window.location.href = "{{ route('login') }}";
            }, DOS_HORAS);
            }

            // Reinicia el contador cada vez que el usuario interactúa con la página
            window.onload = reiniciarTemporizador;
            document.onmousemove = reiniciarTemporizador;
            document.onkeypress = reiniciarTemporizador;
            document.onclick = reiniciarTemporizador;
            document.onscroll = reiniciarTemporizador;
        </script>

</body>
</html>