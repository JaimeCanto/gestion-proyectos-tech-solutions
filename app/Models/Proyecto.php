<?php

namespace App\Models;

use Illuminate\Support\Facades\Session;

/**
 * Modelo Proyecto - Caso Tech Solutions.
 *
 * En esta Unidad 1 el modelo opera sobre DATOS ESTATICOS, tal como lo exige
 * el requerimiento. La coleccion inicial se define en $datosIniciales y se
 * mantiene en la sesion durante la navegacion, de modo que las operaciones
 * de crear, actualizar y eliminar sean visibles en las vistas.
 *
 * En la Unidad 2 este mismo modelo puede extender Eloquent y persistir en
 * base de datos sin modificar controladores ni vistas, ya que las claves
 * coinciden con las futuras columnas de la tabla "proyectos".
 */
class Proyecto
{
    /** Clave con que la coleccion se conserva en la sesion. */
    public const CLAVE_SESION = 'coleccion_proyectos';

    /** Datos estaticos iniciales requeridos por el caso de estudio. */
    public static array $datosIniciales = [
        [
            'id'           => 1,
            'nombre'       => 'Migracion ERP',
            'fecha_inicio' => '2026-03-10',
            'estado'       => 'En curso',
            'responsable'  => 'Jaime Canto',
            'monto'        => 18500000,
        ],
        [
            'id'           => 2,
            'nombre'       => 'Portal de Clientes',
            'fecha_inicio' => '2026-04-01',
            'estado'       => 'Planificado',
            'responsable'  => 'Rodrigo Araya',
            'monto'        => 9200000,
        ],
        [
            'id'           => 3,
            'nombre'       => 'App Movil de Terreno',
            'fecha_inicio' => '2026-02-17',
            'estado'       => 'Finalizado',
            'responsable'  => 'Nicolas Munoz',
            'monto'        => 27400000,
        ],
    ];

    /** Devuelve todos los proyectos. */
    public static function todos(): array
    {
        if (! Session::has(self::CLAVE_SESION)) {
            Session::put(self::CLAVE_SESION, self::$datosIniciales);
        }

        return Session::get(self::CLAVE_SESION);
    }

    /** Busca un proyecto por su id. Retorna null si no existe. */
    public static function buscarPorId(int $id): ?array
    {
        foreach (self::todos() as $proyecto) {
            if ((int) $proyecto['id'] === $id) {
                return $proyecto;
            }
        }

        return null;
    }

    /** Agrega un proyecto a la coleccion y retorna el registro creado. */
    public static function crear(array $datos): array
    {
        $proyectos = self::todos();

        $datos['id'] = self::siguienteId($proyectos);
        $proyectos[] = $datos;

        self::guardarColeccion($proyectos);

        return $datos;
    }

    /** Actualiza un proyecto existente. Retorna null si no existe. */
    public static function actualizar(int $id, array $datos): ?array
    {
        $proyectos = self::todos();

        foreach ($proyectos as $indice => $proyecto) {
            if ((int) $proyecto['id'] === $id) {
                $proyectos[$indice] = array_merge($proyecto, $datos);
                self::guardarColeccion($proyectos);

                return $proyectos[$indice];
            }
        }

        return null;
    }

    /** Elimina un proyecto. Retorna true si se elimino. */
    public static function eliminar(int $id): bool
    {
        $proyectos = self::todos();
        $restantes = array_filter(
            $proyectos,
            fn (array $proyecto) => (int) $proyecto['id'] !== $id
        );

        if (count($restantes) === count($proyectos)) {
            return false;
        }

        self::guardarColeccion($restantes);

        return true;
    }

    /** Restaura los datos estaticos iniciales. */
    public static function reiniciar(): void
    {
        self::guardarColeccion(self::$datosIniciales);
    }

    /** Persiste la coleccion reindexando las claves. */
    protected static function guardarColeccion(array $proyectos): void
    {
        Session::put(self::CLAVE_SESION, array_values($proyectos));
    }

    /** Calcula el siguiente identificador disponible. */
    protected static function siguienteId(array $proyectos): int
    {
        if (empty($proyectos)) {
            return 1;
        }

        return max(array_column($proyectos, 'id')) + 1;
    }
}
