# Sistema de Gestión de Proyectos — Tech Solutions

Evaluación Sumativa Unidad 2 · **Desarrollo de Software Web I (IF204IINF)**
Instituto Profesional San Sebastián · Jaime Antonio Canto Santibáñez

Continuación del proyecto Laravel desarrollado en la Unidad 1. La aplicación
migra desde un modelo con **datos estáticos en sesión** hacia **persistencia
real en MySQL mediante el ORM Eloquent**, e incorpora **registro de usuarios
con cifrado de la clave**, **inicio de sesión con validación de credenciales**
y **protección de rutas mediante middleware**.

---

## Requerimientos cubiertos

| Requerimiento del enunciado | Implementación |
|---|---|
| Rutas de Registro e Inicio de Sesión | `routes/web.php` → `/registro` y `/login` (GET y POST) |
| Controlador de Autenticación | `app/Http/Controllers/AuthController.php` |
| Registro con cifrado de la clave | `AuthController@registrar` con `Hash::make()` (bcrypt) |
| Inicio de sesión con validación | `AuthController@iniciarSesion` con `Auth::attempt()` |
| Variables de entorno de la BD | `.env.ejemplo` (`desarrollo_software_1` / `root`) |
| Modelo Usuario (Id, Nombre, Correo único, Clave) | `app/Models/Usuario.php` + migración `usuarios` |
| Modelo Proyecto actualizado con `created_by` | `app/Models/Proyecto.php` + migración `proyectos` |
| Vistas de Inicio de Sesión y Registro | `resources/views/auth/login.blade.php` y `registro.blade.php` |

---

## Instalación

Requisitos: PHP 8.2 o superior, Composer, MySQL/MariaDB en ejecución.

```bash
# 1. Partir desde el proyecto de la Unidad 1 (o un Laravel limpio con sus archivos)
cd gestion-proyectos-tech-solutions

# 2. Copiar los archivos de esta entrega respetando la estructura de carpetas

# 3. Crear el archivo .env a partir del ejemplo entregado
cp .env.ejemplo .env
php artisan key:generate

# 4. Crear la base de datos
mysql -u root -p -e "CREATE DATABASE desarrollo_software_1 CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"

# 5. Ejecutar las migraciones
php artisan migrate

# 6. Cargar los datos iniciales (opcional, para la demostración)
php artisan db:seed --class=DatosInicialesSeeder

# 7. Levantar el servidor
php artisan serve
```

Abrir <http://localhost:8000>. Al no existir sesión activa, el middleware
`auth` redirige automáticamente a `/login`.

Usuario de demostración cargado por el seeder:
`demo@techsolutions.cl` / `demo1234`

Si se modifica el archivo `config/auth.php` con la aplicación ya en ejecución,
limpiar la caché de configuración con `php artisan config:clear`.

---

## Archivos entregados

### Nuevos

| Archivo | Descripción |
|---|---|
| `.env.ejemplo` | Variables de entorno con la configuración solicitada |
| `database/migrations/..._create_usuarios_table.php` | Estructura de la tabla `usuarios` |
| `database/migrations/..._create_proyectos_table.php` | Estructura de la tabla `proyectos` con `created_by` |
| `database/seeders/DatosInicialesSeeder.php` | Carga del usuario demo y los proyectos iniciales |
| `app/Models/Usuario.php` | Modelo Eloquent autenticable |
| `app/Http/Controllers/AuthController.php` | Registro, inicio y cierre de sesión |
| `app/Http/Middleware/SoloInvitados.php` | Bloquea `/login` y `/registro` con sesión activa |
| `resources/views/auth/login.blade.php` | Vista de Inicio de Sesión |
| `resources/views/auth/registro.blade.php` | Vista de Registro |
| `public/css/estilos-auth.css` | Estilos de las vistas de autenticación |

### Modificados respecto de la Unidad 1

| Archivo | Cambio |
|---|---|
| `config/auth.php` | El proveedor de usuarios apunta a `App\Models\Usuario` |
| `routes/web.php` | Rutas de autenticación y CRUD protegido con `auth` |
| `app/Models/Proyecto.php` | De arreglo estático en sesión a modelo Eloquent |
| `app/Http/Controllers/ProyectoController.php` | Operaciones resueltas con Eloquent y `created_by` |
| `resources/views/layouts/plantilla.blade.php` | Navegación condicionada al estado de sesión |
| `resources/views/proyectos/index.blade.php` | Columna "Creado por" |

Las vistas `show`, `create`, `edit` y `delete`, el servicio
`IndicadorEconomicoService`, el componente `ValorUf` y `public/css/estilos.css`
**no requirieron modificación**: las claves del arreglo estático de la Unidad 1
coinciden con las columnas de la tabla, y Eloquent implementa `ArrayAccess`,
por lo que `$proyecto['nombre']` sigue siendo válido.

---

## Modelo de datos

**Tabla `usuarios`**

| Campo | Tipo | Observación |
|---|---|---|
| `id` | BIGINT autoincremental | Llave primaria |
| `nombre` | VARCHAR(80) | |
| `correo` | VARCHAR(120) UNIQUE | Identificador único |
| `clave` | VARCHAR(255) | Hash bcrypt, nunca texto plano |
| `remember_token` | VARCHAR(100) | Sesión persistente |
| `created_at` / `updated_at` | TIMESTAMP | |

**Tabla `proyectos`**

| Campo | Tipo | Observación |
|---|---|---|
| `id` | BIGINT autoincremental | Llave primaria |
| `nombre` | VARCHAR(80) | |
| `fecha_inicio` | DATE | |
| `estado` | VARCHAR(30) | |
| `responsable` | VARCHAR(60) | |
| `monto` | DECIMAL(15,2) | |
| `created_by` | BIGINT NULL | FK → `usuarios.id`, `ON DELETE SET NULL` |
| `created_at` / `updated_at` | TIMESTAMP | |

**Relación:** un usuario tiene muchos proyectos (`hasMany`); un proyecto
pertenece a un usuario (`belongsTo`), declarada en ambos modelos.

---

<<<<<<< Updated upstream
=======
## Seguridad implementada

**Cifrado de la clave.** `Hash::make()` aplica bcrypt, una función de hash de
un solo sentido con *salt* aleatorio incorporado. La contraseña original no se
almacena ni puede recuperarse desde la base de datos: al iniciar sesión,
`Auth::attempt()` vuelve a calcular el hash sobre el valor ingresado y lo
compara con el almacenado mediante `Hash::check()`.

**Modelo Usuario y guard.** Como el enunciado define los campos en español, el
modelo sobrescribe `getAuthPassword()` para indicar al guard que la clave
cifrada reside en la columna `clave` y no en la columna `password` que Laravel
usa por convención.

**Autorización por middleware.** El grupo de rutas del CRUD de proyectos está
protegido con el middleware `auth`: un visitante sin sesión es redirigido a
`/login`. El middleware propio `SoloInvitados` hace lo inverso sobre las rutas
de autenticación.

**Protección adicional.** Todos los formularios incluyen el token `@csrf`. Tras
registrar o iniciar sesión se ejecuta `session()->regenerate()` para prevenir
ataques de *session fixation*, y al cerrar sesión se invalida la sesión y se
regenera el token.

---

## Rutas

| Método | URI | Acción | Middleware |
|---|---|---|---|
| GET | `/registro` | `AuthController@mostrarRegistro` | `SoloInvitados` |
| POST | `/registro` | `AuthController@registrar` | `SoloInvitados` |
| GET | `/login` | `AuthController@mostrarLogin` | `SoloInvitados` |
| POST | `/login` | `AuthController@iniciarSesion` | `SoloInvitados` |
| POST | `/logout` | `AuthController@cerrarSesion` | `auth` |
| GET | `/proyectos` | `ProyectoController@index` | `auth` |
| POST | `/proyectos` | `ProyectoController@store` | `auth` |
| GET | `/proyectos/{id}` | `ProyectoController@show` | `auth` |
| PUT | `/proyectos/{id}` | `ProyectoController@update` | `auth` |
| DELETE | `/proyectos/{id}` | `ProyectoController@destroy` | `auth` |

Rutas de apoyo que entregan los formularios: `/proyectos/crear`,
`/proyectos/{id}/editar`, `/proyectos/{id}/eliminar` y `/proyectos/reiniciar`.

---

## Continuidad hacia la Unidad 3

`IndicadorEconomicoService` ya encapsula el consumo del servicio externo: basta
cambiar la constante `MODO_SIMULADO` a `false` para consultar la API real. Sobre
la autenticación por sesión aquí implementada puede montarse autenticación por
token (JWT) reutilizando el mismo modelo `Usuario`.

>>>>>>> Stashed changes
## Licencia

Trabajo académico de uso educativo.
