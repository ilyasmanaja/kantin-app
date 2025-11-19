<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            // Ubah jadi nullable (Boleh kosong kalau dia Guest)
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade'); 
            
            // Tambah kolom Nama Pemesan (Wajib isi kalau guest)
            $table->string('guest_name'); 
            
            $table->foreignId('canteen_id')->constrained()->onDelete('cascade');
            $table->decimal('total_price', 10, 2);
            $table->enum('status', ['pending', 'cooking', 'ready', 'completed', 'cancelled'])->default('pending');
            $table->string('payment_status')->default('unpaid'); 
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};