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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('creado_en');
            $table->string('actualizado');
            $table->string('abreviation');
            $table->string('nombre');
            $table->string('descripcion');
            $table->string('tiempo_esti');
            $table->integer('precio');
            $table->string('orden_visualizacion');
            $table->string('recomendaciones');
            $table->boolean('requiere_cita');
           
            $table->foreignId('status_id')->constrained('statuses')->onDelete('cascade');
          
            $table->foreignId('bussines_id')->constrained('businesses')->onDelete('cascade');

            $table->foreignId('category_id')->constrained('categories')->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
