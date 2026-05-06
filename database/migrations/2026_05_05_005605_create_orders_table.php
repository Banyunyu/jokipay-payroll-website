<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();
            $table->foreignId('joki_id')->constrained();
            $table->foreignId('rank_price_id')->constrained();
            $table->string('customer_name');
            $table->string('customer_contact');
            $table->string('game_id_customer');
            $table->decimal('total_price', 10, 2);
            $table->decimal('joki_commission', 10, 2);
            $table->enum('status', ['pending', 'in_progress', 'completed', 'cancelled'])->default('pending');
            $table->enum('payout_status', ['pending', 'requested', 'paid'])->default('pending');
            $table->text('note')->nullable();
            $table->string('before_screenshot')->nullable();
            $table->string('after_screenshot')->nullable();
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('orders');
    }
};