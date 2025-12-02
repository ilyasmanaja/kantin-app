<?php

use App\Models\Order;
use App\Models\Category;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MenuController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\CanteenController;
use App\Http\Controllers\ProfileController;
use Inertia\Inertia;
use Carbon\Carbon; // <--- PENTING UNTUK STATISTIK

// --- HALAMAN PUBLIK (PEMBELI) ---

// 1. Daftar Kantin (Home)
Route::get('/', [HomeController::class, 'index'])->name('home');

// 2. Detail Kantin & Menu
Route::get('/canteen/{canteen}', [HomeController::class, 'showCanteen'])->name('canteen.show');

// 3. Proses Pesanan (Checkout)
Route::post('/order', [OrderController::class, 'store'])->name('order.store');

// 4. Tracking Pesanan (Struk)
Route::get('/track-order/{order}', [OrderController::class, 'show'])->name('order.track');


require __DIR__ . '/auth.php';


// --- HALAMAN KHUSUS ADMIN (BUTUH LOGIN) ---
Route::middleware(['auth', 'verified'])->group(function () {

    // 1. DASHBOARD ADMIN (Dengan Statistik)
    Route::get('/dashboard', function () {
        $user = Auth::user();
        $canteen = $user->canteen()->with('menus')->first();

        // Kalau admin baru belum punya kantin, lempar ke setup
        if (!$canteen && $user->role === 'admin') {
            return redirect()->route('canteen.create');
        }
        
        $categories = Category::all(); 

        // Siapkan Data Statistik & Pesanan
        $orders = [];
        $stats = [
            'today_revenue' => 0,
            'today_orders' => 0,
            'pending_orders' => 0
        ];

        if ($canteen) {
            // Ambil Pesanan
            $orders = Order::where('canteen_id', $canteen->id)
                ->with(['items.menu', 'user'])
                ->orderBy('created_at', 'desc')
                ->get();

            // Hitung Statistik Hari Ini
            $todayOrders = $orders->filter(function ($order) {
                return $order->created_at->isToday();
            });

            $stats['today_orders'] = $todayOrders->count();
            $stats['today_revenue'] = $todayOrders->where('status', 'completed')->sum('total_price');
            $stats['pending_orders'] = $orders->where('status', 'pending')->count();
        }

        return Inertia::render('Dashboard', [
            'canteen' => $canteen,
            'categories' => $categories,
            'orders' => $orders,
            'stats' => $stats // Kirim data statistik ke Vue
        ]);
    })->name('dashboard');

    // API KHUSUS UNTUK AUTO-REFRESH PESANAN
    Route::get('/api/dashboard/orders', function () {
        $user = Auth::user();
        $canteen = $user->canteen;

        if (!$canteen) return response()->json([]);

        // Ambil data pesanan terbaru
        $orders = \App\Models\Order::where('canteen_id', $canteen->id)
            ->with(['items.menu', 'user'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Hitung ulang statistik (biar widget angka juga update)
        $todayOrders = $orders->filter(fn($o) => $o->created_at->isToday());
        $stats = [
            'today_revenue' => $todayOrders->where('status', 'completed')->sum('total_price'),
            'today_orders' => $todayOrders->count(),
            'pending_orders' => $orders->where('status', 'pending')->count(),
        ];

        return response()->json([
            'orders' => $orders,
            'stats' => $stats
        ]);
    })->name('api.dashboard.orders');

    // 2. MANAGEMEN KANTIN
    Route::get('/setup-canteen', [CanteenController::class, 'create'])->name('canteen.create');
    Route::post('/setup-canteen', [CanteenController::class, 'store'])->name('canteen.store');
    
    // ---> INI YANG KAMU TANYAKAN (UPDATE PROFIL KANTIN) <---
    Route::post('/canteen/update', [CanteenController::class, 'update'])->name('canteen.update');
    
    // Update Status Pesanan
    Route::post('/order/{order}/status', [OrderController::class, 'updateStatus'])->name('order.updateStatus');

    // 3. MANAGEMEN MENU
    Route::post('/menu', [MenuController::class, 'store'])->name('menu.store');
    Route::post('/menu/{menu}/toggle', [MenuController::class, 'toggleAvailability'])->name('menu.toggle');
    Route::put('/menu/{menu}', [MenuController::class, 'update'])->name('menu.update');
    Route::post('/menu/{menu}', [MenuController::class, 'update'])->name('menu.update.post');
    Route::delete('/menu/{menu}', [MenuController::class, 'destroy'])->name('menu.delete');

    // 4. PROFILE USER
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});