
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('eventos', function (Blueprint $table) {
            $table->id();

            $table->string('titulo', 255);
            $table->text('descricao')->nullable();

            $table->dateTime('data_inicio');
            $table->dateTime('data_fim')->nullable();

            $table->string('local', 255)->nullable();
            $table->string('responsavel', 255)->nullable();

            $table->unsignedInteger('limite_participantes')->nullable();

            $table->string('situacao', 30)->default('Agendado');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('eventos');
    }
};
