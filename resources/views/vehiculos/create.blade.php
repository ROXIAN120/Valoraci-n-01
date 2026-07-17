<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Vehículo</title>
    <!-- Usando Tailwind CDN para darle algo de estilo basico -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

    <div class="max-w-2xl mx-auto bg-white p-6 rounded-lg shadow-md">
        <h2 class="text-2xl font-bold mb-6 text-gray-800">Registrar Nuevo Vehículo</h2>

        <!-- Mostrar errores de validacion -->
        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>- {{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('vehiculos.store') }}" method="POST">
            <!-- Token CSRF obligatorio de Laravel -->
            @csrf

            <div class="mb-4">
                <label for="placa" class="block text-gray-700 font-bold mb-2">Placa:</label>
                <input type="text" name="placa" id="placa" value="{{ old('placa') }}" class="w-full border rounded px-3 py-2" placeholder="Ej: 1234ABC" required>
                <!-- Mensaje de error individual -->
                @error('placa') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>

            <div class="mb-4">
                <label for="marca" class="block text-gray-700 font-bold mb-2">Marca:</label>
                <input type="text" name="marca" id="marca" value="{{ old('marca') }}" class="w-full border rounded px-3 py-2" placeholder="Ej: Toyota" required>
            </div>

            <div class="mb-4">
                <label for="modelo" class="block text-gray-700 font-bold mb-2">Modelo:</label>
                <input type="text" name="modelo" id="modelo" value="{{ old('modelo') }}" class="w-full border rounded px-3 py-2" placeholder="Ej: Corolla" required>
            </div>

            <div class="mb-4">
                <label for="anio" class="block text-gray-700 font-bold mb-2">Año:</label>
                <input type="number" name="anio" id="anio" value="{{ old('anio') }}" class="w-full border rounded px-3 py-2" placeholder="Ej: 2020" required>
            </div>

            <div class="mb-6">
                <label for="color" class="block text-gray-700 font-bold mb-2">Color:</label>
                <input type="text" name="color" id="color" value="{{ old('color') }}" class="w-full border rounded px-3 py-2" placeholder="Ej: Rojo" required>
            </div>

            <div class="flex justify-between">
                <a href="{{ route('vehiculos.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">Volver al listado</a>
                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    Guardar Vehículo
                </button>
            </div>
        </form>
    </div>

</body>
</html>
