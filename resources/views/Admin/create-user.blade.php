<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Usuario - Administrador UPTECMS</title>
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
<body class="min-h-screen font-sans antialiased text-black p-4 md:p-8 flex items-center justify-center">

    <div class="absolute inset-0 bg-cover bg-center bg-no-repeat z-0" style="background-image: url('/img/fondo1.jpg');"></div>
    <div class="absolute inset-0 bg-slate-900/40 backdrop-blur-xs z-0"></div>

    <!-- Contenedor ampliado a max-w-3xl y con mayor padding -->
    <div class="w-full max-w-3xl mx-auto bg-white rounded-3xl shadow-2xl p-8 md:p-12 relative z-10">
        
        <div class="flex items-center justify-between border-b border-slate-100 pb-5 mb-8">
            <div>
                <span class="text-[11px] font-black bg-red-100 text-red-800 px-2.5 py-1 rounded-md uppercase tracking-wider">Admin</span>
                <h1 class="text-2xl font-black text-black mt-2">Registrar Nuevo Usuario</h1>
            </div>
            <a href="{{ route('admin.users.index') }}" class="text-slate-400 hover:text-black text-xs font-bold transition flex items-center gap-1">
                <i class="fa-solid fa-arrow-left"></i> Volver
            </a>
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold rounded-xl p-4 mb-6">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('admin.users.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-2">Nombre Completo</label>
                <input type="text" name="name" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3.5 text-xs font-semibold text-black focus:outline-hidden focus:border-blue-500 shadow-xs transition" placeholder="Ej. Juan Pérez">
            </div>

            <div>
                <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-2">Correo Electrónico</label>
                <input type="email" name="email" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3.5 text-xs font-semibold text-black focus:outline-hidden focus:border-blue-500 shadow-xs transition" placeholder="correo@upt.edu.ve">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-2">Contraseña</label>
                    <input type="password" name="password" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3.5 text-xs font-semibold text-black focus:outline-hidden focus:border-blue-500 shadow-xs transition" placeholder="••••••••">
                </div>
                <div>
                    <label class="block text-[11px] font-bold uppercase tracking-wider text-slate-500 mb-2">Asignar Rol</label>
                    <select name="rol" required class="w-full bg-slate-50 border border-slate-200 rounded-2xl px-4 py-3.5 text-xs font-semibold text-black focus:outline-hidden focus:border-blue-500 cursor-pointer shadow-xs transition">
                        <option value="analista">Analista</option>
                        <option value="tecnico">Técnico</option>
                        <option value="admin">Administrador</option>
                    </select>
                </div>
            </div>

            <div class="flex justify-end pt-6 border-t border-slate-100">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-bold px-8 py-3.5 rounded-2xl text-xs transition-all shadow-md shadow-blue-600/20 cursor-pointer">
                    Crear Cuenta
                </button>
            </div>
        </form>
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