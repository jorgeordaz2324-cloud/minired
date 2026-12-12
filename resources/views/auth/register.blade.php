@extends('layouts.app')

@section('titulo', 'Crear cuenta')

@section('contenido')
    <div class="mx-auto mt-10 max-w-sm rounded-lg border border-gray-200 bg-white p-6">
        <h1 class="mb-4 text-xl font-bold">Crear cuenta</h1>

        <form action="{{ route('register') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium">Nombre</label>
                <input type="text" name="name" id="name" value="{{ old('name') }}"
                    class="mt-1 w-full rounded border border-gray-300 px-3 py-2">
                @error('name') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="email" class="block text-sm font-medium">Correo electrónico</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}"
                    class="mt-1 w-full rounded border border-gray-300 px-3 py-2">
                @error('email') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-medium">Contraseña</label>
                <input type="password" name="password" id="password"
                    class="mt-1 w-full rounded border border-gray-300 px-3 py-2">
                @error('password') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-sm font-medium">Repite la contraseña</label>
                <input type="password" name="password_confirmation" id="password_confirmation"
                    class="mt-1 w-full rounded border border-gray-300 px-3 py-2">
            </div>

            <div>
                <label for="bio" class="block text-sm font-medium">Biografía (opcional)</label>
                <textarea name="bio" id="bio" rows="3"
                    class="mt-1 w-full rounded border border-gray-300 px-3 py-2">{{ old('bio') }}</textarea>
                @error('bio') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
            </div>

            <div>
                <label for="avatar" class="block text-sm font-medium">Foto de perfil (opcional)</label>
                <input type="file" name="avatar" id="avatar" class="mt-1 block text-sm">
                @error('avatar') <span class="text-sm text-red-600">{{ $message }}</span> @enderror
            </div>

            <button type="submit" class="w-full rounded bg-blue-600 py-2 text-white">Registrarme</button>
        </form>

        <p class="mt-4 text-sm">¿Ya tienes cuenta? <a href="{{ route('login') }}" class="text-blue-600">Inicia sesión</a></p>
    </div>
@endsection
