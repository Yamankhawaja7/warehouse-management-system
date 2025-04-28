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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('product_name');
            $table->enum('unit', ['Kg', 'L', 'Piece'])->default('piece');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->double('price');
            $table->double('cost');
            $table->string('batch_no');
            $table->string('serial_no');
            $table->string('expiry_date');
            $table->string('barcode');
            $table->string('img_url');



            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
