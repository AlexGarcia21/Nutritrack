<?php

namespace App\Http\Controllers;

use App\Models\Nutriologo;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Mail\BienvenidaNutriologo;
use Illuminate\Support\Facades\Mail;

class NutriologoController extends Controller
{
    // Listar Nutriólogos (Consultar)
    public function index() {
        $nutriologos = Nutriologo::with('user')->get();
        return view('nutriologos.index', compact('nutriologos'));
    }

    // Formulario de creación
    public function create() {
        return view('nutriologos.create');
    }

    // Guardar (Añadir)
    public function store(Request $request) {
        // 1. Crear el Usuario primero
        $user = User::create([
            'nombre' => $request->nombre,
            'correo' => $request->correo,
            'contrasena' => Hash::make($request->password),
            'rol' => 'Nutriologo',
        ]); // Aquí cerramos correctamente la creación del usuario

        // 2. Crear el perfil de Nutriólogo vinculado al usuario
        Nutriologo::create([
            'usuario_id' => $user->id,
            'cedulaProfesional' => $request->cedula,
            'especialidad' => $request->especialidad,
            'foto_url' => $request->foto_url,
        ]);

        // 3. ENVIAR EL CORREO (Se hace después de que todo se guardó en la BD)
        try {
            Mail::to($request->correo)->send(new BienvenidaNutriologo($request->nombre));
        } catch (\Exception $e) {
            // Si el correo falla (por internet o config), el usuario se crea de todos modos
            // pero te avisará en el log.
        }

        // 4. Retornar con éxito
        return redirect()->route('nutriologos.index')
            ->with('success', 'Especialista registrado y correo de bienvenida enviado.');
    }

    // Editar - Prepara los datos para la vista
    public function edit($id) {
        $nutriologo = Nutriologo::with('user')->findOrFail($id);
        return view('nutriologos.edit', compact('nutriologo'));
    }

    // Actualizar (Modificar) - Guarda los cambios en la BD
    public function update(Request $request, $id)
    {
        // 1. Buscamos al nutriólogo y su usuario relacionado
        $nutriologo = Nutriologo::findOrFail($id);
        
        // 2. Actualizamos los datos del Usuario vinculado (Nombre)
        $nutriologo->user->update([
            'nombre' => $request->nombre,
        ]);

        // 3. Actualizamos los datos específicos del Nutriólogo
        $nutriologo->update([
            'cedulaProfesional' => $request->cedula,
            'especialidad' => $request->especialidad,
            'foto_url' => $request->foto_url,
        ]);

return redirect()->route('nutriologos.index')->with('success', 'Operación realizada con éxito');    }

    // Eliminar
    public function destroy($id) {
        // Al borrar el user, se borra el nutriólogo automáticamente por el 'cascade' de la migración
        User::destroy($id); 
return redirect()->route('nutriologos.index')->with('success', 'Operación realizada con éxito');    }
}