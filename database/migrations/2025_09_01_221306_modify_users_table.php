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
            // Agregar campo role_id
            $table->unsignedBigInteger('role_id')->after('remember_token');

            // Agregar foreign key hacia roles
            $table->foreign('role_id')->references('id')->on('roles')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Primero eliminar la foreign key
            $table->dropForeign(['role_id']);
            // Luego eliminar la columna
            $table->dropColumn('role_id');
        });
    }

};
