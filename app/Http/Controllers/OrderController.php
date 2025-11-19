<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; // Kita butuh DB Transaction

class OrderController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'canteen_id' => 'required|exists:canteens,id',
            'total_price' => 'required|numeric',
            'items' => 'required|array|min:1',
            'guest_name' => Auth::check() ? 'nullable' : 'required|string|max:255',
        ]);

        // PERUBAHAN 1: Kita tangkap hasil transaksi ke dalam variabel $order
        $order = DB::transaction(function () use ($request) {
            
            $name = Auth::check() ? Auth::user()->name : $request->guest_name;
            $userId = Auth::id();

            $order = Order::create([
                'user_id' => $userId,
                'guest_name' => $name,
                'canteen_id' => $request->canteen_id,
                'total_price' => $request->total_price,
                'status' => 'pending',
                'payment_status' => 'unpaid'
            ]);

            // 2. Isi Detail Item
            foreach ($request->items as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_id' => $item['menu_id'],
                    'quantity' => $item['quantity'],
                    'price' => $item['price'],
                    'note' => $item['note'] ?? null, // <--- TAMBAHAN PENTING
                ]);
            }

            // PERUBAHAN 2: Wajib return $order agar bisa dibaca di luar kurung kurawal
            return $order; 
        });

        // PERUBAHAN 3: Redirect ke Halaman Tracking (Bukan dashboard/back lagi)
        return redirect()->route('order.track', $order->id);
    }

    // Menampilkan Halaman Tracking Pesanan
    public function show(Order $order)
    {
        // Load detail item dan menu supaya bisa ditampilkan di struk
        $order->load(['items.menu', 'canteen']);

        return \Inertia\Inertia::render('Order/Track', [
            'order' => $order
        ]);
    }

    // Update Status Pesanan (Terima/Tolak/Selesai)
    public function updateStatus(Request $request, Order $order)
    {
        // Validasi status yang diperbolehkan
        $request->validate([
            'status' => 'required|in:pending,cooking,ready,completed,cancelled'
        ]);

        // Pastikan order ini milik kantin si admin (Security Check)
        if ($order->canteen_id !== Auth::user()->canteen->id) {
            abort(403);
        }

        $order->update([
            'status' => $request->status
        ]);

        return back();
    }
}