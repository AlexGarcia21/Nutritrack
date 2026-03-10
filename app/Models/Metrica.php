<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Metrica extends Model
{
    protected $table = 'metricas';
    protected $primaryKey = 'idMetrica';

    protected $fillable = [
        'paciente_id',
        'fecha',
        'peso',
        'grasaCorporal',
        'imc',
    ];

    /**
     * Relación: Una métrica pertenece a un Paciente específico
     */
    public function paciente(): BelongsTo
    {
        return $this->belongsTo(Paciente::class, 'paciente_id', 'usuario_id');
    }
}