@extends('layouts.app')

@section('titulo', 'Nuevo producto')

@section('contenido')
    <h1>Nuevo producto</h1>

    <form class="form-card" method="post" action="{{ route('admin.productos.store') }}">
        @csrf

        <label for="nombre">Nombre</label>
        <input type="text" id="nombre" name="nombre" value="{{ old('nombre') }}" required>
        @error('nombre') <p class="flash flash-error">{{ $message }}</p> @enderror

        <label for="categoria">Categoría</label>
        <input type="text" id="categoria" name="categoria" value="{{ old('categoria') }}" required>
        @error('categoria') <p class="flash flash-error">{{ $message }}</p> @enderror

        <label for="precio">Precio</label>
        <input type="number" id="precio" name="precio" value="{{ old('precio') }}" min="0" max="999.99" step="0.01" required>
        @error('precio') <p class="flash flash-error">{{ $message }}</p> @enderror

        <label for="stock">Stock</label>
        <input type="number" id="stock" name="stock" value="{{ old('stock') }}" min="0" required>
        @error('stock') <p class="flash flash-error">{{ $message }}</p> @enderror

        <label for="peso_g">Peso (g)</label>
        <input type="number" id="peso_g" name="peso_g" value="{{ old('peso_g') }}" min="1" required>
        @error('peso_g') <p class="flash flash-error">{{ $message }}</p> @enderror

        <button type="submit">Crear producto</button>
    </form>
@endsection
