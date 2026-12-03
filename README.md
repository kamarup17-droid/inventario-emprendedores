# Inventario Emprendedores

Aplicación web para la **gestión de inventario y control de stock** dirigida a pequeños emprendimientos. Permite administrar productos, registrar entradas y salidas de inventario, realizar ventas con descuento automático del stock y emitir recibos en PDF, con alertas de existencias bajas y un panel de indicadores.

Proyecto académico de la asignatura Desarrollo de Software, construido con Laravel bajo la arquitectura MVC.

## Funcionalidades

- Autenticación con roles: **Administrador** y **Vendedor**
- Gestión de **categorías** y **productos** con fotografía, precios y stock mínimo
- **Movimientos de inventario** (entradas, salidas y ajustes) con historial completo
- **Alertas de stock bajo** en el menú, en el listado de productos y en el panel
- **Ventas** con varios productos, total en vivo, número de factura consecutivo y descuento automático del inventario
- **Recibo en PDF** de cada venta
- **Dashboard** con ingresos del día, valor del inventario, productos más vendidos y actividad reciente
- Gestión de **usuarios** (solo administrador)
- Operaciones críticas dentro de **transacciones** para mantener el stock y el historial consistentes

## Tecnologías

- PHP 8.3+ y Laravel 13 (MVC, Eloquent ORM, Form Requests)
- MySQL
- Blade, Tailwind CSS y Alpine.js (Laravel Breeze)
- barryvdh/laravel-dompdf para los recibos
- Git y GitHub (flujo con ramas y Pull Requests)

## Roles y permisos

| Módulo | Administrador | Vendedor |
|---|---|---|
| Dashboard | Completo | Solo sus ventas |
| Productos | Crear, editar y eliminar | Solo consulta |
| Categorías | Crear, editar y eliminar | Sin acceso |
| Movimientos de stock | Registrar y consultar | Solo consulta |
| Ventas y recibos | Todas | Solo las suyas |
| Usuarios | Gestionar | Sin acceso |

## Instalación

Requisitos: PHP 8.3+, Composer, Node.js y MySQL.

```bash
git clone https://github.com/kamarup17-droid/inventario-emprendedores.git
cd inventario-emprendedores
composer install
npm install
copy .env.example .env
php artisan key:generate
```

Crea una base de datos llamada `inventario` en MySQL, revisa los datos de conexión en el archivo `.env` y ejecuta:

```bash
php artisan migrate --seed
php artisan storage:link
npm run build
php artisan serve
```

La aplicación queda disponible en `http://localhost:8000`.

## Credenciales de demostración

| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | admin@inventario.test | Admin2026* |
| Vendedor | vendedor@inventario.test | Vendedor2026* |

Solo para demostración. En un entorno real deben cambiarse.

## Modelo de base de datos

![Modelo entidad-relación](docs/modelo-er.png)

## Capturas

### Dashboard
![Dashboard](docs/dashboard.png)

### Productos
![Productos](docs/productos.png)

### Movimientos de inventario
![Movimientos](docs/movimientos.png)

### Ventas
![Ventas](docs/ventas.png)

### Recibo en PDF
![Recibo](docs/recibo.png)

## Pruebas

```bash
php artisan test
```

## Autora

Karina Marulanda Penagos