<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Técnico - HelpDesk UPTECMS</title>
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

    <div class="w-full max-w-[1600px] mx-auto flex flex-col lg:flex-row min-h-[calc(100vh-2rem)] gap-5">
        
        <!-- Sidebar Naranja Flotante -->
        <aside class="w-full lg:w-64 bg-[#FF9924] rounded-3xl shadow-xl p-6 flex flex-col justify-between">
            <div class="sidebar-top flex flex-col items-center text-center w-full">
                <!-- Logo Centrado -->
                <div class="logo-container mx-auto" style="background: white; padding: 12px; border-radius: 16px; width: 85px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); margin-bottom: 12px; display: flex; justify-content: center; align-items: center;">
                    <img src="{{ asset('img/logo.png') }}" alt="UPTECMS" style="width: 100%; height: auto; display: block;">
                </div>
                <div class="brand-name font-extrabold text-white text-base tracking-wide text-center">UPTECMS</div>
                <div class="role-badge bg-[#002142] text-white text-[10px] font-extrabold px-3 py-1 rounded-xl uppercase mt-1 mb-6 text-center inline-block">
                    TÉCNICO
                </div>

                <div class="w-full text-left text-[10px] font-extrabold uppercase tracking-wider text-white/80 mb-3">MENÚ TÉCNICO</div>
                <nav class="w-full flex flex-col gap-2">
                    <a href="{{ route('tecnico.dashboard') }}" class="flex items-center gap-3 text-white hover:bg-white/15 px-4 py-3 rounded-xl font-semibold transition-all">
                        <i class="fa-solid fa-house"></i> Home
                    </a>
                    <a href="{{ route('tecnico.create') }}" class="flex items-center gap-3 py-2.5 px-4 rounded-xl text-white font-semibold text-sm hover:bg-white/10 transition">
                        <i class="fa-solid fa-plus-circle"></i> Crear Ticket
                    </a>
                    <a href="{{ route('tecnico.mis-tickets') }}" class="flex items-center gap-3 text-white hover:bg-white/15 px-4 py-3 rounded-xl font-semibold transition-all">
                        <i class="fa-solid fa-clipboard-list"></i> Mis Tickets
                    </a>
                </nav>
            </div>

            <div class="border-t border-white/30 pt-4 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <div class="w-9 h-9 bg-[#002142] text-white rounded-xl font-bold flex items-center justify-center text-xs">
                        {{ strtoupper(substr(auth()->user()->name, 0, 2)) }}
                    </div>
                    <div class="overflow-hidden">
                        <h5 class="text-xs font-bold text-white truncate max-w-[100px]">{{ auth()->user()->name }}</h5>
                        <span class="text-[9px] text-white/80">Soporte Técnico</span>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="text-white hover:text-[#002142] transition cursor-pointer text-sm" title="Cerrar Sesión">
                        <i class="fa-solid fa-right-from-bracket"></i>
                    </button>
                </form>
            </div>
        </aside>

        <!-- Panel Blanco Principal -->
        <main class="flex-1 bg-white/95 backdrop-blur-md rounded-3xl p-6 md:p-8 shadow-2xl flex flex-col gap-6 overflow-y-auto">
            
            <!-- Cabecera -->
            <div class="flex justify-between items-center">
                <div>
                    <h1 class="text-2xl font-black text-slate-900">Gestión de Tickets Asignados</h1>
                    <p class="text-xs text-slate-500 mt-0.5">Atención y seguimiento de casos asignados a ti.</p>
                </div>
                <div class="bg-slate-100 px-4 py-2 rounded-xl text-xs font-bold text-slate-600">
                    {{ now()->locale('es')->isoFormat('MMMM, YYYY') }}
                </div>
            </div>

            <!-- Métricas Asignadas -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                <a href="{{ route('tecnico.dashboard') }}" class="bg-slate-50 border border-slate-200 rounded-2xl p-5 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-bold text-slate-500 uppercase">Mis Asignados</span>
                        <h3 class="text-2xl font-black text-black">{{ $total }}</h3>
                    </div>
                    <div class="bg-white p-3 rounded-xl border border-slate-200 text-blue-600"><i class="fa-solid fa-folder"></i></div>
                </a>

                <a href="{{ route('tecnico.dashboard', ['estado' => 'Abierto']) }}" class="bg-slate-50 border border-slate-200 rounded-2xl p-5 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-bold text-slate-500 uppercase">Por Atender</span>
                        <h3 class="text-2xl font-black text-black">{{ $abiertos }}</h3>
                    </div>
                    <div class="bg-white p-3 rounded-xl border border-slate-200 text-red-600"><i class="fa-solid fa-clock"></i></div>
                </a>

                <a href="{{ route('tecnico.dashboard', ['estado' => 'Pendiente']) }}" class="bg-slate-50 border border-slate-200 rounded-2xl p-5 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-bold text-slate-500 uppercase">En Espera</span>
                        <h3 class="text-2xl font-black text-black">{{ $pendientes }}</h3>
                    </div>
                    <div class="bg-white p-3 rounded-xl border border-slate-200 text-amber-600"><i class="fa-solid fa-spinner"></i></div>
                </a>

                <a href="{{ route('tecnico.dashboard', ['estado' => 'Cerrado']) }}" class="bg-slate-50 border border-slate-200 rounded-2xl p-5 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-bold text-slate-500 uppercase">Resueltos</span>
                        <h3 class="text-2xl font-black text-black">{{ $cerrados }}</h3>
                    </div>
                    <div class="bg-white p-3 rounded-xl border border-slate-200 text-emerald-600"><i class="fa-solid fa-circle-check"></i></div>
                </a>
            </div>

            <!-- Tabla de Tickets Asignados al Técnico -->
            <div class="bg-slate-50 border border-slate-200 rounded-2xl p-5 flex flex-col justify-between flex-1">
                <div>
                    <h3 class="text-sm font-bold text-slate-800 mb-4">Listado de Casos</h3>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="border-b border-slate-200 text-[10px] font-extrabold text-slate-400 uppercase">
                                    <th class="pb-3">ID TICKET</th>
                                    <th class="pb-3">SOLICITANTE</th>
                                    <th class="pb-3">UBICACIÓN</th>
                                    <th class="pb-3">ASUNTO</th>
                                    <th class="pb-3">ESTADO</th>
                                    <th class="pb-3 text-center">ACCIONES</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-600">
                                @forelse($ticketsAsignados as $t)
                                    <tr class="hover:bg-slate-100/60 transition">
                                        <td class="py-3 font-bold text-blue-600">TK-00{{ $t->id }}</td>
                                        <td class="py-3"><strong>{{ $t->nombres }} {{ $t->apellidos }}</strong></td>
                                        <td class="py-3">{{ $t->departamento }}</td>
                                        <td class="py-3 truncate max-w-[200px]">{{ $t->asunto }}</td>
                                        <td class="py-3">
                                            <span class="px-2 py-0.5 rounded-md text-[9px] font-extrabold uppercase
                                                {{ $t->estado == 'Abierto' ? 'bg-blue-100 text-blue-700' : '' }}
                                                {{ $t->estado == 'Cerrado' ? 'bg-emerald-100 text-emerald-700' : '' }}
                                                {{ $t->estado == 'Pendiente' ? 'bg-amber-100 text-amber-700' : '' }}">
                                                {{ $t->estado }}
                                            </span>
                                        </td>
                                        <td class="py-3 text-center">
                                            <!-- Formulario de cambio rápido de estado -->
                                            <form action="{{ route('tickets.updateStatus', $t->id) }}" method="POST" class="inline-flex gap-1">
                                                @csrf
                                                @method('PATCH')
                                                @if($t->estado != 'Cerrado')
                                                    <button type="submit" name="estado" value="Cerrado" class="bg-emerald-600 hover:bg-emerald-700 text-white text-[10px] font-bold px-2.5 py-1 rounded-lg transition" title="Marcar como Resuelto">
                                                        <i class="fa-solid fa-check"></i> Cerrar
                                                    </button>
                                                    <button type="submit" name="estado" value="Pendiente" class="bg-amber-500 hover:bg-amber-600 text-white text-[10px] font-bold px-2.5 py-1 rounded-lg transition" title="Marcar en Espera">
                                                        <i class="fa-solid fa-pause"></i> En Espera
                                                    </button>
                                                @else
                                                    <span class="text-[10px] text-slate-400 font-bold">Completado</span>
                                                @endif
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-8 text-slate-400 text-xs">No tienes tickets asignados actualmente.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

        </main>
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