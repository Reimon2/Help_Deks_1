<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Reportar Incidencia - Usuario UPTECMS</title>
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
                    <a href="{{ route('usuario.tickets') }}" class="flex items-center gap-3 hover:bg-orange-500/50 text-white font-semibold px-4 py-3 rounded-xl text-sm transition-colors">
                        <i class="fa-solid fa-ticket w-5"></i> Mis Tickets
                    </a>
                    <a href="{{ route('usuario.create-ticket') }}" class="flex items-center gap-3 bg-orange-500/80 text-white font-bold px-4 py-3 rounded-xl text-sm shadow-xs">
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

        <!-- FORMULARIO REPORTAR INCIDENCIA (IDÉNTICO A ADMIN / TÉCNICO / ANALISTA) -->
        <main class="flex-1 bg-white rounded-3xl shadow-xl p-6 md:p-10 flex flex-col justify-between">
            <div>
                <div class="mb-8">
                    <h1 class="text-2xl font-black text-slate-900">Reportar Incidencia</h1>
                    <p class="text-xs text-slate-500 mt-1">Ingresa los datos solicitados para abrir un nuevo caso de soporte técnico.</p>
                </div>

                <form id="formUsuarioTicket" action="{{ route('usuario.store-ticket') }}" method="POST" class="space-y-5">
                    @csrf

                    <!-- Fila 1: Nombres y Apellidos -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Nombres</label>
                            <input type="text" name="nombres" required value="{{ auth()->user()->name }}" placeholder="Ej. Carlos"
                                   class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-xs text-slate-800 focus:outline-hidden focus:border-blue-500">
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Apellidos</label>
                            <input type="text" name="apellidos" required placeholder="Ej. Mendoza"
                                   class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-xs text-slate-800 focus:outline-hidden focus:border-blue-500">
                        </div>
                    </div>

                    <!-- Fila 2: Correo Electrónico y Departamento / Área -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Correo Electrónico</label>
                            <input type="email" name="correo" required readonly value="{{ auth()->user()->email }}" placeholder="ejemplo@uptcms.edu.ve"
                                   class="w-full bg-slate-100 border border-slate-200 rounded-xl px-4 py-3 text-xs text-slate-600 cursor-not-allowed">
                        </div>

                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Departamento / Área</label>
                            <input type="text" name="departamento" required placeholder="Ej. Laboratorio B / Rectorado"
                                   class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-xs text-slate-800 focus:outline-hidden focus:border-blue-500">
                        </div>
                    </div>

                    <!-- Fila 3: Categoría y Título del Ticket -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                        <div>
                            <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Categoría</label>
                            <select name="categoria" required class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-xs font-semibold text-slate-800 focus:outline-hidden focus:border-blue-500">
                                <option value="Hardware">Hardware</option>
                                <option value="Software">Software</option>
                                <option value="Redes">Redes / Internet</option>
                                <option value="Impresoras">Impresoras</option>
                                <option value="Otro">Otro</option>
                            </select>
                        </div>

                    
                    </div>

                    <!-- Fila 4: Descripción de la Falla -->
                    <div>
                        <label class="block text-[10px] font-bold uppercase tracking-wider text-slate-500 mb-1.5">Descripción de la Falla</label>
                        <textarea name="descripcion" rows="4" required placeholder="Describe detalladamente el problema técnico..."
                                  class="w-full bg-slate-50 border border-slate-200 rounded-xl px-4 py-3 text-xs text-slate-800 focus:outline-hidden focus:border-blue-500"></textarea>
                    </div>
                </form>
            </div>

            <!-- Botón Inferior Derecho idéntico -->
            <div class="pt-6 mt-6 border-t border-slate-100 flex justify-end">
                <button type="submit" form="formUsuarioTicket" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-6 py-3 rounded-xl text-xs shadow-md transition-colors cursor-pointer">
                    Registrar y Enviar Ticket
                </button>
            </div>
        </main>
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