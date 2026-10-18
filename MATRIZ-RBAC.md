# Matriz de permisos por rol (RBAC)

## Alcance

Este documento refleja los permisos y asignaciones base definidos por `RolesAndPermissionsSeeder` y el catálogo mostrado en la administración de roles. Incluye los cuatro roles preconfigurados y los 56 permisos registrados por el seeder, agrupados por módulo.

La matriz describe la configuración del código; los roles y permisos pueden modificarse desde la aplicación y la base de datos en ejecución podría diferir. `✓` significa que el rol recibe el permiso en la configuración base; `—`, que no se le asigna.

## Pacientes y clientes

| Permiso | Clave | Administrador | Veterinario | Recepcionista | Farmacéutico / Cajero |
|---|---|:---:|:---:|:---:|:---:|
| Ver clientes | `ver_clientes` | ✓ | ✓ | ✓ | ✓ |
| Registrar clientes | `crear_clientes` | ✓ | ✓ | ✓ | — |
| Editar clientes | `editar_clientes` | ✓ | ✓ | ✓ | — |
| Eliminar clientes | `eliminar_clientes` | ✓ | — | — | — |
| Ver mascotas | `ver_mascotas` | ✓ | ✓ | ✓ | ✓ |
| Registrar mascotas | `crear_mascotas` | ✓ | ✓ | ✓ | — |
| Editar mascotas | `editar_mascotas` | ✓ | ✓ | ✓ | — |
| Eliminar mascotas | `eliminar_mascotas` | ✓ | — | — | — |
| Imprimir carnet / ficha | `imprimir_carnet` | ✓ | ✓ | ✓ | — |

## Área médica y clínica

| Permiso | Clave | Administrador | Veterinario | Recepcionista | Farmacéutico / Cajero |
|---|---|:---:|:---:|:---:|:---:|
| Ver citas | `ver_citas` | ✓ | ✓ | ✓ | — |
| Agendar citas | `crear_citas` | ✓ | ✓ | ✓ | — |
| Editar / reagendar citas | `editar_citas` | ✓ | ✓ | ✓ | — |
| Cancelar citas | `eliminar_citas` | ✓ | — | — | — |
| Ver consultas | `ver_consultas` | ✓ | ✓ | — | — |
| Iniciar consulta | `crear_consultas` | ✓ | ✓ | — | — |
| Editar consulta | `editar_consultas` | ✓ | ✓ | — | — |
| Cerrar consulta | `cerrar_consultas` | ✓ | ✓ | — | — |
| Ver cirugías | `ver_cirugias` | ✓ | ✓ | — | — |
| Programar cirugías | `crear_cirugias` | ✓ | ✓ | — | — |
| Actualizar cirugías | `editar_cirugias` | ✓ | ✓ | — | — |
| Ver hospitalizaciones | `ver_hospitalizaciones` | ✓ | ✓ | — | — |
| Ingresar a hospitalización | `crear_hospitalizaciones` | ✓ | ✓ | — | — |
| Registrar evolución / alta | `editar_hospitalizaciones` | ✓ | ✓ | — | — |
| Ver vacunaciones | `ver_vacunaciones` | ✓ | ✓ | ✓ | — |
| Registrar vacunas | `crear_vacunaciones` | ✓ | ✓ | — | — |
| Modificar vacunación | `editar_vacunaciones` | ✓ | ✓ | ✓ | — |
| Prescribir recetas | `ver_recetas` | ✓ | ✓ | — | ✓ |

## Inventario y farmacia

| Permiso | Clave | Administrador | Veterinario | Recepcionista | Farmacéutico / Cajero |
|---|---|:---:|:---:|:---:|:---:|
| Ver inventario / productos | `ver_productos` | ✓ | ✓ | ✓ | ✓ |
| Registrar productos | `crear_productos` | ✓ | — | — | ✓ |
| Actualizar stock y precios | `editar_productos` | ✓ | — | — | ✓ |
| Eliminar productos | `eliminar_productos` | ✓ | — | — | — |
| Ver categorías | `ver_categorias` | ✓ | ✓ | — | ✓ |
| Crear categorías | `crear_categorias` | ✓ | — | — | ✓ |
| Editar categorías | `editar_categorias` | ✓ | — | — | ✓ |
| Eliminar categorías | `eliminar_categorias` | ✓ | — | — | — |

## Facturación y cobros

| Permiso | Clave | Administrador | Veterinario | Recepcionista | Farmacéutico / Cajero |
|---|---|:---:|:---:|:---:|:---:|
| Ver facturación | `ver_facturas` | ✓ | ✓ | ✓ | ✓ |
| Emitir facturas | `crear_facturas` | ✓ | ✓ | ✓ | ✓ |
| Editar facturas | `editar_facturas` | ✓ | — | — | ✓ |
| Anular facturas | `anular_facturas` | ✓ | — | — | ✓ |
| Descargar / imprimir facturas PDF | `imprimir_facturas` | ✓ | ✓ | ✓ | ✓ |

## Personal y administración

| Permiso | Clave | Administrador | Veterinario | Recepcionista | Farmacéutico / Cajero |
|---|---|:---:|:---:|:---:|:---:|
| Ver personal | `ver_empleados` | ✓ | — | — | — |
| Registrar personal | `crear_empleados` | ✓ | — | — | — |
| Editar personal | `editar_empleados` | ✓ | — | — | — |
| Desactivar personal | `eliminar_empleados` | ✓ | — | — | — |
| Ver puestos | `ver_puestos` | ✓ | — | — | — |
| Crear puestos | `crear_puestos` | ✓ | — | — | — |
| Editar puestos | `editar_puestos` | ✓ | — | — | — |

## Seguridad y sistema

| Permiso | Clave | Administrador | Veterinario | Recepcionista | Farmacéutico / Cajero |
|---|---|:---:|:---:|:---:|:---:|
| Ver usuarios | `ver_usuarios` | ✓ | — | — | — |
| Crear usuarios | `crear_usuarios` | ✓ | — | — | — |
| Editar usuarios | `editar_usuarios` | ✓ | — | — | — |
| Eliminar usuarios | `eliminar_usuarios` | ✓ | — | — | — |
| Ver roles y permisos | `ver_roles` | ✓ | — | — | — |
| Crear roles | `crear_roles` | ✓ | — | — | — |
| Editar roles | `editar_roles` | ✓ | — | — | — |
| Eliminar roles | `eliminar_roles` | ✓ | — | — | — |
| Ver bitácora de auditoría | `ver_bitacora` | ✓ | — | — | — |

## Notas de autorización

- El rol **Administrador** recibe todos los permisos disponibles en la base de datos cuando se ejecuta el seeder. Además, la configuración de autorización le concede un bypass global mediante `Gate::before`.
- Al ejecutar el seeder, cualquier usuario existente que no tenga ningún rol recibe el rol **Administrador**. Los usuarios que ya tienen un rol no son reasignados.
- En la autorización de cirugías, consultas, hospitalizaciones y vacunaciones, las operaciones de eliminación/restauración usan el permiso de edición del módulo correspondiente; no hay permisos de eliminación separados para esos recursos en el catálogo.
- Las asignaciones anteriores son las del seeder. Un administrador puede modificar permisos de roles desde la interfaz, por lo que deben verificarse los datos actuales de la base de datos si se necesita una fotografía del entorno activo.

## **4.7 Ensamblado de la Solución**

El sistema se ensambla como una aplicación web monolítica desarrollada con Laravel 12 y PHP 8.2 o superior. Laravel integra la lógica de negocio, el acceso a datos, las rutas HTTP, la autenticación y la presentación; Filament 5 y Livewire proporcionan el panel administrativo interactivo. La solución se organiza por módulos funcionales —clientes, mascotas, agenda clínica, consultas, cirugías, hospitalizaciones, vacunaciones, inventario, facturación, personal y seguridad— y utiliza modelos Eloquent, recursos de Filament, políticas de autorización, controladores y vistas Blade para conectar esas áreas.

### Integración del frontend y el backend

El punto de entrada web de Laravel recibe las solicitudes y las enruta a páginas del panel o a controladores. El panel administrativo se publica en `/admin`, utiliza autenticación de Filament y descubre automáticamente los recursos y páginas registrados bajo `app/Filament`. Las interacciones de formularios, tablas, filtros y acciones se procesan mediante Filament y Livewire, que enlazan la interfaz con los modelos y las operaciones del backend sin que el proyecto implemente una aplicación frontend independiente.

Las vistas Blade complementan el panel en páginas y documentos específicos. Los controladores de exportación recuperan y preparan la información del sistema, la presentan mediante plantillas Blade y generan documentos PDF con `barryvdh/laravel-dompdf`. Se incluyen, entre otros, comprobantes, fichas clínicas, carnets de vacunación, documentos de cirugía y hospitalización, y reportes. Las rutas HTTP conectan esas operaciones con sus controladores y nombres de ruta.

Los permisos de acceso se gestionan con Spatie Laravel Permission y las políticas de Laravel. De este modo, los permisos definidos por módulo pueden ser evaluados en el backend, mientras que el panel permite administrarlos. Los recursos y vistas conforman la capa de presentación; las políticas, controladores y modelos concentran el acceso y las reglas de la aplicación.

### Persistencia y conexión con la base de datos

Laravel configura la conexión mediante variables de entorno y `config/database.php`. La plantilla `.env.example` selecciona SQLite de forma predeterminada y deja disponibles conexiones para MySQL y MariaDB; por tanto, la base concreta depende de la configuración del entorno donde se instala la aplicación. Para MySQL/MariaDB se proporcionan valores de host, puerto, nombre de base, usuario y contraseña mediante variables `DB_*`. Las credenciales reales deben mantenerse en el archivo `.env` del servidor y no incorporarse al repositorio.

El esquema se construye con migraciones versionadas en `database/migrations`. Estas crean las tablas de autenticación y las entidades del dominio veterinario, junto con sus relaciones, claves e índices. Eloquent enlaza los modelos con dichas tablas y permite que controladores y recursos Filament consulten o actualicen datos mediante las relaciones declaradas. Spatie agrega las tablas de roles, permisos y asignaciones para materializar el control RBAC descrito en este documento.

En la configuración de ejemplo, las sesiones, la caché y las colas utilizan el controlador de base de datos; estos servicios deben contar con las tablas requeridas por las migraciones antes de operar con esa configuración. El sistema de archivos distingue almacenamiento privado y público, y define un enlace simbólico de `public/storage` a `storage/app/public` para recursos como el logotipo empresarial. El disco S3 aparece como opción configurable, no como una integración activa obligatoria.

### Construcción y empaquetado

Composer administra las dependencias de PHP declaradas en `composer.json`, incluyendo Laravel, Filament, Spatie Laravel Permission y Dompdf. Node.js y npm administran las herramientas frontend declaradas en `package.json`. Vite compila las hojas de estilo de la aplicación y del tema de Filament, junto con el punto de entrada JavaScript; Tailwind CSS procesa los estilos. El resultado de producción se genera en `public/build` y Laravel lo sirve a través de su integración con Vite.

El flujo de construcción previsto es:

1. Instalar las dependencias PHP desde `composer.lock` y las dependencias frontend desde `package-lock.json`.
2. Configurar el entorno y generar una clave de aplicación única.
3. Aplicar las migraciones a la base configurada y, cuando corresponda, cargar catálogos o datos iniciales mediante los seeders.
4. Ejecutar `npm run build` para producir los assets frontend de producción.
5. Exponer el directorio `public` como raíz web y comprobar permisos de escritura en los directorios de `storage` y `bootstrap/cache`.

Para desarrollo se incluyen los comandos `composer run dev` y `npm run dev`: el primero levanta el servidor de desarrollo de Laravel, el trabajador de colas, los registros y Vite mediante `concurrently`; el segundo ejecuta Vite con recarga de cambios. Estas herramientas son para desarrollo, no sustituyen al servidor web ni al proceso de colas de un entorno productivo.

### Entorno de despliegue y puesta en marcha

El entorno debe proporcionar PHP 8.2 o superior, Composer, Node.js/npm para construir los assets y un motor de base de datos soportado y habilitado en PHP (SQLite, MySQL o MariaDB). En el contexto de este proyecto se utiliza Windows con WAMP; para publicar la aplicación, Apache debe servir el directorio `public` del proyecto, no la raíz del repositorio. Laravel también incluye `public/index.php` como entrada HTTP y una ruta de comprobación `/up`.

Una secuencia de instalación o actualización representativa es:

```bash
composer install --no-dev --optimize-autoloader
npm ci
npm run build
php artisan key:generate
php artisan migrate --force
php artisan storage:link
```

`key:generate` corresponde a la primera instalación; en una actualización se conserva la clave ya configurada. Antes de poner el sistema en servicio, se deben completar `APP_ENV`, `APP_DEBUG=false`, `APP_URL`, la conexión `DB_*` y los parámetros de sesión, caché y cola adecuados al servidor. Las migraciones deben ejecutarse contra la base correcta y las cargas de archivos requieren almacenamiento persistente y permisos de escritura. Los seeders pueden crear roles y datos de demostración, por lo que en producción se ejecutan solo cuando sean necesarios y después de revisar su contenido.

Para el funcionamiento estable en producción, el servidor debe mantener accesibles los assets compilados, manejar las solicitudes web hacia `public/index.php` y, si se utilizan colas, ejecutar un trabajador de Laravel con un mecanismo de supervisión apropiado. También conviene habilitar HTTPS, respaldos de base de datos y archivos, y una estrategia de actualización que aplique migraciones y publique los nuevos assets de forma coordinada. El comando `php artisan serve` es útil para pruebas locales, pero no se plantea como servidor de producción.

### Verificación de la solución integrada

La integración puede comprobarse revisando la conexión efectiva con `php artisan migrate:status`, ejecutando las pruebas automatizadas con `php artisan test`, compilando los recursos mediante `npm run build` y validando el acceso al panel y a los flujos principales. El repositorio incluye pruebas unitarias y de funcionalidades, además de pruebas para roles y reportes. Estas comprobaciones permiten verificar por separado la persistencia, el control de acceso, la presentación y la generación de documentos.

El repositorio define los componentes de aplicación y sus comandos de construcción, pero no contiene una configuración de infraestructura de producción como Docker, un pipeline CI/CD o una definición de virtual host de Apache. Por ello, esos elementos deben configurarse de acuerdo con el servidor donde se realice el despliegue.

## **4.8 Documentación de las pruebas**

Las pruebas automatizadas del sistema están implementadas con PHPUnit 11 y el entorno de pruebas de Laravel. La configuración de `phpunit.xml` separa los casos en dos suites (`Unit` y `Feature`), carga las clases de `tests/Unit` y `tests/Feature` y configura el entorno como `testing`. Para evitar afectar la base de datos de desarrollo, la conexión de pruebas utiliza SQLite en memoria (`:memory:`); también se sustituyen algunos servicios por controladores apropiados para pruebas, como caché en memoria, sesiones en memoria y colas síncronas.

### Pruebas unitarias

Las pruebas de `tests/Unit` comprueban unidades pequeñas sin recorrer el ciclo HTTP completo:

- `FormValidationTest` verifica la configuración de los componentes reutilizables de formulario para cédula, teléfono y campos de solo letras, incluyendo nombre, etiqueta, longitudes mínima y máxima y obligatoriedad.
- `ExampleTest` contiene una comprobación básica de PHPUnit para confirmar una aserción simple.

### Pruebas funcionales y de integración

Las pruebas de `tests/Feature` ejercitan funcionalidades a través del entorno Laravel, y se organizan de la siguiente manera:

| Archivo / suite | Alcance verificado | Comprobaciones principales |
|---|---|---|
| `ExampleTest` | Acceso HTTP básico | La ruta raíz (`/`) responde con estado HTTP 200. |
| `FormValidationFeatureTest` | Validación de datos | Rechaza cédulas y teléfonos con caracteres no numéricos o longitudes incorrectas; acepta valores con el número esperado de dígitos; valida letras Unicode, acentos y espacios para nombres. |
| `RoleResourceTest` | Configuración RBAC y administración de roles | Contrasta los seis módulos y permisos configurados con los registros de la base de pruebas; crea roles desde el modal con permisos de varios módulos y edita roles para agregar y retirar permisos. |
| `ReportesModulo1Test` | Documentos clínicos y reportes de citas | Comprueba la generación de PDF de consulta individual, citas, morbilidad y productividad. |
| `ReportesModulo2Test` | Documentos y reportes quirúrgicos | Comprueba la generación del protocolo quirúrgico, consentimiento, reporte de quirófano y estadísticas de cirugías. |
| `ReportesModulo3Test` | Documentos y reportes de hospitalización | Comprueba la generación de hoja de ingreso, epicrisis, reporte de hospitalizaciones y estadísticas de hospitalización. |

Los casos de reportes preparan datos relacionados mediante modelos de empresa, empleados, clientes, mascotas y entidades clínicas. Verifican que las rutas respondan con HTTP 200 y que el encabezado de respuesta identifique el contenido como `application/pdf`. Las pruebas de los recursos de roles usan `RefreshDatabase`, cargan `RolesAndPermissionsSeeder` y autentican un usuario Administrador para ejecutar las acciones Livewire de creación y edición.

### Ejecución y resultado

La suite completa se ejecuta desde la raíz del proyecto con:

```bash
php artisan test
```

También está disponible el script de Composer:

```bash
composer test
```

El script de Composer limpia la configuración almacenada y después ejecuta `php artisan test`. En la ejecución realizada para esta documentación, la suite completó **23 pruebas exitosas y 91 aserciones**, sin fallos ni pruebas omitidas. El resultado corresponde a esa ejecución en el entorno local; debe volver a ejecutarse después de cambios en el código o en las pruebas.

### Alcance y consideraciones

La suite ofrece comprobaciones automatizadas de validaciones seleccionadas, el flujo de gestión de roles, la respuesta básica de la aplicación y la generación de determinados documentos PDF. El éxito de estos casos no demuestra por sí solo que todos los módulos, permisos, reglas de negocio, navegadores, configuraciones de servidor o escenarios de producción estén cubiertos. En particular, los casos PDF validan respuesta y tipo de contenido, pero no inspeccionan exhaustivamente el texto, diseño ni exactitud de cada documento; tampoco constituyen pruebas de carga, seguridad, usabilidad o aceptación de usuario.

Como validación complementaria antes de una entrega, conviene ejecutar la suite completa en un entorno limpio y revisar manualmente los flujos principales con los roles correspondientes. Para ampliar la cobertura, se recomienda incorporar pruebas de autorización por política y recurso, operaciones CRUD críticas, límites y errores de datos, cálculos de facturación y contenido de los PDF, así como documentar los resultados de pruebas manuales y no funcionales cuando se realicen.
