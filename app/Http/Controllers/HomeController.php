<?php

namespace App\Http\Controllers;

use App\Models\Canteen;
use App\Models\Menu;
use Illuminate\Http\Request;
use Inertia\Inertia;

class HomeController extends Controller
{
    // Halaman Utama: Menampilkan Daftar Kantin
    public function index()
    {
        // Ambil semua kantin yang statusnya BUKA (is_open = true)
        $canteens = Canteen::where('is_open', true)->get();

        return Inertia::render('Welcome', [
            'canteens' => $canteens
        ]);
    }

    // Halaman Detail Kantin: Menampilkan Menu di Kantin tersebut
    public function showCanteen(Canteen $canteen)
    {
        // Ambil menu milik kantin ini, dikelompokkan berdasarkan kategori
        // (Kita load relasi 'category' biar tau nama kategorinya)
        $menus = $canteen->menus()
            ->where('is_available', true)
            ->with('category')
            ->get()
            ->groupBy('category.name');

        return Inertia::render('Canteen/Show', [
            'canteen' => $canteen,
            'groupedMenus' => $menus
        ]);
    }
}