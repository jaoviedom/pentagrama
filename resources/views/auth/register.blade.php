<x-layouts.app title="Registro de Tutor - Pentagrama">
    <div class="min-h-screen flex items-center justify-center p-4">
        <div class="w-full max-w-md">
            <!-- Logo o Título -->
            <div class="text-center mb-8">
                <h1 class="text-5xl font-bold text-transparent bg-clip-text bg-gradient-to-r from-purple-600 to-pink-600 mb-2">
                    🎵 Exploradores del Pentagrama
                </h1>
                <p class="text-gray-600 text-lg">Registro de Tutor</p>
            </div>

            <!-- Tarjeta de Registro -->
            <div class="bg-white rounded-3xl shadow-2xl p-8 border-4 border-purple-200">
                <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Crear cuenta de tutor</h2>

                @if ($errors->any())
                    <div class="mb-4 p-4 bg-red-100 border-2 border-red-300 rounded-xl">
                        <ul class="text-red-700 text-sm font-semibold space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('register') }}" class="space-y-5">
                    @csrf

                    <!-- Nombre Completo -->
                    <div>
                        <label for="nombre_completo" class="block text-sm font-bold text-gray-700 mb-2">
                            ✨ Nombre Completo
                        </label>
                        <input
                            type="text"
                            id="nombre_completo"
                            name="nombre_completo"
                            value="{{ old('nombre_completo') }}"
                            required
                            autofocus
                            class="w-full px-4 py-3 border-2 border-purple-300 rounded-xl focus:outline-none focus:ring-4 focus:ring-purple-200 focus:border-purple-500 transition-all text-lg"
                            placeholder="Ej. María García"
                        >
                    </div>

                    <!-- Username -->
                    <div>
                        <label for="username" class="block text-sm font-bold text-gray-700 mb-2">
                            👤 Nombre de Usuario
                        </label>
                        <input
                            type="text"
                            id="username"
                            name="username"
                            value="{{ old('username') }}"
                            required
                            class="w-full px-4 py-3 border-2 border-purple-300 rounded-xl focus:outline-none focus:ring-4 focus:ring-purple-200 focus:border-purple-500 transition-all text-lg"
                            placeholder="Solo letras, números, - y _"
                        >
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-bold text-gray-700 mb-2">
                            🔒 Contraseña
                        </label>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            required
                            minlength="8"
                            class="w-full px-4 py-3 border-2 border-purple-300 rounded-xl focus:outline-none focus:ring-4 focus:ring-purple-200 focus:border-purple-500 transition-all text-lg"
                            placeholder="Mínimo 8 caracteres"
                        >
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-bold text-gray-700 mb-2">
                            🔒 Confirmar Contraseña
                        </label>
                        <input
                            type="password"
                            id="password_confirmation"
                            name="password_confirmation"
                            required
                            minlength="8"
                            class="w-full px-4 py-3 border-2 border-purple-300 rounded-xl focus:outline-none focus:ring-4 focus:ring-purple-200 focus:border-purple-500 transition-all text-lg"
                            placeholder="Repite tu contraseña"
                        >
                    </div>

                    <!-- Submit Button -->
                    <button
                        type="submit"
                        class="w-full bg-gradient-to-r from-purple-500 to-pink-500 text-white font-bold py-4 px-6 rounded-xl hover:from-purple-600 hover:to-pink-600 transform hover:scale-105 transition-all duration-200 shadow-lg text-lg"
                    >
                        🚀 Registrarme
                    </button>
                </form>

                <p class="text-center text-sm text-gray-600 mt-6">
                    ¿Ya tienes cuenta?
                    <a href="{{ route('login') }}" class="font-bold text-purple-600 hover:text-purple-800 underline">
                        Inicia sesión aquí
                    </a>
                </p>
            </div>

            <!-- Footer -->
            <p class="text-center text-gray-500 text-sm mt-6">
                Diseñado para el aprendizaje infantil 🌟
            </p>
        </div>
    </div>
</x-layouts.app>
