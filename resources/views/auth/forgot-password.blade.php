<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Recuperar Contraseña - ISAIA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-900 bg-gray-100 flex items-center justify-center min-h-screen p-4">

    <div class="w-full max-w-md bg-white rounded-2xl shadow-xl overflow-hidden">
        
        <!-- Cabecera Morada -->
        <div class="bg-gradient-to-r from-[#8C2BBF] to-[#B548D6] p-6 text-center">
            <div class="w-40 h-40 bg-white text-purple-700 font-black text-2xl rounded-xl flex items-center justify-center shadow-sm mx-auto mb-3">
                <img src="{{ asset('img/ISAIA.png') }}" alt="Logo ISAIA" class="h-30 w-30 object-contain">
            </div>
            <h2 class="text-xl font-bold text-white tracking-wide">ISAIA</h2>
        </div>

        <div class="p-8">
            <div class="mb-6 text-sm text-gray-600 leading-relaxed">
                ¿Olvidaste tu contraseña? No hay problema. Ingresa tu correo institucional y te enviaremos un enlace seguro para que puedas elegir una nueva.
            </div>

            <!-- Estatus de sesión (Mensaje de éxito) -->
            @if (session('status'))
                <div class="mb-4 font-medium text-sm text-green-600 bg-green-50 p-3 rounded-lg border border-green-200">
                    {{ session('status') }}
                </div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf

                <!-- Correo Electrónico -->
                <div>
                    <label for="email" class="block text-sm font-bold text-gray-700 mb-1">Correo institucional</label>
                    <input id="email" class="w-full px-4 py-3 rounded-lg border border-gray-200 focus:border-purple-500 focus:ring-4 focus:ring-purple-100 transition-all outline-none @error('email') border-red-500 @enderror" type="email" name="email" value="{{ old('email') }}" required autofocus placeholder="correo@institucion.mx">
                    @error('email')
                        <p class="text-red-500 text-xs font-semibold mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center justify-between mt-8">
                    <a class="text-sm text-purple-600 hover:text-purple-900 font-semibold transition-colors" href="{{ route('login') }}">
                        Volver al Login
                    </a>

                    <button type="submit" class="bg-[#8C2BBF] hover:bg-[#6F1EA1] text-white font-bold py-2.5 px-5 rounded-lg transition-colors shadow-md">
                        Enviar enlace
                    </button>
                </div>
            </form>
        </div>
    </div>
</body>
</html>