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
        Schema::create('tabel_obat', function (Blueprint $table) {
            $table->string('KdObat')->primary(); // Drug Code (Primary Key)
            $table->string('NmObat'); // Drug Name
            $table->string('Jenis'); // Type/Category
            $table->string('Satuan'); // Unit of Measure
            $table->decimal('HargaBeli', 10, 2); // Purchase Price
            $table->decimal('HargaJual', 10, 2); // Selling Price
            $table->integer('Stok'); // Stock Quantity
            $table->string('KdSupplier'); // Supplier Code (Foreign Key)
            $table->string('img')->nullable(); // Drug Image
            $table->enum('status', ['active', 'inactive'])->default('active'); // Drug status (MVP requirement)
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
        Schema::dropIfExists('tabel_obat');
    }
};
