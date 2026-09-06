# Sistema de Gestión de Proyectos — Tech Solutions

**Desarrollo de Software Web I (IF204IINF)**
Instituto Profesional San Sebastián · Jaime Antonio Canto Santibáñez

Proyecto Laravel desarrollado a lo largo de las tres unidades de la asignatura.
La Unidad 1 estableció la estructura MVC con datos estáticos; la Unidad 2 migró
a persistencia real en MySQL mediante el ORM Eloquent e incorporó registro de
usuarios con cifrado de la clave, inicio de sesión y protección de rutas por
middleware; la Unidad 3 expone los mismos datos a través de una API REST con
códigos de respuesta HTTP diferenciados y validación de la entrada.

---

## Requerimientos cubiertos

### Unidad 2 — Base de datos y autenticación

| Requerimiento del enunciado | Implementación |
| --- | --- |
| Rutas de Registro e Inicio de Sesión | `routes/web.php` → `/registro` y `/login` (GET y POST) |
| Controlador de Autenticación | `app/Http/Controllers/AuthController.php` |
| Registro con cifrado de la clave | `AuthController@registrar` con `Hash::make()` (bcrypt) |
| Inicio de sesión con validación | `AuthController@iniciarSesion` con `Auth::attempt()` |
| Variables de entorno de la BD | `.env.ejemplo` (desarrollo_software_1 / root) |
| Modelo Usuario (Id, Nombre, Correo único, Clave) | `app/Models/Usuario.php` + migración `usuarios` |
| Modelo Proyecto actualizado con `created_by` | `app/Models/Proyecto.php` + migración `proyectos` |
| Vistas de Inicio de Sesión y Registro | `resources/views/auth/login.blade.php` y `registro.blade.php` |

### Unidad 3 — API REST

| Requerimiento del enunciado | Implementación |
| --- | --- |
| Rutas de la API | `routes/api.php`, registrado en `bootstrap/app.php` |
| Controlador de la API | `app/Http/Controllers/Api/ProyectoApiController.php` |
| Consultar registros con su código HTTP | `index()` y `show()` → 200 OK, 404 Not Found |
| Insertar registros con su código HTTP | `store()` → 201 Created, 422 Unprocessable Content |
| Actualizar registros con su código HTTP | `update()` → 200 OK, 404, 422 |
| Eliminar registros con su código HTTP | `destroy()` → 204 No Content, 404 Not Found |
| Validación de los datos recibidos | `GuardarProyectoRequest` y `ActualizarProyectoRequest` |
| Formato uniforme de la respuesta | `app/Http/Resources/ProyectoResource.php` |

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

Abrir <http://localhost:8000>. Al no existir sesión activa, el middleware `auth`
redirige automáticamente a `/login`.

Usuario de demostración cargado por el seeder: `demo@techsolutions.cl` / `demo1234`

La API queda disponible en <http://localhost:8000/api/proyectos>.

Si se modifica el archivo `config/auth.php` con la aplicación ya en ejecución,
limpiar la caché de configuración con `php artisan config:clear`. Tras agregar o
cambiar rutas, ejecutar `php artisan optimize:clear` y verificar con
`php artisan route:list --path=api`.

---

## Archivos entregados

### Unidad 2 — Nuevos

| Archivo | Descripción |
| --- | --- |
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

### Unidad 2 — Modificados respecto de la Unidad 1

| Archivo | Cambio |
| --- | --- |
| `config/auth.php` | El proveedor de usuarios apunta a `App\Models\Usuario` |
| `routes/web.php` | Rutas de autenticación y CRUD protegido con `auth` |
| `app/Models/Proyecto.php` | De arreglo estático en sesión a modelo Eloquent |
| `app/Http/Controllers/ProyectoController.php` | Operaciones resueltas con Eloquent y `created_by` |
| `resources/views/layouts/plantilla.blade.php` | Navegación condicionada al estado de sesión |
| `resources/views/proyectos/index.blade.php` | Columna "Creado por" |

Las vistas `show`, `create`, `edit` y `delete`, el servicio
`IndicadorEconomicoService`, el componente `ValorUf` y `public/css/estilos.css`
no requirieron modificación: las claves del arreglo estático de la Unidad 1
coinciden con las columnas de la tabla, y Eloquent implementa `ArrayAccess`, por
lo que `$proyecto['nombre']` sigue siendo válido.

### Unidad 3 — Nuevos

| Archivo | Descripción |
| --- | --- |
| `routes/api.php` | Las cinco rutas de la API |
| `app/Http/Controllers/Api/ProyectoApiController.php` | Controlador de la API REST |
| `app/Http/Requests/GuardarProyectoRequest.php` | Validación de la creación |
| `app/Http/Requests/ActualizarProyectoRequest.php` | Validación de la actualización |
| `app/Http/Resources/ProyectoResource.php` | Formato uniforme de la respuesta JSON |
| `Coleccion_Postman_TechSolutions.json` | Colección de pruebas para Postman |

### Unidad 3 — Modificados

| Archivo | Cambio |
| --- | --- |
| `bootstrap/app.php` | Registro de `routes/api.php` dentro de `withRouting` |

Laravel 11 y 12 no incluyen `routes/api.php` en la instalación por defecto: sin
esa línea el archivo no se carga y todas las direcciones de la API responden 404.

Los modelos, migraciones y vistas de la Unidad 2 no requirieron cambios. La API
opera sobre las mismas tablas y convive con la interfaz web.

---

## Modelo de datos

**Tabla `usuarios`**

| Campo | Tipo | Observación |
| --- | --- | --- |
| `id` | BIGINT autoincremental | Llave primaria |
| `nombre` | VARCHAR(80) | |
| `correo` | VARCHAR(120) UNIQUE | Identificador único |
| `clave` | VARCHAR(255) | Hash bcrypt, nunca texto plano |
| `remember_token` | VARCHAR(100) | Sesión persistente |
| `created_at` / `updated_at` | TIMESTAMP | |

**Tabla `proyectos`**

| Campo | Tipo | Observación |
| --- | --- | --- |
| `id` | BIGINT autoincremental | Llave primaria |
| `nombre` | VARCHAR(80) | |
| `fecha_inicio` | DATE | |
| `estado` | VARCHAR(30) | |
| `responsable` | VARCHAR(60) | |
| `monto` | DECIMAL(15,2) | |
| `created_by` | BIGINT NULL | FK → `usuarios.id`, ON DELETE SET NULL |
| `created_at` / `updated_at` | TIMESTAMP | |

Relación: un usuario tiene muchos proyectos (`hasMany`); un proyecto pertenece a
un usuario (`belongsTo`), declarada en ambos modelos.

---

## Seguridad implementada

**Cifrado de la clave.** `Hash::make()` aplica bcrypt, una función de hash de un
solo sentido con salt aleatorio incorporado. La contraseña original no se
almacena ni puede recuperarse desde la base de datos: al iniciar sesión,
`Auth::attempt()` vuelve a calcular el hash sobre el valor ingresado y lo compara
con el almacenado mediante `Hash::check()`.

**Modelo Usuario y guard.** Como el enunciado define los campos en español, el
modelo sobrescribe `getAuthPassword()` para indicar al guard que la clave cifrada
reside en la columna `clave` y no en la columna `password` que Laravel usa por
convención.

**Autorización por middleware.** El grupo de rutas del CRUD de proyectos está
protegido con el middleware `auth`: un visitante sin sesión es redirigido a
`/login`. El middleware propio `SoloInvitados` hace lo inverso sobre las rutas de
autenticación.

**Protección adicional.** Todos los formularios incluyen el token `@csrf`. Tras
registrar o iniciar sesión se ejecuta `session()->regenerate()` para prevenir
ataques de session fixation, y al cerrar sesión se invalida la sesión y se
regenera el token.

---

## Rutas de la interfaz web

| Método | URI | Acción | Middleware |
| --- | --- | --- | --- |
| GET | `/registro` | `AuthController@mostrarRegistro` | SoloInvitados |
| POST | `/registro` | `AuthController@registrar` | SoloInvitados |
| GET | `/login` | `AuthController@mostrarLogin` | SoloInvitados |
| POST | `/login` | `AuthController@iniciarSesion` | SoloInvitados |
| POST | `/logout` | `AuthController@cerrarSesion` | auth |
| GET | `/proyectos` | `ProyectoController@index` | auth |
| POST | `/proyectos` | `ProyectoController@store` | auth |
| GET | `/proyectos/{id}` | `ProyectoController@show` | auth |
| PUT | `/proyectos/{id}` | `ProyectoController@update` | auth |
| DELETE | `/proyectos/{id}` | `ProyectoController@destroy` | auth |

Rutas de apoyo que entregan los formularios: `/proyectos/crear`,
`/proyectos/{id}/editar`, `/proyectos/{id}/eliminar` y `/proyectos/reiniciar`.

---

## API REST

Todas las peticiones deben enviar la cabecera `Accept: application/json`, y las
que llevan cuerpo, además `Content-Type: application/json`.

| Método | URI | Acción | Éxito | Error |
| --- | --- | --- | --- | --- |
| POST | `/api/proyectos` | `store` | 201 Created | 422 Unprocessable Content |
| GET | `/api/proyectos` | `index` | 200 OK | — |
| GET | `/api/proyectos/{id}` | `show` | 200 OK | 404 Not Found |
| PUT / PATCH | `/api/proyectos/{id}` | `update` | 200 OK | 404 / 422 |
| DELETE | `/api/proyectos/{id}` | `destroy` | 204 No Content | 404 Not Found |

El listado devuelve un arreglo y la consulta individual un objeto. La respuesta
204 no incluye cuerpo, por definición del código.

### Códigos de respuesta

| Código | Significado en este proyecto |
| --- | --- |
| 200 | La consulta o actualización se completó y hay contenido que devolver |
| 201 | Se creó un registro nuevo |
| 204 | La operación se completó y no hay contenido que devolver |
| 404 | El id solicitado no existe en la base de datos |
| 422 | Los datos enviados no superaron la validación |

El 404 se construye de forma explícita en el controlador con `Proyecto::find()`,
en lugar de `findOrFail()`, para garantizar que la respuesta llegue siempre en
JSON y no como página HTML de error. Por la misma razón, los Form Requests
sobrescriben `failedValidation()`.

### Validaciones

Los cinco campos son obligatorios al crear un proyecto. En la actualización
parcial (PATCH) se validan solo los campos presentes en la petición. Cuando la
validación falla, la respuesta trae la lista de errores agrupada por campo y no
se modifica ningún registro.

### Ejemplos con cURL

```bash
# Listar
curl -i http://localhost:8000/api/proyectos -H "Accept: application/json"

# Obtener uno
curl -i http://localhost:8000/api/proyectos/1 -H "Accept: application/json"

# Crear
curl -i -X POST http://localhost:8000/api/proyectos -H "Content-Type: application/json" -H "Accept: application/json" -d "{\"nombre\":\"API de Integracion Contable\",\"fecha_inicio\":\"2026-09-15\",\"estado\":\"Planificado\",\"responsable\":\"Jaime Canto\",\"monto\":12500000}"

# Actualizar por completo
curl -i -X PUT http://localhost:8000/api/proyectos/1 -H "Content-Type: application/json" -H "Accept: application/json" -d "{\"nombre\":\"API v2\",\"fecha_inicio\":\"2026-10-01\",\"estado\":\"En curso\",\"responsable\":\"Jaime Canto\",\"monto\":14000000}"

# Actualizar un solo campo
curl -i -X PATCH http://localhost:8000/api/proyectos/1 -H "Content-Type: application/json" -H "Accept: application/json" -d "{\"estado\":\"Finalizado\"}"

# Eliminar
curl -i -X DELETE http://localhost:8000/api/proyectos/1 -H "Accept: application/json"
```

Las comillas dobles del JSON van escapadas con `\` porque CMD de Windows las
consume. En PowerShell o en Linux la sintaxis es distinta.

También se incluye la colección `Coleccion_Postman_TechSolutions.json`, que puede
importarse en Postman desde el botón *Import*.

---

## Licencia

Trabajo académico de uso educativo.
