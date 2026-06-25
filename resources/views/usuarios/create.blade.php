<x-app-layout>
    <x-slot name="header">
        {{ __('Registrar Nuevo Usuario / Personal') }}
    </x-slot>

    <div class="max-w-4xl mx-auto bg-white p-8 rounded-xl shadow-sm border border-gray-100 mt-6">
        
        <!-- Mostrar errores de validación -->
        @if ($errors->any())
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded shadow-sm">
                <p class="font-bold">Por favor corrige los siguientes errores:</p>
                <ul class="list-disc pl-5 mt-2 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Mostrar errores de base de datos -->
        @if (session('error'))
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded shadow-sm">
                <p class="font-bold">Error del Sistema:</p>
                <p class="text-sm mt-1">{{ session('error') }}</p>
            </div>
        @endif

        <form action="{{ route('usuarios.store') }}" method="POST">
            @csrf
            
            <h3 class="text-lg font-bold text-gray-800 border-b pb-2 mb-4">1. Datos Personales</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Nombre(s) <span class="text-red-500">*</span></label>
                    <input type="text" name="Nombre" value="{{ old('Nombre') }}" class="w-full border-gray-300 rounded-md shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Apellido Paterno <span class="text-red-500">*</span></label>
                    <input type="text" name="paterno" value="{{ old('paterno') }}" class="w-full border-gray-300 rounded-md shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Apellido Materno</label>
                    <input type="text" name="materno" value="{{ old('materno') }}" class="w-full border-gray-300 rounded-md shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Teléfono / Celular</label>
                    <input type="text" name="Telefono" value="{{ old('Telefono') }}" class="w-full border-gray-300 rounded-md shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200">
                </div>
            </div>

            <h3 class="text-lg font-bold text-gray-800 border-b pb-2 mb-4">2. Datos de Acceso y Sistema</h3>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Email (Usuario) <span class="text-red-500">*</span></label>
                    <input type="email" name="email" value="{{ old('email') }}" class="w-full border-gray-300 rounded-md shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200" required>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Contraseña <span class="text-red-500">*</span></label>
                    <input type="password" name="password" class="w-full border-gray-300 rounded-md shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200" required minlength="8">
                    <span class="text-xs text-gray-500">Mínimo 8 caracteres.</span>
                </div>
                <div class="col-span-1 md:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-1">Rol / Perfil de Acceso <span class="text-red-500">*</span></label>
                    <div class="flex gap-4">
                        <select name="rol" id="rol_select" class="w-1/2 border-gray-300 rounded-md shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200" required onchange="document.getElementById('perfil_container').style.display = this.value === 'Usuario' ? 'block' : 'none';">
                            <option value="">-- Seleccionar Tipo --</option>
                            <option value="Admin" {{ old('rol') == 'Admin' ? 'selected' : '' }}>Administrador (Acceso Total)</option>
                            <option value="Usuario" {{ old('rol') == 'Usuario' ? 'selected' : '' }}>Usuario con Perfil</option>
                        </select>
                        
                        <div id="perfil_container" class="w-1/2" style="display: {{ old('rol') == 'Usuario' ? 'block' : 'none' }};">
                            <select name="idperfil" class="w-full border-gray-300 rounded-md shadow-sm focus:border-orange-500 focus:ring focus:ring-orange-200">
                                <option value="">-- Seleccionar Perfil --</option>
                                @foreach($perfiles as $perfil)
                                    <option value="{{ $perfil->idperfil }}" {{ old('idperfil') == $perfil->idperfil ? 'selected' : '' }}>
                                        {{ $perfil->nombre }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-4 mt-6 border-t pt-6">
                <a href="{{ route('usuarios.index') }}" class="px-6 py-2 bg-gray-100 text-gray-700 rounded-lg font-bold hover:bg-gray-200 transition">Cancelar</a>
                <button type="submit" class="px-6 py-2 bg-orange-600 text-white rounded-lg font-bold hover:bg-orange-700 transition shadow-sm">
                    💾 Guardar Usuario
                </button>
            </div>
        </form>
    </div>
</x-app-layout>