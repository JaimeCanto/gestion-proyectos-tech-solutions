<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Modelo Proyecto - Caso Tech Solutions.
 *
 * MODIFICADO EN LA UNIDAD 2. En la Unidad 1 este modelo operaba sobre un
 * arreglo estatico conservado en sesion. Ahora extiende Eloquent y persiste
 * en la tabla "proyectos" de MySQL.
 *
 * Las claves del arreglo original coincidian con las columnas de la tabla,
 * por lo que las vistas Blade de la Unidad 1 no requirieron cambios: Eloquent
 * implementa ArrayAccess y $proyecto['nombre'] sigue siendo valido.
 */
class Proyecto extends Model
{
    /** Tabla asociada al modelo. */
    protected $table = 'proyectos';

    /** Campos asignables masivamente. */
    protected $fillable = [
        'nombre',
        'fecha_inicio',
        'estado',
        'responsable',
        'monto',
        'created_by',
    ];

    /** Conversion automatica de tipos al leer y escribir. */
    protected $casts = [
        'fecha_inicio' => 'date',
        'monto'        => 'decimal:2',
    ];

    /**
     * Relacion inversa: el proyecto pertenece al usuario que lo creo.
     * Permite acceder a $proyecto->creador->nombre desde las vistas.
     */
    public function creador(): BelongsTo
    {
        return $this->belongsTo(Usuario::class, 'created_by');
    }

    /**
     * Datos estaticos iniciales del caso de estudio. Se conservan aqui para
     * alimentar el seeder y la utilidad de restauracion de la demostracion.
     */
    public static array $datosIniciales = [
        [
            'nombre'       => 'Migracion ERP',
            'fecha_inicio' => '2026-03-10',
            'estado'       => 'En curso',
            'responsable'  => 'Jaime Canto',
            'monto'        => 18500000,
        ],
        [
            'nombre'       => 'Portal de Clientes',
            'fecha_inicio' => '2026-04-01',
            'estado'       => 'Planificado',
            'responsable'  => 'Rodrigo Araya',
            'monto'        => 9200000,
        ],
        [
            'nombre'       => 'App Movil de Terreno',
            'fecha_inicio' => '2026-02-17',
            'estado'       => 'Finalizado',
            'responsable'  => 'Nicolas Munoz',
            'monto'        => 27400000,
        ],
    ];

    /**
     * Restaura los datos estaticos iniciales en la base de datos.
     * Utilidad de demostracion: vacia la tabla y vuelve a insertarlos
     * atribuyendolos al usuario indicado.
     */
    public static function reiniciar(?int $idUsuario = null): void
    {
        static::query()->delete();

        foreach (static::$datosIniciales as $datos) {
            static::create($datos + ['created_by' => $idUsuario]);
        }
    }
}
