<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 print:hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex justify-between h-20 items-center">
            
            <!-- Identidad SIAVIDASAM -->
            <div class="flex items-center">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3 group">
                    
                        <img src="{{ asset('img/ISAIA.png') }}" alt="Logo ISAIA" class="h-24 md:h-28 object-contain mix-blend-multiply hover:scale-105 transition-transform">
                
                    <div class="hidden sm:block">
                        <h1 class="text-xl font-bold text-purple-700 tracking-wide leading-none">ISAIA</h1>
                        <p class="text-[9px] text-gray-600 mt-1 uppercase tracking-wider font-medium">
                            Información de Salud Mental Analizada con IA
                        </p>
                    </div>
                </a>
            </div>

            <!-- Logos Institucionales -->
            <div class="hidden md:flex items-center justify-center flex-1 mx-8 space-x-10 space-y-2">
                <img src="{{ asset('img/centrogeo.png') }}" alt="CentroGeo" class="h-14 md:h-16 object-contain mix-blend-multiply hover:scale-105 transition-transform">
        
                <img src="{{ asset('img/sofia.png') }}" alt="Asociación Sofia" class="h-14 md:h-16 object-contain hover:scale-105 transition-transform">
        
                <img src="{{ asset('img/geoint.png') }}" alt="GeoInt" class="h-16 md:h-20 object-contain mix-blend-multiply hover:scale-105 transition-transform">
            </div>

            <!-- Menú del Perfil -->
            <div class="hidden sm:flex sm:items-center">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Perfil') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Cerrar Sesión') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>
        
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>

        </div>
    </div>
</nav>
