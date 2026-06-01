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
        Schema::create('payement_links', function (Blueprint $table) {
            $table->id();
            $table->integer('grant_id')->nullable();
            $table->string('token')->nullable();
            $table->boolean('status')->default(0);
            $table->string('transactionuuid')->nullable();
            $table->string('token_link');
            $table->integer('delivery_id');
            $table->integer('user_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payement_links');
    }
};
