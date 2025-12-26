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
            $table->string('payment_no')->unique();
            $table->string('method'); // cash, card, upi, wallet, razorpay, stripe...
            $table->decimal('amount', 12, 2);
            $table->string('status')->default('pending'); // pending, success, failed, refunded
            $table->json('meta')->nullable(); // gateway response, txn_id, card_last4, upi_vpa, wallet_id
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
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
