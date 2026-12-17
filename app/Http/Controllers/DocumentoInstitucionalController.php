<?php

namespace App\Http\Controllers;

use App\Models\Area;
use App\Models\ConsecutivoOficio;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class DocumentoInstitucionalController extends Controller
{
    //
    public function indexOficio()
    {
        $login = Auth::user();

        $oficios = ConsecutivoOficio::with(['area', 'emisor', 'destinatario'])
            ->where('area_id', $login->id_area)
            ->get();
    
        return view('documentacion-institucional.oficio-panel', compact('oficios'));
    }

    public function createOficio()
    {
        $areas = Area::all();

        $login = Auth::user();

        if($login->nivel == 3)
        {
            $firma = Area::where('id', $login->id_area)->first();
        }
        else
        {
            $firma = null;
        }
    
        return view('documentacion-institucional.oficio-create', compact('areas','firma'));
    }

    public function storeOficio(Request $request)
    {
        $request->validate([
            'destinatario_id' => 'required|exists:areas,id',
            'asunto' => 'required|string|max:255',
        ],[

        ]);

        $login = Auth::user();
    
        // Obtener el último consecutivo para el área del usuario autenticado
        $ultimoConsecutivo = ConsecutivoOficio::where('area_id', $login->id_area)
            ->orderBy('consecutivo', 'desc')
            ->first();

    
        // Calcular el nuevo consecutivo
        $nuevoConsecutivo = $ultimoConsecutivo ? $ultimoConsecutivo->consecutivo + 1 : 1;
    
        //dd($nuevoConsecutivo);
    
        // Crear un nuevo registro de ConsecutivoOficio
        ConsecutivoOficio::create([
            'area_id' => $login->id_area,
            'consecutivo' => $nuevoConsecutivo,
            'emisor_id' => $login->id_area,
            'destinatario_id' => $request->destinatario_id,
            'asunto' => $request->asunto,
        ]);
    
        return redirect()->route('indexOficio')->with('success', 'Oficio registrado correctamente.');
    }
}
