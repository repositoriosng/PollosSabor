#  Pollos Sabor — Sistema POS

Sistema de punto de venta para restaurante de pollos, desarrollado con Laravel 12, PostgreSQL y Tailwind CSS.

---

##  Requisitos previos

Asegúrate de tener instalado en tu laptop:

- [PHP 8.2+](https://www.php.net/downloads)
- [Composer](https://getcomposer.org/)
- [Node.js 18+ y npm](https://nodejs.org/)
- [PostgreSQL 15+](https://www.postgresql.org/download/)
- [pgAdmin 4](https://www.pgadmin.org/) (recomendado para gestionar la BD)
- [Git](https://git-scm.com/)

---

##  Instalación paso a paso

### 1. Clonar el repositorio

```bash
git clone https://github.com/tu-usuario/pollos-sabor.git
cd pollos-sabor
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

### 5. Crear e importar la base de datos

1. Abre **pgAdmin**
2. Crea una base de datos nueva llamada `pollos_sabor`
3. Clic derecho sobre la BD → **Restore** → selecciona el archivo `pollos_sabor.sql` que te compartieron
4. Ejecuta el restore

### 6. Levantar el proyecto

Abre **dos terminales** en la carpeta del proyecto:

**Terminal 1 — Vite (frontend):**
```bash
npm run dev
```

**Terminal 2 — Laravel (backend):**
```bash
php artisan serve
```

### 7. Abrir en el navegador

```
http://127.0.0.1:8000
```

---

##  Credenciales de acceso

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
    menu/             → Gestión Menú del Día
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
