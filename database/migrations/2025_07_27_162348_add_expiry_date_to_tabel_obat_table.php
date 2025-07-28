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
        Schema::table('tabel_obat', function (Blueprint $table) {
            $table->date('TanggalKadaluarsa')->nullable()->after('status'); // Expiry Date
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tabel_obat', function (Blueprint $table) {
            $table->dropColumn('TanggalKadaluarsa');
        });
    }
};
