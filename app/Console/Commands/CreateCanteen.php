<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Canteen;
use App\Models\Category;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateCanteen extends Command
{
    // Ini perintah yang nanti kamu ketik di terminal
    protected $signature = 'kantin:baru';

    protected $description = 'Buat akun admin kantin baru secara manual';

    public function handle()
    {
        $this->info('--- SETUP KANTIN BARU ---');

        // 1. Tanya Data Admin
        $name = $this->ask('Nama Pemilik Kantin?');
        $email = $this->ask('Email Login?');
        $password = $this->secret('Password? (Ketik saja, tidak akan muncul di layar)');

        // Cek email duplikat
        if (User::where('email', $email)->exists()) {
            $this->error('Email sudah terdaftar!');
            return;
        }

        // 2. Buat User Admin
        $user = User::create([
            'name' => $name,
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'admin', // PENTING: Langsung set jadi admin
        ]);

        // 3. Buat Kantin Kosong
        $canteenName = $this->ask('Nama Kantinnya apa?');
        
        $canteen = Canteen::create([
            'user_id' => $user->id,
            'name' => $canteenName,
            'description' => 'Deskripsi kantin belum diisi.',
            'is_open' => true,
            'image' => null
        ]);

        // 4. Siapkan Kategori Menu
        Category::create(['canteen_id' => $canteen->id, 'name' => 'Makanan']);
        Category::create(['canteen_id' => $canteen->id, 'name' => 'Minuman']);
        Category::create(['canteen_id' => $canteen->id, 'name' => 'Snack']);

        $this->info('---------------------------------------');
        $this->info('SUKSES! Akun Kantin Berhasil Dibuat.');
        $this->info("Silakan login dengan email: $email");
    }
}