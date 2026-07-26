<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Services\IndicadorEconomicoService;
use Illuminate\Http\Request;

/**
 * Controlador de recurso para la gestion de proyectos de Tech Solutions.
 *
 * Actua como intermediario entre el modelo y las vistas: recibe la solicitud
 * HTTP entregada por el enrutador, ejecuta la logica correspondiente sobre el
 * modelo y determina que vista se retorna al usuario.
 */
class ProyectoController extends Controller
{
    /**
     * Servicio externo inyectado por el contenedor de dependencias de Laravel.
     * Al depender de la clase y no de una instancia concreta, en la Unidad 3
     * puede reemplazarse por un cliente HTTP real sin tocar el controlador.
     */
    public function __construct(
        protected IndicadorEconomicoService $indicadores
    ) {
    }

    /** Controlador para obtener los proyectos (listado completo). */
    public function index()
    {
        return view('proyectos.index', [
            'proyectos' => Proyecto::todos(),
            'uf'        => $this->indicadores->obtenerValorUfDelDia(),
        ]);
    }

    /** Entrega el formulario de creacion. */
    public function create()
    {
        return view('proyectos.create', [
            'estados' => $this->estadosDisponibles(),
            'uf'      => $this->indicadores->obtenerValorUfDelDia(),
        ]);
    }

    /** Controlador para crear un proyecto. */
    public function store(Request $request)
    {
        $datos = $this->validarProyecto($request);

        $proyecto = Proyecto::crear($datos);

        return redirect()
            ->route('proyectos.show', $proyecto['id'])
            ->with('mensaje', 'El proyecto se creo correctamente.');
    }

    /** Controlador para obtener un proyecto por id. */
    public function show(int $id)
    {
        $proyecto = Proyecto::buscarPorId($id);

        abort_if($proyecto === null, 404, 'El proyecto solicitado no existe.');

        return view('proyectos.show', [
            'proyecto' => $proyecto,
            'uf'       => $this->indicadores->obtenerValorUfDelDia(),
        ]);
    }

    /** Entrega el formulario de edicion. */
    public function edit(int $id)
    {
        $proyecto = Proyecto::buscarPorId($id);

        abort_if($proyecto === null, 404, 'El proyecto solicitado no existe.');

        return view('proyectos.edit', [
            'proyecto' => $proyecto,
            'estados'  => $this->estadosDisponibles(),
            'uf'       => $this->indicadores->obtenerValorUfDelDia(),
        ]);
    }

    /** Controlador para actualizar un proyecto por id. */
    public function update(Request $request, int $id)
    {
        $datos = $this->validarProyecto($request);

        $proyecto = Proyecto::actualizar($id, $datos);

        abort_if($proyecto === null, 404, 'El proyecto solicitado no existe.');

        return redirect()
            ->route('proyectos.show', $id)
            ->with('mensaje', 'El proyecto se actualizo correctamente.');
    }

    /** Entrega la vista de confirmacion de eliminacion. */
    public function confirmar(int $id)
    {
        $proyecto = Proyecto::buscarPorId($id);

        abort_if($proyecto === null, 404, 'El proyecto solicitado no existe.');

        return view('proyectos.delete', [
            'proyecto' => $proyecto,
            'uf'       => $this->indicadores->obtenerValorUfDelDia(),
        ]);
    }

    /** Controlador para eliminar un proyecto por id. */
    public function destroy(int $id)
    {
        abort_unless(Proyecto::eliminar($id), 404, 'El proyecto solicitado no existe.');

        return redirect()
            ->route('proyectos.index')
            ->with('mensaje', 'El proyecto se elimino correctamente.');
    }

    /** Restaura los datos estaticos iniciales (utilidad de demostracion). */
    public function reiniciar()
    {
        Proyecto::reiniciar();

        return redirect()
            ->route('proyectos.index')
            ->with('mensaje', 'Se restauraron los datos iniciales.');
    }

    /** Reglas de validacion compartidas por crear y actualizar. */
    protected function validarProyecto(Request $request): array
    {
        return $request->validate([
            'nombre'       => ['required', 'string', 'max:80'],
            'fecha_inicio' => ['required', 'date'],
            'estado'       => ['required', 'string', 'max:30'],
            'responsable'  => ['required', 'string', 'max:60'],
            'monto'        => ['required', 'numeric', 'min:0'],
        ], [
            'required' => 'El campo :attribute es obligatorio.',
            'numeric'  => 'El campo :attribute debe ser un valor numerico.',
            'date'     => 'El campo :attribute debe ser una fecha valida.',
        ]);
    }

    /** Estados posibles de un proyecto. */
    protected function estadosDisponibles(): array
    {
        return ['Planificado', 'En curso', 'Suspendido', 'Finalizado'];
    }
}
