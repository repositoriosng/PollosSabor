# Pollos Sabor — Sistema POS

Sistema de punto de venta para restaurante de pollos, desarrollado con Laravel 12, PostgreSQL, Tailwind CSS y Laravel Breeze.

## Módulos principales

- Dashboard: vista inicial para usuarios autenticados.
- Inventario: gestión de productos, presentaciones, precios, imágenes, áreas de cocina y recetas.
- Menú del día: creación del menú activo, selección de presentaciones, stock diario y precio de oferta.
- POS: registro de ventas, clientes, método de pago, factura, detalle de orden y generación de comandas.
- Cocina: seguimiento de comandas e ítems por estado.
- Caja: apertura de turno, registro de egresos, cálculo de ventas y cierre de caja.
- Mesas: CRUD de mesas y mapa para selección.
- Almacén: stock de insumos y productos terminados por almacén.
- Setup: catálogos base como categorías, almacenes, unidades, tipos de presentación y áreas de cocina.
- Usuarios y perfiles: administración de personal y permisos.

## Requisitos previos

Asegúrate de tener instalado en tu laptop:

- PHP 8.2+
- Composer
- Node.js 18+ y npm
- PostgreSQL 15+
- pgAdmin 4 (recomendado para gestionar la base de datos)
- Git

## Instalación local

### 1. Clonar el repositorio

```bash
git clone https://github.com/repositoriosng/PollosSabor.git
cd PollosSabor
```

### 2. Instalar dependencias PHP

```bash
composer install
```

### 3. Instalar dependencias JavaScript

```bash
npm install
```

### 4. Configurar el entorno

```bash
cp .env.example .env
php artisan key:generate
```

Luego abre el archivo `.env` y edita la sección de base de datos con tus datos locales:

```env
DB_CONNECTION=pgsql
DB_HOST=127.0.0.1
DB_PORT=5432
DB_DATABASE=pollos_sabor
DB_USERNAME=postgres
DB_PASSWORD=tu_password_de_postgres
```

### 5. Crear o restaurar la base de datos

1. Abre pgAdmin.
2. Crea una base de datos llamada `pollos_sabor`.
3. Si te compartieron un archivo SQL, restaura la base de datos desde allí.

### 6. Ejecutar migraciones y seeders

```bash
php artisan migrate --seed
```

### 7. Crear el enlace de storage

```bash
php artisan storage:link
```

### 8. Compilar assets

```bash
npm run build
```

## Ejecución en desarrollo

Abre dos terminales en la carpeta del proyecto:

Terminal 1 — Vite (frontend):

```bash
npm run dev
```

Terminal 2 — Laravel:

```bash
php artisan serve
```

También existe un comando combinado definido en Composer:

```bash
composer run dev
```

## Flujo operativo sugerido

1. Iniciar sesión.
2. Ir a Setup y registrar los catálogos base.
3. Crear productos, presentaciones y recetas desde Inventario.
4. Abrir un turno en Caja.
5. Crear o activar el Menú del Día.
6. Registrar ventas desde POS.
7. Revisar y actualizar comandas desde Cocina.
8. Cerrar la caja al finalizar el turno.

## Estructura del proyecto

- `app/Http/Controllers`: controladores principales de cada módulo.
- `app/Models`: modelos Eloquent del dominio.
- `database/migrations`: estructura de la base de datos.
- `database/seeders`: datos iniciales.
- `resources/views`: pantallas Blade.
- `routes/web.php`: rutas web protegidas por autenticación.
- `public/css/pos.css` y `public/js/pos.js`: recursos específicos del POS.
- `docs`: documentación adicional del proyecto.

## Documentación adicional

- [Guía funcional](docs/guia-funcional.md)
- [Esquema de base de datos](docs/db-schema.md)
- [Diagrama Mermaid](docs/db-schema.mmd)
- [Diagrama HTML](docs/db-schema-diagram.html)

## Pruebas

Ejecutar la suite de pruebas:

```bash
php artisan test
```

## Notas técnicas

- La mayoría de rutas operativas están protegidas por `auth`.
- Algunas secciones usan permisos por perfil, por ejemplo inventario, setup y usuarios.
- El POS requiere un turno de caja abierto antes de procesar una orden.
- Al procesar una venta se crean orden, pago, factura de prueba, detalles y comandas.
- Las comandas se agrupan por área de cocina según la presentación del producto.

## Despliegue y conexión con Supabase

- El proyecto está preparado para usar PostgreSQL con `DB_CONNECTION=pgsql`.
- Para Supabase asegúrate de habilitar la extensión `pdo_pgsql` en PHP y usar `DB_SSLMODE=require`.
- `DB_URL` es opcional y debe usar el formato:
  `pgsql://DB_USERNAME:DB_PASSWORD@DB_HOST:DB_PORT/DB_DATABASE`
- En Render, los comandos recomendados son:
  - Build: `composer install --no-dev --optimize-autoloader && npm ci && npm run build`
  - Start: `php artisan serve --host 0.0.0.0 --port $PORT`
- Configura las variables de entorno en Render, incluyendo `APP_KEY`, `APP_ENV=production`, `APP_DEBUG=false`, `DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD` y `DB_SSLMODE`.
- Si migras una base de datos nueva, ejecuta `php artisan migrate --force` después del despliegue.

## Credenciales de acceso

| Rol | Email | Contraseña |
|-----|-------|------------|
| Administrador | admin@pollos.com | `password` |
| Cajero | cajero@pollos.com | `password` |
| Mesero | mesero@pollos.com | `password` |
| Cocinero | cocinero@pollos.com | `password` |

---

##  Estructura principal

```
app/
  Http/Controllers/   → Controladores (POS, Menú, Caja, etc.)
  Models/             → Modelos Eloquent
resources/
  views/              → Vistas Blade
    pos/              → Punto de Venta
    menu/             → Gestión de Menú del Día
    mesas/            → Mapa de Mesas
    cocina/           → Comandas en Cocina
    caja/             → Control de Caja
routes/
  web.php             → Rutas de la aplicación
database/
  pollos_sabor.sql    → Dump de la base de datos
```

---

##  Módulos del sistema

- **Dashboard** — Resumen del día
- **POS** — Punto de venta con menú del día
- **Menú del Día** — Configuración de platos y stock diario
- **Cocina / Comandas** — Vista en tiempo real para cocina
- **Mapa de Mesas** — Estado visual de las mesas
- **Control de Caja** — Apertura, egresos y cierre de turno
- **Inventario** — Productos, presentaciones y recetas
- **Almacén** — Stock de insumos y productos
- **Usuarios y Perfiles** — Gestión de personal y permisos

---

## Problemas comunes

**Error: `composer: command not found`**
→ Instala Composer desde https://getcomposer.org/

**Error: `could not find driver pgsql`**
→ Habilita la extensión `pdo_pgsql` en tu `php.ini`

**Error: `npm: command not found`**
→ Instala Node.js desde https://nodejs.org/

**La página carga en blanco**
→ Asegúrate de que `npm run dev` esté corriendo en otra terminal

---

##  Stack tecnológico

- **Backend:** Laravel 12, PHP 8.2
- **Frontend:** Blade, Tailwind CSS, JavaScript vanilla
- **Base de datos:** PostgreSQL 15
- **Autenticación:** Laravel Breeze
- **ORM:** Eloquent + DB::table para queries complejas

