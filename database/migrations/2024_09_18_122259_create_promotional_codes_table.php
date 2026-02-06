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
        Schema::create('promotional_codes', function (Blueprint $table) {
            $table->id();
            $table->string('code')->unique();
            $table->decimal('discount_amount', 8, 2)->nullable(); // Montant fixe de réduction
            $table->decimal('discount_percentage', 5, 2)->nullable(); // Pourcentage de réduction
            $table->date('expires_at')->nullable();
            $table->text('conditions')->nullable(); // Conditions d'utilisation
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('promotional_codes');
    }
};
