<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carrinho_itens', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id');        // compatível com tb_cliente.id_cliente
            $table->integer('produto_id');     // compatível com tb_produtos.id_produto
            $table->integer('quantidade')->default(1);
            $table->timestamps();

            // Foreign keys
            $table->foreign('user_id')->references('id_cliente')->on('tb_cliente')->onDelete('cascade');
            $table->foreign('produto_id')->references('id_produto')->on('tb_produtos')->onDelete('cascade');

            $table->unique(['user_id', 'produto_id']); // evita duplicados
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carrinho_itens');
    }
};
