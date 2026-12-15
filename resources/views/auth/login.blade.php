<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Iniciar Sesión - ISAIA</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased text-gray-900 bg-gray-50">

    <div class="min-h-screen flex flex-col md:flex-row">
        
        <div class="w-full md:w-[45%] bg-gradient-to-br from-[#8C2BBF] to-[#B548D6] text-white p-8 lg:p-12 flex flex-col justify-between shadow-xl z-10">
            
            <!-- Logo y Nombre -->
            <div class="flex items-center gap-3">
                <img src="{{ asset('img/ISAIA.png') }}" alt="Logo ISAIA" class="h-32 md:h-36 object-contain mix-blend-multiply hover:scale-105 transition-transform">
                <div>
                    <h1 class="text-xl font-bold tracking-wide">ISAIA</h1>
                    <p class="text-[10px] text-purple-100 uppercase tracking-wider opacity-80">Información de Salud Mental Analizada con IA</p>
                </div>
            </div>

            <!-- Contenido Central -->
            <div class="my-12 md:my-0">
                <h2 class="text-3xl lg:text-4xl font-bold mb-4 leading-tight">Inteligencia clínica para la salud mental poblacional</h2>
                <p class="text-purple-100 mb-10 text-sm lg:text-base leading-relaxed">
                    Consulta métricas agregadas por cohorte, reportes generados por IA y alertas de riesgo, en una sola plataforma institucional.
                </p>

                <!-- Atributos -->
                <div class="space-y-6">
                    <div class="flex items-center gap-4">
                        <div class="bg-purple-800/50 p-2.5 rounded-lg">
                            <svg class="w-5 h-5 text-purple-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
                        </div>
                        <span class="font-medium text-sm lg:text-base">Métricas poblacionales</span>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="bg-purple-800/50 p-2.5 rounded-lg">
                            <svg class="w-5 h-5 text-purple-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                        </div>
                        <span class="font-medium text-sm lg:text-base">Reportes con Motor IA</span>
                    </div>
                    <div class="flex items-center gap-4">
                        <div class="bg-purple-800/50 p-2.5 rounded-lg">
                            <svg class="w-5 h-5 text-purple-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                        </div>
                        <span class="font-medium text-sm lg:text-base">Datos anonimizados</span>
                    </div>
                </div>
            </div>

            <!-- Footer Izquierdo -->
            <div class="text-xs text-purple-200 opacity-80 flex justify-between">
                <span>&copy; {{ date('Y') }} Asociación Sofía</span>
                <a href="#" class="hover:text-white transition-colors">Aviso de privacidad</a>
            </div>
        </div>

        <!-- Formulario de Login -->
        <div class="w-full md:w-[55%] flex items-center justify-center p-8 lg:p-12 relative bg-white">
            
            <div class="w-full max-w-md">
                
                <div class="mb-10">
                    <h2 class="text-2xl font-bold text-gray-900 mb-2">Iniciar sesión</h2>
                    <p class="text-sm text-gray-500">Accede con tu cuenta institucional para consultar el panel poblacional.</p>
                </div>

                <!-- Formulario conectado a Laravel Breeze -->
                <form method="POST" action="{{ route('login') }}" class="space-y-6">
                    @csrf

                    <!-- Correo Institucional -->
                    <div>
                        <label for="email" class="block text-sm font-bold text-gray-700 mb-1">Correo institucional</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                            </div>
                            <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                                class="w-full pl-10 pr-4 py-3 rounded-lg border border-gray-200 focus:border-purple-500 focus:ring-4 focus:ring-purple-100 transition-all outline-none @error('email') border-red-500 focus:border-red-500 focus:ring-red-100 @enderror" 
                                placeholder="director@centroclinico.mx">
                        </div>
                        @error('email')
                            <p class="text-red-500 text-xs font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Contraseña -->
                    <div>
                        <label for="password" class="block text-sm font-bold text-gray-700 mb-1">Contraseña</label>
                        <div class="relative">
                            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                            </div>
                            <input type="password" name="password" id="password" required
                                class="w-full pl-10 pr-4 py-3 rounded-lg border border-gray-200 focus:border-purple-500 focus:ring-4 focus:ring-purple-100 transition-all outline-none @error('password') border-red-500 focus:border-red-500 focus:ring-red-100 @enderror" 
                                placeholder="••••••••••••">
                        </div>
                        @error('password')
                            <p class="text-red-500 text-xs font-semibold mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Recordarme y Olvidé Contraseña -->
                    <div class="flex items-center justify-between">
                        <label class="flex items-center cursor-pointer">
                            <input type="checkbox" name="remember" class="w-4 h-4 text-purple-600 border-gray-300 rounded focus:ring-purple-500">
                            <span class="ml-2 text-sm text-gray-600 font-medium">Mantener sesión iniciada</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-sm font-bold text-purple-600 hover:text-purple-800 transition-colors">
                                ¿Olvidaste tu contraseña?
                            </a>
                        @endif
                    </div>

                    <!-- Botón Principal -->
                    <button type="submit" class="w-full bg-[#8C2BBF] hover:bg-[#6F1EA1] text-white font-bold py-3 px-4 rounded-lg transition-colors shadow-md flex justify-center items-center gap-2">
                        Ingresar al panel
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                    </button>

                    <!-- Divisor -->
                    <div class="relative my-8">
                        <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-gray-200"></div></div>
                        <div class="relative flex justify-center text-sm">
                            <span class="px-2 bg-white text-gray-400">o</span>
                        </div>
                    </div>

                    <!-- Botón Secundario (SSO Mockup) 
                    <button type="button" class="w-full bg-white border border-gray-200 hover:bg-gray-50 text-gray-700 font-bold py-3 px-4 rounded-lg transition-colors flex justify-center items-center gap-2">
                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                        Continuar con acceso institucional (SSO)
                    </button>-->

                    <!-- Alerta de Restricción -->
                    <div class="mt-8 bg-purple-50 p-4 rounded-lg border border-purple-100 flex items-start gap-3">
                        <svg class="w-5 h-5 text-purple-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        <p class="text-xs text-purple-800 font-medium leading-relaxed">
                            El acceso está restringido a personal autorizado del centro de investigación CentroGeo.
                        </p>
                    </div>

                </form>
            </div>
        </div>
    </div>

</body>
</html>
