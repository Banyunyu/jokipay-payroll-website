<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->decimal('worker_earning', 10, 2)->default(0)->after('joki_commission');
            $table->integer('estimated_days')->default(3)->after('worker_earning');
            $table->timestamp('estimated_completion')->nullable()->after('estimated_days');
            $table->timestamp('completed_at')->nullable()->after('estimated_completion');
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['worker_earning', 'estimated_days', 'estimated_completion', 'completed_at']);
        });
    }
};