# Obrador Navideño

Aplicación Laravel 13 del proyecto de evaluación de 2.º DAW. Incluye catálogo, carrito en sesión, tema claro/oscuro, inicio de sesión con roles y gestión administrativa de productos.

## Requisitos

- PHP 8.3 o superior
- Composer 2
- Git

## Instalación

```bash
composer install
cp .env.example .env
php artisan key:generate
php artisan config:clear
php artisan serve
```

Abre `http://127.0.0.1:8000`.

## Usuarios de prueba

| Rol | Correo | Contraseña |
|---|---|---|
| Administrador | `admin@obrador.test` | `Admin123!` |
| Cliente | `cliente@obrador.test` | `Cliente123!` |

## Arquitectura

- `app/Models`: entidades y reglas de dominio.
- `app/Repositories`: contratos y implementación JSON.
- `app/Http/Controllers`: coordinación de solicitudes y respuestas.
- `app/Http/Middleware`: control de acceso por rol.
- `app/Http/Requests`: validación de formularios.
- `resources/views`: plantillas Blade.
- `routes/web.php`: rutas HTTP.

Los datos se guardan en `storage/app/productos.json`. Para restaurar los ocho productos iniciales, elimina ese archivo.

## Pruebas

```bash
php artisan test
```

Las pruebas cubren catálogo, agotados, acceso por roles, login, carrito y administración. Las pruebas de repositorio usan archivos temporales y no modifican los datos reales.

## Autoría

Antonio Chacón Durán  
2.º DAW · Curso 2026-2027
