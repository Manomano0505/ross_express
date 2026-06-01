<?php

use App\Models\User;
use App\Models\CourierApplication;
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
        Schema::create('courier_application_statuses', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(CourierApplication::class)->constrained()->onUpdate('cascade')->onDelete('restrict');
            $table->foreignIdFor(User::class)->constrained()->onUpdate('cascade')->onDelete('restrict');
            $table->string('status');
            $table->datetime('date');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courier_application_statuses');
    }
};
