<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('seguimientos', function (Blueprint $table) {
            $table->foreignId('id_seguidor')->constrained('perfiles', 'id_perfil')->cascadeOnDelete();
            $table->foreignId('id_seguido')->constrained('perfiles', 'id_perfil')->cascadeOnDelete();
            $table->dateTime('fecha')->useCurrent();

            $table->primary(['id_seguidor', 'id_seguido']);
        });

        Schema::create('publicaciones', function (Blueprint $table) {
            $table->id('id_publicacion');
            $table->foreignId('id_perfil')->constrained('perfiles', 'id_perfil')->cascadeOnDelete();
            $table->text('pie_foto')->nullable();
            $table->string('ubicacion')->nullable();
            $table->dateTime('fecha_publicacion')->useCurrent()->index();
        });

        Schema::create('imagenes', function (Blueprint $table) {
            $table->foreignId('id_publicacion')->constrained('publicaciones', 'id_publicacion')->cascadeOnDelete();
            $table->unsignedSmallInteger('num_imagen');
            $table->string('ruta');

            $table->primary(['id_publicacion', 'num_imagen']);
        });

        Schema::create('etiquetas', function (Blueprint $table) {
            $table->foreignId('id_publicacion')->constrained('publicaciones', 'id_publicacion')->cascadeOnDelete();
            $table->foreignId('id_perfil')->constrained('perfiles', 'id_perfil')->cascadeOnDelete();

            $table->primary(['id_publicacion', 'id_perfil']);
        });

        Schema::create('me_gusta', function (Blueprint $table) {
            $table->foreignId('id_publicacion')->constrained('publicaciones', 'id_publicacion')->cascadeOnDelete();
            $table->foreignId('id_perfil')->constrained('perfiles', 'id_perfil')->cascadeOnDelete();
            $table->dateTime('fecha')->useCurrent();

            $table->primary(['id_publicacion', 'id_perfil']);
        });

        Schema::create('comentarios', function (Blueprint $table) {
            $table->id('id_comentario');
            $table->foreignId('id_publicacion')->constrained('publicaciones', 'id_publicacion')->cascadeOnDelete();
            $table->foreignId('id_perfil')->constrained('perfiles', 'id_perfil')->cascadeOnDelete();
            $table->text('texto');
            $table->dateTime('fecha')->useCurrent();
        });

        // Blueprint no tiene CHECK; los tests usan SQLite, que no admite añadirlo después.
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'])) {
            DB::statement('ALTER TABLE seguimientos ADD CONSTRAINT seguimientos_no_a_si_mismo CHECK (id_seguidor <> id_seguido)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('comentarios');
        Schema::dropIfExists('me_gusta');
        Schema::dropIfExists('etiquetas');
        Schema::dropIfExists('imagenes');
        Schema::dropIfExists('publicaciones');
        Schema::dropIfExists('seguimientos');
    }
};
