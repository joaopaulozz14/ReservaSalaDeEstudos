<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Sala extends Model
{
    protected $fillable = [
        'nome',
        'capacidade',
        'status',
    ];

    //Uma sala pode ter muitas reservas em datas diferentes
    public function reservas()
    {
        return $this->hasMany(Reserva::class);
    }
}
