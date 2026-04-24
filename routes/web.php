<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Admin\OrderAdminController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ReservaController;

/*
|--------------------------------------------------------------------------
| HOME
|--------------------------------------------------------------------------
*/
Route::get('/', [HomeController::class, 'index'])->name('home');

/*
|--------------------------------------------------------------------------
| MENU
|--------------------------------------------------------------------------
*/
Route::get('/menu', [OrderController::class, 'menu'])->name('menu');

/*
|--------------------------------------------------------------------------
| DASHBOARD (🔒 SOLO ADMIN)
|--------------------------------------------------------------------------
*/
Route::get('/dashboard', [OrderAdminController::class, 'dashboard'])
    ->middleware(['auth', 'admin'])
    ->name('dashboard');

/*
|--------------------------------------------------------------------------
| PERFIL
|--------------------------------------------------------------------------
*/
Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

/*
|--------------------------------------------------------------------------
| ADMIN (🔒 TODO PROTEGIDO)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->group(function () {

    // PEDIDOS
    Route::get('/admin/pedidos', [OrderAdminController::class, 'index'])
        ->name('admin.pedidos');

    Route::post('/admin/pedidos/{id}/status', [OrderAdminController::class, 'updateStatus'])
        ->name('admin.pedidos.status');

    Route::delete('/admin/pedidos/{id}', [OrderAdminController::class, 'destroy'])
        ->name('admin.pedidos.destroy');

    // PANEL ADMIN
    Route::get('/admin', [OrderAdminController::class, 'dashboard'])
        ->name('admin.dashboard');

    Route::get('/admin/cocina', [OrderAdminController::class, 'kitchen'])
        ->name('admin.kitchen');

    Route::get('/admin/pedidos/check', [OrderAdminController::class, 'checkNew']);

    // PRODUCTOS
    Route::get('/admin/productos', [ProductoController::class, 'index'])
        ->name('productos.index');

    Route::get('/admin/productos/create', [ProductoController::class, 'create'])
        ->name('productos.create');

    Route::post('/admin/productos', [ProductoController::class, 'store'])
        ->name('productos.store');

    Route::delete('/productos/{id}', [ProductoController::class, 'destroy'])
        ->name('productos.destroy');

    // EVENTOS (crear solo admin)
    Route::get('/eventos/create', [EventController::class, 'create'])
        ->name('eventos.create');

    Route::post('/eventos', [EventController::class, 'store'])
        ->name('eventos.store');
});

/*
|--------------------------------------------------------------------------
| CARRITO (PÚBLICO)
|--------------------------------------------------------------------------
*/
Route::prefix('carrito')->group(function () {

    Route::get('/', [CartController::class, 'index'])->name('cart.index');
    Route::post('/agregar', [CartController::class, 'add'])->name('cart.add');
    Route::post('/eliminar', [CartController::class, 'remove'])->name('cart.remove');
    Route::post('/limpiar', [CartController::class, 'clear'])->name('cart.clear');
    Route::post('/checkout', [CartController::class, 'checkout'])->name('cart.checkout');
    Route::post('/disminuir', [CartController::class, 'decrease'])->name('cart.decrease');
});

/*
|--------------------------------------------------------------------------
| WHATSAPP
|--------------------------------------------------------------------------
*/
Route::get('/whatsapp/pedido/{id}', [OrderController::class, 'whatsapp'])
    ->name('whatsapp.pedido');

/*
|--------------------------------------------------------------------------
| PÁGINAS ESTÁTICAS
|--------------------------------------------------------------------------
*/
Route::view('/nosotros', 'nosotros')->name('nosotros');
Route::view('/contacto', 'contacto')->name('contacto');
Route::view('/corporativos', 'corporativos')->name('corporativos');

/*
|--------------------------------------------------------------------------
| EVENTOS (PÚBLICO)
|--------------------------------------------------------------------------
*/
Route::prefix('eventos')->group(function () {

    Route::get('/', [EventController::class, 'index'])->name('eventos.index');

});

/*
|--------------------------------------------------------------------------
| PDF
|--------------------------------------------------------------------------
*/
Route::get('/ver-propuesta', function () {
    return response()->file(storage_path('app/private/propuesta.pdf'));
})->name('ver.propuesta');




/*
|--------------------------------------------------------------------------
| RESERVAS
|--------------------------------------------------------------------------
*/

// 📲 CLIENTE - CREAR RESERVA (NO ADMIN)
Route::post('/reservas', [ReservaController::class, 'store'])
    ->name('reservas.store');

// 🔐 SOLO USUARIO LOGEADO PUEDE VER ADMIN
Route::middleware(['auth'])->group(function () {

    // 🔥 VER RESERVAS (ADMIN)
    Route::get('/admin/reservas', [ReservaController::class, 'index'])
        ->name('reservas.index');

    // 🔄 CAMBIAR ESTADO (ADMIN)
    Route::post('/admin/reservas/{id}/status', [ReservaController::class, 'updateStatus'])
        ->name('reservas.status');

    // 🗑️ ELIMINAR RESERVA (ADMIN)
    Route::delete('/admin/reservas/{id}', [ReservaController::class, 'destroy'])
        ->name('reservas.destroy');
});



/*
|--------------------------------------------------------------------------
| AUTH
|--------------------------------------------------------------------------
*/
require __DIR__.'/auth.php';