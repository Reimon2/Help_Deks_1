<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Mis Tickets - Usuario UPTECMS</title>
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
<body class="min-h-screen font-sans antialiased text-black p-4 md:p-6 flex items-center justify-center"
      x-data="{ openModal: false, selectedTicket: {} }">

    <div class="w-full max-w-[1400px] mx-auto flex flex-col lg:flex-row min-h-[85vh] gap-6">
        
        <!-- SIDEBAR USUARIO -->
        <aside class="w-full lg:w-64 bg-[#FF8114] text-white rounded-3xl p-6 flex flex-col justify-between shadow-xl">
            <div>
                <div class="flex flex-col items-center text-center mb-8">
                    <div class="bg-white p-2 rounded-2xl shadow-md mb-3">
                        <img src="{{ asset('img/logo.png') }}" alt="Logo UPTECMS" class="w-12 h-12 object-contain">
                    </div>
                    <h2 class="font-black text-lg tracking-tight">UPTECMS</h2>
                    <span class="bg-slate-900 text-white text-[10px] font-bold px-3 py-1 rounded-full uppercase mt-1">
                        Usuario
                    </span>
                </div>

                <p class="text-[10px] font-bold uppercase tracking-wider text-orange-200 mb-3 px-3">Menú Principal</p>
                <nav class="space-y-2">
                    <a href="{{ route('usuario.tickets') }}" class="flex items-center gap-3 bg-orange-500/80 text-white font-bold px-4 py-3 rounded-xl text-sm shadow-xs">
                        <i class="fa-solid fa-ticket w-5"></i> Mis Tickets
                    </a>
                    <a href="{{ route('usuario.create-ticket') }}" class="flex items-center gap-3 hover:bg-orange-500/50 text-white font-semibold px-4 py-3 rounded-xl text-sm transition-colors">
                        <i class="fa-solid fa-plus-circle w-5"></i> Crear Ticket
                    </a>
                </nav>
            </div>

            <form action="{{ route('logout') }}" method="POST" class="mt-8">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 bg-orange-700 hover:bg-orange-800 text-white font-bold py-3 rounded-xl text-xs transition-colors cursor-pointer">
                    <i class="fa-solid fa-right-from-bracket"></i> Cerrar Sesión
                </button>
            </form>
        </aside>

        <!-- CONTENIDO PRINCIPAL -->
        <main class="flex-1 bg-white rounded-3xl shadow-xl p-6 md:p-8 flex flex-col">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-6">
                <div>
                    <h1 class="text-2xl font-black text-slate-900">Mis Tickets Reportados</h1>
                    <p class="text-xs text-slate-500 mt-1">Bienvenido <span class="font-bold text-slate-700">{{ auth()->user()->name }}</span>. Aquí puedes consultar el estado y avances de tus solicitudes.</p>
                </div>
                <a href="{{ route('usuario.create-ticket') }}" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-5 py-2.5 rounded-xl text-xs shadow-md transition-all inline-flex items-center gap-2 self-start">
                    <i class="fa-solid fa-plus"></i> Nuevo Ticket
                </a>
            </div>

            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-xs font-bold mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <div class="w-full border border-slate-100 rounded-2xl overflow-x-auto shadow-xs">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-100 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                            <th class="p-4">ID Ticket</th>
                            <th class="p-4">Departamento</th>
                            <th class="p-4">Título del Problema</th>
                            <th class="p-4">Área / Técnico</th>
                            <th class="p-4">Estado</th>
                            <th class="p-4 text-center">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="text-xs divide-y divide-slate-100 font-medium">
                        @forelse($tickets as $ticket)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="p-4 font-bold text-blue-600">TK-{{ str_pad($ticket->id, 5, '0', STR_PAD_LEFT) }}</td>
                                <td class="p-4 text-slate-500">{{ $ticket->departamento }}</td>
                                <td class="p-4 text-slate-800 font-semibold max-w-[220px] truncate">{{ $ticket->titulo }}</td>
                                <td class="p-4">
                                    <div class="flex flex-col gap-1">
                                        <span class="bg-blue-50 text-blue-700 text-[10px] font-bold px-2 py-0.5 rounded-md w-fit">
                                            {{ $ticket->area ?? 'Soporte Técnico' }}
                                        </span>
                                        <span class="text-[10px] text-slate-500">Técnico: <strong>{{ $ticket->tecnico }}</strong></span>
                                    </div>
                                </td>
                                <td class="p-4">
                                    @if($ticket->estado == 'Abierto')
                                        <span class="bg-blue-100 text-blue-800 text-[9px] font-black px-2.5 py-1 rounded-md uppercase">Abierto</span>
                                    @elseif($ticket->estado == 'Pendiente')
                                        <span class="bg-orange-100 text-orange-800 text-[9px] font-black px-2.5 py-1 rounded-md uppercase">Pendiente</span>
                                    @else
                                        <span class="bg-emerald-100 text-emerald-800 text-[9px] font-black px-2.5 py-1 rounded-md uppercase">Cerrado</span>
                                    @endif
                                </td>
                                <td class="p-4 text-center">
                                    <button
                                        @click="selectedTicket = {
                                            codigo: 'TK-{{ str_pad($ticket->id, 5, '0', STR_PAD_LEFT) }}',
                                            departamento: '{{ $ticket->departamento }}',
                                            categoria: '{{ $ticket->categoria }}',
                                            titulo: '{{ addslashes($ticket->titulo) }}',
                                            descripcion: '{{ addslashes($ticket->descripcion) }}',
                                            tecnico: '{{ $ticket->tecnico }}',
                                            area: '{{ $ticket->area ?? 'Soporte Técnico' }}',
                                            estado: '{{ $ticket->estado }}',
                                            bitacora: {{ $ticket->updates->map(fn($u) => [
                                                'tecnico' => $u->tecnico,
                                                'comentario' => $u->comentario,
                                                'fecha' => $u->created_at->format('d/m/Y h:i A')
                                            ])->toJson() }}
                                        }; openModal = true"
                                        class="bg-blue-50 text-blue-600 hover:bg-blue-100 font-bold px-3 py-1.5 rounded-lg text-[11px] transition-colors inline-flex items-center gap-1.5 cursor-pointer">
                                        <i class="fa-solid fa-eye"></i> Ver Avances
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="p-8 text-center text-slate-400">
                                    Aún no has creado ningún ticket. Haz clic en <strong>"Nuevo Ticket"</strong> para reportar un problema.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </main>
    </div>

    <!-- MODAL DE DETALLES Y BITÁCORA DEL TÉCNICO -->
    <div x-show="openModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs" x-transition>
        <div @click.away="openModal = false" class="bg-white w-full max-w-xl rounded-3xl shadow-2xl p-6 md:p-8 max-h-[90vh] overflow-y-auto space-y-5">
            
            <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                <div>
                    <span class="text-[10px] font-black bg-blue-100 text-blue-800 px-2.5 py-1 rounded-md" x-text="selectedTicket.codigo"></span>
                    <h3 class="text-lg font-black text-black mt-1" x-text="selectedTicket.titulo"></h3>
                </div>
                <button @click="openModal = false" class="text-slate-400 hover:text-slate-600 text-lg cursor-pointer">
                    <i class="fa-solid fa-xmark"></i>
                </button>
            </div>

            <div class="grid grid-cols-2 gap-4 bg-slate-50 p-4 rounded-2xl border border-slate-100 text-xs">
                <div>
                    <span class="block text-[10px] font-bold uppercase text-slate-400">Área Asignada</span>
                    <span class="font-bold text-slate-800" x-text="selectedTicket.area"></span>
                </div>
                <div>
                    <span class="block text-[10px] font-bold uppercase text-slate-400">Técnico Encargado</span>
                    <span class="font-bold text-slate-800" x-text="selectedTicket.tecnico"></span>
                </div>
            </div>

            <div>
                <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Descripción de tu reporte</span>
                <p class="text-xs text-slate-700 bg-slate-50 p-4 rounded-xl border border-slate-100 whitespace-pre-line" x-text="selectedTicket.descripcion"></p>
            </div>

            <!-- BITÁCORA DE AVANCES REGISTRADOS -->
            <div>
                <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-2">
                    <i class="fa-solid fa-clipboard-list mr-1"></i> Bitácora de Avances del Técnico
                </span>

                <div class="space-y-2.5 max-h-56 overflow-y-auto pr-1">
                    <template x-if="selectedTicket.bitacora && selectedTicket.bitacora.length > 0">
                        <template x-for="(item, index) in selectedTicket.bitacora" :key="index">
                            <div class="bg-blue-50/60 border border-blue-100 p-3.5 rounded-xl text-xs">
                                <div class="flex items-center justify-between mb-1">
                                    <span class="font-bold text-blue-900" x-text="item.tecnico"></span>
                                    <span class="text-[10px] text-slate-400" x-text="item.fecha"></span>
                                </div>
                                <p class="text-slate-700 whitespace-pre-line" x-text="item.comentario"></p>
                            </div>
                        </template>
                    </template>

                    <template x-if="!selectedTicket.bitacora || selectedTicket.bitacora.length === 0">
                        <div class="bg-slate-50 border border-slate-100 p-4 rounded-xl text-center text-xs text-slate-400">
                            El técnico aún no ha registrado avances en este ticket.
                        </div>
                    </template>
                </div>
            </div>

            <div class="flex justify-end pt-3 border-t border-slate-100">
                <button @click="openModal = false" class="bg-slate-800 hover:bg-slate-900 text-white font-bold px-6 py-2.5 rounded-xl text-xs cursor-pointer">
                    Cerrar
                </button>
            </div>
        </div>
    </div>

    <script>
        let tiempoInactividad;
        const DOS_HORAS = 120 * 60 * 1000;
        function reiniciarTemporizador() {
            clearTimeout(tiempoInactividad);
            tiempoInactividad = setTimeout(() => { window.location.href = "{{ route('login') }}"; }, DOS_HORAS);
        }
        window.onload = reiniciarTemporizador;
        document.onmousemove = reiniciarTemporizador;
        document.onkeypress = reiniciarTemporizador;
        document.onclick = reiniciarTemporizador;
        document.onscroll = reiniciarTemporizador;
    </script>
</body>
</html>