<?php

namespace App\Http\Controllers;

use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User; // <-- ¡Agrega esta línea aquí!
use Illuminate\Support\Facades\Hash; // <-- ¡Y esta línea también!
use App\Models\TicketUpdate;

class TicketController extends Controller
{
    public function dashboard(Request $request)
    {
        $query = Ticket::query();

        // Si hizo clic en un cuadro de estadísticas (filtro por URL)
        if ($request->has('estado')) {
            $query->where('estado', $request->estado);
        }

        // Limitamos a un máximo de 10 tickets recientes
        $ticketsRecientes = $query->latest()->take(7)->get();

        // Métricas totales
        $total = Ticket::count();
        $abiertos = Ticket::where('estado', 'Abierto')->count();
        $cerrados = Ticket::where('estado', 'Cerrado')->count();
        $pendientes = Ticket::where('estado', 'Pendiente')->count();

        return view('Admin.dashboard', compact('total', 'abiertos', 'cerrados', 'pendientes', 'ticketsRecientes'));
    }
    // Muestra la vista del formulario para registrar el ticket
    public function create()
    {
        return view('Admin.create-ticket');
    }

    // Procesa el formulario y lo guarda en la base de datos
    public function store(Request $request)
    {
        $request->validate([
            'nombres' => 'required|string|max:255',
            'apellidos' => 'required|string|max:255',
            'correo' => 'required|email|max:255',
            'departamento' => 'required|string|max:255',
            'categoria' => 'required|in:Hardware,Software',
            'titulo' => 'required|string|max:255',
            'descripcion' => 'required|string',
        ]);

        Ticket::create([
            'nombres' => $request->nombres,
            'apellidos' => $request->apellidos,
            'correo' => $request->correo,
            'departamento' => $request->departamento,
            'categoria' => $request->categoria,
            'titulo' => $request->titulo,
            'descripcion' => $request->descripcion,
            'tecnico' => 'Por Asignar',
            'estado' => 'Abierto' // Inicia abierto por defecto
        ]);

        return redirect()->route('admin.dashboard')->with('success', '¡Ticket registrado con éxito!');
    }

    // Muestra el historial completo con todos los tickets registrados
    public function index()
    {
        // Traemos TODOS los tickets de la base de datos, ordenados del más nuevo al más viejo
        $tickets = Ticket::latest()->get();
        
        // También contamos el total global para mostrarlo en el encabezado
        $total = Ticket::count();

        // Traemos todos los técnicos registrados dinámicamente
        $tecnicos = User::where('rol', 'tecnico')->orderBy('name', 'asc')->get();

        // Retorna la vista dentro de la carpeta Admin (admin.tickets o Admin.tickets)
        return view('Admin.tickets', compact('tickets', 'total'));
    }

    // Actualiza el técnico asignado y el estado del ticket desde el modal
    public function update(Request $request, $id)
    {
        $request->validate([
            'tecnico' => 'required|string|max:255',
            'estado' => 'required|in:Abierto,Pendiente,Cerrado',
        ]);

        $ticket = Ticket::findOrFail($id);
        $ticket->update([
            'tecnico' => $request->tecnico,
            'estado' => $request->estado,
        ]);

        return redirect()->route('tickets.index')->with('success', '¡Ticket actualizado correctamente!');
    }

    // 1. Exportar Excel ordenado en columnas (CSV delimitado por punto y coma)
    public function exportExcel()
    {
        $filename = "Reporte_General_Tickets_UPTMariscalSucre_" . date('Y-m-d') . ".csv";
        $tickets = Ticket::orderBy('created_at', 'desc')->get(); // Trae todos los tickets actualizados (viejos y nuevos)

        $headers = [
            "Content-Type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=\"$filename\"",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $callback = function() use ($tickets) {
            $file = fopen('php://output', 'w');
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF)); // BOM UTF-8 para tildes
            
            // Cabeceras de columnas
            fputcsv($file, ['ID', 'Nombres', 'Apellidos', 'Correo', 'Departamento', 'Categoria', 'Titulo', 'Estado', 'Tecnico', 'Fecha Creacion'], ';');

            // Filas de datos actualizadas
            foreach ($tickets as $ticket) {
                fputcsv($file, [
                    $ticket->id,
                    $ticket->nombres,
                    $ticket->apellidos,
                    $ticket->correo,
                    $ticket->departamento,
                    $ticket->categoria,
                    $ticket->titulo,
                    $ticket->estado,
                    $ticket->tecnico ?? 'Por Asignar',
                    $ticket->created_at
                ], ';');
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // 2. Exportar PDF mediante vista directa integrada (Abre la ventana de impresión para guardar como PDF)
    public function exportPdf()
    {
        $tickets = Ticket::orderBy('created_at', 'desc')->get(); // Todos los tickets actualizados
        $fechaEmision = date('d-m-Y H:i:s');

        // Construimos el HTML directamente en el controlador sin crear archivos adicionales
        $html = '<!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="UTF-8">
            <title>Reporte General de Tickets - UPT Mariscal Sucre</title>
            <style>
                body { font-family: Arial, sans-serif; font-size: 11px; color: #222; margin: 20px; }
                .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #1e3a8a; padding-bottom: 10px; }
                .header h3 { font-size: 13px; color: #555; margin: 0; }
                .header h1 { font-size: 18px; color: #1e3a8a; margin: 5px 0; text-transform: uppercase; }
                .header h4 { font-size: 12px; color: #333; margin: 0; }
                .date { text-align: center; font-size: 10px; color: #666; margin-bottom: 15px; }
                table { width: 100%; border-collapse: collapse; margin-top: 5px; }
                th, td { border: 1px solid #cbd5e1; padding: 6px 8px; text-align: left; vertical-align: middle; }
                th { background-color: #f1f5f9; font-weight: bold; color: #1e293b; font-size: 10px; text-transform: uppercase; }
                .badge-pendiente { color: #d97706; font-weight: bold; }
                .badge-cerrado { color: #991b1b; font-weight: bold; }
            </style>
        </head>
        <body onload="window.print()">
            <div class="header">
                <h3>Reporte General de Tickets - UPT Mariscal Sucre</h3>
                <h1>Universidad Politécnica Territorial "Mariscal Sucre"</h1>
                <h4>Reporte General de Tickets de Soporte - Help Desk</h4>
            </div>
            <div class="date">Fecha de emisión: ' . $fechaEmision . '</div>
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Usuario / Solicitante</th>
                        <th>Departamento</th>
                        <th>Categoría</th>
                        <th>Título del Problema</th>
                        <th>Estado</th>
                        <th>Asignado A</th>
                    </tr>
                </thead>
                <tbody>';

        foreach ($tickets as $ticket) {
            $estadoClass = ($ticket->estado == 'Cerrado') ? 'badge-cerrado' : 'badge-pendiente';
            $tecnicoNombre = $ticket->tecnico ?? 'Por Asignar';
            
            $html .= '<tr>
                <td>#' . $ticket->id . '</td>
                <td>
                    <strong>' . $ticket->nombres . ' ' . $ticket->apellidos . '</strong><br>
                    <span style="font-size: 9px; color: #666;">' . $ticket->correo . '</span>
                </td>
                <td>' . $ticket->departamento . '</td>
                <td>' . $ticket->categoria . '</td>
                <td>' . $ticket->titulo . '</td>
                <td><span class="' . $estadoClass . '">' . $ticket->estado . '</span></td>
                <td>' . $tecnicoNombre . '</td>
            </tr>';
        }

        $html .= '</tbody></table></body></html>';

        return response($html);
    }
    
        public function updateStatus(Request $request, $id)
    {
        // Validamos los datos que vienen del formulario (haciendo el técnico opcional si solo se cierra)
        $request->validate([
            'tecnico' => 'nullable|string|max:100',
            'estado' => 'required|in:Abierto,Pendiente,Cerrado',
        ]);

        // Buscamos el ticket en la base de datos
        $ticket = Ticket::findOrFail($id);

        // Actualizamos el técnico solo si viene en la petición
        if ($request->filled('tecnico')) {
            $ticket->tecnico = $request->tecnico;
        }

        // Actualizamos el estado
        $ticket->estado = $request->estado;
        $ticket->save();

        // Si el estado pasa a Cerrado, dejamos constancia en la bitácora automáticamente
        if ($request->estado === 'Cerrado' && method_exists($ticket, 'updates')) {
            $ticket->updates()->create([
                'tecnico' => Auth::user()->name ?? 'Soporte Técnico',
                'comentario' => 'El ticket ha sido marcado como CERRADO por el personal técnico.'
            ]);
        }

        // Redireccionamos al historial con un mensaje de éxito
        return redirect()->back()->with('success', 'El ticket TK-' . str_pad($ticket->id, 5, '0', STR_PAD_LEFT) . ' ha sido actualizado a estado: ' . $request->estado);
    }

    // Procesa la actualización del estado del ticket desde el modal del Administrador
    public function actualizar(Request $request, $id)
    {
        // 1. Validar que el estado enviado sea uno de los permitidos
        $request->validate([
            'estado' => 'required|in:Abierto,Pendiente,Cerrado',
        ]);

        // 2. Buscar el ticket en la base de datos
        $ticket = Ticket::findOrFail($id);

        // 3. Actualizar solo el campo estado
        $ticket->update([
            'estado' => $request->estado,
        ]);

        // 4. Redireccionar de vuelta al historial con un mensaje de éxito
        return redirect()->route('tickets.index')->with('success', '¡Estado del ticket actualizado con éxito!');
    }

    // 📊 EXPORTAR RESPALDO A EXCEL (Formato CSV compatible)
    public function exportarExcel()
    {
        $tickets = Ticket::all();
        $fileName = 'respaldo_tickets_' . date('Y-m-d') . '.csv';
    
        $headers = [
            "Content-type"        => "text/csv; charset=UTF-8",
            "Content-Disposition" => "attachment; filename=$fileName",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['ID', 'Nombres', 'Apellidos', 'Correo', 'Departamento', 'Categoria', 'Titulo', 'Estado', 'Tecnico', 'Fecha Creacion'];

        $callback = function() use($tickets, $columns) {
            $file = fopen('php://output', 'w');
            // Añadir el BOM UTF-8 para que Excel reconozca los acentos correctamente
            fprintf($file, chr(0xEF).chr(0xBB).chr(0xBF));
        
            fputcsv($file, $columns, ';');

            foreach ($tickets as $ticket) {
                fputcsv($file, [
                    $ticket->id,
                    $ticket->nombres,
                    $ticket->apellidos,
                    $ticket->correo,
                    $ticket->departamento,
                    $ticket->categoria,
                    $ticket->titulo,
                    $ticket->estado,
                    $ticket->tecnico,
                    $ticket->created_at
                ], ';');
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // 📄 EXPORTAR RESPALDO A PDF (Vista de impresión limpia)
    public function exportarPdf()
    {
        $tickets = Ticket::all();
    
        // Retornamos una vista especial optimizada para PDF/Impresión
        return view('tickets.reporte-pdf', compact('tickets'));
    }

    // Dashboard del Técnico
    public function tecnicoDashboard(Request $request)
    {
        // 1. Obtenemos el nombre del técnico en sesión
        $tecnicoNombre = auth()->user()->name;

        // 2. Filtramos los tickets que pertenezcan a este técnico
        $query = Ticket::where('tecnico', $tecnicoNombre);

        // 3. Si hace clic en un filtro (Abierto, Pendiente, Cerrado), filtramos por estado
        if ($request->has('estado') && !empty($request->estado)) {
            $query->where('estado', $request->estado);
        }

        // Obtenemos el listado ordenado
        $ticketsAsignados = $query->with('updates')->latest()->get();

        // Contadores para las tarjetas superiores
        $total = Ticket::where('tecnico', $tecnicoNombre)->count();
        $abiertos = Ticket::where('tecnico', $tecnicoNombre)->where('estado', 'Abierto')->count();
        $cerrados = Ticket::where('tecnico', $tecnicoNombre)->where('estado', 'Cerrado')->count();
        $pendientes = Ticket::where('tecnico', $tecnicoNombre)->where('estado', 'Pendiente')->count();

    return view('Tecnico.dashboard', compact('total', 'abiertos', 'cerrados', 'pendientes', 'ticketsAsignados'));
    }   

    // Vista de Creación de Ticket para Técnico
    public function tecnicoCreate()
    {
    return view('Tecnico.create');
    }

        // Actualizar estado desde el panel del técnico
    public function actualizarEstadoTecnico(Request $request, $id)
    {
        $ticket = \App\Models\Ticket::findOrFail($id);
        
        $ticket->update([
            'estado' => $request->estado,
        ]);

        return redirect()->route('tecnico.dashboard')->with('success', '¡Estado del ticket actualizado con éxito!');
    }

    public function storePublic(Request $request)
    {
        // Validación estricta: si falta un solo campo, se rechaza y solicita llenarlo
        $request->validate([
            'nombres'      => 'required|string|max:100',
            'apellidos'    => 'required|string|max:100',
            'correo'       => 'required|email|max:150',
            'departamento' => 'required|string|max:100',
            'categoria'    => 'required|string',
            'descripcion'  => 'required|string|min:10',
        ], [
            'required' => 'El campo :attribute es totalmente obligatorio.'
        ]);

        // Guardar ticket con estado 'Abierto' y sin técnico asignado por defecto
        Ticket::create([
            'nombres'      => $request->nombres,
            'apellidos'    => $request->apellidos,
            'correo'       => $request->correo,
            'departamento' => $request->departamento,
            'categoria'    => $request->categoria,
            'descripcion'  => $request->descripcion,
            'estado'       => 'Abierto',
            'tecnico'      => 'Por Asignar', // Llega al Admin y Analista para revisar y asignar
        ]);

        return back()->with('success', '¡Su ticket ha sido enviado con éxito! El equipo de soporte lo revisará a la brevedad.');
    }

    // Asignar o reasignar un técnico a un ticket
    public function asignarTecnico(Request $request, $id)
    {
        $request->validate([
            'tecnico' => 'required|string',
        ]);

        $ticket = Ticket::findOrFail($id);
        $ticket->tecnico = $request->tecnico;
    
        // Si estaba abierto y se le asigna técnico, podemos pasarlo a un estado activo o mantenerlo
        if ($ticket->estado == 'Abierto') {
            $ticket->estado = 'En Proceso'; // Opcional, o mantener abierto
        }
    
        $ticket->save();

    return redirect()->back()->with('success', 'Técnico asignado correctamente.');
    }

    public function actualizarTicketAdmin(Request $request, $id)
    {
        $ticket = Ticket::findOrFail($id);

        if ($request->has('tecnico')) {
            $ticket->tecnico = $request->input('tecnico');
        }

        // <-- Agregamos esto aquí para actualizar el área destino -->
        if ($request->has('area')) {
            $ticket->area = $request->input('area');
        }

        if ($request->has('estado')) {
            $ticket->estado = $request->input('estado');
        }

        if ($ticket->estado == 'Abierto' && $request->tecnico && $request->tecnico != 'Por Asignar') {
            $ticket->estado = 'Pendiente';
        }

        $ticket->save();

    return redirect()->back()->with('success', '¡Ticket actualizado y derivado con éxito!');
    
    }

    public function guardarComentarioTecnico(Request $request, $id)
    {
        $request->validate([
            'comentario' => 'required|string|max:1000',
        ]);

        $ticket = Ticket::findOrFail($id);

        TicketUpdate::create([
            'ticket_id' => $ticket->id,
            'tecnico' => auth()->user()->name ?? 'Técnico',
            'comentario' => $request->comentario,
        ]);

    return redirect()->back()->with('success', '¡Actualización registrada correctamente!');
    }

    public function misTicketsTecnico()
    {
        $nombreTecnico = auth()->user()->name ?? 'Ramon';
        $tickets = Ticket::where('tecnico', $nombreTecnico)->with('updates')->latest()->get();
    
        // Contadores para las tarjetas de resumen
        $total = $tickets->count();
        $abiertos = $tickets->where('estado', 'Abierto')->count();
        $pendientes = $tickets->where('estado', 'Pendiente')->count();
        $cerrados = $tickets->where('estado', 'Cerrado')->count();

    return view('Tecnico.mis-tickets', compact('tickets', 'total', 'abiertos', 'pendientes', 'cerrados'));
    }

    // Método para actualizar o cerrar el ticket desde la perspectiva del técnico
    public function actualizarTecnico(Request $request, $id)
    {
        $ticket = Ticket::findOrFail($id);

        // Validamos el estado u otros campos que envíes desde el formulario
        $request->validate([
            'status' => 'required|string', // O el nombre del campo de estado que uses
        ]);

        // Actualizamos los datos del ticket
        $ticket->status = $request->input('status');
        // Si tienes campos adicionales como comentarios del técnico o fecha de cierre, los puedes incluir aquí:
        // $ticket->comentario_tecnico = $request->input('comentario_tecnico');
        
        $ticket->save();

        return redirect()->back()->with('success', '¡Ticket actualizado con éxito!');
    }

    public function destroy($id)
    {
        $ticket = Ticket::findOrFail($id);
        
        // Si tienes relación con la bitácora, puedes eliminar sus avances primero para evitar errores de clave foránea
        if (method_exists($ticket, 'updates')) {
            $ticket->updates()->delete();
        }

        $ticket->delete();

        return redirect()->back()->with('success', '¡El ticket TK-' . str_pad($id, 5, '0', STR_PAD_LEFT) . ' ha sido eliminado correctamente del sistema!');
    }

    public function analistaDashboard()
    {
        $total = Ticket::count();
        $abiertos = Ticket::where('estado', 'Abierto')->count();
        $pendientes = Ticket::where('estado', 'Pendiente')->count();
        $cerrados = Ticket::where('estado', 'Cerrado')->count();
        $ticketsRecientes = Ticket::orderBy('created_at', 'desc')->take(5)->get();

    return view('Analista.dashboard', compact('total', 'abiertos', 'pendientes', 'cerrados', 'ticketsRecientes'));
    }

    public function analistaCreateTicket()
    {
        return view('Analista.ancreate');
    }

    // 3. Vista de Listado de Tickets para el Analista
    public function analistaIndex()
    {
        $tickets = Ticket::orderBy('created_at', 'desc')->get();
        $total = $tickets->count();
        $tecnicos = User::where('rol', 'tecnico')->orderBy('name', 'asc')->get();

        return view('Analista.antickets', compact('tickets', 'total', 'tecnicos'));
    }

    // Mostrar formulario para crear usuario (Técnico o Analista)
    public function adminCreateUserForm()
    {
        return view('Admin.create-user');
    }

    // Guardar el nuevo usuario en la base de datos
    public function adminStoreUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6',
            'rol' => 'required|in:tecnico,analista,admin',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'rol' => $request->rol, // Debe coincidir con la validación de tus redirecciones de login
        ]);

        return redirect()->route('admin.users.index')->with('success', '¡Usuario creado exitosamente!');
    }

    // Listar todos los técnicos y analistas
    public function adminListUsers()
    {
        $usuarios = User::whereIn('rol', ['tecnico', 'analista', 'admin'])->orderBy('created_at', 'desc')->get();
        $totalTecnicos = User::where('rol', 'tecnico')->count();
        $totalAnalistas = User::where('rol', 'analista')->count();
        
        return view('Admin.users-index', compact('usuarios', 'totalTecnicos', 'totalAnalistas'));
    }

    // Eliminar cuenta de usuario
    public function adminDestroyUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->back()->with('success', '¡Cuenta de usuario eliminada correctamente!');
    }

    public function show($id)
    {
        $ticket = Ticket::findOrFail($id);
    
        // Obtenemos únicamente los usuarios cuyo rol sea 'tecnico'
        $tecnicos = User::where('role', 'tecnico')->get();

        return view('tickets.show', compact('ticket', 'tecnicos')); // O el nombre de tu vista modal/blade
    }

    // ==========================================
    // PANEL DEL USUARIO NORMAL
    // ==========================================
    public function misTicketsUsuario()
    {
        $user = auth()->user();

        // Filtra solo los tickets creados por este usuario (por correo o user_id)
        // Nota: Si tu relación en el modelo Ticket se llama distinto a 'updates', cámbialo aquí
        $tickets = Ticket::with('updates')
            ->where('correo', $user->email)
            ->orderBy('created_at', 'desc')
            ->get();

        return view('Usuario.tickets', compact('tickets'));
    }

    public function usuarioCreateTicket()
    {
        return view('Usuario.create-ticket');
    }

    public function usuarioStoreTicket(Request $request)
    {
        $request->validate([
            'nombres'      => 'required|string|max:255',
            'apellidos'    => 'required|string|max:255',
            'departamento' => 'required|string|max:255',
            'categoria'    => 'required|string|max:255',
            'descripcion'  => 'required|string',
        ]);

        $user = auth()->user();

        $ticket = new Ticket();
        $ticket->nombres      = $request->nombres;
        $ticket->apellidos    = $request->apellidos;
        $ticket->correo       = $user->email;
        $ticket->departamento = $request->departamento;
        $ticket->categoria    = $request->categoria;
        $ticket->titulo       = 'Soporte ' . $request->categoria;
        $ticket->descripcion  = $request->descripcion;
        $ticket->tecnico      = 'Por Asignar';
        $ticket->area         = 'Soporte Técnico';
        $ticket->estado       = 'Abierto';
        $ticket->save();

        return redirect()->route('usuario.tickets')->with('success', '¡Tu ticket ha sido creado exitosamente!');
    }

}
