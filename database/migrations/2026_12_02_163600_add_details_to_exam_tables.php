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
        Schema::table('exam_questions', function (Blueprint $table) {
            $table->string('mondai_type')->nullable()->after('exam_id');
        });

        Schema::table('exam_results', function (Blueprint $table) {
            $table->unsignedSmallInteger('correct_count')->nullable()->after('score');
            $table->json('answers')->nullable()->after('is_passed');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('exam_questions', function (Blueprint $table) {
            $table->dropColumn('mondai_type');
        });

        Schema::table('exam_results', function (Blueprint $table) {
            $table->dropColumn(['correct_count', 'answers']);
        });
    }
};
