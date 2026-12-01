```php
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('atendimento_assistencias', function (Blueprint $table) {
            $table->id();

            $table->foreignId('atendimento_id')
                ->constrained('atendimentos')
                ->cascadeOnDelete();

            $table->string('tipo', 100);

            $table->timestamps();

            $table->unique(
                ['atendimento_id', 'tipo'],
                'atendimento_assistencias_unicas'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('atendimento_assistencias');
    }
};