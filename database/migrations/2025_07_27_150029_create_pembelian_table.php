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
        Schema::create('pembelian', function (Blueprint $table) {
            $table->string('Nota')->primary(); // Purchase Receipt Number (Primary Key)
            $table->date('TglNota'); // Transaction Date
            $table->string('KdSupplier'); // Supplier Code (Foreign Key)
            $table->decimal('Diskon', 10, 2)->default(0); // Discount Amount
            $table->timestamps();
            
            // Foreign key constraint
            $table->foreign('KdSupplier')->references('KdSupplier')->on('tabel_supplier');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembelian');
    }
};
