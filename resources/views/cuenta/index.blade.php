@extends('layouts.app')

@section('titulo', 'Mi cuenta')

@section('contenido')
    <h1>Mi cuenta</h1>
    <p><strong>Nombre:</strong> {{ $usuario['nombre'] }}</p>
    <p><strong>Correo:</strong> {{ $usuario['email'] }}</p>
    <p><strong>Rol:</strong> <span class="badge">{{ $usuario['rol'] }}</span></p>
@endsection
