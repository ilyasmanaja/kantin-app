<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;

class MenuController extends Controller
{
    // Simpan Menu Baru
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:categories,id', // Kita akan fix kategori nanti
            'image' => 'nullable|image|max:2048',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('menus', 'public');
        }

        // Simpan ke database via relasi kantin user
        Auth::user()->canteen->menus()->create([
            'name' => $request->name,
            'price' => $request->price,
            'category_id' => $request->category_id, // Sementara hardcode atau dropdown
            'image' => $imagePath,
            'is_available' => true
        ]);

        return Redirect::route('dashboard');
    }

    // Toggle Status Menu (Ada/Habis) - Fitur ON/OFF di Mockup
    public function toggleAvailability(Menu $menu)
    {
        // Pastikan menu ini milik kantin si user (Security Check)
        if ($menu->canteen_id !== Auth::user()->canteen->id) {
            abort(403);
        }

        $menu->update([
            'is_available' => !$menu->is_available
        ]);

        return back(); // Kembali ke halaman sebelumnya
    }

    // Hapus Menu
    public function destroy(Menu $menu)
    {
        if ($menu->canteen_id !== Auth::user()->canteen->id) {
            abort(403);
        }
        $menu->delete();
        return back();
    }

    public function update(Request $request, Menu $menu)
    {
        // Security Check - pastikan menu ini milik kantin si user
        if ($menu->canteen_id !== Auth::user()->canteen->id) {
            abort(403);
        }

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Handle Image Upload
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('menus', 'public');
            $validated['image'] = $path;
        }

        $menu->update($validated);

        return back();
    }
}