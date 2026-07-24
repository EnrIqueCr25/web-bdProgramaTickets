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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id('id_ticket');
            $table->foreignId('id_usuario_creador')->constrained('users')->onDelete('restrict');
            $table->string('motivo', 200);
            $table->text('descripcion');
            $table->string('archivo', 255)->nullable();
            $table->enum('estado', ['borrador', 'enviado', 'en_proceso', 'atendido', 'cerrado', 'anulado', 'rechazado', 'aprobado'])->default('borrador');
            $table->timestamp('fecha_creacion')->useCurrent();
            $table->timestamp('fecha_ultimo_movimiento')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
