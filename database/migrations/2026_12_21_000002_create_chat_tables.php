<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('conversaciones', function (Blueprint $table) {
            $table->id('id_conversacion');
            $table->enum('tipo', ['privada', 'grupo']);
            $table->dateTime('fecha_creacion')->useCurrent();
        });

        Schema::create('grupos', function (Blueprint $table) {
            $table->foreignId('id_conversacion')->primary()->constrained('conversaciones', 'id_conversacion')->cascadeOnDelete();
            $table->string('nombre', 100);
            $table->string('foto')->nullable();
        });

        Schema::create('participantes', function (Blueprint $table) {
            $table->foreignId('id_conversacion')->constrained('conversaciones', 'id_conversacion')->cascadeOnDelete();
            $table->foreignId('id_perfil')->constrained('perfiles', 'id_perfil')->cascadeOnDelete();
            $table->dateTime('fecha_union')->useCurrent();
            $table->boolean('es_admin')->default(false);
            $table->dateTime('ultima_lectura')->nullable();

            $table->primary(['id_conversacion', 'id_perfil']);
        });

        Schema::create('mensajes', function (Blueprint $table) {
            $table->id('id_mensaje');
            $table->foreignId('id_conversacion')->constrained('conversaciones', 'id_conversacion')->cascadeOnDelete();
            $table->foreignId('id_perfil')->constrained('perfiles', 'id_perfil')->cascadeOnDelete();
            $table->text('texto');
            $table->dateTime('fecha_envio')->useCurrent();

            $table->index(['id_conversacion', 'fecha_envio']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mensajes');
        Schema::dropIfExists('participantes');
        Schema::dropIfExists('grupos');
        Schema::dropIfExists('conversaciones');
    }
};
