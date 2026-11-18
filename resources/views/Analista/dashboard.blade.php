<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel Analista - HelpDesk UPTECMS</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
<body class="min-h-screen font-sans antialiased text-black p-4 md:p-6 relative flex items-center justify-center">

    <div class="absolute inset-0 bg-cover bg-center bg-no-repeat z-0" 
         style="background-image: url('/img/fondo1.jpg');">
    </div>

    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-xs z-0"></div>

    <div class="w-full max-w-[1600px] mx-auto flex flex-col lg:flex-row min-h-[calc(100vh-2rem)] gap-4 md:gap-6 relative z-10">
        
        <aside class="w-full lg:w-64 bg-[#FF8114] border border-[#FF9924] rounded-3xl shadow-xl p-6 flex flex-col justify-between shrink-0 text-white">
            <div>
                <div class="sidebar-top flex flex-col items-center text-center w-full">
                    <div class="logo-container mx-auto" style="background: white; padding: 12px; border-radius: 16px; width: 85px; box-shadow: 0 4px 12px rgba(0,0,0,0.1); margin-bottom: 12px; display: flex; justify-content: center; align-items: center;">
                    <img src="{{ asset('img/logo.png') }}" alt="UPTECMS" style="width: 100%; height: auto; display: block;">
                </div>
                <div class="brand-name font-extrabold text-white text-base tracking-wide text-center">UPTECMS</div>
                    <div class="role-badge bg-[#002142] text-white text-[10px] font-extrabold px-3 py-1 rounded-xl uppercase mt-1 mb-6 text-center inline-block">
                        ANALISTA
                    </div>
                </div>

                <nav class="space-y-1.5">
                    <span class="text-[10px] font-bold text-white/70 uppercase tracking-wider block px-3 mb-2">Menú Principal</span>
                    
                    <a href="{{ route('analista.dashboard') }}" class="flex items-center gap-3 bg-white/20 text-white px-4 py-3 rounded-xl font-bold transition-all transform active:scale-95">
                    <!-- Home / Dashboard del Analista -->
                    <a href="{{ route('analista.dashboard') }}" class="flex items-center gap-3 text-white hover:bg-white/15 px-4 py-3 rounded-xl font-semibold transition-all">
                        <i class="fa-solid fa-house"></i> Home
                    </a>

                    <!-- Crear Ticket del Analista -->
                    <a href="{{ route('analista.create-ticket') }}" class="flex items-center gap-3 text-white hover:bg-white/15 px-4 py-3 rounded-xl font-semibold transition-all">
                        <i class="fa-solid fa-plus-circle"></i> Crear Ticket
                    </a>
    
                    <!-- Listado de Tickets del Analista -->
                    <a href="{{ route('analista.tickets') }}" class="flex items-center gap-3 text-white hover:bg-white/15 px-4 py-3 rounded-xl font-semibold transition-all">
                        <i class="fa-solid fa-ticket"></i> Tickets
                    </a>
                </nav>
            </div>

            <div class="flex items-center gap-3 border-t border-white/20 pt-4 mt-6 lg:mt-0">
                <div class="w-10 h-10 rounded-xl bg-white/20 text-white font-bold flex items-center justify-center text-sm shadow-sm">
                    AN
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


        <main class="flex-1 bg-white border border-slate-100 rounded-3xl shadow-xl p-4 md:p-8 flex flex-col justify-between overflow-x-hidden">
            <div>
                <header class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8">
                    <div>
                        <h1 class="text-2xl md:text-3xl font-black tracking-tight text-black">Bienvenido al Panel de Control</h1>
                        <p class="text-xs text-slate-500 font-medium mt-1">Vista general y estadísticas de la UPT "Mariscal Sucre".</p>
                    </div>
                    <div class="bg-slate-100 px-4 py-2 rounded-xl text-xs font-bold text-slate-600 border border-slate-200">
                        Junio, 2026
                    </div>
                </header>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
                    
    <!-- 1. Total de Tickets (Muestra todos sin filtro) -->
    <a href="{{ route('admin.dashboard') }}" class="bg-slate-50 border border-slate-200 rounded-2xl p-5 shadow-sm flex items-center justify-between transition hover:border-blue-400 hover:shadow-md" style="text-decoration: none;">
        <div>
            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Total de Tickets</span>
            <h3 class="text-2xl font-black mt-0.5 text-black">{{ $total }}</h3>
            <span class="text-[9px] bg-blue-100 text-blue-800 px-2 py-0.5 rounded-full font-bold mt-2 inline-block">Historial global</span>
        </div>
        <div class="bg-white p-3 rounded-xl border border-slate-200 shadow-xs text-lg"><i class="fa-solid fa-list text-blue-600"></i></div>
    </a>

    <!-- 2. Tickets Abiertos -->
    <a href="{{ route('admin.dashboard', ['estado' => 'Abierto']) }}" class="bg-slate-50 border border-slate-200 rounded-2xl p-5 shadow-sm flex items-center justify-between transition hover:border-red-400 hover:shadow-md" style="text-decoration: none;">
        <div>
            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Tickets Abiertos</span>
            <h3 class="text-2xl font-black mt-0.5 text-black">{{ $abiertos }}</h3>
            <span class="text-[9px] bg-red-100 text-red-800 px-2 py-0.5 rounded-full font-bold mt-2 inline-block">En proceso</span>
        </div>
        <div class="bg-white p-3 rounded-xl border border-slate-200 shadow-xs text-lg"><i class="fa-solid fa-folder-open text-red-600"></i></div>
    </a>

    <!-- 3. Tickets Cerrados -->
    <a href="{{ route('admin.dashboard', ['estado' => 'Cerrado']) }}" class="bg-slate-50 border border-slate-200 rounded-2xl p-5 shadow-sm flex items-center justify-between transition hover:border-emerald-400 hover:shadow-md" style="text-decoration: none;">
        <div>
            <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Tickets Cerrados</span>
            <h3 class="text-2xl font-black mt-0.5 text-black">{{ $cerrados }}</h3>
            <span class="text-[9px] bg-emerald-100 text-emerald-800 px-2 py-0.5 rounded-full font-bold mt-2 inline-block">Solucionados</span>
        </div>
        <div class="bg-white p-3 rounded-xl border border-slate-200 shadow-xs text-lg"><i class="fa-solid fa-circle-check text-emerald-600"></i></div>
    </a>

    <!-- 4. Tickets Pendientes -->
        <a href="{{ route('admin.dashboard', ['estado' => 'Pendiente']) }}" class="bg-slate-50 border border-slate-200 rounded-2xl p-5 shadow-sm flex items-center justify-between transition hover:border-orange-400 hover:shadow-md" style="text-decoration: none;">
            <div>
                <span class="text-[10px] font-bold text-slate-500 uppercase tracking-wider">Tickets Pendientes</span>
                <h3 class="text-2xl font-black mt-0.5 text-black">{{ $pendientes }}</h3>
                <span class="text-[9px] bg-orange-100 text-orange-800 px-2 py-0.5 rounded-full font-bold mt-2 inline-block">Por clasificar</span>
            </div>
            <div class="bg-white p-3 rounded-xl border border-slate-200 shadow-xs text-lg"><i class="fa-solid fa-clock text-orange-600"></i></div>
        </a>
    </div>


                <div class="grid grid-cols-1 xl:grid-cols-3 gap-6">
                    
                    <div class="bg-slate-50 border border-slate-200 rounded-3xl p-6 shadow-sm flex flex-col justify-between">
                        <div>
                            <h3 class="text-sm font-bold text-black">Distribución de Estados</h3>
                            <p class="text-[11px] text-slate-500 mt-0.5">Proporción sincronizada del sistema operativo.</p>
                        </div>
                        
                        <div class="my-6 min-h-[160px] max-h-[180px] flex justify-center items-center">
                            <canvas id="ticketsPieChart"></canvas>
                        </div>
                        
                        <div class="flex flex-col gap-2">
                            <div class="flex items-center justify-between bg-white px-3 py-1.5 rounded-xl border border-slate-200 text-xs">
                                <span class="flex items-center gap-2 font-medium text-slate-700">
                                    <span class="w-2.5 h-2.5 rounded-full bg-blue-500"></span> Abiertos
                                </span>
                                <span class="font-bold text-black">{{ $abiertos }}</span>
                            </div>
                            <div class="flex items-center justify-between bg-white px-3 py-1.5 rounded-xl border border-slate-200 text-xs">
                                <span class="flex items-center gap-2 font-medium text-slate-700">
                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span> Cerrados
                                </span>
                                <span class="font-bold text-black">{{ $cerrados }}</span>
                            </div>
                            <div class="flex items-center justify-between bg-white px-3 py-1.5 rounded-xl border border-slate-200 text-xs">
                                <span class="flex items-center gap-2 font-medium text-slate-700">
                                    <span class="w-2.5 h-2.5 rounded-full bg-orange-500"></span> Pendientes
                                </span>
                                <span class="font-bold text-black">{{ $pendientes }}</span>
                            </div>
                        </div>
                    </div>


                    <div class="xl:col-span-2 bg-slate-50 border border-slate-200 rounded-3xl p-6 shadow-sm flex flex-col justify-between overflow-hidden">
                        <div>
                            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-3 mb-4">
                                <h3 class="text-sm font-bold text-black flex items-center gap-2"> Tickets Recientes</h3>
                                <div class="flex gap-2 w-full sm:w-auto">
                                    <button class="flex-1 sm:flex-none bg-white text-slate-700 border border-slate-300 font-bold px-3 py-1.5 rounded-xl text-[10px] hover:bg-slate-100 transition-all"> Filtrar ▼</button>
                                    <button class="flex-1 sm:flex-none bg-blue-600 hover:bg-blue-700 text-white font-bold px-3 py-1.5 rounded-xl text-[10px] shadow-xs transition-all"> Exportar</button>
                                </div>
                            </div>

                            <div class="overflow-x-auto rounded-xl border border-slate-200 bg-white">
                                <table class="w-full text-left border-collapse min-w-[600px]">
                                    <thead>
                                        <tr class="border-b border-slate-200 bg-slate-100 text-[10px] font-bold uppercase tracking-wider text-slate-500">
                                            <th class="px-4 py-3">ID Ticket</th>
                                            <th class="px-4 py-3">Solicitante</th>
                                            <th class="px-4 py-3">Ubicación</th>
                                            <th class="px-4 py-3">Técnico</th>
                                            <th class="px-4 py-3">Estado</th>
                                            <th class="px-4 py-3">Fecha Reporte</th>
                                            <th class="px-4 py-3 text-center">Acciones</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-slate-100 text-xs font-semibold text-slate-700">
                                        @forelse($ticketsRecientes as $ticket)
                                            <tr class="hover:bg-slate-50/50 transition-all">
                                                <td class="px-4 py-3.5 text-blue-600 font-bold">TK-{{ str_pad($ticket->id, 5, '0', STR_PAD_LEFT) }}</td>
                                                <td class="px-4 py-3.5 text-black font-bold">{{ $ticket->nombres }} {{ $ticket->apellidos }}</td>
                                                <td class="px-4 py-3.5 text-slate-600"> {{ $ticket->departamento }}</td>
                                                <td class="px-4 py-3.5 text-slate-500">{{ $ticket->tecnico ?? 'Por Asignar' }}</td>
                                                <td class="px-4 py-3.5">
                                                    @if($ticket->estado == 'Abierto')
                                                        <span class="bg-blue-100 text-blue-800 text-[9px] font-black px-2.5 py-1 rounded-md uppercase tracking-wide"> Abierto</span>
                                                    @elseif($ticket->estado == 'Pendiente')
                                                        <span class="bg-orange-100 text-orange-800 text-[9px] font-black px-2.5 py-1 rounded-md uppercase tracking-wide"> Pendiente</span>
                                                    @else
                                                        <span class="bg-emerald-100 text-emerald-800 text-[9px] font-black px-2.5 py-1 rounded-md uppercase tracking-wide"> Cerrado</span>
                                                    @endif
                                                </td>
                                                <td class="px-4 py-3.5 text-slate-500 text-[10px]">
                                                    {{ $ticket->created_at ? $ticket->created_at->format('d/m/Y h:i A') : 'N/A' }}
                                                </td>
                                                <td class="px-4 py-3.5 text-center">
                                                    <button class="text-slate-400 hover:text-black font-bold text-sm cursor-pointer">•••</button>
                                                </td>
                                            </tr>
                                        @empty
                                            <tr>
                                                <td colspan="7" class="px-4 py-8 text-center text-slate-400 font-medium">
                                                     No hay tickets registrados en el sistema.
                                                </td>
                                            </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="border-t border-slate-200 pt-4 mt-4 flex flex-col sm:flex-row justify-between items-center gap-3 text-[11px] text-slate-500 font-medium">
                            <span>Mostrando 1 a {{ $ticketsRecientes->count() }} de {{ $total }} entradas</span>
                            <div class="flex items-center gap-1">
                                <button class="p-1 px-2.5 rounded-md bg-white border border-slate-200 hover:bg-slate-100 text-black">◀</button>
                                <button class="p-1 px-2.5 rounded-md bg-blue-600 text-white font-bold">1</button>
                                <button class="p-1 px-2.5 rounded-md bg-white border border-slate-200 hover:bg-slate-100 text-black">▶</button>
                            </div>
                        </div>

                    </div>
                </div>
            </div>
        </main>
    </div>


    <script>
        const ctx = document.getElementById('ticketsPieChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Abiertos', 'Cerrados', 'Pendientes'],
                datasets: [{
                    data: [{{ $abiertos }}, {{ $cerrados }}, {{ $pendientes }}],
                    backgroundColor: [
                        '#3b82f6',   // Azul sutil (Abiertos)
                        '#cf0000ff',   // Rojo (Cerrados)
                        '#f97316'    // Naranja sutil (Pendientes)
                    ],
                    borderColor: ['#ffffff', '#ffffff', '#ffffff'],
                    borderWidth: 2
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                cutout: '72%'
            }
        });
    </script>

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