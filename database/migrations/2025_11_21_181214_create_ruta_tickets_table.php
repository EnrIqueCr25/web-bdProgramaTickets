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
        Schema::create('ruta_tickets', function (Blueprint $table) {
            $table->id('id_ruta');
            $table->unsignedBigInteger('id_ticket');
            $table->foreign('id_ticket')->references('id_ticket')->on('tickets')->onDelete('cascade');
            $table->foreignId('usuario_origen')->constrained('users')->onDelete('restrict');
            $table->foreignId('usuario_destino')->constrained('users')->onDelete('restrict');
            $table->enum('accion', ['atender', 'conocimiento', 'visto_bueno'])->default('atender');
            $table->timestamp('fecha')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ruta_tickets');
    }
};
