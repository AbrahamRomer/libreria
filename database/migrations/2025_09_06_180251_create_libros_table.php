<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('libros', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('autor')->nullable();
            $table->string('isbn')->nullable()->unique();
            $table->string('editorial')->nullable();
            $table->string('fecha_publicacion')->nullable();
            $table->text('descripcion')->nullable();
            $table->string('portada_url')->nullable();
            $table->integer('stock')->default(1);

            // Nuevos campos para compra/descarga
            $table->boolean('es_gratuito')->default(false);
            $table->string('link_descarga')->nullable();
            $table->string('link_compra')->nullable();

            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('libros');
    }
};
