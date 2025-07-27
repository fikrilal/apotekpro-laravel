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
        Schema::create('tabel_supplier', function (Blueprint $table) {
            $table->string('KdSupplier')->primary(); // Supplier Code (Primary Key)
            $table->string('NmSupplier'); // Supplier Name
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
        Schema::dropIfExists('tabel_supplier');
    }
};
