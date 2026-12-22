@extends('layouts.app')

@section('contenido')
<div class="min-h-screen bg-gray-50 p-4 lg:p-8 font-sans">

@php
    $nombresGrupos = [
        'salud' => 'Trabajadores de la Salud (SNTSS)',
        'psicologia' => 'Estudiantes de Psicología (PSICO)',
        'meridanas' => 'Grupo del Club Rotario (MERIDANAS)',
    ];

    $nombresPeriodos = [
        'all' => 'Todos los registros (Histórico)',
        'b1' => 'Bimestre 1 (Ene - Feb)',
        'b2' => 'Bimestre 2 (Mar - Abr)',
        'b3' => 'Bimestre 3 (May - Jun)',
        'b4' => 'Bimestre 4 (Jul - Ago)',
        'b5' => 'Bimestre 5 (Sep - Oct)',
        'b6' => 'Bimestre 6 (Nov - Dic)',
    ];

    $grupoActual = $nombresGrupos[request('grupo_poblacional')] ?? strtoupper(request('grupo_poblacional', 'General'));
    $periodoActual = $nombresPeriodos[request('periodo', 'all')] ?? 'Histórico';
    $aniosSelector = collect($anios_disponibles ?? [])
        ->push((int) date('Y'))
        ->when(request()->filled('anio'), fn ($c) => $c->push((int) request('anio')))
        ->unique()
        ->sortDesc()
        ->values();
    $anioActual = request('anio') ?: 'Todos los años';
@endphp

<!-- Encabezado exclusivo para impresión / PDF -->
<div class="solo-impresion mb-6 pb-4 border-b-2 border-purple-700">
    <!-- Logos institucionales -->
    <div class="flex items-center justify-between mb-4">
        <div class="flex items-center gap-2">
            <img src="{{ asset('img/ISAIA.png') }}" alt="Logo ISAIA" class="h-10 w-10 object-contain">
            <div>
                <span class="text-base font-bold text-purple-700 block leading-none">ISAIA</span>
                <span class="text-[9px] text-gray-500 uppercase">Información de Salud Mental Analizada con IA</span>
            </div>
        </div>

        <div class="flex items-center gap-5">
            <img src="{{ asset('img/centrogeo.png') }}" alt="CentroGeo" class="h-10 object-contain">
            <img src="{{ asset('img/sofia.png') }}" alt="Asociación Sofia" class="h-10 object-contain">
            <img src="{{ asset('img/geoint.png') }}" alt="GeoInt" class="h-12 object-contain">
        </div>
    </div>

    <!-- Datos del reporte -->
    <div class="bg-purple-50 border border-purple-200 rounded-lg px-4 py-2.5 flex justify-between items-center text-xs text-gray-700">
        <div>
            <span class="text-purple-700 font-bold uppercase tracking-wider">Grupo Poblacional:</span>
            <strong class="text-gray-900 ml-1">{{ $grupoActual }}</strong>
        </div>
        <div>
            <span class="text-purple-700 font-bold uppercase tracking-wider">Período:</span>
            <strong class="text-gray-900 ml-1">{{ $periodoActual }}</strong>
            <span class="text-gray-400 mx-1">·</span>
            <strong class="text-gray-900">{{ $anioActual }}</strong>
        </div>
        <div>
            <span class="text-purple-700 font-bold uppercase tracking-wider">Fecha:</span>
            <strong class="text-gray-900 ml-1">{{ now()->format('d/m/Y') }}</strong>
        </div>
    </div>
</div>
    
    <!-- Encabezado -->
    <div class="mb-6 flex justify-between items-end print:hidden">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Panorama de salud mental poblacional</h1>
            <p class="text-sm text-gray-500 mt-1">· Sin datos individuales de usuarios · Sistema Inteligente ISAIA</p>
        </div>
    </div>

    <!-- Panel de Filtros y Acción -->
    <form id = "formFiltros" action="{{ route('dashboard') }}" method="GET" class="bg-purple-600 rounded-xl p-6 mb-8 shadow-md flex flex-col md:flex-row items-end gap-4 print:hidden">
        
        <!-- Grupo Poblacional -->
        <div class="flex-1 w-full">
            <label class="block text-xs font-bold text-purple-200 mb-2 uppercase tracking-wider">Grupo Poblacional</label>
            <select name="grupo_poblacional" class="w-full bg-white text-gray-800 rounded-lg px-4 py-3 border-0 focus:ring-4 focus:ring-purple-300 outline-none transition-all cursor-pointer font-medium">
                <option value="salud" {{ request('grupo_poblacional') == 'salud' ? 'selected' : '' }}>Trabajadores de la Salud (sntss)</option>
                <option value="psicologia" {{ request('grupo_poblacional') == 'psicologia' ? 'selected' : '' }}>Estudiantes de Psicología (psico)</option>
                <option value="meridanas" {{ request('grupo_poblacional') == 'meridanas' ? 'selected' : '' }}>Grupo del Club Rotario (meridanas)</option>
            </select>
        </div>

        <!-- Filtro para el Período de Evaluación -->
        <div class="flex-1 w-full">
            <label class="block text-xs font-bold text-purple-200 mb-2 uppercase tracking-wider">Período de Evaluación</label>
            <select name="periodo" class="w-full bg-white text-gray-800 rounded-lg px-4 py-3 border-0 focus:ring-4 focus:ring-purple-300 outline-none transition-all cursor-pointer font-medium">
                <option value="all" {{ request('periodo', 'all') == 'all' ? 'selected' : '' }}>Todos los registros (Histórico)</option>
                <option value="b1" {{ request('periodo') == 'b1' ? 'selected' : '' }}>Bimestre 1 (Ene - Feb)</option>
                <option value="b2" {{ request('periodo') == 'b2' ? 'selected' : '' }}>Bimestre 2 (Mar - Abr)</option>
                <option value="b3" {{ request('periodo') == 'b3' ? 'selected' : '' }}>Bimestre 3 (May - Jun)</option>
                <option value="b4" {{ request('periodo') == 'b4' ? 'selected' : '' }}>Bimestre 4 (Jul - Ago)</option>
                <option value="b5" {{ request('periodo') == 'b5' ? 'selected' : '' }}>Bimestre 5 (Sep - Oct)</option>
                <option value="b6" {{ request('periodo') == 'b6' ? 'selected' : '' }}>Bimestre 6 (Nov - Dic)</option>
            </select>
        </div>

        <!-- Filtro por año -->
        <div class="w-full md:w-36 md:flex-none">
            <label class="block text-xs font-bold text-purple-200 mb-2 uppercase tracking-wider">Año</label>
            <select name="anio" class="w-full bg-white text-gray-800 rounded-lg px-4 py-3 border-0 focus:ring-4 focus:ring-purple-300 outline-none transition-all cursor-pointer font-medium">
                <option value="">Todos los años</option>
                @foreach ($aniosSelector as $anio)
                    <option value="{{ $anio }}" {{ (string) request('anio') === (string) $anio ? 'selected' : '' }}>{{ $anio }}</option>
                @endforeach
            </select>
        </div>

        <!-- Instrumentos -->
        <div class="flex-1 w-full hidden md:block">
            <label class="block text-xs font-bold text-purple-200 mb-2 uppercase tracking-wider">Instrumentos Evaluados</label>
            <select disabled class="w-full bg-purple-500 text-purple-100 rounded-lg px-4 py-3 border-0 outline-none cursor-not-allowed font-medium opacity-80">
                <option>GAD-7, PHQ-9, ASQ, ASSIST</option>
            </select>
        </div>

<!-- resources/views/dashboard.blade.php -->        
        <!-- Botón para Exportar Reporte -->
    @if($reporte_ia)
        <div class="w-full md:w-auto">
            <button type="button" onclick="window.print()" class="w-full md:w-auto bg-transparent border border-purple-300 text-white hover:bg-purple-500 transition-colors font-medium rounded-lg px-6 py-3 flex justify-center items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                Exportar reporte
            </button>
        </div>
    @endif
    </form>

    @if($reporte_ia)
        <!-- TARJETAS DE KPIs -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            
            <!-- Muestra Total Evaluada -->
            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 flex flex-col justify-between hover:shadow-md transition-shadow">
                <div class="flex items-center gap-2 text-purple-600 font-bold mb-4 text-sm uppercase tracking-wide">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    Muestra total evaluada
                </div>
                <div class="flex items-baseline gap-2">
                    <span class="text-4xl font-black text-gray-900">{{ $muestra_total ?? 0 }}</span>
                    <span class="text-sm font-medium text-gray-500">usuarios</span>
                </div>
                <div class="text-xs text-gray-400 mt-2 font-medium">Tamizajes completos (100%)</div>
            </div>

            <!-- Casos de Atención Prioritaria -->
            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 flex flex-col justify-between hover:shadow-md transition-shadow">
                <div class="flex items-center gap-2 text-orange-500 font-bold mb-4 text-sm uppercase tracking-wide">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    Casos de atención prioritaria
                </div>
                <div class="flex justify-between items-end">
                    <div>
                        <div class="flex items-baseline gap-2">
                            <!-- Suma de alertas de GAD, PHQ y ASQ -->
                            <span class="text-4xl font-black text-gray-900">{{ $casos_prioritarios ?? 0 }}</span>
                            <span class="text-sm font-medium text-gray-500">casos</span>
                        </div>
                    </div>
                    <span class="bg-orange-50 text-orange-700 text-xs font-bold px-3 py-1 rounded-full border border-orange-100">Requiere seguimiento</span>
                </div>
            </div>

            <!-- Riesgo Suicida Inminente -->
            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 flex flex-col justify-between hover:shadow-md transition-shadow">
                <div class="flex items-center gap-2 text-red-500 font-bold mb-4 text-sm uppercase tracking-wide">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                    Riesgo Suicida Inminente (ASQ)
                </div>
                <div class="flex justify-between items-end">
                    <div>
                        <div class="flex items-baseline gap-2">
                            <span class="text-4xl font-black text-gray-900">{{ $riesgo_suicida ?? 0 }}</span>
                            <span class="text-sm font-medium text-gray-500">casos</span>
                        </div>
                    </div>
                    <span class="bg-red-50 text-red-600 text-xs font-bold px-3 py-1 rounded-full border border-red-100">Crítico</span>
                </div>
            </div>

        </div>

        <!-- REPORTE CLÍNICO POBLACIONAL -->
        <div class="bg-purple-50/50 rounded-2xl p-8 border border-purple-100 shadow-sm relative overflow-hidden">
            <div class="absolute top-0 right-0 -mr-16 -mt-16 w-64 h-64 rounded-full bg-purple-100/50 blur-3xl pointer-events-none"></div>
            
            <div class="relative z-10">
                <div class="flex items-center gap-3 mb-8 border-b border-purple-200/60 pb-4">
                    <div class="bg-purple-600 p-2 rounded-lg text-white">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"></path></svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">Reporte Poblacional</h2>
                        <p class="text-xs font-medium text-purple-600">Generado por Motor IA Groq · Análisis Multivariable</p>
                    </div>
                </div>
                <span class="bg-purple-100 text-purple-700 text-xs font-bold px-3 py-1 rounded-full">Análisis automático</span>

                <div class="prose max-w-none text-gray-800 space-y-6 leading-relaxed text-[15px] prose-strong:text-purple-900 prose-strong:font-bold">
                    {!! $reporte_ia !!}
                </div>

                <!-- Footer del reporte: Disclaimer y botón de regenerar abajo a la derecha -->
                <div class="flex flex-col md:flex-row justify-between items-center pt-6 border-t border-purple-200/60 mt-4 gap-4">
                    <div class="flex items-center gap-2 text-xs text-gray-500">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        Análisis orientativo basado en porcentajes de riesgo agregados. No sustituye el juicio clínico profesional.
                    </div>
                    <div class="flex items-center gap-4 print:hidden">
                        <!-- Botón de REGENERAR conectado al formulario de arriba -->
                        <button type="submit" form="formFiltros" id="btnRegenerar" class="bg-purple-700 hover:bg-purple-800 text-white transition-all font-bold rounded-lg px-6 py-2 shadow-sm text-sm flex items-center gap-2">
                            <svg id="iconLoadingReg" class="w-4 h-4 animate-spin hidden" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span id="textRegenerar">Regenerar análisis</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>

    @else
        <!-- Botón de Generar centrado -->
        <div class="bg-white border-2 border-dashed border-gray-200 p-16 rounded-2xl flex flex-col items-center justify-center text-center">
            <div class="bg-purple-50 p-4 rounded-full mb-6">
                <svg class="w-12 h-12 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path></svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Módulo Analítico en Espera</h3>
            <p class="text-gray-500 max-w-md mb-8">Seleccione un grupo poblacional en los filtros superiores para iniciar la inferencia clínica cruzada con Inteligencia Artificial.</p>
            
            <!-- Botón de Generar Reporte -->
            <button type="submit" form="formFiltros" id="btnGenerar" class="bg-purple-600 text-white hover:bg-purple-700 hover:scale-105 transition-all font-bold rounded-lg px-8 py-3 flex justify-center items-center gap-2 shadow-md">
                <svg id="iconNormalGen" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>

                <svg id="iconLoadingGen" class="w-5 h-5 animate-spin hidden" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>

                <span id="textGenerar">Generar Reporte IA</span>
            </button>
        </div>
    @endif

    <!-- GRÁFICAS GAD-7 y PHQ-9 -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-8">
            
            <!-- TARJETA GAD-7 (Ansiedad) -->
            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Ansiedad <span class="text-xs bg-purple-100 text-purple-700 px-2 py-1 rounded font-bold ml-1">GAD-7</span></h3>
                        <p class="text-xs text-gray-500 mt-1">Distribución por nivel de severidad · n = {{ $muestra_total }}</p>
                    </div>
                </div>
                
                <div class="flex flex-col md:flex-row items-center gap-8">
                    <!-- Gráfica de Anillo (Canvas) -->
                    <div class="relative w-40 h-40 flex-shrink-0">
                        <canvas id="chartGAD7"></canvas>
                        <!-- Texto central del Anillo -->
                        <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                            <span class="text-2xl font-black text-gray-900">{{ $grafica_gad7['alerta_pct'] ?? 0 }}%</span>
                            <span class="text-[10px] text-gray-500 uppercase tracking-widest">mod-severo</span>
                        </div>
                    </div>
                    
                    <!-- Barras de Desglose -->
                    <div class="flex-1 w-full space-y-4">
                        @php
                            $labels = ['Mínimo', 'Leve', 'Moderado', 'Severo'];
                            $colors = ['bg-purple-200', 'bg-purple-400', 'bg-purple-700', 'bg-purple-900'];

                            $labelsPhq = ['Mínimo', 'Leve', 'Moderado', 'Moderadamente severo', 'Severo'];
                            $colorsPhq = ['bg-purple-200', 'bg-purple-400', 'bg-purple-600', 'bg-purple-800', 'bg-purple-950'];
                        @endphp
                        @foreach($labels as $index => $label)
                            <div>
                                <div class="flex justify-between text-xs mb-1">
                                    <div class="flex items-center gap-2 font-semibold text-gray-700">
                                        <div class="w-3 h-3 rounded-sm {{ $colors[$index] }}"></div>
                                        {{ $label }}
                                    </div>
                                    <div class="text-gray-500">
                                        <span class="font-medium mr-2">{{ $grafica_gad7['cantidades'][$index] ?? 0 }} pers.</span>
                                        <span class="font-bold text-gray-900">{{ $grafica_gad7['porcentajes'][$index] ?? 0 }}%</span>
                                    </div>
                                </div>
                                <div class="w-full bg-gray-100 rounded-full h-1.5">
                                    <div class="{{ $colors[$index] }} h-1.5 rounded-full" style="width: {{ $grafica_gad7['porcentajes'][$index] ?? 0 }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- TARJETA PHQ-9 (Depresión) -->
            <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-200">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 class="text-lg font-bold text-gray-900">Depresión <span class="text-xs bg-purple-100 text-purple-700 px-2 py-1 rounded font-bold ml-1">PHQ-9</span></h3>
                        <p class="text-xs text-gray-500 mt-1">Distribución por nivel de severidad · n = {{ $muestra_total }}</p>
                    </div>
                </div>
                
                <div class="flex flex-col md:flex-row items-center gap-8">
                    <!-- Gráfica de Anillo (Canvas) -->
                    <div class="relative w-40 h-40 flex-shrink-0">
                        <canvas id="chartPHQ9"></canvas>
                        <!-- Texto central del Anillo -->
                        <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                            <span class="text-2xl font-black text-gray-900">{{ $grafica_phq9['alerta_pct'] ?? 0 }}%</span>
                            <span class="text-[10px] text-gray-500 uppercase tracking-widest">mod-severo</span>
                        </div>
                    </div>
                    
                    <!-- Barras de Desglose -->
                    <div class="flex-1 w-full space-y-4">
                        @foreach($labelsPhq as $index => $label)
                            <div>
                                <div class="flex justify-between text-xs mb-1">
                                    <div class="flex items-center gap-2 font-semibold text-gray-700">
                                        <div class="w-3 h-3 rounded-sm {{ $colorsPhq[$index] }}"></div>
                                        {{ $label }}
                                    </div>
                                    <div class="text-gray-500">
                                        <span class="font-medium mr-2">{{ $grafica_phq9['cantidades'][$index] ?? 0 }} pers.</span>
                                        <span class="font-bold text-gray-900">{{ $grafica_phq9['porcentajes'][$index] ?? 0 }}%</span>
                                    </div>
                                </div>
                                <div class="w-full bg-gray-100 rounded-full h-1.5">
                                    <div class="{{ $colorsPhq[$index] }} h-1.5 rounded-full" style="width: {{ $grafica_phq9['porcentajes'][$index] ?? 0 }}%"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>

        <!-- MATRIZ DE RIESGOS CRÍTICOS -->
        <div class="bg-white rounded-xl shadow-sm border border-gray-200 mb-8 overflow-hidden">
            <div class="p-6 border-b border-gray-100 flex justify-between items-center">
                <div>
                    <h3 class="text-lg font-bold text-gray-900">Matriz de riesgos críticos</h3>
                    <p class="text-xs text-gray-500 mt-1">Riesgo suicida (ASQ) y consumo de sustancias (ASSIST) · n = {{ $muestra_total }} · Frecuencias agregadas</p>
                </div>
                <div class="hidden md:flex print:hidden bg-gray-100 p-1 rounded-full text-xs font-semibold text-gray-500" id="tabsMatriz">
                    <button type="button" class="tab-btn bg-purple-600 text-white px-4 py-1.5 rounded-full shadow-sm cursor-pointer transition-colors outline-none" data-target="Todos">Todos</button>
                    <button type="button" class="tab-btn px-4 py-1.5 hover:text-gray-900 rounded-full cursor-pointer transition-colors outline-none" data-target="ASQ">ASQ</button>
                    <button type="button" class="tab-btn px-4 py-1.5 hover:text-gray-900 rounded-full cursor-pointer transition-colors outline-none" data-target="ASSIST">ASSIST</button>
                </div>
            </div>

            <!-- Tabla -->
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50/50 text-[11px] uppercase tracking-wider text-gray-500 font-bold border-b border-gray-100">
                            <th class="py-4 px-6 font-semibold">Instrumento</th>
                            <th class="py-4 px-6 font-semibold">Indicador</th>
                            <th class="py-4 px-6 font-semibold">Nivel de Riesgo</th>
                            <th class="py-4 px-6 font-semibold">Casos</th>
                            <th class="py-4 px-6 font-semibold">% de la muestra</th>
                            <th class="py-4 px-6 font-semibold">Acción Sugerida</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm">
                        @foreach($matriz_riesgos as $fila)
                            @php
                                // Lógica para asignar colores según el riesgo
                                $isCritical = in_array($fila['nivel'], ['Inminente', 'Alto']);
                                $rowClass = $isCritical ? 'bg-red-50/60 border-l-4 border-red-500' : 'border-l-4 border-transparent border-b border-gray-50';
                                
                                // Colores del badge
                                $badgeColor = match($fila['nivel']) {
                                    'Inminente', 'Alto' => 'bg-red-600 text-white',
                                    'Moderado' => 'bg-orange-100 text-orange-800 border-orange-200 border',
                                    'Bajo' => 'bg-green-100 text-green-800 border-green-200 border',
                                    'Nulo', 'Sin riesgo' => 'bg-gray-100 text-gray-700 border-gray-200 border',
                                    default => 'bg-gray-100 text-gray-800'
                                };

                                // Punto de color dentro del badge (solo para los que no son fondo sólido rojo)
                                $dotColor = match($fila['nivel']) {
                                    'Moderado' => 'bg-orange-500',
                                    'Bajo' => 'bg-green-500',
                                    'Nulo', 'Sin riesgo' => 'bg-gray-400',
                                    default => 'hidden'
                                };
                            @endphp

                            <tr class="matriz-row hover:bg-gray-50 transition-colors {{ $rowClass }}" data-tipo="{{ str_contains($fila['instrumento'], 'ASQ') ? 'ASQ' : 'ASSIST' }}">
                                <td class="py-4 px-6 font-bold text-gray-900">{{ $fila['instrumento'] }}</td>
                                <td class="py-4 px-6 text-gray-600 font-medium">{{ $fila['indicador'] }}</td>
                                <td class="py-4 px-6">
                                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold {{ $badgeColor }}">
                                        @if(!$isCritical)
                                            <span class="w-1.5 h-1.5 rounded-full {{ $dotColor }}"></span>
                                        @endif
                                        {{ $fila['nivel'] }}
                                    </span>
                                </td>
                                <td class="py-4 px-6 font-black text-gray-900">{{ $fila['casos'] }}</td>
                                <td class="py-4 px-6 text-gray-600">
                                    <div class="flex items-center gap-3">
                                        <div class="w-12 bg-gray-200 rounded-full h-1.5 overflow-hidden hidden md:block">
                                            <!-- Micro-barra proporcional -->
                                            <div class="h-1.5 rounded-full {{ $isCritical ? 'bg-red-500' : 'bg-orange-400' }}" style="width: {{ $fila['porcentaje'] }}%"></div>
                                        </div>
                                        <span class="font-bold">{{ $fila['porcentaje'] }}%</span>
                                    </div>
                                </td>
                                <td class="py-4 px-6 text-gray-500 font-medium">{{ $fila['accion'] }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pie de la matriz -->
            <div class="p-4 bg-gray-50/50 border-t border-gray-100 flex flex-col md:flex-row justify-between items-center gap-4 text-xs text-gray-500 font-medium">
                <p>Las filas resaltadas indican riesgo Inminente / Alto y activan el protocolo de atención prioritaria.</p>
                <a href="#" class="text-purple-700 font-bold hover:underline flex items-center gap-1 print:hidden">
                    Ver desglose completo 
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                </a>
            </div>
        </div>

        <!-- SCRIPT PARA CHART.JS -->
        <script>
            document.addEventListener("DOMContentLoaded", function() {
                // Obtenemos los datos calculados desde el controlador usando la directiva json de Blade
                const dataGAD = {!! json_encode($grafica_gad7['cantidades'] ?? [0,0,0,0]) !!};
                const dataPHQ = {!! json_encode($grafica_phq9['cantidades'] ?? [0,0,0,0,0]) !!};
                
                const chartOptions = {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '65%',
                    plugins: {
                        legend: { display: false },
                        tooltip: { enabled: false }
                    },
                    animation: { animateScale: true }
                };

                const colorPalette = ['#e9d5ff', '#c084fc', '#7e22ce', '#3b0764'];
                const colorPalettePhq = ['#e9d5ff', '#c084fc', '#9333ea', '#6b21a8', '#3b0764'];

                // Inicializar Anillo GAD-7
                const canvasGAD = document.getElementById('chartGAD7');
                if (canvasGAD) {
                    new Chart(canvasGAD, {
                        type: 'doughnut',
                        data: {
                            labels: ['Mínimo', 'Leve', 'Moderado', 'Severo'],
                            datasets: [{ data: dataGAD, backgroundColor: colorPalette, borderWidth: 0 }]
                        },
                        options: chartOptions
                    });
                }

                // Inicializar Anillo PHQ-9
                const canvasPHQ = document.getElementById('chartPHQ9');
                if (canvasPHQ) {
                    new Chart(canvasPHQ, {
                        type: 'doughnut',
                        data: {
                            labels: ['Mínimo', 'Leve', 'Moderado', 'Moderadamente Severo', 'Severo'],
                            datasets: [{ data: dataPHQ, backgroundColor: colorPalettePhq, borderWidth: 0 }]
                        },
                        options: chartOptions
                    });
                }
            });
        </script>

        <script>
            document.addEventListener("DOMContentLoaded", function(){
                const tabs = document.querySelectorAll('.tab-btn');
                const rows = document.querySelectorAll('.matriz-row');

                tabs.forEach(tab => {
                    tab.addEventListener('click', (e) => {
                        e.preventDefault();

                        tabs.forEach(t => {
                            t.classList.remove('bg-purple-600', 'text-white', 'shadow-sm');
                            t.classList.add('hover:text-gray-900');
                        });

                        tab.classList.add('bg-purple-600', 'text-white', 'shadow-sm');
                        tab.classList.remove('hover:text-gray-900');

                        const target = tab.getAttribute('data-target');
                        rows.forEach(row => {
                            if (target === 'Todos' || row.getAttribute('data-tipo') === target) {
                                row.classList.remove('hidden');
                            }else {
                                row.classList.add('hidden');
                            }
                        });
                    });
                });
            });
        </script>

        <script>
            document.addEventListener("DOMContentLoaded", function(){
                const formFiltros = document.getElementById('formFiltros');

                if(formFiltros){
                    formFiltros.addEventListener('submit', function(){

                        const btnGenerar = document.getElementById('btnGenerar');
                        if(btnGenerar){
                            btnGenerar.disabled = true;
                            btnGenerar.classList.remove('hover:scale-105', 'hover:bg-purple-700');
                            btnGenerar.classList.add('opacity-75', 'cursor-wait');

                            document.getElementById('iconNormalGen').classList.add('hidden');
                            document.getElementById('iconLoadingGen').classList.remove('hidden');
                            document.getElementById('textGenerar').innerText = 'Invocando modelo IA (Groq)...';
                        }

                        const btnRegenerar = document.getElementById('btnRegenerar');
                        if(btnRegenerar){
                            btnRegenerar.disabled = true;
                            btnRegenerar.classList.add('opacity-75', 'cursor-wait');

                            document.getElementById('iconLoadingReg').classList.remove('hidden');
                            document.getElementById('textRegenerar').innerText = 'Procesando...';
                        }
                    });
                }
            });
        </script>


        <style>
            .solo-impresion {
                display: none;
            }

            @media print {
                .solo-impresion{
                    display: block !important;
                }

                @page {
                    size: letter landscape;
                    margin: 10mm 12mm;
                }

                body {
                    margin: 0 !important;
                    padding: 0 !important;
                    background: #ffffff !important;
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }

                .bg-white.rounded-xl,
                .bg-white.rounded-2xl {
                    break-inside: avoid !important;
                    page-break-inside: avoid !important;
                }

                * {
                    -webkit-print-color-adjust: exact !important;
                    print-color-adjust: exact !important;
                }

                table tr,
                canvas {
                    break-inside: avoid !important;
                    page-break-inside: avoid !important;
                }

                .shadow, .shadow-sm, .shadow-md, .shadow-lg {
                    box-shadow: none !important;
                }
            }
        </style>
</div>
@endsection