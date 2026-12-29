<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void {
    Schema::create('orders', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->foreignId('shirt_campaign_id')->constrained()->onDelete('cascade');
        $table->string('size'); // S, M, L, XL
        $table->integer('quantity');
        $table->decimal('total_amount', 8, 2);
        $table->decimal('paid_amount', 8, 2)->default(0.00);
        $table->decimal('balance', 8, 2);
        $table->string('order_status')->default('pending'); // pending, partially_paid, fully_paid
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
