<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('late_arrivals', function (Blueprint $table) {
            $table->id();

            // Relación con estudiante (CASCADE DELETE)
            $table->foreignId('student_id')
                  ->constrained('students')
                  ->onDelete('cascade');

            $table->date('fecha');             // Día que llegó tarde
            $table->time('hora');              // Hora de llegada
            $table->string('motivo');          // Motivo de la tardanza
            $table->boolean('tiene_excusa')->default(false); // ¿Tiene excusa?
            $table->text('observacion')->nullable();         // Observación adicional
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('late_arrivals');
    }
};