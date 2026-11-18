<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'nombres',
        'apellidos',
        'correo',
        'departamento',
        'categoria',
        'titulo',
        'descripcion',
        'tecnico',
        'estado'
    ];

    // La relación va aquí adentro, debidamente ubicada
    public function updates()
    {
        return $this->hasMany(TicketUpdate::class);
    }
}