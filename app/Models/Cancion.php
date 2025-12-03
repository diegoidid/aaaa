<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CancionController extends Model
{
    protected $table = 'canciones';

    protected $fillable = [
        'nombre',
        'descripcion',
        'cantante_id',
    ];
    

    public function cantante() 
    {
        return $this->belongsTo(Cantante::class, 'cantante_id');
    }
}
