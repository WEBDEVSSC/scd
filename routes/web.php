<?php

use App\Http\Controllers\AreaController;
use App\Http\Controllers\DirectorioController;
use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\DocumentoInstitucionalController;
use App\Http\Controllers\DocumentoRecibidoController;
use App\Http\Controllers\ReporteController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;

/*******************************************************************************************
 * 
 * 
 * RUTA DE BIENVENIDA
 * 
 * 
 ******************************************************************************************/

Route::get('/', function () {
    return redirect()->route('login');
});

/*******************************************************************************************
 * 
 * 
 * PROTEGEMOS TODAS LAS RUTAS
 * 
 * 
 ******************************************************************************************/

 Auth::routes([
    'register' => false, // Desactiva el registro de nuevos usuarios
    'reset' => false, // Desactiva la recuperación de contraseña
    'verify' => false,   // Desactiva la verificación de email
]);

Route::post('/logout', function (Request $request) {
    Auth::logout();

    $request->session()->invalidate();
    $request->session()->regenerateToken();

    return redirect('/login');
})->name('logout');

/*******************************************************************************************
 * 
 * 
 * PROTEGEMOS TODAS LAS RUTAS
 * 
 * 
 ******************************************************************************************/

Route::middleware(['auth'])->group(function () 
{

  Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

  /*******************************************************************************************
   * 
   * 
   * MODULO DE AREA
   * 
   * 
   ******************************************************************************************/

  // Ruta para mostrar el Dashboard
  Route::get('admin/indexArea', [AreaController::class, 'index'])->name('indexArea');

  // Ruta para mostrar el formulario de crear un nuevo registro
  Route::get('admin/createArea', [AreaController::class, 'create'])->name('createArea');

  // Ruta para guardar la informacion en la DB
  Route::post('admin/storeArea',[AreaController::class,'store'])->name('storeArea');

  // Ruta para mostrar los datos del registro
  Route::get('admin/showArea/{id}',[AreaController::class,'show'])->name('showArea');

  // Ruta para editar los datos 
  Route::get('admin/editArea/{id}',[AreaController::class,'edit'])->name('editArea');

  // Ruta para actualizar los datos
  Route::put('admin/updateArea/{id}',[AreaController::class,'update'])->name('updateArea');

  // Ruta para eliminar los datos
  Route::get('admin/deleteArea/{id}',[AreaController::class,'delete'])->name('deleteArea');

  // Ruta para mostrar mis Areas
  Route::get('admin/configuracion/misAreas',[AreaController::class,'misAreas'])->name('misAreas');

  /*******************************************************************************************
   * 
   * 
   * MODULO DE USUARIOS
   * 
   * 
   ******************************************************************************************/

  // Ruta para mostrar el Dashboard
  Route::get('admin/indexUsuario',[UsuarioController::class, 'index'])->name('indexUsuario');

  // Ruta para crear usuarios
  Route::get('admin/createUsuario',[UsuarioController::class, 'create'])->name('createUsuario');

  // Ruta para guardar la informacion en la DB
  Route::post('admin/storeUsuario',[UsuarioController::class, 'store'])->name('storeUsuario');

  // Ruta para mostrar los detalles del usuario
  Route::get('admin/showUsuario/{id}',[UsuarioController::class, 'show'])->name('showUsuario');

  // Ruta para editar los datos del usuario
  Route::get('admin/editUsuario/{id}',[UsuarioController::class, 'edit'])->name('editUsuario');

  // Ruta para actualizar los datos del usuario
  Route::put('admin/updateUsuario/{id}',[UsuarioController::class,'update'])->name('updateUsuario');

  // Ruta para eliminar un usuario
  Route::get('admin/deteleUser/{id}',[UsuarioController::class,'delete'])->name('deleteUsuario');

  // Ruta para mostrar el perfil del Usuario
  Route::get('admin/usuarios/miPerfil/{id}',[UsuarioController::class,'miPerfil'])->name('miPerfil');

  /*******************************************************************************************
   * 
   * 
   * MODULO DE OFICIOS MEMORANDUMS
   * 
   * 
   ******************************************************************************************/

  Route::get('admin/documentacion-institucional/oficios/index',[DocumentoInstitucionalController::class, 'indexOficio'])->name('indexOficio');

  Route::get('admin/documentacion-institucional/oficios/create',[DocumentoInstitucionalController::class, 'createOficio'])->name('createOficio');

  Route::post('admin/documentacion-institucional/oficios/store',[DocumentoInstitucionalController::class, 'storeOficio'])->name('storeOficio');


  /*******************************************************************************************
   * 
   * 
   * MODULO DE DOCUMENTOS
   * 
   * 
    ******************************************************************************************/

  // Ruta para mostrar el dashboard
  Route::get('admin/indexDocumento',[DocumentoController::class,'index'])->name('indexDocumento');

  // Ruta para crear un nuevo documento
  Route::get('admin/createDocumento',[DocumentoController::class,'create'])->name('createDocumento');

  // Ruta para guardar la informacion en la DB
  Route::post('admin/storeDocumento',[DocumentoController::class,'store'])->name('storeDocumento');

  // Ruta para mostrrar los detalles del documento
  Route::get('admin/showDocumento/{id}',[DocumentoController::class,'show'])->name('showDocumento');

  // Ruta para generar el PDF
  Route::get('admin/pdfDocumento/{id}', [DocumentoController::class, 'pdf'])->name('pdfDocumento');

  // Ruta para foirmar el documento
  Route::put('admin/firmarDocumento/{id}', [DocumentoController::class, 'firmar'])->name('firmarDocumento');

  // Ruta para mostrar los documentos pendientes de firma
  Route::get('admin/pendientesFirmarDocumento',[DocumentoController::class, 'pendientesFirmar'])->name('pendientesFirmarDocumento');

  // Ruta para mostrar los documentos que el usuario que inicio sesion redacto
  Route::get('admin/misDocumentos',[DocumentoController::class, 'misDocumentos'])->name('misDocumentos');

  
  /*******************************************************************************************
   * 
   * 
   * DOCUMENTOS RECIBIDOS
   * 
   * 
    ******************************************************************************************/

  Route::get('admin/documentosRecibidos',[DocumentoRecibidoController::class, 'documentosRecibidos'])->name('documentosRecibidos');

  Route::get('admin/documentosTurnados/subsecretaria',[DocumentoRecibidoController::class, 'documentosTurnadosSubsecretaria'])->name('documentosTurnadosSubsecretaria');

  Route::get('admin/documentosRecibidosIndex',[DocumentoRecibidoController::class, 'documentosRecibidosIndex'])->name('documentosRecibidosIndex');

  Route::get('admin/documentosRecibidosTurnados',[DocumentoRecibidoController::class, 'documentosRecibidosTurnados'])->name('documentosRecibidosTurnados');

  Route::get('admin/documentosRecibidosTurnadosRespuestaCreate/{id}',[DocumentoRecibidoController::class, 'documentosRecibidosTurnadosRespuestaCreate'])->name('documentosRecibidosTurnadosRespuestaCreate');

  Route::put('admin/documentosRecibidosTurnadosRespuestaStore/{id}',[DocumentoRecibidoController::class, 'documentosRecibidosTurnadosRespuestaStore'])->name('documentosRecibidosTurnadosRespuestaStore');

  Route::get('admin/documentosRecibidosAtendidos',[DocumentoRecibidoController::class, 'documentosRecibidosAtendidos'])->name('documentosRecibidosAtendidos');

  Route::get('admin/documentosRecibidosCreate',[DocumentoRecibidoController::class, 'documentosRecibidosCreate'])->name('documentosRecibidosCreate');

  Route::post('admin/documentosRecibidosStore',[DocumentoRecibidoController::class, 'documentosRecibidosStore'])->name('documentosRecibidosStore');

  Route::get('admin/documentosRecibidosTurnar/{id}',[DocumentoRecibidoController::class, 'documentosRecibidosTurnar'])->name('documentosRecibidosTurnar');

  Route::post('admin/documentosRecibidosTurnarStore/{id}',[DocumentoRecibidoController::class, 'documentosRecibidosTurnarStore'])->name('documentosRecibidosTurnarStore');

  Route::get('admin/documentosRecibidosCargar/{id}',[DocumentoRecibidoController::class, 'documentosRecibidosCargar'])->name('documentosRecibidosCargar');

  Route::put('admin/documentosRecibidosCargarStore/{id}',[DocumentoRecibidoController::class, 'documentosRecibidosCargarStore'])->name('documentosRecibidosCargarStore');

  Route::get('admin/documentosRecibidosShow/{id}',[DocumentoRecibidoController::class, 'documentosRecibidosShow'])->name('documentosRecibidosShow');

  Route::get('admin/documentosRecibidosEdit/{id}',[DocumentoRecibidoController::class, 'documentosRecibidosEdit'])->name('documentosRecibidosEdit');

  Route::put('admin/documentosRecibidosUpdate/{id}',[DocumentoRecibidoController::class, 'documentosRecibidosUpdate'])->name('documentosRecibidosUpdate');

  Route::get('documentos-recibidos/{id}/ver',[DocumentoRecibidoController::class, 'verDocumento'])->name('verDocumento');

  Route::get('documentos-recibidos-respuesta/{id}/ver',[DocumentoRecibidoController::class, 'verDocumentoRespuesta'])->name('verDocumentoRespuesta');

  Route::get('admin/documentosRecibidosUpdate/documentosRecibidosExport', [DocumentoRecibidoController::class, 'documentosRecibidosExport'])->name('documentosRecibidosExport');

  Route::delete('admin/documentos-recibidos/documentosRecibidosDestroy/{id}', [DocumentoRecibidoController::class, 'documentosRecibidosDestroy'])->name('documentosRecibidosDestroy');

  // Panel de Control para mostrar todos los recibidos
  Route::get('admin/documentosRecibidos/documentosRecibidosPanelDeControl',[DocumentoRecibidoController::class, 'documentosRecibidosPanelDeControl'])->name('documentosRecibidosPanelDeControl');


  /*******************************************************************************************
   * 
   * 
   * REPORTES
   * 
   * 
    ******************************************************************************************/

  Route::get('/admin/reportes/ficha-tecnica/{id}', [ReporteController::class, 'fichaTecnicaPDF'])->name('fichaTecnicaPDF');
  
  /*******************************************************************************************
   * 
   * 
   * CONFIGURACION PARA TITULAR DE UNIDAD
   * 
   * 
    ******************************************************************************************/

  // Ruta para mostrar las jefaturas a su cargo
  Route::get('admin/miUnidad',[AreaController::class,'miUnidad'])->name('miUnidad');

  /*******************************************************************************************
   * 
   * 
   * CONFIGURACION PARA DIRECTORIO
   * 
   * 
    ******************************************************************************************/

  Route::get('admin/directorio/index',[DirectorioController::class,'directorioIndex'])->name('directorioIndex');

  Route::get('admin/sirectorio/edit/{id}',[DirectorioController::class,'directorioEdit'])->name('directorioEdit');

  Route::put('admin/sirectorio/update/{id}',[DirectorioController::class,'directorioUpdate'])->name('directorioUpdate');

  /*******************************************************************************************
   * 
   * 
   * SALA DE JUNTAS
   * 
   * 
    ******************************************************************************************/

  Route::get('admin/despacho/sala-de-juntas',[DirectorioController::class,'salaDeJuntasIndex'])->name('salaDeJuntasIndex');



});

