<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('user_security_factors', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('phone', 20)->nullable();
            $table->boolean('sms_enabled')->default(false);
            $table->timestamp('sms_verified_at')->nullable();
            $table->boolean('face_enabled')->default(false);
            $table->longText('face_descriptor')->nullable();
            $table->boolean('graphical_enabled')->default(false);
            $table->string('graphical_image')->nullable()->default('challenge-1.jpg');
            $table->longText('graphical_points')->nullable();
            $table->decimal('graphical_tolerance', 5, 4)->default(0.0350);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_security_factors');
    }
};
