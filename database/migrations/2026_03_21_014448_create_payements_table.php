<?php

use App\Models\User;
use App\Models\Delivery;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('payements', function (Blueprint $table) {
            $table->id();
            $table->integer('grant_id')->nullable();
            $table->string('token')->nullable();
            $table->boolean('status')->default(0);
            $table->string('transactionuuid')->nullable();
            $table->string('token_link');
            $table->foreignIdFor(Delivery::class)->constrained()->restrictOnDelete()->restrictUpdate();
            $table->foreignIdFor(User::class)->constrained()->restrictOnDelete()->restrictUpdate()->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payements');
    }
};
