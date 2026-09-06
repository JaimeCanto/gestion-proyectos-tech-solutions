<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ActualizarProyectoRequest;
use App\Http\Requests\GuardarProyectoRequest;
use App\Http\Resources\ProyectoResource;
use App\Models\Proyecto;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

/**
 * Controlador de la API REST de proyectos - Caso Tech Solutions (Unidad 3).
 *
 * Expone las operaciones CRUD sobre el modelo Proyecto devolviendo JSON y el
 * codigo de estado HTTP que corresponde a cada operacion:
 *
 *   POST   /api/proyectos        201 Created
 *   GET    /api/proyectos        200 OK      (arreglo vacio si no hay datos)
 *   GET    /api/proyectos/{id}   200 OK   |  404 Not Found
 *   PUT    /api/proyectos/{id}   200 OK   |  404 Not Found
 *   PATCH  /api/proyectos/{id}   200 OK   |  404 Not Found
 *   DELETE /api/proyectos/{id}   204 No Content | 404 Not Found
 *
 * Nota sobre el 404: se utiliza Proyecto::find() y se construye la respuesta
 * a mano en lugar de findOrFail(). findOrFail lanza una excepcion cuya
 * representacion depende de las cabeceras de la peticion, de modo que un
 * cliente que no envie "Accept: application/json" recibiria una pagina HTML
 * de error. Resolviendolo aqui, el 404 siempre se devuelve como JSON.
 *
 * Nota sobre el cuerpo de las respuestas: se retorna el recurso plano, sin
 * envolverlo en una estructura del tipo {code, message, data}. El enunciado
 * pide que la respuesta "incluya todos los campos" y que el listado vacio sea
 * "un arreglo vacio", condiciones que se cumplen literalmente de esta forma.
 */
class ProyectoApiController extends Controller
{
    /**
     * 2. Listar todos los proyectos.
     *
     * Devuelve siempre un arreglo: con los proyectos existentes o vacio ([])
     * cuando la tabla no tiene registros. Nunca retorna null ni 404.
     *
     * Acepta filtros opcionales por query string (estado, responsable, nombre)
     * que no alteran la forma de la respuesta.
     */
    public function index(Request $request): JsonResponse
    {
        $consulta = Proyecto::query();

        if ($request->filled('estado')) {
            $consulta->where('estado', $request->input('estado'));
        }

        if ($request->filled('responsable')) {
            $consulta->where('responsable', 'like', '%' . $request->input('responsable') . '%');
        }

        if ($request->filled('nombre')) {
            $consulta->where('nombre', 'like', '%' . $request->input('nombre') . '%');
        }

        $proyectos = $consulta->orderBy('id')->get();

        return response()->json(
            ProyectoResource::collection($proyectos),
            Response::HTTP_OK                      // 200
        );
    }

    /**
     * 1. Crear un proyecto.
     *
     * La validacion se resuelve en GuardarProyectoRequest, que exige todos los
     * campos. Si falla, la respuesta es 422 con el detalle de los errores.
     */
    public function store(GuardarProyectoRequest $request): JsonResponse
    {
        $proyecto = Proyecto::create($request->validated());

        return response()->json(
            new ProyectoResource($proyecto),
            Response::HTTP_CREATED                 // 201
        );
    }

    /**
     * 3. Obtener un proyecto por su id.
     */
    public function show(int $id): JsonResponse
    {
        $proyecto = Proyecto::find($id);

        if ($proyecto === null) {
            return $this->noEncontrado($id);       // 404
        }

        return response()->json(
            new ProyectoResource($proyecto),
            Response::HTTP_OK                      // 200
        );
    }

    /**
     * 4. Actualizar un proyecto por su id.
     *
     * Admite PUT (reemplazo completo, exige todos los campos) y PATCH
     * (actualizacion parcial). La distincion se resuelve en
     * ActualizarProyectoRequest segun el metodo HTTP de la peticion.
     */
    public function update(ActualizarProyectoRequest $request, int $id): JsonResponse
    {
        $proyecto = Proyecto::find($id);

        if ($proyecto === null) {
            return $this->noEncontrado($id);       // 404
        }

        $proyecto->update($request->validated());

        // fresh() recarga el registro desde la base de datos para que la
        // respuesta refleje exactamente lo almacenado, incluido updated_at.
        return response()->json(
            new ProyectoResource($proyecto->fresh()),
            Response::HTTP_OK                      // 200
        );
    }

    /**
     * 5. Eliminar un proyecto por su id.
     *
     * Un 204 no lleva cuerpo por definicion del protocolo HTTP, por lo que se
     * usa noContent() y no un json() vacio.
     */
    public function destroy(string $id): Response|JsonResponse
    {
        $proyecto = Proyecto::find($id);

        if ($proyecto === null) {
            return $this->noEncontrado($id);       // 404
        }

        $proyecto->delete();

        return response()->noContent();            // 204
    }

    /**
     * Respuesta 404 unificada para los tres metodos que reciben un id.
     */
    protected function noEncontrado(int $id): JsonResponse
    {
        return response()->json([
            'message' => 'No existe un proyecto con el id ' . $id . '.',
        ], Response::HTTP_NOT_FOUND);              // 404
    }
}
