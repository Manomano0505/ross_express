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
        Schema::create('otp_codes', function (Blueprint $table) {
            $table->id();

            $table->foreignId('delivery_id')->constrained()->cascadeOnDelete()->cascadeOnUpdate();

            $table->string('code_hash');
            $table->timestamp('expires_at')->nullable();

            // OTP envoyé au destinataire (receiver) après paiement confirmé
            $table->boolean('sent_to_recipient')->default(false);
            $table->timestamp('sent_at')->nullable();

            $table->timestamp('used_at')->nullable();

            // 1 OTP actif par livraison (recommandé)
            $table->unique('delivery_id');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('otp_codes');
    }
};
