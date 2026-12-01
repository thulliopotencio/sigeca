<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('presencas_evento', function (Blueprint $table) {
            $table->id();
            $table->foreignId('evento_id')->constrained('eventos')->cascadeOnDelete();
            $table->foreignId('pessoa_id')->nullable()->constrained('pessoas')->nullOnDelete();
            $table->foreignId('familia_id')->nullable()->constrained('familias')->nullOnDelete();
            $table->boolean('presente')->default(true);
            $table->boolean('kit_separado')->default(false);
            $table->boolean('kit_entregue')->default(false);
            $table->unsignedInteger('quantidade_kits')->default(1);
            $table->timestamp('registrado_em')->nullable();
            $table->foreignId('registrado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->unique(['evento_id', 'pessoa_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('presencas_evento');
    }
};