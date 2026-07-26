# Sistema de Gestión de Proyectos — Tech Solutions

Evaluación Sumativa Unidad 1 · **Desarrollo de Software Web I (IF204IINF)**
Instituto Profesional San Sebastián · Jaime Antonio Canto Santibáñez

Aplicación web construida con **Laravel** que implementa el patrón **MVC** para
la gestión de proyectos: cinco rutas, cinco acciones de controlador, un modelo
con datos estáticos, cinco vistas Blade y un componente reutilizable que
consume un servicio externo de indicadores económicos (UF del día).

---

## Instalación

Requisitos: PHP 8.2 o superior, Composer.

```bash
# 1. Crear un proyecto Laravel limpio
composer create-project laravel/laravel gestion-proyectos
cd gestion-proyectos

# 2. Copiar dentro del proyecto las carpetas app/, resources/, routes/ y public/
#    de este repositorio, respetando la estructura (sobrescribe routes/web.php)

# 3. Levantar el servidor de desarrollo
php artisan serve
```

Abrir <http://localhost:8000/proyectos>.

No requiere base de datos ni conexión a internet: el modelo trabaja con datos
estáticos y el servicio de UF opera en modo simulado.

---

## Estructura y responsabilidades

| Archivo | Rol en el patrón MVC |
|---|---|
| `routes/web.php` | Define las 5 rutas y las enlaza con el controlador |
| `app/Http/Controllers/ProyectoController.php` | Controlador: lógica de las 5 acciones CRUD |
| `app/Models/Proyecto.php` | Modelo: estructura y datos estáticos |
| `app/Services/IndicadorEconomicoService.php` | Servicio externo simulado (UF) |
| `app/View/Components/ValorUf.php` | Componente reutilizable |
| `resources/views/layouts/plantilla.blade.php` | Plantilla base heredada por las vistas |
| `resources/views/components/valor-uf.blade.php` | Vista del componente |
| `resources/views/proyectos/*.blade.php` | Las 5 vistas de usuario |
| `public/css/estilos.css` | Estilos básicos |

## Rutas

| Método | URI | Acción | Función |
|---|---|---|---|
| GET | `/proyectos` | `index` | Listar todos los proyectos |
| POST | `/proyectos` | `store` | Agregar proyecto |
| DELETE | `/proyectos/{id}` | `destroy` | Eliminar proyecto por su id |
| PUT | `/proyectos/{id}` | `update` | Actualizar proyecto por su id |
| GET | `/proyectos/{id}` | `show` | Obtener un proyecto por su id |

Rutas de apoyo que entregan los formularios: `/proyectos/crear`,
`/proyectos/{id}/editar`, `/proyectos/{id}/eliminar`. La ruta
`/proyectos/reiniciar` restaura los datos iniciales durante la demostración.

## Modelo de datos

| Campo | Tipo | Ejemplo |
|---|---|---|
| `id` | entero | 1 |
| `nombre` | texto | Migración ERP |
| `fecha_inicio` | fecha | 2026-03-10 |
| `estado` | texto | En curso |
| `responsable` | texto | Jaime Canto |
| `monto` | numérico | 18500000 |

---

## Continuidad del proyecto

El diseño anticipa las unidades siguientes sin necesidad de reescribir código:

- **Unidad 2 — Base de datos.** Las claves del arreglo estático coinciden con
  las futuras columnas de la tabla `proyectos`. Al migrar `Proyecto` a Eloquent,
  los controladores y las vistas no requieren cambios.
- **Unidad 3 — Servicios y seguridad.** `IndicadorEconomicoService` ya encapsula
  el consumo externo: basta cambiar la constante `MODO_SIMULADO` a `false` para
  consultar la API real. La autenticación se incorpora mediante middleware sobre
  las rutas ya definidas.

## Licencia

Trabajo académico de uso educativo.
