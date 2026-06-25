<!DOCTYPE html>
<html>
<head>
    <title>Prueba de Conexión - Pollos</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 p-10">
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow">
        <h1 class="text-2xl font-bold mb-5 text-orange-600">Categorías en la Base de Datos</h1>
        
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-200">
                    <th class="border p-2">ID</th>
                    <th class="border p-2">Descripción</th>
                </tr>
            </thead>
            <tbody>
                @forelse($categorias as $cat)
                    <tr>
                        <td class="border p-2 text-center">{{ $cat->idcategoria }}</td>
                        <td class="border p-2">{{ $cat->descripcion }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="2" class="text-center p-4">No hay datos en la tabla Categoria.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        
        <div class="mt-5">
            <a href="/" class="text-blue-500 underline">Volver al inicio</a>
        </div>
    </div>
</body>
</html>