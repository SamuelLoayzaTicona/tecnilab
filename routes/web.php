<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\AdminController;

// =============================================
// RUTAS PÚBLICAS (RF1, RF2, RF3, RF4, RF5, RF6, RF7, RF8)
// =============================================

// Página principal
Route::get('/', [ClienteController::class, 'home'])->name('home');

// Búsqueda de productos (RF1)
Route::get('/buscar', [ClienteController::class, 'buscar'])->name('buscar');

// Detalle de producto (RF2, RF4, RF5, RF7, RF8)
Route::get('/producto/{id}', [ClienteController::class, 'detalle'])->name('producto.detalle');

// Mapa de tiendas (RF3)
Route::get('/mapa', [ClienteController::class, 'mapa'])->name('mapa');

// Comparar precios (RF2)
Route::get('/comparar', [ClienteController::class, 'comparar'])->name('comparar');

// =============================================
// RUTAS DE AUTENTICACIÓN
// =============================================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// =============================================
// RUTAS PROTEGIDAS (requieren autenticación)
// =============================================
Route::middleware(['auth'])->group(function () {
    
    // Dashboard del cliente
    Route::get('/cliente/dashboard', [ClienteController::class, 'dashboard'])->name('cliente.dashboard');
    
    // Guardar opinión (RF7)
    Route::post('/opinion', [ClienteController::class, 'guardarOpinion'])->name('opinion.guardar');
    
    // =========================================
    // RUTAS DE COMPRAS (CLIENTE)
    // =========================================
    Route::post('/comprar', [ClienteController::class, 'comprar'])->name('comprar');
    Route::get('/mis-compras', [ClienteController::class, 'misCompras'])->name('mis-compras');
    
    // =========================================
    // RUTAS DE ADMINISTRADOR (RF9)
    // =========================================
    Route::middleware(['admin'])->prefix('admin')->group(function () {
        // Dashboard
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        
        // Gestión de productos
        Route::get('/productos', [AdminController::class, 'productos'])->name('admin.productos');
        Route::post('/producto', [AdminController::class, 'storeProducto'])->name('admin.producto.store');
        Route::put('/producto/{id}', [AdminController::class, 'updateProducto'])->name('admin.producto.update');
        Route::delete('/producto/{id}', [AdminController::class, 'deleteProducto'])->name('admin.producto.delete');
        
        // 🔥 Subir foto de producto
        Route::post('/producto/{id}/foto', [AdminController::class, 'updateFoto'])->name('admin.producto.foto');
        
        // Gestión de negocios
        Route::get('/negocios', [AdminController::class, 'negocios'])->name('admin.negocios');
        Route::post('/negocio', [AdminController::class, 'storeNegocio'])->name('admin.negocio.store');
        Route::put('/negocio/{id}', [AdminController::class, 'updateNegocio'])->name('admin.negocio.update');
        Route::delete('/negocio/{id}', [AdminController::class, 'deleteNegocio'])->name('admin.negocio.delete');
        
        // Gestión de inventario
        Route::post('/inventario', [AdminController::class, 'storeInventario'])->name('admin.inventario.store');
        Route::put('/inventario/{id}', [AdminController::class, 'updateInventario'])->name('admin.inventario.update');
        
        // Auditoría
        Route::get('/auditoria', [AdminController::class, 'auditoria'])->name('admin.auditoria');
        
        // Gestión de usuarios
        Route::get('/usuarios', [AdminController::class, 'usuarios'])->name('admin.usuarios');
        Route::delete('/usuario/{id}', [AdminController::class, 'deleteUsuario'])->name('admin.usuario.delete');
    });
    
    // =========================================
    // RUTAS DE COMERCIANTE (gestiona su negocio)
    // =========================================
    Route::middleware(['comerciante'])->prefix('comerciante')->group(function () {
        // Dashboard
        Route::get('/dashboard', [AdminController::class, 'comercianteDashboard'])->name('comerciante.dashboard');
        
        // CRUD Tiendas
        Route::post('/tienda', [AdminController::class, 'comercianteStoreTienda'])->name('comerciante.tienda.store');
        Route::put('/tienda/{id}', [AdminController::class, 'comercianteUpdateTienda'])->name('comerciante.tienda.update');
        Route::delete('/tienda/{id}', [AdminController::class, 'comercianteDeleteTienda'])->name('comerciante.tienda.delete');
        
        // CRUD Inventario
        Route::post('/inventario', [AdminController::class, 'comercianteStoreInventario'])->name('comerciante.inventario.store');
        Route::put('/inventario/{id}', [AdminController::class, 'comercianteUpdateInventario'])->name('comerciante.inventario.update');
        Route::delete('/inventario/{id}', [AdminController::class, 'comercianteDeleteInventario'])->name('comerciante.inventario.delete');
        
        // Promociones
        Route::post('/promocion', [AdminController::class, 'comercianteStorePromocion'])->name('comerciante.promocion.store');
        Route::delete('/promocion/{id}', [AdminController::class, 'comercianteDeletePromocion'])->name('comerciante.promocion.delete');
    });
});