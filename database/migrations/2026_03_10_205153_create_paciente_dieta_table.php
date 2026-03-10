<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('paciente_dieta', function (Blueprint $table) {
    $table->foreignId('paciente_id')->constrained('pacientes', 'usuario_id');
    $table->foreignId('dieta_id')->constrained('dietas', 'idDieta');
    $table->primary(['paciente_id', 'dieta_id']);
});
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('paciente_dieta');
    }
};
