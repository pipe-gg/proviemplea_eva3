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
        Schema::create('contactos_solicitados', function (Blueprint $table) {
            $table->uuid('id')->primary();

            // Relaciones Foreign Key con UUID
            $table->foreignUuid('empresa_id')->constrained('empresas')->onDelete('cascade');
            $table->foreignUuid('persona_id')->constrained('personas')->onDelete('cascade');

            // Flujo del proceso de selección
            $table->string('estado')->default('pendiente');
            // valores posibles: pendiente, contactado, entrevista, seleccionado, no-seleccionado, proceso-cerrado

            $table->text('notas_admin')->nullable();

            // Auditoría de fechas del proceso
            $table->timestamp('fecha_contacto')->nullable();
            $table->timestamp('fecha_entrevista')->nullable();
            $table->timestamp('fecha_resultado')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('contactos_solicitados');
    }
};
