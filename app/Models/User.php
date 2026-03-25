<?php

namespace App\Models; // Define el namespace del modelo dentro de la aplicación

// Importación de clases necesarias de Laravel
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable; // Clase base para autenticación
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

// Definición del modelo User que extiende de Authenticatable (para login)
class User extends Authenticatable
{
    // Traits que agregan funcionalidad al modelo
    use HasFactory, Notifiable;

    // Campos que se pueden llenar de forma masiva (mass assignment)
    protected $fillable = [
        'nombre',
        'correo',
        'contrasena',
        'rol',
    ];

    // Sobrescribe el método para indicar que la contraseña se guarda en 'contrasena'
    public function getAuthPassword()
    {
        return $this->contrasena;
    }

    // ======================
    // Relaciones
    // ======================

    // Relación uno a uno: un usuario tiene un nutriólogo
    public function nutriologo(): HasOne
    {
        return $this->hasOne(Nutriologo::class, 'usuario_id');
    }

    // Relación uno a uno: un usuario tiene un paciente
    public function paciente(): HasOne
    {
        return $this->hasOne(Paciente::class, 'usuario_id');
    }

    // Relación uno a muchos: un usuario puede enviar muchos mensajes
    public function mensajesEnviados(): HasMany
    {
        return $this->hasMany(Mensaje::class, 'emisor_id');
    }

    // Relación uno a muchos: un usuario puede recibir muchos mensajes
    public function mensajesRecibidos(): HasMany
    {
        return $this->hasMany(Mensaje::class, 'receptor_id');
    }

    // ======================
    // Métodos de ayuda para el Dashboard
    // ======================

    // Verifica si el usuario tiene rol de Administrador
    public function esAdmin(): bool {
        return $this->rol === 'Administrador';
    }

    // Verifica si el usuario tiene rol de Nutriólogo
    public function esNutriologo(): bool {
        return $this->rol === 'Nutriologo';
    }

    // Verifica si el usuario tiene rol de Paciente
    public function esPaciente(): bool {
        return $this->rol === 'Paciente';
    }

    // Campos ocultos al convertir el modelo a JSON (por seguridad)
    protected $hidden = [
        'contrasena',
    ];
}