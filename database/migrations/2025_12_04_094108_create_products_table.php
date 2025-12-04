<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
 public function up()
{
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('name');              // Sesuai validasi 'name'
        $table->decimal('price', 15, 2);     // Sesuai validasi 'price' (numeric)
        $table->integer('stock');            // Sesuai validasi 'stock' (integer)
        $table->string('sku')->unique();     // Sesuai validasi 'sku' (unique)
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
