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
        Schema::create('deliveries', function (Blueprint $table) {
            $table->id();

            $table->string('reference')->unique();

            // Client (peut être null si invité)
            $table->foreignId('client_id')->nullable()->constrained('users')->nullOnDelete();

            // Livreur assigné
            $table->foreignId('courier_id')->nullable()->constrained('users')->nullOnDelete();

            // Adresses + geo optionnel
            $table->string('pickup_address');
            $table->decimal('pickup_lat', 10, 7)->nullable();
            $table->decimal('pickup_lng', 10, 7)->nullable();

            $table->string('dropoff_address');
            $table->decimal('dropoff_lat', 10, 7)->nullable();
            $table->decimal('dropoff_lng', 10, 7)->nullable();

            // Colis
            $table->string('package_type'); // documents/nourriture/fragile/autre
            $table->text('package_description')->nullable();

            // Expéditeur
            $table->string('sender_name');
            $table->string('sender_phone');
            $table->string('sender_email');
            $table->string('sender_address')->nullable();

            // Destinataire
            $table->string('recipient_name');
            $table->string('recipient_phone');
            $table->string('recipient_email');
            $table->string('recipient_address')->nullable();

            //Connexion
            $table->enum('access_mode', ['GUEST', 'AUTO_ACCOUNT']);
            
            // Paiement
            $table->enum('payer', ['SENDER', 'RECIPIENT']);
            $table->enum('payment_status', ['PENDING', 'PAID', 'FAILED'])->default('PENDING');

            $table->string('reason')->nullable();

            // Statut livraison
            $table->string('status')->default('PENDING');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('deliveries');
    }
};
