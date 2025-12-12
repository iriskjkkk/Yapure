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
        Schema::create('tb_favoritos', function (Blueprint $table) {
            $table->id('id_favorito');

            // Use bigint para bater com as PK das outras tabelas
            $table->unsignedBigInteger('id_cliente');
            $table->unsignedBigInteger('id_produto');

            $table->timestamps();

            $table->foreign('id_cliente')
                ->references('id_cliente')
                ->on('tb_cliente')
                ->onDelete('cascade');

            $table->foreign('id_produto')
                ->references('id_produto')
                ->on('tb_produto')
                ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tb_favoritos');
    }
};
