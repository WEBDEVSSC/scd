<?php

namespace App\Http\Controllers;

use App\Models\DocumentoRecibido;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Services\WeatherService;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(WeatherService $weatherService)
    {
        $user = Auth::user();

        if (!$user) {
            return redirect()->route('login');
        }

        // 1. Obtener la información del clima (Inyección automática de Laravel)
        $climaData = $weatherService->getWeatherByCity('Saltillo');

        if ($climaData) {
            $climaData['estado'] = $weatherService->parseWeatherCode($climaData['current']['weather_code']);
        }

        $columnaArea = match (true) {
            $user->role === 'subSecretario' => 'subsecretaria_id',
            $user->role === 'subDirector'  => 'subdireccion_id',
            default                        => null,
        };

        $metricasDocumentos = [
            'total'     => 0,
            'nuevos'    => 0,
            'turnados'  => 0,
            'atendidos' => 0,
        ];

        if ($columnaArea !== null) {
            $counts = DocumentoRecibido::query()
                ->where($columnaArea, $user->id_area)
                ->selectRaw("
                    COUNT(*) as total,
                    COUNT(CASE WHEN status = 'NUEVO' THEN 1 END) as nuevos,
                    COUNT(CASE WHEN status = 'TURNADO A AREA' THEN 1 END) as turnados,
                    COUNT(CASE WHEN status = 'ATENDIDO' THEN 1 END) as atendidos
                ")
                ->first();

            if ($counts) {
                $metricasDocumentos = [
                    'total'     => (int) $counts->total,
                    'nuevos'    => (int) $counts->nuevos,
                    'turnados'  => (int) $counts->turnados,
                    'atendidos' => (int) $counts->atendidos,
                ];
            }
        }

        // 3. Enviar todo a la vista
        return view('home', compact(
            'user',
            'climaData',
            'metricasDocumentos'
        ));
    }
}