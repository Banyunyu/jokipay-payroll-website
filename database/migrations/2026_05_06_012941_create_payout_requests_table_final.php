<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        if (!Schema::hasTable('payout_requests')) {
            Schema::create('payout_requests', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('worker_id');
                $table->decimal('amount', 12, 2);
                $table->decimal('worker_balance_before', 12, 2);
                $table->decimal('worker_balance_after', 12, 2);
                $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
                $table->text('note')->nullable();
                $table->timestamp('approved_at')->nullable();
                $table->timestamps();
                
                $table->foreign('worker_id')->references('id')->on('workers')->onDelete('cascade');
            });
        }
    }

    public function down()
    {
        Schema::dropIfExists('payout_requests');
    }
};