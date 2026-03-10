<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Mensaje extends Model
{
    protected $table = 'mensajes';
    protected $primaryKey = 'idMensaje';

    protected $fillable = [
        'contenido',
        'fechaHora',
        'emisor_id',
        'receptor_id',
    ];

    /**
     * Relación: Quién envió el mensaje
     */
    public function emisor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'emisor_id');
    }

    /**
     * Relación: Quién recibe el mensaje
     */
    public function receptor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'receptor_id');
    }
}