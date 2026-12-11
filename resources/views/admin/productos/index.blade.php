@extends('layouts.app')

@section('titulo', 'Productos')

@section('contenido')
    <h1>Gestión de productos</h1>
    <p><a class="button" href="{{ route('admin.productos.create') }}">Nuevo producto</a></p>

    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th class="num">Precio</th>
                <th class="num">Stock</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($productos as $producto)
                <tr>
                    <td>{{ $producto->nombre }}</td>
                    <td class="num">{{ $producto->precioFormateado() }}</td>
                    <td class="num">{{ $producto->stock }}</td>
                    <td>
                        <a href="{{ route('admin.productos.edit', $producto->id) }}">Editar</a>
                        <form method="post"
                              action="{{ route('admin.productos.destroy', $producto->id) }}"
                              style="display:inline"
                              onsubmit="return confirm('¿Seguro?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="secondary">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
