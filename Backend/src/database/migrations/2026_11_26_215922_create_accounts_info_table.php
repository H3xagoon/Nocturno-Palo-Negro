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
        Schema::create('accounts_info', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->references('id')->on('users')->unique();
            $table->string('activation_code')->nullable();
            $table->enum('account_status', ['En Espera de Activacion', 'Activa', 'Inactiva']);
            $table->integer('failed_login_attempts');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('accounts_info');
    }
};
