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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('creado_en');
            $table->string('actualizado');
            $table->string('nombres');
            $table->string('apellidos');
            $table->string('email')->unique();
            $table->string('fecha_nacimiento');
            $table->integer('genero');
            $table->string('password');
            $table->string('tipo_idetinficacion');
            $table->string('identificacion');
            $table->string('celular');
            $table->string('direccion');
            $table->string('terminos_co');

            $table->foreignId('status_id')->constrained('statuses')->onDelete('cascade');
            $table->foreignId('rol_id')->constrained('roles')->onDelete('cascade');
            $table->foreignId('bussines_id')->constrained('businesses')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
