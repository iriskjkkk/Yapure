<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('carrinhos', function (Blueprint $table) {
            $table->id();
            $table->integer('user_id'); // compatível com tb_cliente.id_cliente
            $table->timestamps();

            $table->foreign('user_id')->references('id_cliente')->on('tb_cliente')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('carrinhos');
    }
};
