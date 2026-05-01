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
            $table->string('name'); // Sesuaikan ini dengan nama produk/title // Slug wajib unik
            $table->string('sku')->unique();
            $table->text('description')->nullable();
            $table->integer('price');
            $table->integer('stock');
            $table->string('image')->nullable(); // Boleh kosong di db, tapi di Filament kita set required
            $table->boolean('is_active')->default(true);
            $table->boolean('is_featured')->default(false);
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
