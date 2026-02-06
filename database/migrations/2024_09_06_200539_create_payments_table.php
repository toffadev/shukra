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
        Schema::create('payments', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('order_id')->nullable();
            $table->unsignedBigInteger('donation_id')->nullable();
            $table->enum('method_type', ['card', 'paypal', 'bank_transfer', 'mobile_payment']);
            $table->text('details')->nullable();
            $table->decimal('amount', 10, 2); // Adjust precision and scale as needed
            $table->enum('status', ['pending', 'completed', 'failed']);
            $table->integer('numero')->nullable();
            $table->string('autre')->nullable();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('set null');
            $table->foreign('order_id')->references('id')->on('orders')->onDelete('set null');
            $table->foreign('donation_id')->references('id')->on('donations')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
