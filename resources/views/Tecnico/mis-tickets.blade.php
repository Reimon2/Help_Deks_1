<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mis Tickets Asignados - Soporte Técnico UPTECMS</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        html {
            font-size: 18.5px;
        }
        [x-cloak] { display: none !important; }
        body {
            background: linear-gradient(rgba(0, 0, 0, 0.25), rgba(0, 0, 0, 0.25)), url("{{ asset('img/fondo1.jpg') }}") no-repeat center center fixed;
            background-size: cover;
            min-height: 100vh;
        }
    </style>
</head>
<body class="min-h-screen font-sans antialiased text-black p-4 md:p-6 flex items-center justify-center" x-data="{ openModal: false, selectedTicket: {} }">

    <div class="absolute inset-0 bg-cover bg-center bg-no-repeat z-0" style="background-image: url('/img/fondo1.jpg');"></div>
    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-xs z-0"></div>

    <div class="w-full max-w-[1600px] mx-auto flex flex-col lg:flex-row min-h-[calc(100vh-2rem)] gap-4 md:gap-6 relative z-10">
        
        <!-- Sidebar del Técnico -->
        <aside class="w-full lg:w-64 bg-[#FF8114] rounded-3xl shadow-xl p-6 flex flex-col justify-between shrink-0 text-white">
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
            <div class="flex items-center gap-3 border-t border-white/20 pt-4 mt-6 lg:mt-0">
                <div class="w-10 h-10 rounded-xl bg-white/20 flex items-center justify-center font-bold shadow-sm">RA</div>
                <div class="overflow-hidden">
                    <h4 class="text-xs font-bold truncate">Ramon</h4>
                    <p class="text-[10px] text-white/85 truncate">Soporte Técnico</p>
                </div>
            </div>
        </aside>

        <!-- Contenido Principal -->
        <main class="flex-1 bg-white rounded-3xl shadow-xl p-6 md:p-8 flex flex-col justify-between overflow-x-hidden">
            <div class="w-full">
                
                <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                    <div>
                        <h1 class="text-2xl font-black tracking-tight text-black">Mis Tickets Asignados</h1>
                        <p class="text-xs text-slate-500 font-medium">Casos bajo tu responsabilidad y seguimiento.</p>
                    </div>
                </header>

                @if(session('success'))
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold rounded-xl p-4 mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <!-- Listado de Tickets -->
                <div class="w-full border border-slate-100 rounded-2xl overflow-hidden shadow-xs">
                    <table class="w-full text-left border-collapse bg-white">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                <th class="p-4">ID Ticket</th>
                                <th class="p-4">Solicitante</th>
                                <th class="p-4">Ubicación / Área</th>
                                <th class="p-4">Título del Problema</th>
                                <th class="p-4">Estado</th>
                                <th class="p-4 text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="text-xs divide-y divide-slate-100 font-medium">
                            @forelse($tickets as $ticket)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="p-4 font-bold text-blue-600">TK-{{ str_pad($ticket->id, 5, '0', STR_PAD_LEFT) }}</td>
                                <td class="p-4 font-semibold text-black">{{ $ticket->nombres }} {{ $ticket->apellidos }}</td>
                                <td class="p-4 text-slate-500">{{ $ticket->departamento }}</td>
                                <td class="p-4 text-slate-700 truncate max-w-[200px]">{{ $ticket->titulo }}</td>
                                <td class="p-4">
                                    @if($ticket->estado == 'Abierto')
                                        <span class="bg-blue-100 text-blue-800 text-[9px] font-black px-2 py-0.5 rounded-md uppercase">Abierto</span>
                                    @elseif($ticket->estado == 'Pendiente')
                                        <span class="bg-orange-100 text-orange-800 text-[9px] font-black px-2 py-0.5 rounded-md uppercase">Pendiente</span>
                                    @else
                                        <span class="bg-emerald-100 text-emerald-800 text-[9px] font-black px-2 py-0.5 rounded-md uppercase">Cerrado</span>
                                    @endif
                                </td>
                                <td class="p-4 text-center flex items-center justify-center gap-2">
                                    <!-- Botón Ver Detalles -->
                                    <button 
                                        @click="selectedTicket = {
                                            id: '{{ $ticket->id }}',
                                            codigo: 'TK-{{ str_pad($ticket->id, 5, '0', STR_PAD_LEFT) }}',
                                            solicitante: '{{ $ticket->nombres }} {{ $ticket->apellidos }}',
                                            correo: '{{ $ticket->correo }}',
                                            departamento: '{{ $ticket->departamento }}',
                                            categoria: '{{ $ticket->categoria }}',
                                            titulo: '{{ $ticket->titulo }}',
                                            descripcion: `{{ addslashes($ticket->descripcion) }}`,
                                            estado: '{{ $ticket->estado }}',
                                            updates: {{ json_encode($ticket->updates) }}
                                        }; openModal = true"
                                        class="bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white px-3 py-1.5 rounded-xl font-bold transition-all text-[11px] cursor-pointer shadow-2xs inline-flex items-center gap-1">
                                        <i class="fa-solid fa-eye"></i> Detalles
                                    </button>

                                    <!-- Botón Directo para Cerrar Ticket -->
                                    @if($ticket->estado != 'Cerrado')
                                    <form action="{{ route('tickets.updateStatus', $ticket->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="estado" value="Cerrado">
                                        <button type="submit" onclick="return confirm('¿Estás seguro de marcar este ticket como Cerrado?')" class="bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white px-3 py-1.5 rounded-xl font-bold transition-all text-[11px] cursor-pointer shadow-2xs inline-flex items-center gap-1" title="Cerrar Ticket">
                                            <i class="fa-solid fa-circle-check"></i> Cerrar
                                        </button>
                                    </form>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="p-6 text-center text-slate-400 font-medium">No tienes tickets asignados actualmente.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <!-- Modal de Detalles + Bitácora + Opción de Cerrar -->
    <div x-show="openModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs" x-transition>
        <div @click.away="openModal = false" class="bg-white w-full max-w-4xl rounded-3xl shadow-2xl p-6 md:p-8 flex flex-col max-h-[90vh] overflow-y-auto">

            <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-4">
                <div>
                    <span class="text-[10px] font-black bg-orange-100 text-orange-800 px-2 py-0.5 rounded-sm uppercase tracking-wider" x-text="selectedTicket.codigo"></span>
                    <h3 class="text-lg font-black text-black mt-1" x-text="selectedTicket.titulo"></h3>
                </div>
                <button @click="openModal = false" class="text-slate-400 hover:text-black font-bold text-lg cursor-pointer">✕</button>
            </div>

            <div class="space-y-4 flex-1">
                <!-- Información del Ticket -->
                <div class="grid grid-cols-2 gap-4 bg-slate-50 p-4 rounded-xl text-xs border border-slate-100">
                    <div>
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-0.5">Reportado por</span>
                        <p class="font-bold text-black" x-text="selectedTicket.solicitante"></p>
                        <p class="text-slate-500" x-text="selectedTicket.correo"></p>
                    </div>
                    <div>
                        <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-0.5">Ubicación / Área</span>
                        <p class="font-bold text-black" x-text="selectedTicket.departamento"></p>
                        <p class="text-slate-500" x-text="'Categoría: ' + selectedTicket.categoria"></p>
                    </div>
                </div>

                <div>
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Descripción del problema</span>
                    <p class="text-xs text-slate-700 bg-slate-50 p-4 rounded-xl border border-slate-100 whitespace-pre-line" x-text="selectedTicket.descripcion"></p>
                </div>

                <!-- Historial de Notas / Avances Anteriores -->
                <div>
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">Bitácora de Avances Registrados</span>
                    <div class="space-y-2 max-h-44 overflow-y-auto bg-slate-50 p-3 rounded-xl border border-slate-100 text-xs">
                        <template x-for="update in selectedTicket.updates">
                            <div class="bg-white p-3 rounded-xl border border-slate-100 shadow-2xs">
                                <div class="flex justify-between text-[10px] text-slate-400 mb-1">
                                    <span class="font-bold text-orange-600" x-text="update.tecnico"></span>
                                    <span x-text="new Date(update.created_at).toLocaleString()"></span>
                                </div>
                                <p class="text-slate-700 font-medium" x-text="update.comentario"></p>
                            </div>
                        </template>
                        <div x-show="selectedTicket.updates && selectedTicket.updates.length === 0" class="text-center text-slate-400 py-3 text-xs">
                            No hay notas registradas todavía en este ticket.
                        </div>
                    </div>
                </div>

                <!-- Casilla de texto para escribir el avance del técnico -->
                <form :action="'/tickets/' + selectedTicket.id + '/comentar-tecnico'" method="POST" class="border-t border-slate-100 pt-4 space-y-3">
                    @csrf
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1">Registrar avance (Bitácora)</label>
                        <textarea name="comentario" rows="3" required placeholder="Escribe el diagnóstico, procedimiento o avance realizado..." class="w-full bg-slate-50 border border-slate-200 rounded-xl p-3 text-xs text-slate-700 focus:outline-hidden focus:ring-1 focus:ring-orange-400 shadow-2xs"></textarea>
                    </div>

                    <div class="flex items-center justify-between">
                        <!-- Botón para cerrar ticket también desde el modal -->
                        <form :action="'/tickets/' + selectedTicket.id + '/update-status'" method="POST" class="inline">
                            @csrf
                            @method('PATCH')
                            <input type="hidden" name="estado" value="Cerrado">
                            <button type="submit" onclick="return confirm('¿Seguro que deseas cerrar este ticket?')" class="bg-emerald-50 text-emerald-600 hover:bg-emerald-600 hover:text-white font-bold px-4 py-2.5 rounded-xl text-xs transition-all cursor-pointer shadow-sm inline-flex items-center gap-1.5">
                                <i class="fa-solid fa-circle-check"></i> Marcar como Cerrado
                            </button>
                        </form>

                        <div class="flex gap-2">
                            <button type="button" @click="openModal = false" class="bg-slate-200 text-slate-700 font-bold px-4 py-2.5 rounded-xl text-xs cursor-pointer">Cerrar Ventana</button>
                            <button type="submit" class="bg-[#FF8114] hover:bg-orange-600 text-white font-bold px-5 py-2.5 rounded-xl text-xs transition-all cursor-pointer shadow-sm">
                                Publicar Avance
                            </button>
                        </div>
                    </div>
                </form>

            </div>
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