<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    // Campos que se pueden registrar o actualizar.
    protected $fillable = [
        'title',
        'description',
        'category',
        'event_date',
        'location',
        'capacity',
    ];

    // Tipos de datos de los campos.
    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'capacity' => 'integer',
        ];
    }
}