@extends('layouts.app')

@section('titulo', 'Agotados')

@section('contenido')
    <h1>Productos agotados</h1>

    <ul>
        @forelse ($productos as $producto)
            <li>{{ $producto->nombre }} ({{ $producto->categoria }})</li>
        @empty
            <li>¡Hoy no se ha agotado nada!</li>
        @endforelse
    </ul>
@endsection
