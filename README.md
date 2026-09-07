 HEAD
<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).

# Veterinaria Filament

Sistema de gestión para clínicas veterinarias construido con Laravel 12, Filament 5, Livewire y Spatie Laravel Permission.

## Funcionalidades actuales

- Gestión de clientes, mascotas, citas, consultas, cirugías, hospitalizaciones y vacunaciones.
- Catálogo de productos, categorías, especies, razas, vacunas y puestos.
- Facturación integrada desde citas, consultas, cirugías, hospitalizaciones y vacunaciones, con formulario de factura y detalle de productos.
- Administración de usuarios, roles y permisos granulares organizados por módulos.
- Registro de actividad y control de acceso mediante policies.
- Configuración de la empresa: identidad legal y comercial, datos de contacto, dirección, impuestos, moneda, pie de factura, redes sociales y logotipo.
- Personalización de la autenticación y de la interfaz administrativa de Filament, con estilos propios compilados mediante Vite.
- Login personalizado con el logotipo encima del nombre de la empresa, diseño responsive y jerarquía visual ordenada.
- Iconos de correo, contraseña, visibilidad de contraseña y acceso integrados en el formulario de autenticación.

## Cambios documentados en la entrega actual

- Se normalizaron las tablas de los recursos Filament para mostrar acciones de creación, edición, visualización y eliminación mediante modales donde corresponde.
- Se mejoraron filtros, columnas, búsquedas, ordenamiento y acciones de los listados administrativos.
- Se incorporó el recurso completo de empresas, incluyendo modelo, migración, seeder, formulario, infolist, tabla y páginas CRUD.
- Se añadieron helpers para centralizar la configuración de módulos y permisos de roles.
- Se actualizaron los recursos de roles y usuarios para administrar permisos por módulo y visualizar los roles asignados.
- Se añadieron pruebas de integración para validar la configuración de permisos y los flujos de creación y edición de roles mediante modales.
- Se configuró el almacenamiento público y la carga de logotipos de empresa, con resolución de URL para archivos locales o remotos.
- Se ajustó la configuración de Vite y se añadieron estilos y componentes Blade para la experiencia personalizada de Filament.
- Se registró una página de login personalizada para extender el formulario nativo de Filament sin duplicar su lógica de autenticación.
- Se corrigió el espaciado del encabezado simple de Filament para evitar superposiciones entre logotipo, nombre de empresa y título de acceso.
- Se documentó la configuración local de `APP_URL` para que las solicitudes de logout mantengan el mismo host y sesión, evitando errores `419 Page Expired`.
- Se registraron las páginas de visualización de citas, cirugías, hospitalizaciones y vacunaciones requeridas por los eventos del calendario.
- Se corrigió la relación del calendario de hospitalizaciones para usar el empleado asociado en lugar de una relación `veterinario` inexistente.
- Se corrigieron los atributos de título de recursos que apuntaban a columnas inexistentes y provocaban errores en la búsqueda global de Filament.

## Correcciones funcionales verificadas

- Las rutas `view` de los cuatro recursos del calendario están registradas y disponibles.
- El calendario puede resolver las relaciones de hospitalización definidas por el modelo.
- Los recursos de cirugía, hospitalización, vacunación, empleados, especies, puestos, razas y vacunas usan columnas reales como título del registro.
- PHPUnit: 5 pruebas y 42 aserciones exitosas.
- Blade, rutas de Filament y assets de Vite compilan correctamente.

## Requisitos

- PHP 8.2 o superior
- Composer
- Node.js y npm
- MySQL, MariaDB o SQLite

## Instalación

```bash
composer install
copy .env.example .env
php artisan key:generate
php artisan migrate --seed
npm install
npm run build
```

Para publicar los archivos cargados en el almacenamiento público:

```bash
php artisan storage:link
```

## Desarrollo

```bash
composer run dev
```

El comando inicia el servidor Laravel, el listener de colas, los logs y Vite. Para ejecutar únicamente el frontend usa `npm run dev`.

En desarrollo, accede siempre usando el mismo host configurado en `APP_URL`. Por ejemplo:

```env
APP_URL=http://127.0.0.1:8000
```

No mezcles `localhost` y `127.0.0.1` durante la misma sesión, porque el navegador guarda las cookies de sesión por host y el cierre de sesión puede responder con `419 Page Expired`.

## Pruebas

```bash
composer test
```

La suite incluye pruebas funcionales del recurso de roles y permisos.
