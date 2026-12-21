<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('cv_clientes', function (Blueprint $table) {
            $table->id('id_cliente');
            $table->foreignId('id_perfil')->unique()->constrained('perfiles', 'id_perfil');
            $table->string('telefono', 15)->nullable();
            $table->dateTime('fecha_alta')->useCurrent();
            $table->string('direccion', 200)->nullable();
        });

        Schema::create('cv_metodos_pago', function (Blueprint $table) {
            $table->id('id_metodo');
            $table->foreignId('id_cliente')->constrained('cv_clientes', 'id_cliente');
            $table->enum('tipo', ['tarjeta', 'bizum', 'en_mano']);
            $table->string('titular', 100)->nullable();
            $table->char('ultimos_digitos', 4)->nullable();
            $table->date('caducidad')->nullable();
            $table->string('token_pasarela')->nullable();
        });

        Schema::create('cv_productos', function (Blueprint $table) {
            $table->id('id_producto');
            $table->string('nombre', 200);
            $table->text('descripcion');
            $table->string('marca', 100)->nullable();
            $table->text('caracteristicas')->nullable();
            $table->enum('categoria', ['libro', 'electronica', 'moda', 'otro']);
            $table->string('imagen_catalogo')->nullable();
            $table->boolean('verificado')->default(false);
        });

        Schema::create('cv_editoriales', function (Blueprint $table) {
            $table->id('id_editorial');
            $table->string('nombre', 100)->unique();
        });

        Schema::create('cv_autores', function (Blueprint $table) {
            $table->id('id_autor');
            $table->string('nombre', 100);
            $table->string('apellidos', 100);
        });

        Schema::create('cv_libros', function (Blueprint $table) {
            $table->foreignId('id_producto')->primary()->constrained('cv_productos', 'id_producto')->cascadeOnDelete();
            $table->string('isbn', 13)->unique();
            $table->unsignedSmallInteger('anio_publicacion')->nullable();
            $table->string('idioma', 30);
            $table->unsignedSmallInteger('num_paginas')->nullable();
            $table->foreignId('id_editorial')->constrained('cv_editoriales', 'id_editorial');
        });

        Schema::create('cv_electronica', function (Blueprint $table) {
            $table->foreignId('id_producto')->primary()->constrained('cv_productos', 'id_producto')->cascadeOnDelete();
            $table->string('modelo', 100);
            $table->unsignedSmallInteger('garantia_meses')->nullable();
            $table->string('num_serie', 100)->nullable();
        });

        Schema::create('cv_moda', function (Blueprint $table) {
            $table->foreignId('id_producto')->primary()->constrained('cv_productos', 'id_producto')->cascadeOnDelete();
            $table->string('talla', 20);
            $table->string('color', 50);
            $table->string('material', 100)->nullable();
        });

        Schema::create('cv_libros_autores', function (Blueprint $table) {
            $table->foreignId('id_producto')->constrained('cv_libros', 'id_producto')->cascadeOnDelete();
            $table->foreignId('id_autor')->constrained('cv_autores', 'id_autor');

            $table->primary(['id_producto', 'id_autor']);
        });

        Schema::create('cv_compras', function (Blueprint $table) {
            $table->id('id_compra');
            $table->foreignId('id_cliente')->constrained('cv_clientes', 'id_cliente');
            $table->foreignId('id_metodo')->constrained('cv_metodos_pago', 'id_metodo');
            $table->dateTime('fecha')->useCurrent();
            $table->string('estado', 20)->default('confirmada');
            $table->string('direccion_envio', 200)->nullable();
            $table->decimal('gastos_envio', 8, 2)->default(0);
        });

        Schema::create('cv_anuncios', function (Blueprint $table) {
            $table->id('id_anuncio');
            $table->foreignId('id_vendedor')->constrained('cv_clientes', 'id_cliente');
            $table->foreignId('id_producto')->constrained('cv_productos', 'id_producto');
            $table->decimal('precio', 8, 2);
            $table->enum('estado_conservacion', ['nuevo', 'como_nuevo', 'buen_estado', 'usado']);
            $table->string('descripcion', 500)->nullable();
            $table->dateTime('fecha_alta')->useCurrent();
            $table->enum('estado', ['activo', 'vendido', 'retirado'])->default('activo');
            $table->unsignedInteger('cantidad_disponible')->default(1);
            $table->boolean('admite_ofertas')->default(false);
            $table->string('forma_entrega', 20);
            $table->string('localidad', 100);

            // Datos de la venta: NULL hasta que se vende.
            $table->foreignId('id_compra')->nullable()->constrained('cv_compras', 'id_compra');
            $table->decimal('precio_final', 8, 2)->nullable();
            $table->unsignedInteger('cantidad')->nullable();

            $table->index(['estado', 'fecha_alta']);
        });

        Schema::create('cv_fotos', function (Blueprint $table) {
            $table->foreignId('id_anuncio')->constrained('cv_anuncios', 'id_anuncio')->cascadeOnDelete();
            $table->unsignedSmallInteger('num_foto');
            $table->string('ruta');
            $table->unsignedSmallInteger('orden')->default(1);
            $table->string('texto_alt');

            $table->primary(['id_anuncio', 'num_foto']);
        });

        Schema::create('cv_ofertas', function (Blueprint $table) {
            $table->id('id_oferta');
            $table->foreignId('id_anuncio')->constrained('cv_anuncios', 'id_anuncio');
            $table->foreignId('id_cliente')->constrained('cv_clientes', 'id_cliente');
            $table->decimal('importe', 8, 2);
            $table->dateTime('fecha')->useCurrent();
            $table->string('estado', 20)->default('pendiente');
        });

        Schema::create('cv_carrito', function (Blueprint $table) {
            $table->foreignId('id_cliente')->constrained('cv_clientes', 'id_cliente');
            $table->foreignId('id_anuncio')->constrained('cv_anuncios', 'id_anuncio')->cascadeOnDelete();
            $table->dateTime('fecha_anadido')->useCurrent();

            $table->primary(['id_cliente', 'id_anuncio']);
        });

        Schema::create('cv_favoritos', function (Blueprint $table) {
            $table->foreignId('id_cliente')->constrained('cv_clientes', 'id_cliente');
            $table->foreignId('id_anuncio')->constrained('cv_anuncios', 'id_anuncio')->cascadeOnDelete();
            $table->dateTime('fecha_anadido')->useCurrent();

            $table->primary(['id_cliente', 'id_anuncio']);
        });

        // Blueprint no tiene CHECK; los tests usan SQLite, que no admite añadirlo después.
        if (in_array(DB::getDriverName(), ['mysql', 'mariadb'])) {
            DB::statement('ALTER TABLE cv_anuncios ADD CONSTRAINT cv_anuncios_precio_positivo CHECK (precio > 0)');
            DB::statement('ALTER TABLE cv_ofertas ADD CONSTRAINT cv_ofertas_importe_positivo CHECK (importe > 0)');
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('cv_favoritos');
        Schema::dropIfExists('cv_carrito');
        Schema::dropIfExists('cv_ofertas');
        Schema::dropIfExists('cv_fotos');
        Schema::dropIfExists('cv_anuncios');
        Schema::dropIfExists('cv_compras');
        Schema::dropIfExists('cv_libros_autores');
        Schema::dropIfExists('cv_moda');
        Schema::dropIfExists('cv_electronica');
        Schema::dropIfExists('cv_libros');
        Schema::dropIfExists('cv_autores');
        Schema::dropIfExists('cv_editoriales');
        Schema::dropIfExists('cv_productos');
        Schema::dropIfExists('cv_metodos_pago');
        Schema::dropIfExists('cv_clientes');
    }
};
