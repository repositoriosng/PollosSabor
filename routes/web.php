<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\AlmacenController;
use App\Http\Controllers\SetupController;
use App\Http\Controllers\RecetaController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\ComandaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\InsumoController;
use App\Http\Controllers\MesaController;
use App\Http\Controllers\PerfilController;
use App\Http\Controllers\ReporteController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // Inventario / Productos (CRUD completo)
    Route::get('/inventario', [ProductoController::class, 'index'])->name('inventario');
    Route::get('/inventario/crear', [ProductoController::class, 'create'])->name('inventario.create');
    Route::post('/inventario', [ProductoController::class, 'store'])->name('inventario.store');
    Route::put('/inventario/{id}', [ProductoController::class, 'update'])->name('inventario.update');
    Route::delete('/inventario/{id}', [ProductoController::class, 'destroy'])->name('inventario.destroy');

    // Presentaciones de Productos
    Route::post('/inventario/{id}/presentaciones', [ProductoController::class, 'storePresentacion'])->name('presentacion.store');
    Route::put('/presentaciones/{id}', [ProductoController::class, 'updatePresentacion'])->name('presentacion.update');
    Route::delete('/presentaciones/{id}', [ProductoController::class, 'destroyPresentacion'])->name('presentacion.destroy');

    // Menú del Día y Ordenes (POS)
    Route::get('/menu-dia', [MenuController::class, 'index'])->name('menu.index');
    Route::post('/menu-dia', [MenuController::class, 'storeMenu'])->name('menu.store');
    Route::post('/menu-dia/stock', [MenuController::class, 'storeStock'])->name('menu.stock');
    
    Route::get('/pos', [MenuController::class, 'pos'])->name('pos.index');
    Route::post('/pos/ordenes', [MenuController::class, 'storeOrder'])->name('menu.order.store');
    Route::post('/pos/mesas/{id}/liberar', [MenuController::class, 'liberarMesa'])->name('mesas.liberar');
    Route::get('/orden/{id}/recibo', [MenuController::class, 'recibo'])->name('orden.recibo');
    
    // AJAX Cliente
    Route::get('/clientes/buscar', [\App\Http\Controllers\ClienteController::class, 'buscarAjax'])->name('clientes.buscar');

    // Cocina / Comandas
    Route::get('/cocina', [ComandaController::class, 'index'])->name('cocina.index');
    Route::post('/cocina/item/{id}/estado', [ComandaController::class, 'updateItemStatus'])->name('cocina.item.update');
    Route::post('/cocina/orden/{idorden}/entregado', [ComandaController::class, 'confirmarEntregado'])->name('cocina.orden.entregado');
    // ─── CAJA / CONTABILIDAD POS ───────────────────────────
    Route::get('/caja', [\App\Http\Controllers\CajaController::class, 'index'])->name('caja.index');
    Route::post('/caja/aperturar', [\App\Http\Controllers\CajaController::class, 'aperturar'])->name('caja.aperturar');
    Route::post('/caja/egreso', [\App\Http\Controllers\CajaController::class, 'egreso'])->name('caja.egreso');
    Route::post('/caja/cerrar', [\App\Http\Controllers\CajaController::class, 'cerrar'])->name('caja.cerrar');

    // ─── MESAS ─────────────────────────────────────────────
    Route::get('/mesas', [MesaController::class, 'index'])->name('mesas.index');
    Route::get('/mesas/crear', [MesaController::class, 'create'])->name('mesas.create');
    Route::post('/mesas', [MesaController::class, 'store'])->name('mesas.store');
    Route::get('/mesas/{mesa}', [MesaController::class, 'show'])->name('mesas.show');
    Route::get('/mesas/{mesa}/editar', [MesaController::class, 'edit'])->name('mesas.edit');
    Route::put('/mesas/{mesa}', [MesaController::class, 'update'])->name('mesas.update');
    Route::delete('/mesas/{mesa}', [MesaController::class, 'destroy'])->name('mesas.destroy');
    Route::get('/mesas-mapa', [MesaController::class, 'mapa'])->name('mesas.mapa');
    Route::post('/mesas/seleccionar', [MesaController::class, 'seleccionarMesa'])->name('mesas.seleccionar');
    
    // ─── INSUMOS (CATÁLOGO) ────────────────────────────────
    Route::get('/insumos', [InsumoController::class, 'index'])->name('insumos.index');
    Route::post('/insumos', [InsumoController::class, 'store'])->name('insumos.store');
    Route::put('/insumos/{id}', [InsumoController::class, 'update'])->name('insumos.update');
    Route::delete('/insumos/{id}', [InsumoController::class, 'destroy'])->name('insumos.destroy');

    // ─── ALMACÉN / STOCK ───────────────────────────────────
    Route::get('/almacen', [AlmacenController::class, 'index'])->name('almacen.index');
    // Stock por Almacén
    Route::post('/almacen/stock', [AlmacenController::class, 'storeStock'])->name('almacen.stock.store');
    Route::put('/almacen/stock', [AlmacenController::class, 'updateStock'])->name('almacen.stock.update');
    Route::delete('/almacen/stock', [AlmacenController::class, 'destroyStock'])->name('almacen.stock.destroy');
    // Stock de Productos Terminados
    Route::post('/almacen/productos-stock', [AlmacenController::class, 'storeProductoStock'])->name('almacen.prodstock.store');
    Route::put('/almacen/productos-stock', [AlmacenController::class, 'updateProductoStock'])->name('almacen.prodstock.update');
    Route::delete('/almacen/productos-stock', [AlmacenController::class, 'destroyProductoStock'])->name('almacen.prodstock.destroy');

    // ─── RECETAS ───────────────────────────────────────────
    Route::get('/receta/{id}', [RecetaController::class, 'show'])->name('receta.show');
    Route::post('/receta/{id}/ingredientes', [RecetaController::class, 'store'])->name('receta.store');
    Route::put('/receta/{idPres}/ingredientes/{idInsumo}', [RecetaController::class, 'update'])->name('receta.update');
    Route::delete('/receta/{idPres}/ingredientes/{idInsumo}', [RecetaController::class, 'destroy'])->name('receta.destroy');

    // Solo si el usuario es Admin puede gestionar personal
    Route::middleware('permiso:usuarios')->group(function() {
        Route::get('/usuarios', [UserController::class, 'index'])->name('usuarios.index');
        Route::get('/usuarios/crear', [UserController::class, 'create'])->name('usuarios.create');
        Route::post('/usuarios', [UserController::class, 'store'])->name('usuarios.store');
        Route::get('/usuarios/{id}/editar', [UserController::class, 'edit'])->name('usuarios.edit');
        Route::put('/usuarios/{id}', [UserController::class, 'update'])->name('usuarios.update');
        Route::delete('/usuarios/{id}', [UserController::class, 'destroy'])->name('usuarios.destroy');

        // Perfiles (RBAC)
        Route::get('/perfiles', [PerfilController::class, 'index'])->name('perfiles.index');
        Route::get('/perfiles/crear', [PerfilController::class, 'create'])->name('perfiles.create');
        Route::post('/perfiles', [PerfilController::class, 'store'])->name('perfiles.store');
        Route::get('/perfiles/{id}/editar', [PerfilController::class, 'edit'])->name('perfiles.edit');
        Route::put('/perfiles/{id}', [PerfilController::class, 'update'])->name('perfiles.update');
        Route::delete('/perfiles/{id}', [PerfilController::class, 'destroy'])->name('perfiles.destroy');
    });
    Route::middleware('permiso:reportes')->group(function() {
        Route::get('/reportes', [ReporteController::class, 'index'])->name('reportes.index');
        Route::get('/reportes/export/ventas', [ReporteController::class, 'exportVentas'])->name('reportes.export.ventas');
        Route::get('/reportes/export/productos', [ReporteController::class, 'exportProductos'])->name('reportes.export.productos');
        Route::get('/reportes/export/operaciones', [ReporteController::class, 'exportOperaciones'])->name('reportes.export.operaciones');
        Route::get('/reportes/export/contabilidad', [ReporteController::class, 'exportContabilidad'])->name('reportes.export.contabilidad');
    });

    // ─── SETUP / CONFIGURACIÓN ─────────────────────────────
    Route::get('/setup', [SetupController::class, 'index'])->name('setup.index');
    // Categorías
    Route::post('/setup/categorias', [SetupController::class, 'storeCategoria'])->name('setup.categorias.store');
    Route::put('/setup/categorias/{id}', [SetupController::class, 'updateCategoria'])->name('setup.categorias.update');
    Route::delete('/setup/categorias/{id}', [SetupController::class, 'destroyCategoria'])->name('setup.categorias.destroy');
    // Subcategorías
    Route::post('/setup/subcategorias', [SetupController::class, 'storeSubcategoria'])->name('setup.subcategorias.store');
    Route::put('/setup/subcategorias/{id}', [SetupController::class, 'updateSubcategoria'])->name('setup.subcategorias.update');
    Route::delete('/setup/subcategorias/{id}', [SetupController::class, 'destroySubcategoria'])->name('setup.subcategorias.destroy');
    // AJAX Endpoints
    Route::get('/setup/ajax/subcategorias', [SetupController::class, 'ajaxSubcategorias'])->name('setup.ajax.subcategorias');
    Route::get('/setup/ajax/productos', [SetupController::class, 'ajaxProductos'])->name('setup.ajax.productos');
    Route::get('/setup/ajax/tipospres', [SetupController::class, 'ajaxTiposPresentacion'])->name('setup.ajax.tipospres');
    // Almacenes
    Route::post('/setup/almacenes', [SetupController::class, 'storeAlmacen'])->name('setup.almacenes.store');
    Route::put('/setup/almacenes/{id}', [SetupController::class, 'updateAlmacen'])->name('setup.almacenes.update');
    Route::delete('/setup/almacenes/{id}', [SetupController::class, 'destroyAlmacen'])->name('setup.almacenes.destroy');
    // Unidades de Medida
    Route::post('/setup/unidades', [SetupController::class, 'storeUnidad'])->name('setup.unidades.store');
    Route::put('/setup/unidades/{id}', [SetupController::class, 'updateUnidad'])->name('setup.unidades.update');
    Route::delete('/setup/unidades/{id}', [SetupController::class, 'destroyUnidad'])->name('setup.unidades.destroy');
    // Tipos de Presentación
    Route::post('/setup/tipospres', [SetupController::class, 'storeTipoPresentacion'])->name('setup.tipospres.store');
    Route::put('/setup/tipospres/{id}', [SetupController::class, 'updateTipoPresentacion'])->name('setup.tipospres.update');
    Route::delete('/setup/tipospres/{id}', [SetupController::class, 'destroyTipoPresentacion'])->name('setup.tipospres.destroy');
    // Áreas de Cocina
    Route::post('/setup/areascoc', [SetupController::class, 'storeAreaCocina'])->name('setup.areascoc.store');
    Route::put('/setup/areascoc/{id}', [SetupController::class, 'updateAreaCocina'])->name('setup.areascoc.update');
    Route::delete('/setup/areascoc/{id}', [SetupController::class, 'destroyAreaCocina'])->name('setup.areascoc.destroy');
});

require __DIR__.'/auth.php';