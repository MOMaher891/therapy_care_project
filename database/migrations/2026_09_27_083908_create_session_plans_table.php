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
        Schema::create('session_plans', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // e.g. جلسة علاج نفسي فردي
            $table->decimal('price', 8, 2); // e.g. 500.00
            $table->decimal('original_price', 8, 2)->nullable(); // e.g. 600.00
            $table->unsignedSmallInteger('duration_minutes')->default(45); // e.g. 45 mins
            $table->unsignedSmallInteger('sessions_count')->default(1); // 1 = single session, 4 = package of 4
            $table->text('description')->nullable();
            $table->json('features')->nullable(); // list of bullet points/features
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();
        });

        if (Schema::hasTable('appointments') && !Schema::hasColumn('appointments', 'session_plan_id')) {
            Schema::table('appointments', function (Blueprint $table) {
                $table->foreignId('session_plan_id')->nullable()->after('patient_id')->constrained('session_plans')->nullOnDelete();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('appointments') && Schema::hasColumn('appointments', 'session_plan_id')) {
            Schema::table('appointments', function (Blueprint $table) {
                $table->dropForeign(['session_plan_id']);
                $table->dropColumn('session_plan_id');
            });
        }

        Schema::dropIfExists('session_plans');
    }
};
