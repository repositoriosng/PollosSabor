# Guia funcional del sistema

Esta guia resume como usar los modulos principales del sistema de restaurante y que informacion administra cada uno.

## Acceso

El sistema usa autenticacion de Laravel Breeze. Despues de iniciar sesion, el usuario entra al dashboard y puede navegar a los modulos permitidos segun su perfil.

Algunas opciones dependen de permisos:

- `inventario`: permite gestionar productos y presentaciones.
- `setup`: permite gestionar catalogos base.
- `usuarios`: permite gestionar usuarios y perfiles.

## Setup

Ruta principal: `/setup`

Este modulo concentra los catalogos necesarios antes de operar el restaurante:

- Categorias de productos.
- Almacenes.
- Unidades de medida.
- Tipos de presentacion.
- Areas de cocina.

Recomendacion de uso:

1. Registrar unidades de medida.
2. Registrar almacenes.
3. Registrar categorias.
4. Registrar tipos de presentacion.
5. Registrar areas de cocina, por ejemplo Brasa, Broaster o Barra.

## Inventario

Ruta principal: `/inventario`

Permite administrar productos y sus presentaciones. Una presentacion representa la forma vendible de un producto, por ejemplo cuarto de pollo, combo, bebida personal o bebida familiar.

Cada presentacion puede tener:

- Tipo de presentacion.
- Precio de venta.
- Area de cocina.
- Estado de disponibilidad.
- Imagen.
- Receta asociada mediante insumos.

Cuando se elimina un producto, tambien se limpian sus presentaciones, recetas e imagenes asociadas.

## Insumos

Ruta principal: `/insumos`

Permite registrar el catalogo de insumos usados por recetas y almacen. Cada insumo pertenece a una unidad de medida y puede tener stock minimo y costo actual.

## Almacen

Ruta principal: `/almacen`

Administra stock por almacen. El sistema contempla stock de insumos y stock de productos terminados.

Operaciones principales:

- Registrar stock.
- Actualizar stock.
- Eliminar stock.

## Menu del dia

Ruta principal: `/menu-dia`

Permite crear el menu activo del dia y seleccionar que presentaciones estaran disponibles para venta.

Funciones principales:

- Crear un nuevo menu con nombre y fecha.
- Seleccionar presentaciones disponibles.
- Activar el menu creado.
- Definir stock diario por item.
- Definir precio de oferta opcional.
- Clonar la seleccion del ultimo menu registrado.

Regla importante: al crear un nuevo menu activo, los menus activos anteriores se desactivan.

## Caja

Ruta principal: `/caja`

La caja controla el turno operativo del restaurante.

Flujo:

1. Aperturar caja con monto base.
2. Registrar ventas desde POS.
3. Registrar egresos si corresponde.
4. Revisar arqueo calculado por el sistema.
5. Cerrar caja indicando el monto real.

El POS no permite procesar ventas si no existe un turno de caja abierto.

## POS

Ruta principal: `/pos`

El POS permite registrar una venta completa desde el menu activo.

Datos requeridos:

- Tipo de orden.
- Items del menu y cantidades.
- CI/NIT.
- Razon social.
- Metodo de pago: Efectivo, QR o Tarjeta.

Validaciones relevantes:

- Debe existir al menos un item con cantidad mayor a cero.
- Debe existir caja abierta.
- Para pago en efectivo, el monto recibido debe cubrir el total.
- Si se informa mesa, la mesa debe existir.

Al confirmar la venta, el sistema crea:

- Cliente, si no existia.
- Orden de atencion.
- Pago.
- Factura de prueba.
- Detalles de orden.
- Comandas por area de cocina.

Despues redirige al recibo de la orden.

## Cocina

Ruta principal: `/cocina`

Muestra comandas pendientes o en preparacion. Cada item puede cambiar de estado:

- Pendiente.
- EnPreparacion.
- Listo.
- Entregado.
- Cancelado.

El estado general de la comanda se actualiza automaticamente segun el estado de sus items.

## Mesas

Rutas principales:

- `/mesas`
- `/mesas-mapa`

Permite crear, editar, eliminar y visualizar mesas. El mapa de mesas permite seleccionar una mesa para iniciar o relacionar una venta en POS.

## Usuarios y perfiles

Rutas principales:

- `/usuarios`
- `/perfiles`

Estas rutas estan protegidas por el permiso `usuarios`.

Permiten administrar personal y perfiles de acceso. Los permisos se usan para restringir modulos sensibles como inventario, setup y usuarios.

## Flujo completo de venta

1. El cajero abre caja.
2. El administrador o encargado crea el menu del dia.
3. El cajero entra al POS.
4. Selecciona productos, cantidades, cliente y pago.
5. El sistema registra la venta y genera comandas.
6. Cocina prepara los items y actualiza estados.
7. El cajero puede entregar recibo.
8. Al final del turno, caja registra egresos y cierra el turno.

## Rutas principales

| Modulo | Ruta | Controlador |
| --- | --- | --- |
| Dashboard | `/dashboard` | `DashboardController@index` |
| Inventario | `/inventario` | `ProductoController@index` |
| Menu del dia | `/menu-dia` | `MenuController@index` |
| POS | `/pos` | `MenuController@pos` |
| Guardar orden | `/pos/ordenes` | `MenuController@storeOrder` |
| Recibo | `/orden/{id}/recibo` | `MenuController@recibo` |
| Cocina | `/cocina` | `ComandaController@index` |
| Caja | `/caja` | `CajaController@index` |
| Mesas | `/mesas` | `MesaController@index` |
| Mapa de mesas | `/mesas-mapa` | `MesaController@mapa` |
| Insumos | `/insumos` | `InsumoController@index` |
| Almacen | `/almacen` | `AlmacenController@index` |
| Setup | `/setup` | `SetupController@index` |
| Usuarios | `/usuarios` | `UserController@index` |
| Perfiles | `/perfiles` | `PerfilController@index` |

## Documentos relacionados

- `README.md`: instalacion, ejecucion y resumen tecnico.
- `docs/db-schema.md`: resumen del esquema de base de datos.
- `docs/db-schema.mmd`: diagrama ER en Mermaid.
