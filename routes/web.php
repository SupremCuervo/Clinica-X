<?php

use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\EspecialistaController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\AdministradorController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\HelpController;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\PatientController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\TerapeutaController;
use App\Http\Controllers\TherapyController;
use App\Http\Controllers\TransparencyController;
use App\Http\Controllers\VisitanteController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('Login');
});

Route::get('/login', [LoginController::class, 'show'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->name('login.store');

Route::get('/register', [RegisterController::class, 'show'])->name('register');
Route::post('/register', [RegisterController::class, 'store'])->name('register.store');

// Rutas de recuperación de contraseña
Route::get('/password/reset', [PasswordResetController::class, 'showRequestForm'])->name('password.reset.request');
Route::post('/password/reset', [PasswordResetController::class, 'sendCode'])->name('password.reset.send');
Route::get('/password/reset/verify', [PasswordResetController::class, 'showVerifyForm'])->name('password.reset.verify');
Route::post('/password/reset/verify', [PasswordResetController::class, 'verifyCode'])->name('password.reset.verify.post');
Route::post('/password/reset/update', [PasswordResetController::class, 'resetPassword'])->name('password.reset.update');

Route::get('/visitante', [VisitanteController::class, 'index'])->name('visitante');

Route::get('/terapeuta', [TerapeutaController::class, 'index'])->name('terapeuta');

Route::get('/administrador', [AdministradorController::class, 'index'])->name('administrador');

Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

// Rutas de perfil (accesibles para todos los usuarios autenticados)
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile/info', [ProfileController::class, 'updateInfo'])->name('profile.update.info');
    Route::put('/profile/email', [ProfileController::class, 'updateEmail'])->name('profile.update.email');
    Route::put('/profile/phone', [ProfileController::class, 'updatePhone'])->name('profile.update.phone');
    Route::put('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.update.photo');
    Route::delete('/profile/photo', [ProfileController::class, 'deletePhoto'])->name('profile.delete.photo');
});

// Rutas de visitante (solo usuarios con role 'user')
Route::middleware(['auth', 'role:user'])->prefix('visitante')->name('visitante.')->group(function () {
    Route::get('/pacientes', [PatientController::class, 'index'])->name('pacientes');
    Route::get('/pacientes/consultar', [PatientController::class, 'consultar'])->name('pacientes.consultar');
    Route::post('/pacientes/{patient}/guardar', [PatientController::class, 'guardar'])->name('pacientes.guardar');
    Route::delete('/pacientes/{patient}/eliminar', [PatientController::class, 'eliminar'])->name('pacientes.eliminar');
    Route::post('/pacientes-guardados/{patient}/eliminar', [PatientController::class, 'eliminar'])->name('pacientes-guardados.eliminar');
    Route::get('/pacientes/{patient}/download', [PatientController::class, 'download'])->name('pacientes.download');
    Route::get('/pacientes-guardados/{patient}/ver', [PatientController::class, 'show'])->name('pacientes-guardados.ver');
    Route::get('/contacto', [ChatController::class, 'contacto'])->name('contacto');
    Route::get('/mensajes', [ChatController::class, 'index'])->name('mensajes');
    Route::post('/mensajes', [ChatController::class, 'store'])->name('mensajes.store');
    Route::get('/transparencia', [TransparencyController::class, 'index'])->name('transparencia');
    Route::get('/terapias', [TherapyController::class, 'index'])->name('terapias');
    Route::get('/ayuda', [VisitanteController::class, 'ayuda'])->name('ayuda');
});

// Rutas de chat (accesibles para usuarios autenticados)
Route::middleware(['auth', 'role:user'])->group(function () {
    Route::post('/chat/{especialista}', [ChatController::class, 'create'])->name('chat.create');
    Route::get('/chat/{id}', [ChatController::class, 'show'])->name('chat.show');
    Route::get('/chat/{id}/new', [ChatController::class, 'getNewMessages'])->name('chat.new');
    Route::get('/contacto/conversacion/{userId}', [ChatController::class, 'getOrCreateConversationFromContact'])->name('contacto.conversacion');
});

// Rutas de terapeuta (solo usuarios con role 'employee')
Route::middleware(['auth', 'role:employee'])->prefix('terapeuta')->name('terapeuta.')->group(function () {
    Route::get('/pacientes', [PatientController::class, 'index'])->name('pacientes');
    Route::get('/pacientes/inactive', [PatientController::class, 'inactive'])->name('pacientes.inactive');
    Route::get('/pacientes/create', [PatientController::class, 'create'])->name('pacientes.create');
    Route::post('/pacientes', [PatientController::class, 'store'])->name('pacientes.store');
    Route::get('/pacientes/{patient}', [PatientController::class, 'show'])->name('pacientes.show');
    Route::get('/pacientes/{patient}/edit', [PatientController::class, 'edit'])->name('pacientes.edit');
    Route::put('/pacientes/{patient}', [PatientController::class, 'update'])->name('pacientes.update');
    Route::delete('/pacientes/{patient}', [PatientController::class, 'destroy'])->name('pacientes.destroy');
    Route::post('/pacientes/{patient}/deactivate', [PatientController::class, 'deactivate'])->name('pacientes.deactivate');
    Route::post('/pacientes/{patient}/activate', [PatientController::class, 'activate'])->name('pacientes.activate');
    Route::get('/pacientes/{patient}/download', [PatientController::class, 'download'])->name('pacientes.download');
    Route::get('/pacientes/lista/descargar', [PatientController::class, 'downloadList'])->name('pacientes.lista.descargar');
    Route::post('/pacientes/{patient}/treatment', [PatientController::class, 'storeTreatment'])->name('pacientes.treatment.store');
    Route::put('/pacientes/{patient}/treatment/{treatment}', [PatientController::class, 'updateTreatment'])->name('pacientes.treatment.update');
    Route::get('/pacientes/{patient}/treatment/{treatment}/data', [PatientController::class, 'getTreatmentData'])->name('pacientes.treatment.data');
    Route::get('/pacientes/{patient}/treatment/{treatment}/reseta', [PatientController::class, 'showReseta'])->name('pacientes.treatment.reseta');
    Route::get('/mensajes', [ChatController::class, 'index'])->name('mensajes');
    Route::get('/mensajes/contacto', [ChatController::class, 'contactoTerapeuta'])->name('mensajes.contacto');
    Route::get('/mensajes/contacto/conversacion/{userId}', [ChatController::class, 'getOrCreateConversationFromContactTerapeuta'])->name('mensajes.contacto.conversacion');
    Route::get('/mensajes/{id}', [ChatController::class, 'show'])->name('mensajes.show');
    Route::get('/mensajes/{id}/new', [ChatController::class, 'getNewMessages'])->name('mensajes.new');
    Route::post('/mensajes/{user}/create', [ChatController::class, 'createTerapeuta'])->name('mensajes.create');
    Route::post('/mensajes', [ChatController::class, 'store'])->name('mensajes.store');
    Route::get('/ayuda', [TerapeutaController::class, 'ayuda'])->name('ayuda');
    Route::get('/profesional', [TerapeutaController::class, 'profesional'])->name('profesional');
});

// Rutas de administrador (solo usuarios con role 'admin')
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::put('/especialistas/{especialista}/profesional', [EspecialistaController::class, 'updateProfesional'])
        ->name('especialistas.profesional.update');
    Route::get('/transparencia', [TransparencyController::class, 'index'])->name('transparencia');
    Route::post('/transparencia', [TransparencyController::class, 'store'])->name('transparencia.store');
    Route::put('/transparencia/{content}', [TransparencyController::class, 'update'])->name('transparencia.update');
    Route::delete('/transparencia/{content}', [TransparencyController::class, 'destroy'])->name('transparencia.destroy');
    Route::get('/terapias', [TherapyController::class, 'index'])->name('terapias');
    Route::post('/terapias', [TherapyController::class, 'store'])->name('terapias.store');
    Route::put('/terapias/{therapy}', [TherapyController::class, 'update'])->name('terapias.update');
    Route::delete('/terapias/{therapy}', [TherapyController::class, 'destroy'])->name('terapias.destroy');

    // Rutas de usuarios
    Route::get('/usuarios', [UserController::class, 'index'])->name('usuarios.index');
    Route::get('/usuarios/descargar-lista', [UserController::class, 'downloadList'])->name('usuarios.download-list');
    Route::get('/usuarios/{user}', [UserController::class, 'show'])->name('usuarios.show');
    Route::get('/usuarios/{user}/edit', [UserController::class, 'edit'])->name('usuarios.edit');
    Route::get('/usuarios/{user}/edit-profesional', [UserController::class, 'editProfesional'])->name('usuarios.edit-profesional');
    Route::put('/usuarios/{user}', [UserController::class, 'update'])->name('usuarios.update');
    Route::post('/usuarios/{user}/toggle-status', [UserController::class, 'toggleStatus'])->name('usuarios.toggle-status');
    Route::put('/usuarios/{user}/role', [UserController::class, 'changeRole'])->name('usuarios.change-role');
    Route::get('/usuarios/{user}/download', [UserController::class, 'download'])->name('usuarios.download');

    // Rutas de actividad
    Route::get('/actividad', [ActivityLogController::class, 'index'])->name('actividad.index');
    Route::get('/ayuda', [HelpController::class, 'index'])->name('ayuda');
    Route::post('/ayuda', [HelpController::class, 'store'])->name('ayuda.store');
    Route::put('/ayuda/{helpContent}', [HelpController::class, 'update'])->name('ayuda.update');
    Route::delete('/ayuda/{helpContent}', [HelpController::class, 'destroy'])->name('ayuda.destroy');
    Route::get('/profesional', [AdministradorController::class, 'profesional'])->name('profesional');

    // Rutas de mensajes
    Route::get('/mensajes', [ChatController::class, 'indexAdmin'])->name('mensajes.index');
    Route::get('/mensajes/contacto', [ChatController::class, 'contactoAdmin'])->name('mensajes.contacto');
    Route::get('/mensajes/contacto/conversacion/{userId}', [ChatController::class, 'getOrCreateConversationFromContactAdmin'])->name('mensajes.contacto.conversacion');
    Route::get('/mensajes/administrar', [ChatController::class, 'manageAdmin'])->name('mensajes.administrar');
    Route::get('/mensajes/{id}', [ChatController::class, 'showAdmin'])->name('mensajes.show');
    Route::post('/mensajes/{user}/create', [ChatController::class, 'createAdmin'])->name('mensajes.create');
    Route::post('/mensajes', [ChatController::class, 'store'])->name('mensajes.store');
    Route::get('/mensajes/{id}/new', [ChatController::class, 'getNewMessages'])->name('mensajes.new');
    Route::delete('/mensajes/{id}/eliminar', [ChatController::class, 'destroyConversation'])->name('mensajes.destroy');

    // Rutas de configuración de clínica
    Route::get('/clinica', [AdministradorController::class, 'clinic'])->name('clinica');
    Route::get('/clinica/login', [AdministradorController::class, 'clinicLogin'])->name('clinica.login');
    Route::post('/clinica/update', [AdministradorController::class, 'updateClinic'])->name('clinica.update');
    Route::post('/clinica/login/update', [AdministradorController::class, 'updateClinicLogin'])->name('clinica.login.update');
    Route::post('/clinica/logo/upload', [AdministradorController::class, 'uploadLogo'])->name('clinica.logo.upload');
});
