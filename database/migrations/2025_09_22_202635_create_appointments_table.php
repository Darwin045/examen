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
        Schema::create('appointments', function (Blueprint $table) {
            $table->id();
            $table->string('creado_en');
            $table->string('actualizado');
            $table->string('nota');
            $table->string('fecha');
            $table->string('fecha_fin');
            $table->string('tiempo_estimado');
            $table->text('descripcion_cancel');

            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
          
            $table->foreignId('bussines_id')->constrained('businesses')->onDelete('cascade');

            $table->foreignId('status_id')->constrained('statuses')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('appointments');
    }
};
