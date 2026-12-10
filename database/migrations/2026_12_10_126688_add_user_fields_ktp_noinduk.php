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
    Schema::table('users', function (Blueprint $table) {
      $table->string('no_ktp', 16)->nullable()->unique()->after('stopped_at');
        $table->date('tanggal_lahir')->nullable()->after('stopped_at');
    });
}

public function down()
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn('no_ktp');
        $table->dropColumn('tanggal_lahir');
    });
}
};
