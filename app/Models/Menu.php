<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Menu extends Model
{
    protected $table = 'menus';
    protected $primaryKey = 'idMenu';

    protected $fillable = [
        'dieta_id',
        'desayuno',
        'comida',
        'cena',
        'snacks',
    ];

    /**
     * Relación: El menú pertenece a una Dieta específica
     */
    public function dieta(): BelongsTo
    {
        return $this->belongsTo(Dieta::class, 'dieta_id', 'idDieta');
    }
}