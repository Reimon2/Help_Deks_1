<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestión de Tickets - Administrador UPTECMS</title>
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

    <div class="absolute inset-0 bg-cover bg-center bg-no-repeat z-0" 
         style="background-image: url('/img/fondo1.jpg');">
    </div>
    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-xs z-0"></div>

    <div class="w-full max-w-[1600px] mx-auto flex flex-col lg:flex-row min-h-[calc(100vh-2rem)] gap-4 md:gap-6 relative z-10">
        
        <aside class="w-full lg:w-64 bg-[#FF8114] rounded-3xl shadow-xl p-6 flex flex-col justify-between shrink-0 text-white">
            <div>
                <div class="sidebar-top flex flex-col items-center text-center w-full">
                    <div class="logo-container mx-auto" style="background: white; padding: 12px; border-radius: 16px; width: 85px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); margin-bottom: 12px; display: flex; justify-content: center; align-items: center;">
                    <img src="{{ asset('img/logo.png') }}" alt="UPTECMS" style="width: 100%; height: auto; display: block;">
                </div>
                <div class="brand-name font-extrabold text-white text-base tracking-wide text-center">UPTECMS</div>
                    <div class="role-badge bg-[#002142] text-white text-[10px] font-extrabold px-3 py-1 rounded-xl uppercase mt-1 mb-6 text-center inline-block">
                        ADMINISTRADOR
                    </div>
                </div>

                <nav class="space-y-1.5">
                    <span class="text-[10px] font-bold text-white/70 uppercase tracking-wider block px-3 mb-2">Menú Principal</span>
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 text-white hover:bg-white/15 px-4 py-3 rounded-xl font-semibold transition-all">
                        <span></span> Home
                    </a>
                    <a href="{{ route('tickets.create') }}" class="flex items-center gap-3 text-white hover:bg-white/15 px-4 py-3 rounded-xl font-semibold transition-all">
                        <span></span> Crear Ticket
                    </a>
                    <a href="#" class="flex items-center gap-3 bg-white/20 text-white px-4 py-3 rounded-xl font-bold transition-all">
                        <span></span> Tickets
                    </a>
                    <a href="{{ route('admin.users.index') }}" class="flex items-center gap-3 text-white hover:bg-white/15 px-4 py-3 rounded-xl font-semibold transition-all">
                        <i class="fa-solid fa-users-gear"></i> Gestionar Cuentas
                    </a>
                </nav>
            </div>

            <div class="flex items-center gap-3 border-t border-white/20 pt-4 mt-6 lg:mt-0">
                <div class="w-10 h-10 rounded-xl bg-white/20 text-white font-bold flex items-center justify-center text-sm shadow-sm">
                    AD
                </div>
                <!-- Botón para cerrar sesión seguro -->
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                        <button type="submit" class="btn-logout" style="background: none; border: none; color: #dc3545; cursor: pointer; font-weight: bold;">
                    Cerrar Sesión
                        </button>
                </form>
            </div>
        </aside>

        <main class="flex-1 bg-white rounded-3xl shadow-xl p-6 md:p-8 flex flex-col justify-between overflow-x-hidden">
            <div class="w-full">
                
                <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                    <div>
                        <h1 class="text-2xl font-black tracking-tight text-black">Tickets Registrados</h1>
                        <p class="text-xs text-slate-500 font-medium">Total encontrados: <span class="font-bold text-blue-600">{{ $total }}</span></p>
                    </div>
                    <div class="flex items-center gap-2">
                        <a href="{{ route('tickets.excel') }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-xl text-xs font-bold transition shadow-sm">
                           Exportar a Excel
                        </a>
                        <a href="{{ route('tickets.pdf') }}" target="_blank" class="bg-rose-600 hover:bg-rose-700 text-white px-4 py-2 rounded-xl text-xs font-bold transition shadow-sm">
                           Generar PDF
                        </a>
                    </div>
                </header>

                @if(session('success'))
                    <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold rounded-xl p-4 mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="w-full border border-slate-100 rounded-2xl overflow-hidden shadow-xs">
                    <table class="w-full text-left border-collapse bg-white">
                        <thead>
                            <tr class="bg-slate-50 border-b border-slate-100 text-[10px] font-bold uppercase tracking-wider text-slate-400">
                                <th class="p-4">ID Ticket</th>
                                <th class="p-4">Solicitante</th>
                                <th class="p-4">Ubicación / Área</th>
                                <th class="p-4">Título del problema</th>
                                <th class="p-4">Técnico Asignado</th>
                                <th class="p-4">Área Destino</th>
                                <th class="p-4">Estado</th>
                                <th class="p-4 text-center">Acciones</th>
                            </tr>
                        </thead>
                        <tbody class="text-xs divide-y divide-slate-100 font-medium">
                            @foreach($tickets as $ticket)
                            <tr class="hover:bg-slate-50/80 transition-colors">
                                <td class="p-4 font-bold text-blue-600">TK-{{ str_pad($ticket->id, 5, '0', STR_PAD_LEFT) }}</td>
                                <td class="p-4 font-semibold text-black">{{ $ticket->nombres }} {{ $ticket->apellidos }}</td>
                                <td class="p-4 text-slate-500">{{ $ticket->departamento }}</td>
                                <td class="p-4 text-slate-700 truncate max-w-[180px]">{{ $ticket->titulo }}</td>
                                <td class="p-4">
                                    <span class="bg-slate-100 text-slate-700 text-[10px] font-bold px-2 py-1 rounded-md">{{ $ticket->tecnico }}</span>
                                </td>
                                <td class="p-4">
                                    <span class="bg-blue-50 text-blue-700 text-[10px] font-bold px-2 py-1 rounded-md">
                                        {{ $ticket->area ?? 'Soporte Técnico' }}
                                    </span>
                                </td>
                                <td class="p-4">
                                    @if($ticket->estado == 'Abierto')
                                        <span class="bg-blue-100 text-blue-800 text-[9px] font-black px-2 py-0.5 rounded-md uppercase"> Abierto</span>
                                    @elseif($ticket->estado == 'Pendiente')
                                        <span class="bg-orange-100 text-orange-800 text-[9px] font-black px-2 py-0.5 rounded-md uppercase"> Pendiente</span>
                                    @else
                                        <span class="bg-emerald-100 text-emerald-800 text-[9px] font-black px-2 py-0.5 rounded-md uppercase"> Cerrado</span>
                                    @endif
                                </td>
                                <td class="p-4 text-center">
                                    <!-- Contenedor flexible con espacio ordenado entre los botones -->
                                    <div class="flex flex-col items-center justify-center gap-1.5">
                                        <form action="{{ route('tickets.destroy', $ticket->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" onclick="return confirm('¿Estás seguro de eliminar permanentemente este ticket?')" class="bg-red-50 text-red-600 hover:bg-red-600 hover:text-white px-3 py-1.5 rounded-xl font-bold transition-all text-[11px] cursor-pointer shadow-2xs inline-flex items-center gap-1" title="Eliminar Ticket">
                                                <i class="fa-solid fa-trash"></i> Eliminar
                                            </button>
                                        </form>

                                        <button 
                                            @click="selectedTicket = {
                                                id: '{{ $ticket->id }}',
                                                codigo: 'TK-{{ str_pad($ticket->id, 5, '0', STR_PAD_LEFT) }}',
                                                solicitante: '{{ $ticket->nombres }} {{ $ticket->apellidos }}',
                                                correo: '{{ $ticket->correo }}',
                                                departamento: '{{ $ticket->departamento }}',
                                                categoria: '{{ $ticket->categoria }}',
                                                titulo: '{{ $ticket->titulo }}',
                                                descripcion: '{{ addslashes($ticket->descripcion) }}',
                                                tecnico: '{{ $ticket->tecnico }}',
                                                area: '{{ $ticket->area ?? 'Soporte Técnico' }}',
                                                estado: '{{ $ticket->estado }}'
                                            }; openModal = true"
                                            class="bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white px-3 py-1.5 rounded-xl font-bold transition-all text-[11px] cursor-pointer inline-flex items-center gap-1">
                                            <i class="fa-solid fa-gear"></i> Gestionar
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

    <div x-show="openModal" x-cloak class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/50 backdrop-blur-xs" x-transition>
        <div @click.away="openModal = false" class="bg-white w-full max-w-xl rounded-3xl shadow-2xl p-6 md:p-8 flex flex-col max-h-[90vh] overflow-y-auto">
            
            <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-4">
                <div>
                    <span class="text-[10px] font-black bg-blue-100 text-blue-800 px-2 py-0.5 rounded-sm uppercase tracking-wider" x-text="selectedTicket.codigo"></span>
                    <h3 class="text-lg font-black text-black mt-1" x-text="selectedTicket.titulo"></h3>
                </div>
                <button @click="openModal = false" class="text-slate-400 hover:text-black font-bold text-lg cursor-pointer">✕</button>
            </div>

            <div class="space-y-4 flex-1">
                <div class="grid grid-cols-2 gap-4 bg-slate-50 p-4 rounded-xl text-xs">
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
                    <span class="block text-[10px] font-bold uppercase tracking-wider text-slate-400 mb-1">Descripción detallada</span>
                    <p class="text-xs text-slate-700 bg-slate-50 p-4 rounded-xl border border-slate-100 whitespace-pre-line" x-text="selectedTicket.descripcion"></p>
                </div>

                <form :action="'/admin/tickets/' + selectedTicket.id + '/actualizar'" method="POST" class="border-t border-slate-100 pt-4 space-y-4">
                    @csrf

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <!-- Asignar Técnico -->
                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">Asignar Técnico</label>
                                <select name="tecnico" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-xs text-slate-700">
                                    <option value="Por Asignar">Por Asignar</option>
                                        @php
                                            $listaTecnicos = $tecnicos ?? \App\Models\User::where('rol', 'tecnico')->orderBy('name', 'asc')->get();
                                        @endphp
                                        @foreach($listaTecnicos as $tec)
                                            <option value="{{ $tec->name }}">{{ $tec->name }}</option>
                                        @endforeach
                                </select>
                            </div>

                            <!-- Área Destino -->
                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">Área Destino</label>
                                <select name="area" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-xs text-slate-700 font-semibold">
                                    <option value="Soporte Técnico" :selected="selectedTicket.area == 'Soporte Técnico'">Soporte Técnico</option>
                                    <option value="Redes y Comunicaciones" :selected="selectedTicket.area == 'Redes y Comunicaciones'">Redes y Comunicaciones</option>
                                    <option value="Rectorado" :selected="selectedTicket.area == 'Rectorado'">Rectorado</option>
                                </select>
                            </div>

                            <!-- Cambiar Estado -->
                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">Cambiar Estado</label>
                                <select name="estado" class="w-full bg-slate-50 border border-slate-200 rounded-xl px-3 py-2.5 text-xs font-semibold text-black focus:outline-hidden focus:border-blue-500 cursor-pointer shadow-xs">
                                    <option value="Abierto" :selected="selectedTicket.estado == 'Abierto'"> Abierto</op    tion>
                                    <option value="Pendiente" :selected="selectedTicket.estado == 'Pendiente'"> Pendiente</option>
                                    <option value="Cerrado" :selected="selectedTicket.estado == 'Cerrado'"> Cerrado</    option>
                                </select>
                            </div>
                        </div>

                        <div class="flex justify-end pt-4 border-t border-slate-100">
                            <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-3 rounded-xl text-xs transition-all shadow-md shadow-blue-800/10 cursor-pointer">
                                Guardar Cambios
                            </button>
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