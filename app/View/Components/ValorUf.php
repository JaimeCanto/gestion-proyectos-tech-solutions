<?php

namespace App\View\Components;

use App\Services\IndicadorEconomicoService;
use Illuminate\View\Component;
use Illuminate\View\View;

/**
 * Componente reutilizable que muestra el valor de la UF del dia.
 *
 * Puede invocarse desde cualquier vista con <x-valor-uf /> y, opcionalmente,
 * recibir el arreglo ya consultado por el controlador mediante
 * <x-valor-uf :datos="$uf" /> para evitar una segunda llamada al servicio.
 */
class ValorUf extends Component
{
    public array $datos;

    public function __construct(?array $datos = null, ?IndicadorEconomicoService $servicio = null)
    {
        $this->datos = $datos
            ?? ($servicio ?? app(IndicadorEconomicoService::class))->obtenerValorUfDelDia();
    }

    public function render(): View
    {
        return view('components.valor-uf');
    }
}
