<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\TicketController;
use App\Http\Controllers\UserController;

// ==========================================
// 1. RUTAS PÚBLICAS Y AUTENTICACIÓN
// ==========================================
Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Rutas para el registro de usuarios normales 
Route::get('/register', [LoginController::class, 'showRegisterForm'])->name('register');
Route::post('/register', [LoginController::class, 'storeUser'])->name('register.store');

// Formulario público de creación de tickets
Route::get('/crear-ticket', [TicketController::class, 'create'])->name('tickets.createPublic');
Route::post('/crear-ticket', [TicketController::class, 'storePublic'])->name('tickets.storePublic');


// ==========================================
// 2. RUTAS PROTEGIDAS (MIDDLEWARE AUTH)
// ==========================================
Route::middleware(['auth'])->group(function () {
    
    // --- Panel del Administrador ---
    Route::get('/dashboard', [TicketController::class, 'dashboard'])->name('admin.dashboard');
    Route::get('/tickets/crear', [TicketController::class, 'create'])->name('tickets.create');
    Route::post('/tickets/guardar', [TicketController::class, 'store'])->name('tickets.store');
    Route::get('/admin/tickets', [TicketController::class, 'index'])->name('admin.tickets.index');
    Route::post('/admin/tickets/{id}/actualizar', [TicketController::class, 'actualizarTicketAdmin'])->name('admin.tickets.actualizar');
    Route::put('/admin/tickets/{id}/update-status', [TicketController::class, 'updateStatus'])->name('admin.tickets.updateStatus');
    Route::patch('/admin/tickets/{id}/asignar', [TicketController::class, 'asignarTecnico'])->name('admin.tickets.asignar');
    // --- Gestión de Usuarios (Admin) ---
    Route::get('/admin/usuarios/crear', [TicketController::class, 'adminCreateUserForm'])->name('admin.users.create');
    Route::post('/admin/usuarios/guardar', [TicketController::class, 'adminStoreUser'])->name('admin.users.store');
    Route::get('/admin/usuarios', [TicketController::class, 'adminListUsers'])->name('admin.users.index');
    Route::delete('/admin/usuarios/{id}', [TicketController::class, 'adminDestroyUser'])->name('admin.users.destroy');

    // --- Reportes y Respaldos ---
    Route::get('/admin/tickets/exportar-pdf', [TicketController::class, 'exportPdf'])->name('tickets.export.pdf');
    Route::get('/admin/tickets/exportar-excel', [TicketController::class, 'exportExcel'])->name('tickets.export.excel');

    // --- Panel del Técnico ---
    Route::get('/tecnico/dashboard', [TicketController::class, 'tecnicoDashboard'])->name('tecnico.dashboard');
    Route::get('/tecnico/mis-tickets', [TicketController::class, 'misTicketsTecnico'])->name('tecnico.mis-tickets');
    Route::get('/tecnico/ticket/crear', [TicketController::class, 'tecnicoCreate'])->name('tecnico.create');
    Route::match(['post', 'patch'], '/tickets/{id}/actualizar-tecnico', [TicketController::class, 'actualizarTecnico'])->name('tickets.actualizarTecnico');
    Route::match(['post', 'patch'], '/tickets/{id}/comentar-tecnico', [TicketController::class, 'guardarComentarioTecnico'])->name('tickets.comentar');
    
    // Rutas exclusivas del Analista
    Route::get('/analista/dashboard', [TicketController::class, 'analistaDashboard'])->name('analista.dashboard');
    Route::get('/analista/tickets/crear', [TicketController::class, 'analistaCreateTicket'])->name('analista.create-ticket');
    Route::get('/analista/tickets', [TicketController::class, 'analistaIndex'])->name('analista.tickets');

});

// Ruta para listar o ver todos los tickets
Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');

Route::match(['post', 'patch'], '/tickets/{id}/update-status', [TicketController::class, 'updateStatus'])->name('tickets.updateStatus');

Route::get('/tickets/exportar-excel', [TicketController::class, 'exportExcel'])->name('tickets.excel');
Route::get('/tickets/exportar-pdf', [TicketController::class, 'exportPdf'])->name('tickets.pdf');
Route::delete('/tickets/{id}/eliminar', [TicketController::class, 'destroy'])->name('tickets.destroy');


// Rutas de gestión de cuentas de usuarios
Route::get('/gestion-cuentas', [UserController::class, 'index'])->name('users.index');
Route::delete('/gestion-cuentas/{id}', [UserController::class, 'destroy'])->name('users.destroy');

// --- Panel del Usuario Normal ---
    Route::get('/mi-panel/tickets', [TicketController::class, 'misTicketsUsuario'])->name('usuario.tickets');
    Route::get('/mi-panel/crear-ticket', [TicketController::class, 'usuarioCreateTicket'])->name('usuario.create-ticket');
    Route::post('/mi-panel/guardar-ticket', [TicketController::class, 'usuarioStoreTicket'])->name('usuario.store-ticket');