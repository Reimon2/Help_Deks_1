<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reportar Incidencia - Técnico UPTECMS</title>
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
                        {{ strtoupper(substr(auth()->user()->name ?? 'TE', 0, 2)) }}
                    </div>
                    <div class="overflow-hidden">
                        <h5 class="text-xs font-bold text-white truncate max-w-[100px]">{{ auth()->user()->name ?? 'Técnico' }}</h5>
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

        <!-- Formulario Blanco Principal -->
        <main class="flex-1 bg-white rounded-3xl p-8 md:p-12 shadow-2xl flex flex-col justify-between overflow-y-auto">
            <div>
                <!-- Encabezado -->
                <div class="mb-8">
                    <h1 class="text-3xl font-black text-slate-900 tracking-tight">Reportar Incidencia</h1>
                    <p class="text-xs font-medium text-slate-400 mt-1">Ingresa los datos solicitados para abrir un nuevo caso de soporte técnico.</p>
                </div>

                <!-- Formulario -->
                <form action="{{ route('tickets.store') }}" method="POST" class="space-y-6">
                    @csrf

                    <!-- Nombres y Apellidos -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-wider mb-2">NOMBRES</label>
                            <input type="text" name="nombres" required placeholder="Ej. Carlos" 
                                class="w-full px-4 py-3.5 bg-slate-50/80 border border-slate-200/80 rounded-2xl text-xs text-slate-700 font-medium placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-wider mb-2">APELLIDOS</label>
                            <input type="text" name="apellidos" required placeholder="Ej. Mendoza" 
                                class="w-full px-4 py-3.5 bg-slate-50/80 border border-slate-200/80 rounded-2xl text-xs text-slate-700 font-medium placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition">
                        </div>
                    </div>

                    <!-- Correo y Departamento -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-wider mb-2">CORREO ELECTRÓNICO</label>
                            <input type="email" name="correo" required placeholder="ejemplo@uptcms.edu.ve" 
                                class="w-full px-4 py-3.5 bg-slate-50/80 border border-slate-200/80 rounded-2xl text-xs text-slate-700 font-medium placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition">
                        </div>
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-wider mb-2">DEPARTAMENTO / ÁREA</label>
                            <input type="text" name="departamento" required placeholder="Ej. Laboratorio B / Rectorado" 
                                class="w-full px-4 py-3.5 bg-slate-50/80 border border-slate-200/80 rounded-2xl text-xs text-slate-700 font-medium placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition">
                        </div>
                    </div>

                    <!-- Categoría (Ancho reducido al no estar el Título) -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-[10px] font-black text-slate-500 uppercase tracking-wider mb-2">CATEGORÍA</label>
                            <select name="categoria" required 
                                class="w-full px-4 py-3.5 bg-slate-50/80 border border-slate-200/80 rounded-2xl text-xs text-slate-700 font-bold focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition">
                                <option value="" disabled selected>Selecciona una categoría</option>
                                <option value="Hardware">Hardware</option>
                                <option value="Software">Software</option>
                                <option value="Redes / Internet">Redes / Internet</option>
                                <option value="Mantenimiento">Mantenimiento</option>
                                <option value="Otro">Otro</option>
                            </select>
                        </div>
                    </div>

                    <!-- Descripción de la Falla -->
                    <div>
                        <label class="block text-[10px] font-black text-slate-500 uppercase tracking-wider mb-2">DESCRIPCIÓN DE LA FALLA</label>
                        <textarea name="descripcion" rows="5" required placeholder="Describe detalladamente el problema técnico..." 
                            class="w-full px-4 py-3.5 bg-slate-50/80 border border-slate-200/80 rounded-2xl text-xs text-slate-700 font-medium placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:bg-white transition resize-y"></textarea>
                    </div>

                    <!-- Botón de Registro alineado a la derecha -->
                    <div class="pt-6 border-t border-slate-100 flex justify-end">
                        <button type="submit" class="bg-[#1b64f2] hover:bg-blue-700 text-white font-extrabold text-xs px-8 py-4 rounded-2xl transition shadow-lg shadow-blue-500/20 cursor-pointer">
                            Registrar y Enviar Ticket
                        </button>
                    </div>
                </form>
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