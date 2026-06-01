<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('courier_applications', function (Blueprint $table) {
            $table->string('address');
            $table->string('experience')->nullable();
            $table->string('driver_licence')->nullable();
            $table->string('assurance')->nullable();
            $table->string('email')->unique();
            $table->string('source')->nullable(); // Comment avez-vous connu notre service
        });
    }

    public function down(): void
    {
        Schema::table('courier_applications', function (Blueprint $table) {
            $table->dropColumn([
                'address',
                'experience',
                'driver_licence',
                'assurance',
                'email',
                'source',
            ]);
        });
    }
};
