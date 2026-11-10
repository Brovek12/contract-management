<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::table('contracts', function (Blueprint $table) {
        $table->string('stop_reason')->nullable()->after('stopped_at');
    });
}

public function down()
{
    Schema::table('contracts', function (Blueprint $table) {
        $table->dropColumn('stop_reason');
    });
}
};
