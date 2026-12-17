<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ConsecutivoOficio extends Model
{
    protected $table = 'consecutivos_oficios';

    protected $fillable = [
        'area_id',
        'consecutivo',
        'emisor_id',
        'destinatario_id',
        'asunto',
        'documento',
    ];

    /**
     * Área a la que pertenece el consecutivo.
     */
    public function area()
    {
        return $this->belongsTo(Area::class, 'area_id');
    }

    /**
     * Área que emite el oficio.
     */
    public function emisor()
    {
        return $this->belongsTo(Area::class, 'emisor_id');
    }

    /**
     * Área destinataria del oficio.
     */
    public function destinatario()
    {
        return $this->belongsTo(Area::class, 'destinatario_id');
    }
}
