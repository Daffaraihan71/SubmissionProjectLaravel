<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('jurusans', function (Blueprint $table) {
        if (!Schema::hasColumn('jurusans', 'jenjang')) {
            $table->string('jenjang', 20)->nullable()->after('nama');
        }
        if (!Schema::hasColumn('jurusans', 'akreditasi')) {
            $table->string('akreditasi', 20)->nullable()->after('jenjang');
        }
        if (!Schema::hasColumn('jurusans', 'keterangan')) {
            $table->text('keterangan')->nullable()->after('akreditasi');
        }
    });
}

    public function down(): void
    {
        Schema::table('jurusans', function (Blueprint $table) {
            $table->dropColumn(['jenjang', 'akreditasi', 'keterangan']);
        });
    }
};