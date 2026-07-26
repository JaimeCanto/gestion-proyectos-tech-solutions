<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Throwable;

/**
 * Servicio que simula el consumo de un servicio externo de indicadores
 * economicos para obtener el valor de la UF del dia.
 *
 * Unidad 1: opera en modo SIMULADO, sin dependencia de red, de manera que la
 * aplicacion sea reproducible en cualquier equipo de evaluacion.
 * Unidad 3: basta con cambiar self::MODO_SIMULADO a false para que consuma la
 * API real; ni el controlador ni el componente Blade requieren modificacion.
 */
class IndicadorEconomicoService
{
    /** Alterna entre respuesta simulada y consumo real de la API. */
    protected const MODO_SIMULADO = true;

    /** Endpoint publico de indicadores economicos (uso en Unidad 3). */
    protected const ENDPOINT_UF = 'https://mindicador.cl/api/uf';

    /** Valor de referencia usado por la simulacion. */
    protected const VALOR_SIMULADO = 39872.55;

    /**
     * Obtiene el valor de la UF del dia.
     *
     * @return array{codigo:string, fecha:string, valor:float, origen:string}
     */
    public function obtenerValorUfDelDia(): array
    {
        if (self::MODO_SIMULADO) {
            return $this->respuestaSimulada();
        }

        try {
            $respuesta = Http::timeout(5)->get(self::ENDPOINT_UF);

            if ($respuesta->successful()) {
                $serie = $respuesta->json('serie.0');

                return [
                    'codigo' => 'UF',
                    'fecha'  => date('d-m-Y', strtotime($serie['fecha'])),
                    'valor'  => (float) $serie['valor'],
                    'origen' => 'API mindicador.cl',
                ];
            }
        } catch (Throwable $error) {
            // Ante cualquier falla del servicio externo se aplica el valor
            // de respaldo, evitando que la aplicacion se interrumpa.
            report($error);
        }

        return $this->respuestaSimulada();
    }

    /** Respuesta de respaldo con la misma estructura del servicio real. */
    protected function respuestaSimulada(): array
    {
        return [
            'codigo' => 'UF',
            'fecha'  => date('d-m-Y'),
            'valor'  => self::VALOR_SIMULADO,
            'origen' => 'Servicio simulado',
        ];
    }
}
