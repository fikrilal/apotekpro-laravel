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
        Schema::create('keranjang', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id'); // User who owns the cart
            $table->string('KdObat'); // Drug code (references tabel_obat)
            $table->integer('qty'); // Quantity
            $table->decimal('harga', 10, 2); // Price per unit
            $table->timestamps();
            
            // Foreign key constraints
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('KdObat')->references('KdObat')->on('tabel_obat')->onDelete('cascade');
            
            // Ensure one cart item per user per drug
            $table->unique(['user_id', 'KdObat']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('keranjang');
    }
};
