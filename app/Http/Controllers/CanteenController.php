<?php

namespace App\Http\Controllers;

use App\Models\Canteen;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class CanteenController extends Controller
{
    // Tampilkan Form Pembuatan Kantin
    public function create()
    {
        // Cek kalau admin sudah punya kantin, jangan buat lagi (langsung redirect ke dashboard)
        if (Auth::user()->canteen) {
            return redirect()->route('dashboard');
        }

        return Inertia::render('Canteen/Create');
    }

    // Simpan Data Kantin ke Database
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Max 2MB
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('canteens', 'public');
        }

        // Buat kantin baru untuk user yang sedang login
        Auth::user()->canteen()->create([
            'name' => $request->name,
            'description' => $request->description,
            'image' => $imagePath,
            'is_open' => true
        ]);

        return redirect()->route('dashboard');
    }

    // Update Data Kantin (Nama, Deskripsi, Foto)
    public function update(Request $request)
    {
        $canteen = Auth::user()->canteen;

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'image' => 'nullable|image|max:2048', // Max 2MB
        ]);

        $data = [
            'name' => $request->name,
            'description' => $request->description,
        ];

        // Cek apakah ada upload foto baru?
        if ($request->hasFile('image')) {
            // Hapus foto lama biar server gak penuh (Optional, tapi bagus)
            if ($canteen->image) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($canteen->image);
            }
            // Simpan foto baru
            $data['image'] = $request->file('image')->store('canteens', 'public');
        }

        $canteen->update($data);

        return redirect()->back();
    }
}