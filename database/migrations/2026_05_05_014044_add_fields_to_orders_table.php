<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('work_status')->default('pending')->after('status');
            $table->date('start_date')->nullable()->after('work_status');
            $table->date('completion_date')->nullable()->after('start_date');
        });
    }

    public function down()
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['work_status', 'start_date', 'completion_date']);
        });
    }
};