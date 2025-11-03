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
        Schema::create('product', function (Blueprint $table) {
            $table->id(); // Kolom ID auto-increment
            $table->string('product_name');
            $table->string('unit');
            $table->string('desc');
            $table->text('barang_masuk')->nullable(); // nullable() berarti boleh kosong
            $table->integer('stock') ->default(0); // default(0) berarti nilai awal adalah 0
            $table->string('supplier');
            $table->timestamps(); // Membuat kolom created_at dan updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product');
    }
};
