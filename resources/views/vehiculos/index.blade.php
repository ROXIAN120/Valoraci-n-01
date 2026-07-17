<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Listado de Vehículos</title>
    <!-- Usando Tailwind CDN para el examen -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-8">

    <div class="max-w-4xl mx-auto bg-white p-6 rounded-lg shadow-md">
        
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-2xl font-bold text-gray-800">Lista de Vehículos Registrados</h2>
            <a href="{{ route('vehiculos.create') }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                + Nuevo Vehículo
            </a>
        </div>

        <!-- Mensaje de exito cuando se crea, edita o elimina -->
        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="overflow-x-auto">
            <table class="min-w-full bg-white border border-gray-200">
                <thead class="bg-gray-800 text-white">
                    <tr>
                        <th class="py-3 px-4 uppercase font-semibold text-sm text-left">Placa</th>
                        <th class="py-3 px-4 uppercase font-semibold text-sm text-left">Marca</th>
                        <th class="py-3 px-4 uppercase font-semibold text-sm text-left">Modelo</th>
                        <th class="py-3 px-4 uppercase font-semibold text-sm text-left">Año</th>
                        <th class="py-3 px-4 uppercase font-semibold text-sm text-left">Color</th>
                        <th class="py-3 px-4 uppercase font-semibold text-sm text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700">
                    <!-- Uso de forelse como pide el examen (es mejor que foreach porque maneja si esta vacio) -->
                    @forelse ($vehiculos as $vehiculo)
                        <tr class="border-b hover:bg-gray-50">
                            <td class="py-3 px-4 font-bold">{{ $vehiculo->placa }}</td>
                            <td class="py-3 px-4">{{ $vehiculo->marca }}</td>
                            <td class="py-3 px-4">{{ $vehiculo->modelo }}</td>
                            <td class="py-3 px-4">{{ $vehiculo->anio }}</td>
                            <td class="py-3 px-4">{{ $vehiculo->color }}</td>
                            <td class="py-3 px-4 flex justify-center space-x-2">
                                
                                <!-- Boton Editar (Actualizar) -->
                                <a href="{{ route('vehiculos.edit', $vehiculo->id) }}" class="bg-yellow-500 hover:bg-yellow-600 text-white py-1 px-3 rounded text-sm">
                                    Actualizar
                                </a>

                                <!-- Boton Eliminar con Formulario (Porque DELETE requiere form) -->
                                <form action="{{ route('vehiculos.destroy', $vehiculo->id) }}" method="POST" onsubmit="return confirm('¿Seguro que deseas eliminar este vehículo?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="bg-red-500 hover:bg-red-700 text-white py-1 px-3 rounded text-sm">
                                        Eliminar
                                    </button>
                                </form>

                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-4 px-4 text-center text-gray-500">
                                No hay vehículos registrados todavía. ¡Haz clic en Nuevo Vehículo!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>

</body>
</html>
