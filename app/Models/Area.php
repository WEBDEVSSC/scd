<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Area extends Model
{
    use HasFactory;

    protected $table = 'areas'; 

    public function oficios()
    {
        return $this->hasMany(ConsecutivoOficio::class, 'area_id');
    }

    public function oficiosEmitidos()
    {
        return $this->hasMany(ConsecutivoOficio::class, 'emisor_id');
    }

    public function oficiosRecibidos()
    {
        return $this->hasMany(ConsecutivoOficio::class, 'destinatario_id');
    }
}
