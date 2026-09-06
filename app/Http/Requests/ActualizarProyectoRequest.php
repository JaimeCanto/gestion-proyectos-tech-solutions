<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Response;

/**
 * Reglas de validacion para actualizar un proyecto.
 *
 * La misma clase atiende PUT y PATCH, que semanticamente son distintos:
 *
 *   PUT   reemplaza el recurso completo, por lo que exige todos los campos.
 *   PATCH aplica una modificacion parcial, por lo que valida unicamente los
 *         campos presentes en la peticion mediante la regla "sometimes".
 */
class ActualizarProyectoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        // En PATCH cada campo se valida solo si viene incluido.
        $presencia = $this->isMethod('patch') ? 'sometimes' : 'required';

        return [
            'nombre'       => [$presencia, 'string', 'max:80'],
            'fecha_inicio' => [$presencia, 'date'],
            'estado'       => [$presencia, 'string', 'max:30'],
            'responsable'  => [$presencia, 'string', 'max:60'],
            'monto'        => [$presencia, 'numeric', 'min:0'],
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

    /** Devuelve los errores de validacion como JSON con codigo 422. */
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
