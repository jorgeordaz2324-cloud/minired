{{-- resources/views/auth/login.blade.php --}}
@extends('layouts.app')

@section('titulo', 'Iniciar sesión')

@section('contenido')
    <div class="mx-auto mt-10 max-w-sm rounded-lg border border-gray-200 bg-white p-6">
        <h2 class="mb-4 text-xl font-bold">Iniciar sesión en MiniRed</h2>

        @error('email')
            <p class="mb-3 text-sm text-red-600">{{ $message }}</p>
        @enderror

        <form method="POST" action="{{ route('login') }}" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-medium">Correo electrónico</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                    class="mt-1 w-full rounded border border-gray-300 px-3 py-2">
            </div>

            <div>
                <label for="password" class="block text-sm font-medium">Contraseña</label>
                <input type="password" id="password" name="password" required
                    class="mt-1 w-full rounded border border-gray-300 px-3 py-2">
            </div>

            <label class="flex items-center gap-2 text-sm">
                <input type="checkbox" name="remember"> Recordarme
            </label>

            <button type="submit" class="w-full rounded bg-blue-600 py-2 text-white">Entrar</button>
        </form>

        <p class="mt-4 text-sm">¿No tienes cuenta? <a href="{{ route('register') }}" class="text-blue-600">Regístrate</a></p>
    </div>
@endsection
