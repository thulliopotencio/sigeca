<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('montagens_kits', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kit_id')
                ->constrained('kits')
                ->restrictOnDelete();

            $table->foreignId('movimentacao_id')
                ->unique()
                ->constrained('movimentacoes_estoque')
                ->restrictOnDelete();

            $table->unsignedInteger('quantidade');

            $table->date('data_montagem');

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->timestamps();

            $table->index('data_montagem');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('montagens_kits');
    }
};
