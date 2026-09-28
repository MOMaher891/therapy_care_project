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
            $table->string('academic_degree')->nullable()->after('specialty');
            $table->unsignedInteger('experience_years')->nullable()->default(5)->after('academic_degree');
            $table->text('doctor_quote')->nullable()->after('experience_years');
            $table->json('modalities')->nullable()->after('doctor_quote');
            $table->json('books')->nullable()->after('modalities');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'academic_degree',
                'experience_years',
                'doctor_quote',
                'modalities',
                'books',
            ]);
        });
    }
};
