# Sistema de Restaurante

Aplicacion web para administrar la operacion diaria de un restaurante: inventario, menu del dia, punto de venta, caja, comandas de cocina, mesas, usuarios y configuracion base.

El proyecto esta construido con Laravel 12, Blade, Tailwind CSS, Vite y Laravel Breeze para autenticacion.

## Modulos principales

- Dashboard: vista inicial para usuarios autenticados.
- Inventario: gestion de productos, presentaciones, precios, imagenes, areas de cocina y recetas.
- Menu del dia: creacion del menu activo, seleccion de presentaciones, stock diario y precio de oferta.
- POS: registro de ventas, clientes, metodo de pago, factura de prueba, detalle de orden y generacion de comandas.
- Cocina: seguimiento de comandas e items por estado.
- Caja: apertura de turno, registro de egresos, calculo de ventas y cierre de caja.
- Mesas: CRUD de mesas y mapa para seleccion.
- Almacen: stock de insumos y productos terminados por almacen.
- Setup: catalogos base como categorias, almacenes, unidades, tipos de presentacion y areas de cocina.
- Usuarios y perfiles: administracion de personal y permisos.

## Requisitos

- PHP 8.2 o superior
- Composer
- Node.js y npm
- MySQL o MariaDB
- Servidor local compatible con Laravel, por ejemplo XAMPP

## Instalacion local

1. Instalar dependencias PHP:

```bash
composer install
```

2. Instalar dependencias frontend:

```bash
npm install
```

3. Crear el archivo de entorno:

```bash
cp .env.example .env
```

En Windows PowerShell:

```powershell
Copy-Item .env.example .env
```

4. Generar la clave de aplicacion:

```bash
php artisan key:generate
```

5. Configurar la base de datos en `.env`:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=restaurant
DB_USERNAME=root
DB_PASSWORD=
```

6. Ejecutar migraciones y seeders:

```bash
php artisan migrate --seed
```

7. Crear el enlace de storage para imagenes subidas:

```bash
php artisan storage:link
```

8. Compilar assets:

```bash
npm run build
```

## Ejecucion en desarrollo

Levantar Laravel:

```bash
php artisan serve
```

En otra terminal, levantar Vite:

```bash
npm run dev
```

Tambien existe un comando combinado definido en Composer:

```bash
composer run dev
```

## Flujo operativo sugerido

1. Iniciar sesion.
2. Ir a Setup y registrar los catalogos base.
3. Crear productos, presentaciones y recetas desde Inventario.
4. Abrir un turno en Caja.
5. Crear o activar el Menu del Dia.
6. Registrar ventas desde POS.
7. Revisar y actualizar comandas desde Cocina.
8. Cerrar la caja al finalizar el turno.

## Estructura del proyecto

- `app/Http/Controllers`: controladores principales de cada modulo.
- `app/Models`: modelos Eloquent del dominio.
- `database/migrations`: estructura de base de datos.
- `database/seeders`: datos iniciales.
- `resources/views`: pantallas Blade.
- `routes/web.php`: rutas web protegidas por autenticacion.
- `public/css/pos.css` y `public/js/pos.js`: recursos especificos del POS.
- `docs`: documentacion adicional del proyecto.

## Documentacion adicional

- [Guia funcional](docs/guia-funcional.md)
- [Esquema de base de datos](docs/db-schema.md)
- [Diagrama Mermaid](docs/db-schema.mmd)
- [Diagrama HTML](docs/db-schema-diagram.html)

## Pruebas

Ejecutar la suite de pruebas:

```bash
php artisan test
```

## Notas tecnicas

- La mayoria de rutas operativas estan protegidas por `auth`.
- Algunas secciones usan permisos por perfil, por ejemplo inventario, setup y usuarios.
- El POS requiere un turno de caja abierto antes de procesar una orden.
- Al procesar una venta se crean orden, pago, factura de prueba, detalles y comandas.
- Las comandas se agrupan por area de cocina segun la presentacion del producto.
