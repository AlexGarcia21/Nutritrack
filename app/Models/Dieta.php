<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Dieta extends Model
{
    protected $table = 'dietas';
    protected $primaryKey = 'idDieta';

    protected $fillable = [
        'nutriologo_id',
        'fechaInicio',
        'fechaFin',
        'descripcion',
    ];

    /**
     * Relación: La dieta fue creada por un Nutriólogo
     */
    public function nutriologo(): BelongsTo
    {
        return $this->belongsTo(Nutriologo::class, 'nutriologo_id', 'usuario_id');
    }

    /**
     * Relación: Una dieta tiene varios menús (desayuno, comida, etc.)
     */
    public function menus(): HasMany
    {
        return $this->hasMany(Menu::class, 'dieta_id', 'idDieta');
    }

    /**
     * Relación Muchos a Muchos: Una dieta puede estar asignada a muchos pacientes
     */
    public function pacientes(): BelongsToMany
    {
        return $this->belongsToMany(Paciente::class, 'paciente_dieta', 'dieta_id', 'paciente_id');
    }
}