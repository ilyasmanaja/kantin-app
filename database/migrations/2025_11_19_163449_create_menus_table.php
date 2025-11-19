<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id();
            $table->foreignId('canteen_id')->constrained()->onDelete('cascade');
            $table->foreignId('category_id')->constrained()->onDelete('cascade');
            $table->string('name'); // Nama Menu (Soto Ayam)
            $table->decimal('price', 10, 2); // Harga
            $table->string('image')->nullable();
            $table->text('description')->nullable();
            $table->boolean('is_available')->default(true); // Stok ada/habis (tombol ON/OFF di mockup)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};