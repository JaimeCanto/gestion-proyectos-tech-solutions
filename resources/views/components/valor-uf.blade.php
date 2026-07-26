{{-- Componente reutilizable: valor de la UF entregado por el servicio externo --}}
<div class="tarjeta-uf">
    <span class="tarjeta-uf__titulo">{{ $datos['codigo'] }} del dia &middot; {{ $datos['fecha'] }}</span>
    <strong class="tarjeta-uf__valor">${{ number_format($datos['valor'], 2, ',', '.') }}</strong>
    <small class="tarjeta-uf__origen">Fuente: {{ $datos['origen'] }}</small>
</div>
