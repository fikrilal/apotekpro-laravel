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
        Schema::create('tabel_pelanggan', function (Blueprint $table) {
            $table->string('KdPelanggan')->primary(); // Customer Code (Primary Key)
            $table->string('NmPelanggan'); // Customer Name
            $table->text('Alamat'); // Address
            $table->string('Kota'); // City
            $table->string('Telpon'); // Phone Number
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tabel_pelanggan');
    }
};
