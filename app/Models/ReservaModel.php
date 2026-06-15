<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReservaModel extends Model
{
    protected $table      = 'reservas';
    protected $primaryKey = 'id';
    public    $incrementing = false;
    protected $keyType    = 'string';
    public    $timestamps = false;

    protected $fillable = [
        'id',
        'usuario_id',
        'fecha',
        'estado',
        'descripcion',
        'creado_en',
    ];

    protected $casts = [
        'fecha'     => 'datetime',
        'creado_en' => 'datetime',
    ];
}
