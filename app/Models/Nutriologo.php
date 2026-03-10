<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Nutriologo extends Model
{
    // Nombre de la tabla
    protected $table = 'nutriologos';

    protected $primaryKey = 'usuario_id';
    public $incrementing = false; // Ya que viene del ID de User

    protected $fillable = [
        'usuario_id',
        'cedulaProfesional',
        'especialidad'
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function pacientes(): HasMany
    {
        return $this->hasMany(Paciente::class, 'nutriologo_id', 'usuario_id');
    }

    public function dietasPrescritas(): HasMany
    {
        return $this->hasMany(Dieta::class, 'nutriologo_id', 'usuario_id');
    }
}