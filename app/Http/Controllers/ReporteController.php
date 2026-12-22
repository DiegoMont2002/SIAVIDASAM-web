<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http; 
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;
 
class ReporteController extends Controller
{
    public function index(Request $request)
    {
        set_time_limit(180);

        $reporte_ia = null;
        $muestra_total = 0;
        $casos_prioritarios = 0;
        $riesgo_suicida = 0;

        $grafica_gad7 = [];
        $grafica_phq9 = [];
        $matriz_riesgos = [];
        $anios_disponibles = [];

        $validador = Validator::make($request->all(), [
            'grupo_poblacional' => 'nullable|in:psicologia,salud,meridanas',
            'periodo'           => 'nullable|in:all,b1,b2,b3,b4,b5,b6',
            'anio'              => 'nullable|integer|min:2000|max:' . (date('Y') + 1),
        ]);
        
        if ($validador->fails() || ! $request->filled('grupo_poblacional')) {
            $reporte_ia = $validador->fails()
                ? 'El grupo poblacional solicitado no es valido.'
                : 'Seleccione un grupo poblacional y un periodo para generar el reporte.';

            return view('dashboard', compact(
                'reporte_ia', 'muestra_total', 'casos_prioritarios', 'riesgo_suicida',
                'grafica_gad7', 'grafica_phq9', 'matriz_riesgos', 'anios_disponibles'
            ));
        }
            
            $llaveCache = 'reporte:' . $request->input('grupo_poblacional')
             . ':' . $request->input('periodo', 'all')
             . ':' . $request->input('anio', 'todos');

            if ($request->boolean('regenerar')) {
                Cache::forget($llaveCache);
            }

            $datos = Cache::remember($llaveCache, now()->addMinutes(30), function () use ($request) {
                $repuesta = Http::timeout(120)
                    ->WithHeaders([
                        'X-API-Key' => config('services.isaia.key')
                    ])
                    ->post(config('services.isaia.url') . '/api/generar-reporte', [
                        'grupo_poblacional' => $request->input('grupo_poblacional'),
                        'periodo' => $request->input('periodo', 'all'),
                        'anio' => $request->filled('anio') ? (int) $request->input('anio') : null,
                    ]);
                    
                return $repuesta->successful() ? $repuesta->json() : null;
            });

            if ($datos === null) {
                Cache::forget($llaveCache);
            }

            if ($datos !== null) {

                $anios_disponibles = $datos['anios_disponibles'] ?? [];
                if (($datos['status'] ?? '') === 'error') {
                    $reporte_ia = $datos['message'] ?? 'No hay registros para el periodo seleccionado.';

                    return view('dashboard', compact(
                        'reporte_ia', 'muestra_total', 'casos_prioritarios', 'riesgo_suicida',
                        'grafica_gad7', 'grafica_phq9', 'matriz_riesgos', 'anios_disponibles'
                    ));
                }
                
                // Extraemos la narrativa del LLM y los datos crudos
                $reporte_ia = isset($datos['narrativa'])
                    ? Str::markdown($datos['narrativa'], [
                        'html_input' => 'strip',
                        'allow_unsafe_links' => false,
                        ])
                        : 'No fue posible generar la narrativa del reporte.';

                $datos_crudos =$datos['datos_crudos'] ?? [];
                $metricas = $datos_crudos['metricas_clinicas'] ?? [];

                // Muestra Total
                $muestra_total = $datos_crudos['muestra_total_base'] ?? 0;
                
                // Riesgo Suicida
                $riesgo_suicida = $metricas['Riesgo_Suicida_ASQ']['Inminente'] ?? 0;

                // Preparación de los datos para las gráficas
                $gad = $metricas['GAD-7_Ansiedad'] ?? [];
                $phq = $metricas['PHQ-9_Depresion'] ?? [];

                // Casos de atención prioritaria
                $ansiedad_prioritaria = ($gad['03 - Moderado'] ?? 0) + ($gad['04 - Severa'] ?? 0);
                $depresion_prioritaria = ($phq['03 - Moderada'] ?? 0) + 
                                         ($phq['04 - Moderadamente Severo'] ?? 0) + 
                                         ($phq['05 - Severo'] ?? 0);
                
                $casos_prioritarios = $ansiedad_prioritaria + $depresion_prioritaria;

                $calc_pct = function($valor) use ($muestra_total) {
                    return $muestra_total > 0 ? round(($valor / $muestra_total) * 100, 1) : 0;
                };

                $muestra_asq = $datos_crudos['muestra_asq_respondida'] ?? 0;
                $pct_asq = function($valor) use ($muestra_asq) {
                    return $muestra_asq > 0 ? round(($valor / $muestra_asq) * 100, 1): 0;
                };
                
                $g_min = $gad['01 - Minima'] ?? 0;
                $g_lev = $gad['02 - Leve'] ?? 0;
                $g_mod = $gad['03 - Moderado'] ?? 0;
                $g_sev = $gad['04 - Severa'] ?? 0;

                $grafica_gad7 = [
                    'cantidades' => [$g_min, $g_lev, $g_mod, $g_sev],
                    'porcentajes' => [
                        $calc_pct($g_min),
                        $calc_pct($g_lev),
                        $calc_pct($g_mod),
                        $calc_pct($g_sev)
                    ],
                    'alerta_pct' => $calc_pct($g_mod + $g_sev)
                ];

                $p_min = $phq['01 - Minima'] ?? 0;
                $p_lev = $phq['02 - Leve'] ?? 0;
                $p_mod = $phq['03 - Moderada'] ?? 0;
                $p_msev = $phq['04 - Moderadamente Severo'] ?? 0;
                $p_sev = $phq['05 - Severo'] ?? 0;

                $grafica_phq9 = [
                    'cantidades' => [$p_min, $p_lev, $p_mod, $p_msev, $p_sev],
                    'porcentajes' => [
                        $calc_pct($p_min),
                        $calc_pct($p_lev),
                        $calc_pct($p_mod),
                        $calc_pct($p_msev),
                        $calc_pct($p_sev)
                    ],
                    'alerta_pct' => $calc_pct($p_mod + $p_msev + $p_sev)
                ];

                $asq = $metricas['Riesgo_Suicida_ASQ'] ?? [];
                $assist = $metricas['ASSIST_Riesgo_Sustancias_Global'] ?? $metricas['Nivel_Riesgo_sustancias'] ?? [];

                $matriz_riesgos = [
                    [
                        'instrumento' => 'ASQ - Suicidio (4° Orden)',
                        'indicador' => 'Ideación activa aguda en este momento',
                        'nivel' => 'Inminente',
                        'casos' => $asq['Inminente'] ?? $asq['Riesgo inminente'] ?? 0,
                        'porcentaje' => $pct_asq($asq['Inminente'] ?? $asq['Riesgo inminente'] ?? 0),
                        'accion' => 'Urgencia inminente / Resguardo y traslado'
                    ],
                    [
                        'instrumento' => 'ASQ - Suicidio (3° Orden)',
                        'indicador' => 'Ideación reciente con antecedentes de intento',
                        'nivel' => 'Alto',
                        'casos' => $asq['Alto'] ?? $asq['Riesgo alto'] ?? 0,
                        'porcentaje' => $pct_asq($asq['Alto'] ?? $asq['Riesgo alto'] ?? 0),
                        'accion' => 'Plan de seguridad y referencia especializada'
                    ],
                    [
                        'instrumento' => 'ASQ - Suicidio (2° Orden)',
                        'indicador' => 'Ideación en la última semana sin intento previo',
                        'nivel' => 'Moderado',
                        'casos' => $asq['Moderado'] ?? $asq['Riesgo moderado'] ?? 0,
                        'porcentaje' => $pct_asq($asq['Moderado'] ?? $asq['Riesgo moderado'] ?? 0),
                        'accion' => 'Plan de seguridad y tratamiento ambulatorio'
                    ],
                    [
                        'instrumento' => 'ASQ - Suicidio (1° Orden)',
                        'indicador' => 'Deseos de muerte o carga familiar sin plan',
                        'nivel' => 'Bajo',
                        'casos' => $asq['Bajo'] ?? $asq['Riesgo bajo'] ?? 0,
                        'porcentaje' => $pct_asq($asq['Bajo'] ?? $asq['Riesgo bajo'] ?? 0),
                        'accion' => 'Valoración psicológica y monitoreo'
                    ],
                    [
                        'instrumento' => 'ASQ - Suicidio',
                        'indicador' => 'Tamizaje negativo',
                        'nivel' => 'Sin riesgo',
                        'casos' => $asq['Sin riesgo'] ?? $asq['Riesgo bajo'] ?? $asq['Nulo'] ?? 0,
                        'porcentaje' => $pct_asq($asq['Sin riesgo'] ?? $asq['Riesgo bajo'] ?? $asq['Nulo'] ?? 0),
                        'accion' => 'Seguimiento habitual'
                    ]
                ];

                $niveles_assist = [
                    [
                        'nivel' => 'Alto',
                        'palabra_clave' => 'alto',
                        'indicador' => 'Consumo de alto riesgo',
                        'accion' => 'Referencia especializada'
                    ],
                    [
                        'nivel' => 'Moderado',
                        'palabra_clave' => 'moderado',
                        'indicador' => 'Consumo de riesgo moderado',
                        'accion' => 'Intervención breve'
                    ],
                    [
                        'nivel' => 'Bajo',
                        'palabra_clave' => 'bajo',
                        'indicador' => 'Consumo de riesgo bajo',
                        'accion' => 'Seguimiento habitual'
                    ]
                ];
            
                foreach ($assist as $sustancia => $conteos) {
                    if (!is_array($conteos) || str_contains(strtolower($sustancia), 'inyectada')) {
                        continue;
                    }

                    foreach ($niveles_assist as $config){
                        $casos = 0;

                        foreach ($conteos as $llave_bd => $cantidad) {
                            if (str_contains(strtolower(trim((string) $llave_bd)), $config['palabra_clave'])) {
                                $casos += (int) $cantidad;
                            }
                        }

                        $matriz_riesgos[] = [
                            'instrumento' => "ASSIST - {$sustancia}",
                            'indicador' => $config['indicador'],
                            'nivel' => $config['nivel'],
                            'casos' => $casos,
                            'porcentaje' => $calc_pct($casos),
                            'accion' => $config['accion']
                        ];
                    }
                }
                

            } else {
                $reporte_ia = "Error de comunicación con el microservicio de Inteligencia Artificial (Puerto 8001).";
            }
        

        // Enviamos las variables a tu diseño en Blade
        return view('dashboard', compact(
            'reporte_ia', 'muestra_total', 'casos_prioritarios', 'riesgo_suicida',
            'grafica_gad7', 'grafica_phq9', 'matriz_riesgos', 'anios_disponibles'
        ));
    }
}
