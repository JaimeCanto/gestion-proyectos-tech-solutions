<?php

namespace App\Http\Controllers;

use App\Models\Proyecto;
use App\Services\IndicadorEconomicoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

/**
 * Controlador de recurso para la gestion de proyectos de Tech Solutions.
 *
 * MODIFICADO EN LA UNIDAD 2: las operaciones que antes recorrian un arreglo
 * estatico ahora se resuelven con Eloquent (all, findOrFail, create, update,
 * delete). La firma de los metodos y las vistas retornadas no cambiaron.
 *
 * Todas las rutas que apuntan a este controlador estan protegidas por el
 * middleware "auth" declarado en routes/web.php, de modo que Auth::id()
 * siempre tiene valor al momento de registrar created_by.
 */
class ProyectoController extends Controller
{
    /** Servicio externo inyectado por el contenedor de dependencias. */
    public function __construct(
        protected IndicadorEconomicoService $indicadores
    ) {
    }

    /** Controlador para obtener los proyectos (listado completo). */
    public function index()
    {
        return view('proyectos.index', [
            // with('creador') evita el problema N+1 al mostrar quien creo cada proyecto.
            'proyectos' => Proyecto::with('creador')->orderBy('id')->get(),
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

        // El proyecto queda asociado al usuario autenticado.
        $datos['created_by'] = Auth::id();

        $proyecto = Proyecto::create($datos);

        return redirect()
            ->route('proyectos.show', $proyecto->id)
            ->with('mensaje', 'El proyecto se creo correctamente.');
    }

    /** Controlador para obtener un proyecto por id. */
    public function show(int $id)
    {
        return view('proyectos.show', [
            'proyecto' => Proyecto::with('creador')->findOrFail($id),
            'uf'       => $this->indicadores->obtenerValorUfDelDia(),
        ]);
    }

    /** Entrega el formulario de edicion. */
    public function edit(int $id)
    {
        return view('proyectos.edit', [
            'proyecto' => Proyecto::findOrFail($id),
            'estados'  => $this->estadosDisponibles(),
            'uf'       => $this->indicadores->obtenerValorUfDelDia(),
        ]);
    }

    /** Controlador para actualizar un proyecto por id. */
    public function update(Request $request, int $id)
    {
        $proyecto = Proyecto::findOrFail($id);

        $proyecto->update($this->validarProyecto($request));

        return redirect()
            ->route('proyectos.show', $proyecto->id)
            ->with('mensaje', 'El proyecto se actualizo correctamente.');
    }

    /** Entrega la vista de confirmacion de eliminacion. */
    public function confirmar(int $id)
    {
        return view('proyectos.delete', [
            'proyecto' => Proyecto::findOrFail($id),
            'uf'       => $this->indicadores->obtenerValorUfDelDia(),
        ]);
    }

    /** Controlador para eliminar un proyecto por id. */
    public function destroy(int $id)
    {
        Proyecto::findOrFail($id)->delete();

        return redirect()
            ->route('proyectos.index')
            ->with('mensaje', 'El proyecto se elimino correctamente.');
    }

    /** Restaura los datos estaticos iniciales (utilidad de demostracion). */
    public function reiniciar()
    {
        Proyecto::reiniciar(Auth::id());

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
