@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex items-center mb-6">
        <a href="{{ route('personas.index') }}" class="text-indigo-600 hover:text-indigo-800 transition duration-150 ease-in-out font-medium mr-4">
            ← Volver al Listado
        </a>
    </div>

    <h1 class="text-4xl font-extrabold text-gray-800 mb-8">
        Editar Persona: {{ $persona->nombre }} {{ $persona->apellido }}
    </h1>

    <!-- Tarjeta del Formulario -->
    <div class="bg-white shadow-xl rounded-xl p-6 sm:p-8 max-w-lg mx-auto">
        
        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-400 text-red-700 p-4 rounded-md mb-6" role="alert">
                <p class="font-bold mb-2">¡Ups! Hay algunos problemas con tu entrada:</p>
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('personas.update', $persona->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <!-- Campo Nombre -->
                <div>
                    <label for="nombre" class="block text-sm font-medium text-gray-700 mb-1">
                        Nombre
                    </label>
                    <input 
                        type="text" 
                        name="nombre" 
                        id="nombre" 
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 transition duration-150"
                        placeholder="Ej: Juan"
                        value="{{ old('nombre', $persona->nombre) }}" 
                        required>
                </div>

                <!-- Campo Apellido -->
                <div>
                    <label for="apellido" class="block text-sm font-medium text-gray-700 mb-1">
                        Apellido
                    </label>
                    <input 
                        type="text" 
                        name="apellido" 
                        id="apellido" 
                        class="mt-1 block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 transition duration-150"
                        placeholder="Ej: Pérez"
                        value="{{ old('apellido', $persona->apellido) }}" 
                        required>
                </div>
            </div>

            <!-- Botón de Actualizar -->
            <div class="mt-8">
                <button type="submit" class="w-full flex justify-center py-3 px-4 border border-transparent rounded-lg shadow-sm text-lg font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition duration-300 ease-in-out transform hover:scale-[1.01]">
                    Actualizar Persona
                </button>
            </div>
        </form>
    </div>
</div>
@endsection