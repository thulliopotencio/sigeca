<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('separacoes_kits_evento', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evento_id')->constrained('eventos')->cascadeOnDelete();
            $table->foreignId('kit_id')->constrained('kits')->restrictOnDelete();
            $table->unsignedInteger('quantidade_prevista')->default(0);
            $table->unsignedInteger('quantidade_separada')->default(0);
            $table->unsignedInteger('quantidade_entregue')->default(0);
            $table->enum('status', ['pendente', 'separado', 'entregue'])->default('pendente');
            $table->foreignId('separado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('separado_em')->nullable();
            $table->timestamps();

            $table->unique(['evento_id', 'kit_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('separacoes_kits_evento');
    }
};