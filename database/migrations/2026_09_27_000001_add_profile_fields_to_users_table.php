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
            $table->string('title')->nullable()->after('name');
            $table->string('specialty')->nullable()->after('title');
            $table->text('bio')->nullable()->after('specialty');
            $table->string('phone')->nullable()->after('email');
            $table->string('whatsapp')->nullable()->after('phone');
            $table->string('clinic_address')->nullable()->after('whatsapp');
            $table->decimal('session_price', 8, 2)->nullable()->default(500.00)->after('clinic_address');
            $table->string('avatar_url')->nullable()->after('session_price');
            $table->string('signature_url')->nullable()->after('avatar_url');
            $table->string('social_facebook')->nullable()->after('signature_url');
            $table->string('social_instagram')->nullable()->after('social_facebook');
            $table->string('social_linkedin')->nullable()->after('social_instagram');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'title',
                'specialty',
                'bio',
                'phone',
                'whatsapp',
                'clinic_address',
                'session_price',
                'avatar_url',
                'signature_url',
                'social_facebook',
                'social_instagram',
                'social_linkedin',
            ]);
        });
    }
};
