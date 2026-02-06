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
        Schema::create('donations', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('order_id')->nullable();
            $table->enum('type', ['financial', 'material'])->default('financial'); // Type de don : financier ou matériel
            $table->decimal('amount', 10, 2)->nullable(); // Montant du don, nullable pour les dons matériels
            $table->boolean('anonymous')->default(false); // Si le don est anonyme
            $table->text('message')->nullable(); // Message du donateur
            $table->enum('status', ['pending', 'completed', 'paid', 'canceled'])->nullable();
            $table->string('reference')->unique();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};
