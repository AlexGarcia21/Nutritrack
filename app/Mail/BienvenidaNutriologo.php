<?php

// Espacio de nombres para la clase de correo
namespace App\Mail;

// Importar las características de Laravel para manejo de colas y serialización
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

/**
 * Clase para enviar correo de bienvenida a nutriólogos
 * 
 * Esta clase se encarga de generar y enviar el correo de bienvenida
 * cuando un nuevo nutriólogo se registra en el sistema NutriTrack.
 */
class BienvenidaNutriologo extends Mailable
{
    // Permite encolar el correo y serializar modelos
    use Queueable, SerializesModels;

    // Propiedad pública que almacena el nombre del nutriólogo
    public $nombre;

    /**
     * Constructor de la clase
     * 
     * @param string $nombre El nombre del nutriólogo que recibirá el correo
     */
    public function __construct($nombre)
    {
        // Asignar el nombre a la propiedad de instancia
        $this->nombre = $nombre;
    }

    /**
     * Construir el correo
     * 
     * Define el asunto y contenido HTML del correo de bienvenida
     * Retorna la instancia de correo configurada
     * 
     * @return $this
     */
    public function build()
    {
        // Establecer el asunto del correo
        return $this->subject('¡Bienvenido al equipo de NutriTrack!')
                    // Configurar el contenido HTML del correo con estilos CSS
                    ->html("
                        <!-- Encabezado con saludo personalizado -->
                        <h2 style='color: #2c3e50;'>Hola, {$this->nombre}</h2>
                        <!-- Párrafo informando la creación exitosa de cuenta -->
                        <p>Tu cuenta ha sido creada con éxito en el sistema <strong>NutriTrack Pro</strong>.</p>
                        <!-- Párrafo indicando que puede acceder al sistema -->
                        <p>Ya puedes acceder a tu tablero para gestionar dietas y pacientes.</p>
                        <br>
                        <!-- Botón con enlace al login -->
                        <a href='http://127.0.0.1:8000/login' style='background: #3498db; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;'>Ir al Login</a>
                    ");
    }
}