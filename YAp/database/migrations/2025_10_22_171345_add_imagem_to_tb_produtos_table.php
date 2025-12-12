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
        Schema::table('tb_produtos', function (Blueprint $table) {
            // Adiciona a coluna 'imagem' para armazenar o caminho da imagem
            $table->string('imagem')->nullable()->after('ds_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tb_produtos', function (Blueprint $table) {
            // Remove a coluna caso precise desfazer a migration
            $table->dropColumn('imagem');
        });
    }
};
