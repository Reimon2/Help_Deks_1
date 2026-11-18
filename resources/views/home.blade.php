<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>HelpDesk - UPT Mariscal Sucre</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
    </style>
</head>
<body class="bg-gradient-to-tr from-purple-200 via-violet-100 to-blue-200 min-h-screen flex items-center justify-center p-4">

    <!-- Contenedor Principal Estilo Glassmorphism -->
    <div class="bg-white/80 backdrop-blur-md w-full max-w-5xl rounded-[2.5rem] shadow-2xl border border-white/40 overflow-hidden p-8 md:p-12">
        
        <!-- Header / Navbar Superior -->
        <div class="flex justify-between items-center mb-16">
            <div class="flex items-center gap-2">
                <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white font-bold text-xl shadow-lg shadow-indigo-200">
                    H
                </div>
                <span class="text-xl font-bold text-slate-800 tracking-tight">Help<span class="text-indigo-600">Desk</span></span>
            </div>
            
            <!-- Botones de Acceso Principal -->
            <div class="flex items-center gap-3">
                <a href="#" class="text-sm font-semibold text-slate-600 hover:text-indigo-600 px-4 py-2 transition-all">
                    Iniciar Sesión
                </a>
                <a href="#" class="text-sm font-semibold bg-indigo-600 hover:bg-indigo-700 text-white px-5 py-2.5 rounded-xl shadow-md shadow-indigo-100 transition-all">
                    Registrarse
                </a>
            </div>
        </div>

        <!-- Cuerpo Central del Home -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center my-4">
            
            <!-- Columna Izquierda: Mensaje Principal -->
            <div>
                <span class="text-xs font-bold bg-indigo-50 text-indigo-600 px-4 py-2 rounded-full uppercase tracking-wider mb-4 inline-block">
                    UPT "Mariscal Sucre"
                </span>
                <h1 class="text-4xl md:text-5xl font-extrabold text-slate-800 tracking-tight leading-tight mb-6">
                    Sistema Central de <br>
                    <span class="text-transparent bg-clip-text bg-gradient-to-r from-indigo-600 to-purple-600">Soporte Técnico</span>
                </h1>
                <p class="text-slate-500 text-base leading-relaxed mb-8">
                    Plataforma oficial para el reporte y gestión de incidencias tecnológicas de nuestra comunidad universitaria. Simplificamos la comunicación entre laboratorios, aulas y el equipo de soporte.
                </p>
                
                <div class="flex flex-col sm:flex-row gap-4">
                    <a href="#" class="inline-flex justify-center items-center bg-slate-900 hover:bg-slate-800 text-white font-semibold text-sm px-6 py-4 rounded-xl transition-all shadow-lg shadow-slate-200">
                        Reportar una Incidencia
                    </a>
                    <a href="#" class="inline-flex justify-center items-center bg-white/60 hover:bg-white text-slate-700 border border-slate-200 font-semibold text-sm px-6 py-4 rounded-xl transition-all">
                        Ver Estado de mi Ticket
                    </a>
                </div>
            </div>

            <!-- Columna Derecha: Vista Previa Ilustrativa (Estilo Tarjeta de Vidrio de tu Referencia) -->
            <div class="relative">
                <!-- Efecto de luces de fondo -->
                <div class="absolute -inset-1 bg-gradient-to-r from-indigo-500 to-purple-500 rounded-3xl blur opacity-25"></div>
                
                <div class="relative bg-white/50 border border-white/60 backdrop-blur-sm rounded-3xl p-6 shadow-xl">
                    <div class="flex items-center justify-between border-b border-slate-200/40 pb-4 mb-4">
                        <div class="flex items-center gap-2">
                            <span class="w-3 h-3 rounded-full bg-red-400"></span>
                            <span class="w-3 h-3 rounded-full bg-yellow-400"></span>
                            <span class="w-3 h-3 rounded-full bg-green-400"></span>
                        </div>
                        <span class="text-xs font-semibold text-slate-400 tracking-wider">PANEL GLOBAL</span>
                    </div>
                    
                    <!-- Simulación de estadísticas mini estilo tu modelo -->
                    <div class="space-y-4">
                        <div class="bg-white/80 rounded-2xl p-4 shadow-sm flex items-center justify-between">
                            <div>
                                <p class="text-xs text-slate-400 font-medium">Tickets Pendientes</p>
                                <p class="text-xl font-bold text-slate-800">43 Activos</p>
                            </div>
                            <div class="w-8 h-8 rounded-xl bg-amber-50 text-amber-500 flex items-center justify-center text-xs font-bold">⏱</div>
                        </div>
                        <div class="bg-white/80 rounded-2xl p-4 shadow-sm flex items-center justify-between">
                            <div>
                                <p class="text-xs text-slate-400 font-medium">Eficiencia del Área</p>
                                <p class="text-xl font-bold text-slate-800">94.2% Solucionados</p>
                            </div>
                            <div class="w-8 h-8 rounded-xl bg-emerald-50 text-emerald-500 flex items-center justify-center text-xs font-bold">✓</div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <!-- Footer Informativo Corto -->
        <div class="mt-12 pt-6 border-t border-slate-200/40 text-center text-xs text-slate-400">
            &copy; 2026 Universidad Politécnica Territorial "Mariscal Sucre" - Proyecto Socio-Tecnológico.
        </div>

    </div>

</body>
</html>