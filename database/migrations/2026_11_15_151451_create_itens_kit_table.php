<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('itens_kit', function (Blueprint $table) {
            $table->id();

            $table->foreignId('kit_id')
                ->constrained('kits')
                ->cascadeOnDelete();

            $table->foreignId('mantimento_id')
                ->constrained('mantimentos')
                ->restrictOnDelete();

            $table->decimal('quantidade', 10, 3);

            $table->timestamps();

            $table->unique(
                ['kit_id', 'mantimento_id'],
                'itens_kit_kit_mantimento_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('itens_kit');
    }
};
