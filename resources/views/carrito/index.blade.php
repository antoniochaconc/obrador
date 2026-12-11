@extends('layouts.app')

@section('titulo', 'Carrito')

@section('contenido')
    <h1>Tu carrito</h1>

    @if (count($lineas) === 0)
        <p>El carrito está vacío. <a href="{{ route('catalogo') }}">Volver al catálogo</a></p>
    @else
        <table>
            <thead>
                <tr>
                    <th>Producto</th>
                    <th class="num">Cantidad</th>
                    <th class="num">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($lineas as $linea)
                    <tr>
                        <td>{{ $linea['producto']->nombre }}</td>
                        <td class="num">{{ $linea['cantidad'] }}</td>
                        <td class="num">{{ number_format($linea['subtotal'], 2, ',', '.') }} €</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="2">Total</td>
                    <td class="num">{{ number_format($total, 2, ',', '.') }} €</td>
                </tr>
            </tfoot>
        </table>

        <form method="post" action="{{ route('carrito.vaciar') }}">
            @csrf
            <button type="submit" class="secondary">Vaciar carrito</button>
        </form>
    @endif
@endsection
