<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Ticket - HelpDesk UPTECMS</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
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
                        ADMINISTRADOR
                    </div>
                </div>

                <nav class="space-y-1.5">
                    <span class="text-[10px] font-bold text-white/70 uppercase tracking-wider block px-3 mb-2">Menú Principal</span>
                    
                    <a href="{{ route('admin.dashboard') }}" class="flex items-center gap-3 text-white hover:bg-white/15 px-4 py-3 rounded-xl font-semibold transition-all">
                        <span class="text-white"></span> <span class="text-white">Home</span>
                    </a>
                    
                    <a href="{{ route('tickets.create') }}" class="flex items-center gap-3 bg-white/20 text-white px-4 py-3 rounded-xl font-bold transition-all transform active:scale-95">
                        <span class="text-white"></span> <span class="text-white">Crear Ticket</span>
                    </a>
                    
                    <a href="{{ route('tickets.index') }}" class="flex items-center gap-3 text-white hover:bg-white/15 px-4 py-3 rounded-xl font-semibold transition-all">
                        <span class="text-white"></span> <span class="text-white">Tickets</span>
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

        <main class="flex-1 bg-white border border-slate-100 rounded-3xl shadow-xl p-6 md:p-10 flex flex-col justify-between overflow-x-hidden">
            <div class="w-full h-full flex flex-col">
                
                <header class="mb-8 text-center lg:text-left">
                    <h1 class="text-2xl md:text-3xl font-black tracking-tight text-black">Reportar Incidencia</h1>
                    <p class="text-xs text-slate-500 font-medium mt-1">Ingresa los datos solicitados para abrir un nuevo caso de soporte técnico.</p>
                </header>

                <form action="{{ route('tickets.store') }}" method="POST" class="w-full flex-1 flex flex-col justify-between">
                    @csrf
                    
                    <div class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">Nombres</label>
                                <input type="text" name="nombres" placeholder="Ej. Carlos" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3.5 text-xs font-medium text-black placeholder-slate-400 focus:outline-hidden focus:border-blue-500 focus:bg-white focus:ring-1 focus:ring-blue-500 transition-all shadow-xs">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">Apellidos</label>
                                <input type="text" name="apellidos" placeholder="Ej. Mendoza" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3.5 text-xs font-medium text-black placeholder-slate-400 focus:outline-hidden focus:border-blue-500 focus:bg-white focus:ring-1 focus:ring-blue-500 transition-all shadow-xs">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">Correo Electrónico</label>
                                <input type="email" name="correo" placeholder="ejemplo@uptcms.edu.ve" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3.5 text-xs font-medium text-black placeholder-slate-400 focus:outline-hidden focus:border-blue-500 focus:bg-white focus:ring-1 focus:ring-blue-500 transition-all shadow-xs">
                            </div>
                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">Departamento / Área</label>
                                <input type="text" name="departamento" placeholder="Ej. Laboratorio B / Rectorado" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3.5 text-xs font-medium text-black placeholder-slate-400 focus:outline-hidden focus:border-blue-500 focus:bg-white focus:ring-1 focus:ring-blue-500 transition-all shadow-xs">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">Categoría</label>
                                <select name="categoria" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3.5 text-xs font-medium text-black focus:outline-hidden focus:border-blue-500 focus:bg-white focus:ring-1 focus:ring-blue-500 transition-all appearance-none cursor-pointer shadow-xs">
                                    <option value="Hardware"> Hardware</option>
                                    <option value="Software"> Software</option>
                                </select>
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-2">Descripción de la Falla</label>
                            <textarea name="descripcion" rows="6" placeholder="Describe detalladamente el problema técnico..." required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3.5 text-xs font-medium text-black placeholder-slate-400 focus:outline-hidden focus:border-blue-500 focus:bg-white focus:ring-1 focus:ring-blue-500 transition-all resize-none shadow-xs"></textarea>
                        </div>
                    </div>

                    <div class="flex justify-end mt-8 border-t border-slate-100 pt-6">
                        <button type="submit" class="w-full sm:w-auto bg-blue-600 hover:bg-blue-700 text-white font-bold px-8 py-4 rounded-xl text-xs shadow-md shadow-blue-800/20 transition-all transform active:scale-95 cursor-pointer flex items-center justify-center gap-2">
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