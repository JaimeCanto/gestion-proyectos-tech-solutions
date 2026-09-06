<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Response;

/**
 * Reglas de validacion para crear un proyecto (POST /api/proyectos).
 *
 * El enunciado exige que todos los campos sean requeridos y no esten vacios,
 * por lo que cada regla comienza con "required".
 *
 * created_by queda como campo opcional: es la llave foranea hacia usuarios y
 * no forma parte de los datos de negocio que el cliente describe. Cuando se
 * envia, debe corresponder a un usuario existente.
 */
class GuardarProyectoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre'       => ['required', 'string', 'max:80'],
            'fecha_inicio' => ['required', 'date'],
            'estado'       => ['required', 'string', 'max:30'],
            'responsable'  => ['required', 'string', 'max:60'],
            'monto'        => ['required', 'numeric', 'min:0'],
            'created_by'   => ['nullable', 'integer', 'exists:usuarios,id'],
        ];
    }

    public function messages(): array
    {
        return [
            'required' => 'El campo :attribute es obligatorio.',
            'numeric'  => 'El campo :attribute debe ser un valor numerico.',
            'date'     => 'El campo :attribute debe ser una fecha valida.',
            'exists'   => 'El usuario indicado en created_by no existe.',
        ];
    }

    /**
     * Fuerza que los errores de validacion se devuelvan siempre como JSON.
     *
     * Por defecto Laravel decide entre JSON y redireccion segun las cabeceras
     * de la peticion; sobrescribiendo este metodo, un cliente que olvide
     * enviar "Accept: application/json" recibe igualmente un 422 en JSON.
     */
    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            response()->json([
                'message' => 'Los datos enviados no superaron la validacion.',
                'errors'  => $validator->errors(),
            ], Response::HTTP_UNPROCESSABLE_ENTITY)   // 422
        );
    }
}
