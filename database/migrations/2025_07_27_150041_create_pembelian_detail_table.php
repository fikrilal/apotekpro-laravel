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
        Schema::create('pembelian_detail', function (Blueprint $table) {
            $table->string('Nota'); // Purchase Receipt Number (Foreign Key)
            $table->string('KdObat'); // Drug Code (Foreign Key)
            $table->integer('Jumlah'); // Quantity Purchased
            $table->timestamps();
            
            // Composite primary key
            $table->primary(['Nota', 'KdObat']);
            
            // Foreign key constraints
            $table->foreign('Nota')->references('Nota')->on('pembelian');
            $table->foreign('KdObat')->references('KdObat')->on('tabel_obat');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembelian_detail');
    }
};
