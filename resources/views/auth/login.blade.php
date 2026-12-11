@extends('layouts.app')

@section('titulo', 'Entrar')

@section('contenido')
    <h1>Iniciar sesión</h1>

    <form class="form-card" method="post" action="{{ route('login.entrar') }}">
        @csrf
        <label for="email">Correo</label>
        <input type="email" id="email" name="email" value="{{ old('email') }}" required>
        @error('email')
            <p class="flash flash-error">{{ $message }}</p>
        @enderror

        <label for="password">Contraseña</label>
        <input type="password" id="password" name="password" required>

        <button type="submit">Entrar</button>
    </form>
@endsection
