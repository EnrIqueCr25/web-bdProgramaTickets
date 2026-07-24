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
        Schema::create('atencion_tickets', function (Blueprint $table) {
            $table->id('id_atencion');
            $table->unsignedBigInteger('id_ticket');
            $table->foreign('id_ticket')->references('id_ticket')->on('tickets')->onDelete('cascade');
            $table->foreignId('usuario_atendio')->constrained('users')->onDelete('restrict');
            $table->text('descripcion_atencion');
            $table->string('archivo_adjunto', 255)->nullable();
            $table->timestamp('fecha_atencion')->useCurrent();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('atencion_tickets');
    }
};
