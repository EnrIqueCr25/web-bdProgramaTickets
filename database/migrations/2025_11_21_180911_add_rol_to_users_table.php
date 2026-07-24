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
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'nombre')) {
                $table->string('nombre', 100)->nullable()->after('id');
            }
            if (!Schema::hasColumn('users', 'apellido')) {
                $table->string('apellido', 100)->nullable()->after('nombre');
            }
            if (!Schema::hasColumn('users', 'correo')) {
                $table->string('correo', 100)->nullable()->after('apellido');
                // Si el correo debe ser único, descomentar la siguiente línea:
                // $table->unique('correo');
            }
            if (!Schema::hasColumn('users', 'rol_id')) {
                $table->unsignedBigInteger('rol_id')->nullable()->after('correo');
                $table->foreign('rol_id')->references('id_rol')->on('roles')->onDelete('restrict');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['rol_id']);
            $table->dropColumn(['nombre', 'apellido', 'correo', 'rol_id']);
        });
    }
};
