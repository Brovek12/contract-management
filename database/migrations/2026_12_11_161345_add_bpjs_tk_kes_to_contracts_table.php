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
    Schema::table('contracts', function (Blueprint $table) {
        $table->boolean('has_bpjs_tk')->default(true)->after('has_bpjs');
        $table->boolean('has_bpjs_kes')->default(true)->after('has_bpjs_tk');
    });

    // salin nilai lama supaya data kontrak yang sudah ada tidak berubah
    DB::statement('UPDATE contracts SET has_bpjs_tk = (has_bpjs::int = 1), has_bpjs_kes = (has_bpjs::int = 1)');
}

public function down(): void
{
    Schema::table('contracts', function (Blueprint $table) {
        $table->dropColumn(['has_bpjs_tk', 'has_bpjs_kes']);
    });
}
};
