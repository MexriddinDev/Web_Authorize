<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('social_accounts', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('cascade');

            $table->string('provider');      // google, github, facebook va h.k.
            $table->string('provider_id');   // Providerdan keladigan user ID
            $table->string('avatar')->nullable();

            $table->timestamps();

            // Bir xil provider va provider_id bir nechta bo'lmasligi uchun
            $table->unique(['provider', 'provider_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('social_accounts');
    }
};
