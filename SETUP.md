# Script de Inicialización - Pastelería Dulce Hogar

## Configuración de la Base de Datos

Este proyecto está configurado para usar SQLite. Para ejecutarlo correctamente, necesitas:

### 1. Habilitar la extensión SQLite en PHP

Edita tu archivo `php.ini` (ubicado en `C:\php\php-8.5.1-Win32-vs17-x86\php.ini`) y descomenta la siguiente línea:

```ini
extension=pdo_sqlite
extension=sqlite3
```

Busca estas líneas en el archivo (pueden estar comentadas con `;` al inicio) y quita el `;` para habilitarlas.

### 2. Reiniciar el servidor

Después de habilitar las extensiones, reinicia cualquier servidor web que estés usando.

### 3. Ejecutar las migraciones y seeders

Una vez habilitado SQLite, ejecuta los siguientes comandos en la terminal desde el directorio del proyecto:

```bash
# Navegar al directorio del proyecto
cd c:\Users\Matias\.gemini\antigravity\playground\ionic-gemini\pasteleria-cordoba

# Ejecutar migraciones y seeders
php artisan migrate:fresh --seed
```

Este comando creará todas las tablas necesarias y las poblará con datos de ejemplo:
- 5 categorías de productos (Tortas, Cupcakes, Cookies, Alfajores, Tartas)
- 16 productos con precios en pesos argentinos
- Sistema de reservas/agenda

### 4. Iniciar el servidor de desarrollo

```bash
php artisan serve
```

Luego abre tu navegador en: http://localhost:8000

## Alternativa: Usar MySQL

Si prefieres usar MySQL en lugar de SQLite:

1. Edita el archivo `.env` y cambia:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=pasteleria_cordoba
DB_USERNAME=root
DB_PASSWORD=
```

2. Crea la base de datos en MySQL:
```sql
CREATE DATABASE pasteleria_cordoba CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

3. Ejecuta las migraciones:
```bash
php artisan migrate:fresh --seed
```

## Estructura del Proyecto

- **Modelos**: `app/Models/` - Category, Product, Booking
- **Controladores**: `app/Http/Controllers/` - HomeController, ProductController, BookingController, ContactController
- **Vistas**: `resources/views/` - Todas las vistas Blade
- **Rutas**: `routes/web.php` - Definición de todas las rutas
- **Estilos**: `public/css/app.css` - Sistema de diseño completo
- **Imágenes**: `public/images/` - Imágenes de productos generadas

## Funcionalidades

✅ **Catálogo de productos** con filtros por categoría
✅ **Sistema de agenda** con verificación de disponibilidad en tiempo real
✅ **Página de contacto** con información de la pastelería
✅ **Diseño responsive** y moderno con temática de pastelería
✅ **Imágenes profesionales** generadas con IA

## Notas

- Los precios están en pesos argentinos
- El sistema de agenda permite máximo 3 reservas por día
- Todas las imágenes de productos son de ejemplo y pueden ser reemplazadas
- La información de contacto es ficticia y debe ser actualizada con datos reales
