<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('jokis', function (Blueprint $table) {
            $table->string('target_rank')->nullable()->after('current_rank');
            $table->decimal('target_fee', 10, 2)->default(0)->after('target_rank');
        });
    }

    public function down()
    {
        Schema::table('jokis', function (Blueprint $table) {
            $table->dropColumn(['target_rank', 'target_fee']);
        });
    }
};