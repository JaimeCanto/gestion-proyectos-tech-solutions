<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * Transforma un modelo Proyecto en la representacion JSON de la API.
 *
 * Concentrar aqui la forma de la respuesta garantiza que las cinco
 * operaciones devuelvan exactamente los mismos campos, tal como exige el
 * enunciado ("la respuesta debe incluir todos los campos").
 *
 * Se normalizan dos tipos que de otro modo saldrian en un formato incomodo
 * para un cliente: la fecha (que Eloquent entrega como objeto Carbon) y el
 * monto (que el cast decimal:2 entrega como cadena de texto).
 */
class ProyectoResource extends JsonResource
{
    /**
     * public static $wrap = null desactiva la envoltura "data" que Laravel
     * agrega por defecto, de modo que el listado sea un arreglo plano y el
     * detalle un objeto plano.
     */
    public static $wrap = null;

    public function toArray(Request $request): array
    {
        return [
            'id'           => $this->id,
            'nombre'       => $this->nombre,
            'fecha_inicio' => $this->fecha_inicio?->format('Y-m-d'),
            'estado'       => $this->estado,
            'responsable'  => $this->responsable,
            'monto'        => (float) $this->monto,
            'created_by'   => $this->created_by,
            'created_at'   => $this->created_at?->toIso8601String(),
            'updated_at'   => $this->updated_at?->toIso8601String(),
        ];
    }
}
