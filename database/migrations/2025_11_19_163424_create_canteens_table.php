<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('canteens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Admin pemilik kantin
            $table->string('name'); // Nama Kantin (Misal: Kantin Mas Ayos)
            $table->text('description')->nullable();
            $table->boolean('is_open')->default(true); // Buka/Tutup
            $table->string('image')->nullable(); // Foto profil kantin
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('canteens');
    }
};