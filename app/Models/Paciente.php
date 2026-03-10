<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Paciente extends Model
{
    // Configuraciones de la llave primaria
    protected $primaryKey = 'usuario_id';
    public $incrementing = false; // El ID viene de la tabla Users

    protected $fillable = [
        'usuario_id',
        'nutriologo_id',
        'edad',
        'pesoActual',
        'altura',
        'imc'
    ];

    /**
     * Accessor para calcular el IMC automáticamente.
     * Uso: $paciente->valor_imc
     */
    public function getValorImcAttribute()
    {
        if ($this->altura > 0) {
            // Fórmula: peso / altura^2
            return round($this->pesoActual / ($this->altura * $this->altura), 2);
        }
        return 0;
    }

    // --- RELACIONES ---

    /**
     * Relación: Un paciente es un Usuario básico
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    /**
     * Relación: Un paciente pertenece a un Nutriólogo
     */
    public function nutriologo(): BelongsTo
    {
        return $this->belongsTo(Nutriologo::class, 'nutriologo_id', 'usuario_id');
    }

    /**
     * Relación: Un paciente tiene muchas métricas (historial)
     */
    public function metricas(): HasMany
    {
        return $this->hasMany(Metrica::class, 'paciente_id', 'usuario_id');
    }
}