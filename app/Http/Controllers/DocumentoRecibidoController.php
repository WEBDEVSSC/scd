<?php

namespace App\Http\Controllers;

use App\Exports\DocumentosRecibidosExport;
use App\Models\Area;
use App\Models\DocumentoRecibido;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use App\Mail\DocumentoRecibidoTurnado;
use Maatwebsite\Excel\Facades\Excel;

class DocumentoRecibidoController extends Controller
{
    //
    public function documentosRecibidosShow($id)
    {
        // Cargamos el documento
        $documento = DocumentoRecibido::findOrFail($id);

        // Regresamos la vista con el arreglo
        return view('documento-recibido.documentosRecibidosShow', compact('documento'));
    }

    public function documentosRecibidos()
    {
        // Capturamos los datos del usuario que inicio sesion
        $user = Auth::user();

       // Filtramos el index por nivel
       // SUBSECRETARIAS
       if($user->nivel == 2)
       {
            $documentos = DocumentoRecibido::where('subsecretaria_id', $user->id_area)
                ->where('status', 'NUEVO')    
                ->orderBy('created_at','DESC')
                ->get();
       }
       // SUBDIRECTORES
       elseif($user->nivel == 3)
       {
            $documentos = DocumentoRecibido::where('subdireccion_id', $user->id_area)
                ->where('status', 'NUEVO')    
                ->orderBy('created_at','DESC')
                ->get();
       }

       // TITULAR DE UNIDAD , DIRECCION ETC
       elseif($user->nivel == 6)
       {
            $documentos = DocumentoRecibido::where('titular_id', $user->id_area)
                ->where('status', 'NUEVO')    
                ->orderBy('created_at','DESC')
                ->get();
       }
       else
       {
            $documentos = collect();

        }

        // Retornamos la vista con el objeto documentos
        return view('documento-recibido.documentosRecibidos', compact('documentos','user'));
    }

    public function documentosRecibidosIndex()
    {
         // Capturamos los datos del usuario que inicio sesion
        $user = Auth::user();

       // Filtramos el index por nivel
       if($user->nivel == 2)
       {
            $documentos = DocumentoRecibido::where('subsecretaria_id', $user->id_area)
                ->where('status', 'NUEVO')    
                ->orderBy('id','DESC')
                ->get();
       }
       elseif($user->nivel == 3)
       {
            $documentos = DocumentoRecibido::where('subdireccion_id', $user->id_area)
                ->where('status', 'NUEVO')    
                ->orderBy('id','DESC')
                ->get();
       }

       // TITULAR DE UNIDAD , DIRECCION ETC
       elseif($user->nivel == 6)
       {
            $documentos = DocumentoRecibido::where('titular_id', $user->id_area)
                ->where('status', 'NUEVO')    
                ->orderBy('id','DESC')
                ->get();
       }
       else
       {
            $documentos = collect();

        }

        // Retornamos la vista con el objeto documentos
        return view('documento-recibido.documentosRecibidos', compact('documentos','user'));
    }

    public function documentosRecibidosTurnados()
    {
        // Capturamos los datos del usuario que inicio sesion
        $user = Auth::user();

       // Filtramos el index por nivel
       if($user->nivel == 2)
        {            
            $documentos = documentoRecibido::where('subsecretaria_id',$user->id_area)
            ->where('status', 'TURNADO A AREA')  
            ->orderBy('created_at','DESC')
            ->get();
        }  
       elseif($user->nivel == 3)
       {
            $documentos = DocumentoRecibido::where('subdireccion_id', $user->id_area)
                ->where('status', 'TURNADO A AREA')    
                ->orderBy('id','DESC')
                ->get();
       }
       elseif($user->nivel==4)
       {
            $documentos = DocumentoRecibido::where('turnado_area_id', $user->id_area)
                ->where('status', 'TURNADO A AREA')    
                ->orderBy('id','DESC')
                ->get();
       }
       elseif($user->nivel==6)
       {
            $documentos = DocumentoRecibido::where('titular_id', $user->id_area)
                ->where('status', 'TURNADO A AREA')    
                ->orderBy('id','DESC')
                ->get();
       }

        // Retornamos la vista con el objeto documentos
        return view('documento-recibido.documentosTurnados', compact('documentos','user'));
    }

    public function documentosRecibidosAtendidos()
    {
        // Capturamos los datos del usuario que inicio sesion
        $user = Auth::user();

       // Filtramos el index por nivel
       if($user->nivel == 2)
        {            
            $documentos = documentoRecibido::where('subsecretaria_id',$user->id_area)
            ->where('status', 'ATENDIDO')  
            ->orderBy('created_at','DESC')
            ->get();
        }  
       if($user->nivel == 3)
       {
            $documentos = DocumentoRecibido::where('subdireccion_id', $user->id_area)
                ->where('status', 'ATENDIDO')    
                ->orderBy('id','DESC')
                ->get();
       }
       elseif($user->nivel==4)
       {
            $documentos = DocumentoRecibido::where('turnado_area_id', $user->id_area)
                ->where('status', 'ATENDIDO')    
                ->orderBy('id','DESC')
                ->get();
       }
       elseif($user->nivel==6)
       {
            $documentos = DocumentoRecibido::where('turnado_area_id', $user->id_area)
                ->where('status', 'ATENDIDO')    
                ->orderBy('id','DESC')
                ->get();
       }

        // Retornamos la vista con el objeto documentos
        return view('documento-recibido.documentosAtendidos', compact('documentos','user'));
    }

    public function documentosRecibidosCreate()
    {
         // Seleccionamos las areas para mostrar EN EL SELECT
        $areas = Area::all();    

        return view('documento-recibido.documentosRecibidosCreate', compact('areas'));
    }

    public function documentosRecibidosStore(Request $request)
    {        
        $request->validate([
            'emisor' => 'required',
            'tipo' => 'required',
            'folio' => 'required',
            'fecha_documento' => 'required|date',

            'fecha_recepcion' => 'required|date|after_or_equal:fecha_documento',
            'fecha_limite' => 'nullable|date|after_or_equal:fecha_documento',
            'asunto' => 'required|max:300',
            
            'anexo' => 'required|in:SI,NO',
            'anexo_descripcion' => 'required_if:anexo,SI',
            'contenido' => 'required',
            
            
        ],[
            // Emisor
            'emisor.required' => 'El campo emisor es obligatorio.',

            // Tipo
            'tipo.required' => 'Debe seleccionar un tipo de documento.',

            // Folio
            'folio.required' => 'El folio del documento es obligatorio.',

            // Fecha del documento
            'fecha_documento.required' => 'La fecha del documento es obligatoria.',
            'fecha_documento.date'     => 'La fecha del documento no tiene un formato válido.',

            // Fecha de recepción
            'fecha_recepcion.required'       => 'La fecha de recepción es obligatoria.',
            'fecha_recepcion.date'           => 'La fecha de recepción no tiene un formato válido.',
            'fecha_recepcion.after_or_equal' => 'La fecha de recepción no puede ser menor a la fecha del documento.',

            // Fecha límite
            'fecha_limite.required'       => 'La fecha límite es obligatoria.',
            'fecha_limite.date'           => 'La fecha límite no tiene un formato válido.',
            'fecha_limite.after_or_equal' => 'La fecha límite no puede ser menor a la fecha del documento.',

            // Asunto
            'asunto.required' => 'El asunto del documento es obligatorio.',

            // Anexo
            'anexo.required' => 'Debe indicar si el documento contiene anexo.',
            'anexo.in'       => 'El valor seleccionado para el campo anexo no es válido.',

            // Descripción del anexo
            'anexo_descripcion.required_if' =>
            'Debe especificar la descripción del anexo cuando indica que el documento contiene anexo.',

            // Contenido
            'contenido.required' => 'El contenido u observaciones del documento es obligatorio.',
        ]);

        // Consultamos los valores con sus id
        $emisor = Area::findOrFail($request->emisor);

        // Consultamos el id del usuario
        $user = Auth::user();

        // Asignamos el anio
        $anio = Carbon::now()->year;

        $titular = NULL;
        $nombreTitular = NULL;
        $subdireccion = NULL;
        $nombreSubdireccion = NULL;
        $subsecretaria = NULL;
        $nombreSubsecretaria = NULL;

        // SUBSECRETARIO
        if($user->nivel == 2)
        {
            // Comsultamos la subdireccion
            $subsecretaria = $user->id_area;

            $subsecretariaLabel = Area::findOrFail($subsecretaria);

            $ultimoConsecutivo = DocumentoRecibido::where('subsecretaria_id', $subsecretaria)->max('consecutivo');

            $consecutivo = $ultimoConsecutivo ? $ultimoConsecutivo + 1 : 1;

            $nombreSubsecretaria = $subsecretariaLabel->nombre;
        }

        

        // SUBDIRECCION
        if($user->nivel == 3)
        {
            // Comsultamos la subdireccion
            $subdireccion = $user->id_area;

            $subdireccionLabel = Area::findOrFail($subdireccion);

            $ultimoConsecutivo = DocumentoRecibido::where('subdireccion_id', $subdireccion)->max('consecutivo');

            $consecutivo = $ultimoConsecutivo ? $ultimoConsecutivo + 1 : 1;

            $nombreSubdireccion = $subdireccionLabel->nombre;
        }

        // TITULAR DE UNIDAD
        elseif($user->nivel == 6)
        {
            // Comsultamos la unidad
            $titular = $user->id_area;

            $titularLabel = Area::findOrFail($titular);

            $ultimoConsecutivo = DocumentoRecibido::where('titular_id', $titular)->max('consecutivo');

            $consecutivo = $ultimoConsecutivo ? $ultimoConsecutivo + 1 : 1;

            $nombreTitular = $titularLabel->nombre;
        }

        // Consul

        $documentoRecibido = new DocumentoRecibido();

        $documentoRecibido->folio = $request->folio;
        $documentoRecibido->anio = $anio;
        $documentoRecibido->status = "NUEVO";
        $documentoRecibido->consecutivo = $consecutivo;
        $documentoRecibido->fecha_documento = $request->fecha_documento;
        $documentoRecibido->fecha_recepcion = $request->fecha_recepcion;
        $documentoRecibido->fecha_limite = $request->fecha_limite;
        $documentoRecibido->emisor_id = $request->emisor;
        $documentoRecibido->emisor = $emisor->nombre;
        $documentoRecibido->emisor_encargado = $emisor->responsable;
        $documentoRecibido->tipo = $request->tipo;
        $documentoRecibido->asunto = $request->asunto;
        $documentoRecibido->anexo = $request->anexo;
        $documentoRecibido->anexo_descripcion = $request->anexo_descripcion;
        $documentoRecibido->contenido = $request->contenido;

        $documentoRecibido->subsecretaria_id = $subsecretaria;
        $documentoRecibido->subsecretaria = $nombreSubsecretaria;

        $documentoRecibido->subdireccion_id = $subdireccion;
        $documentoRecibido->subdireccion = $nombreSubdireccion;

        $documentoRecibido->titular_id = $titular;
        $documentoRecibido->titular = $nombreTitular;

        $documentoRecibido->save();

        // Regresamos al panel
        return redirect()->route('documentosRecibidos')->with('success', 'El documento se registro correctamente.');    
    }

    public function documentosRecibidosTurnar($id)
    {
        // Consultamos el documento
        $documento = DocumentoRecibido::findOrFail($id);
        
        // Consultamos el id del usuario
        $user = Auth::user();

        if($user->nivel == 2)
        {            
            $listaDepartamentos = Area::where('subsecretaria',$user->id_area)->get();

            $listaTurnados = DocumentoRecibido::where('folio',$documento->folio)
            ->get();
        }

        if($user->nivel == 3)
        {            
            $listaDepartamentos = Area::where('subdireccion',$user->id_area)->get();
            $listaTurnados = DocumentoRecibido::where('folio',$documento->folio)
            ->get();
        }

        elseif($user->nivel == 6)
        {            
            $listaDepartamentos = Area::where('unidad',$user->id_area)->get();
            $listaTurnados = DocumentoRecibido::where('folio',$documento->folio)
            ->get();
        }

        return view('documento-recibido.documentosRecibidosTurnar', compact('listaDepartamentos','documento','listaTurnados'));
    }

    public function documentosRecibidosTurnarStore(Request $request, $id)
    {
        // Validamos los datos
        $request->validate([
            'departamento_id' => 'required',
            'contenido' => 'required',
        ],[
            'departamento_id.required' => 'Debe seleccionar un departamento al cual turnar el documento.',

            'contenido.required' => 'El campo observaciones es obligatorio.',
        ]);

        // Consultamos el departamento
        $departamento = Area::findOrFail($request->departamento_id);

        // Cargamos la fecha del sistema
        $fecha_turnado = Carbon::now();
        
        // Consultamos el documento
        $documento = DocumentoRecibido::findOrFail($id);

        if (empty($documento->turnado_area_id)) 
        {
            $documento->status = "TURNADO A AREA";   

            $documento->turnado_area_id = $departamento->id;    
            $documento->turnado_area_label = $departamento->nombre; 
            
            $documento->turnado_area_fecha = $fecha_turnado;
            $documento->turnado_area_encargado = $departamento->responsable;
            $documento->turnado_area_observaciones = $request->contenido;

            $documento->save();

            // Avisar por correo electronico la notificacion
            /* 📧 ENVÍO DE CORREO */
            if ($departamento->correo) 
                {
                Mail::to($departamento->correo)->send(new DocumentoRecibidoTurnado($documento));
            }
                
        }
        else
        {
            $nuevoDocumento = $documento->replicate();

            $nuevoDocumento->status = "TURNADO A AREA";   
            
            $nuevoDocumento->turnado_area_id = $departamento->id;    
            $nuevoDocumento->turnado_area_label = $departamento->nombre; 
            $nuevoDocumento->turnado_area_fecha = $fecha_turnado; 
            $nuevoDocumento->turnado_area_encargado = $departamento->responsable;
            $nuevoDocumento->turnado_area_observaciones = $request->contenido;

            $nuevoDocumento->save();
        }

        
        return redirect()->route('documentosRecibidosTurnar',$id)->with('success', 'El documento se turno correctamente al area');    
    }

    public function documentosRecibidosCargar($id)
    {
        // Cargamos los datos del documento
        $documento = DocumentoRecibido::findOrFail($id);
        
        return view('documento-recibido.documentosRecibidosCargar', compact('documento'));
    }

    public function documentosRecibidosCargarStore(Request $request, $id)
    {
        $request->validate([
            'documento' => 'required|file|mimes:pdf|max:102400'
        ], [
            'documento.required' => 'Debe adjuntar un documento.',
            'documento.mimes'    => 'El documento debe ser un archivo PDF.',
            'documento.max'      => 'El documento no debe exceder los 10 MB.'
        ]);

        // Buscamos el registro a editar
        $documento = DocumentoRecibido::findOrFail($id);

        // Fecha y hora actual
        $fechaHora = Carbon::now()->format('Y-m-d_H-i-s');


        // 📤 Guardar archivo en PRIVATE
        if ($request->hasFile('documento')) {

            $archivo = $request->file('documento');

            // Nombre seguro
            $nombreArchivo = $fechaHora . '.' . $archivo->getClientOriginalExtension();

            // Ruta privada
            $ruta = $archivo->storeAs('documentos',$nombreArchivo);

            // Guardar ruta en BD
            $documento->documento = $nombreArchivo;
            $documento->save();
        }

        return redirect()->route('documentosRecibidos')->with('success', 'El documento se subio correctamente.');    
    }

    public function verDocumento($id)
    {
        $documento = DocumentoRecibido::findOrFail($id);

        $ruta = 'documentos/' . $documento->documento;

        // Verifica que exista
        if (!Storage::disk('private')->exists($ruta)) {
            abort(404, 'Documento no encontrado');
        }

        // Mostrar PDF en el navegador
        return response()->file(
            storage_path('app/private/documentos/' . $documento->documento),
            [
                'Content-Type'        => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $documento->documento . '"'
            ]
        );
    }

    public function verDocumentoRespuesta($id)
    {        
        $documento = DocumentoRecibido::findOrFail($id);

        $ruta = 'documentos-respuesta/' . $documento->turnado_area_respuesta_documento;

        // Verifica que exista
        if (!Storage::disk('private')->exists($ruta)) {
            abort(404, 'Documento no encontrado');
        }

        // Mostrar PDF en el navegador
        return response()->file(
            storage_path('app/private/documentos-respuesta/' . $documento->turnado_area_respuesta_documento),
            [
                'Content-Type'        => 'application/pdf',
                'Content-Disposition' => 'inline; filename="' . $documento->turnado_area_respuesta_documento . '"'
            ]
        );
    }

    public function documentosRecibidosTurnadosRespuestaCreate($id)
    {
        // Consultamos el documento
        $documento = DocumentoRecibido::findOrFail($id);
        
        // Regresamos la vista con el objeto
        return view('documento-recibido.documentosRecibidosTurnadosRespuesta', compact('documento'));
    }

    public function documentosRecibidosTurnadosRespuestaStore(Request $request, $id)
    {
        // Validamos los datos
        $request->validate([
            'contenido' => 'required',
            'documento' => 'nullable|file|mimes:pdf|max:10240'
        ],[
            'contenido.required' => 'El campo contenido es obligatorio.',
            
            'documento.file' => 'El archivo seleccionado no es válido.',
            'documento.mimes' => 'El documento debe estar en formato PDF.',
            'documento.max' => 'El documento no debe superar los 10 MB.',
        ]);

        // Buscamos el registro
        $documento = DocumentoRecibido::findOrFail($id);

        $documento->turnado_area_respuesta = $request->contenido;
        $documento->turnado_area_respuesta_fecha = now();
        $documento->status = "ATENDIDO";

        // 📤 Guardar archivo en PRIVATE
        if ($request->hasFile('documento')) {

            $archivo = $request->file('documento');

            // Fecha y hora actual
            $fechaHora = Carbon::now()->format('Y-m-d_H-i-s');
            
            // Nombre seguro
            $nombreArchivo = $fechaHora . '.' . $archivo->getClientOriginalExtension();

            // Ruta privada
            $ruta = $archivo->storeAs('documentos-respuesta',$nombreArchivo);

            // Guardar ruta en BD
            $documento->turnado_area_respuesta_documento = $nombreArchivo;

        }

        $documento->save();

        return redirect()->route('documentosRecibidosShow',$id)->with('success', 'La respuesta se registro correctamente.');    
    }

    public function documentosRecibidosEdit($id)
    {   
        // Cargamos el documento
        $documento = DocumentoRecibido::findOrFail($id);

        // Cargamos todas las Areas
        $areas = Area::all();

        // Regresamos la vista con el objeto
        return view('documento-recibido.documentosRecibidosEdit', compact('documento','areas'));
    }

    public function documentosRecibidosUpdate(Request $request, $id)
    {
        // Vlaidamos los datos
        $request->validate([
            'emisor' => 'required',
            'tipo' => 'required',
            'folio' => 'required',
            'fecha_documento' => 'required|date',

            'fecha_recepcion' => 'required|date|after_or_equal:fecha_documento',
            'fecha_limite' => 'required|date|after_or_equal:fecha_documento',
            'asunto' => 'required',
            
            'anexo' => 'required|in:SI,NO',
            'anexo_descripcion' => 'required_if:anexo,SI',
            'contenido' => 'required',
            
            
        ],[
            // Emisor
            'emisor.required' => 'El campo emisor es obligatorio.',

            // Tipo
            'tipo.required' => 'Debe seleccionar un tipo de documento.',

            // Folio
            'folio.required' => 'El folio del documento es obligatorio.',

            // Fecha del documento
            'fecha_documento.required' => 'La fecha del documento es obligatoria.',
            'fecha_documento.date'     => 'La fecha del documento no tiene un formato válido.',

            // Fecha de recepción
            'fecha_recepcion.required'       => 'La fecha de recepción es obligatoria.',
            'fecha_recepcion.date'           => 'La fecha de recepción no tiene un formato válido.',
            'fecha_recepcion.after_or_equal' => 'La fecha de recepción no puede ser menor a la fecha del documento.',

            // Fecha límite
            'fecha_limite.required'       => 'La fecha límite es obligatoria.',
            'fecha_limite.date'           => 'La fecha límite no tiene un formato válido.',
            'fecha_limite.after_or_equal' => 'La fecha límite no puede ser menor a la fecha del documento.',

            // Asunto
            'asunto.required' => 'El asunto del documento es obligatorio.',

            // Anexo
            'anexo.required' => 'Debe indicar si el documento contiene anexo.',
            'anexo.in'       => 'El valor seleccionado para el campo anexo no es válido.',

            // Descripción del anexo
            'anexo_descripcion.required_if' =>
                'Debe especificar la descripción del anexo cuando indica que el documento contiene anexo.',

            // Contenido
            'contenido.required' => 'El contenido u observaciones del documento es obligatorio.',
        ]);

        // Buscamos el emisor
        $emisor = Area::findOrFail($request->emisor);

        // Buscamos el documento
        $documento = DocumentoRecibido::findOrFail($id);

        // Asignamos los valores
        $documento->emisor_id = $request->emisor;
        $documento->emisor = $emisor->nombre;
        $documento->tipo = $request->tipo;
        $documento->folio = $request->folio;
        $documento->fecha_documento = $request->fecha_documento;
        $documento->fecha_recepcion = $request->fecha_recepcion;
        $documento->fecha_limite = $request->fecha_limite;
        $documento->asunto = $request->asunto;
        $documento->anexo = $request->anexo;
        $documento->anexo_descripcion = $request->anexo_descripcion;
        $documento->contenido = $request->contenido;

        // Guardamos el registro
        $documento->save();

        // Redireccionamos a la vista de show del documento
        return redirect()->route('documentosRecibidosShow',$id)->with('success', 'El documento se edito correctamente.');  

    }

    public function documentosRecibidosPanelDeControl()
    {
        // Consultamos el id del usuario
        $user = Auth::user();  

        if($user->nivel == 2)
        {            
            $documentos = documentoRecibido::where('subsecretaria_id',$user->id_area)
            ->orderBy('created_at','DESC')
            ->get();
        }        
        elseif($user->nivel == 3)
        {            
            $documentos = documentoRecibido::where('subdireccion_id',$user->id_area)
            ->orderBy('created_at','DESC')
            ->get();
        }
        elseif($user->nivel == 6)
        {

            $documentos = DocumentoRecibido::where('titular_id', $user->id_area)   
                ->orderBy('id','DESC')
                ->get();
        }
        else
        {
            $documentos = collect();
        }

        return view('documento-recibido.documentosRecibidosPanelDeControl', compact('documentos'));
    }

    public function documentosRecibidosExport()
    {
        $user = Auth::user();  
        
        // REPORTE PARA SUBDIRECTOR - TODOS LOS REGISTROS
        if ($user->nivel == 3) 
        {            
            $documentos = DocumentoRecibido::where('subdireccion_id', $user->id_area)
                ->orderBy('created_at', 'DESC')
                ->get();
        } 
        elseif ($user->nivel == 6) 
        {
            $documentos = DocumentoRecibido::where('titular_id', $user->id_area)   
                ->orderBy('id', 'DESC')
                ->get();
        } 
        else 
        {
            $documentos = collect();
        }

        // Se pasan la colección $documentos como argumento a la clase del Export
        return Excel::download(new DocumentosRecibidosExport($documentos, $user), 'documentos_recibidos.xlsx');
    }

    public function documentosRecibidosDestroy($id)
    {
        $documentoRecibido = DocumentoRecibido::findOrFail($id);

        $documentoRecibido->delete();

        return redirect()->route('documentosRecibidosPanelDeControl')->with('delete', 'El documento se elimino correctamente.');  
    }

    public function documentosTurnadosSubsecretaria()
    {
        // Capturamos los datos del usuario que inicio sesion
        $user = Auth::user();

        // Filtramos el index por nivel
        if($user->nivel == 2)
        {
            $documentos = DocumentoRecibido::where('subsecretaria_id', $user->id_area)
                ->where('status', 'TURNADO A AREA')    
                ->orderBy('created_at','DESC')
                ->get();
        }
        else
        {
            $documentos = collect();
        }

        // Retornamos la vista con el objeto documentos
        return view('documento-recibido.documentosTurnadosSubsecretaria', compact('documentos','user'));
    }
}
