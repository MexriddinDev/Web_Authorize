<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('user_security_factors', function (Blueprint $table) {
            $table->string('secret_question')->nullable()->after('graphical_tolerance');
            $table->string('secret_question_custom')->nullable()->after('secret_question');
            $table->text('secret_answer')->nullable()->after('secret_question_custom');
        });
    }

    public function down(): void
    {
        Schema::table('user_security_factors', function (Blueprint $table) {
            $table->dropColumn([
                'secret_question',
                'secret_question_custom',
                'secret_answer',
            ]);
        });
    }
};
