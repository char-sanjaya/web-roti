<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Worker;
use App\Models\User;
use App\Models\Order;
use App\Models\TransactionHistory;
use App\Models\Payment;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB; // <-- Pastikan DB di-import

/**
 * Class DashboardController
 *
 * Handles the logic for displaying the main dashboard tailored
 * to the user's role (Admin, Worker, User).
 *
 * @package App\Http\Controllers
 */
class DashboardController extends Controller
{
    /**
     * Display the dashboard view based on the authenticated user's role.
     */
    public function index()
    {
        $role = Auth::user()->role;

        if ($role == 'admin') {
            return $this->adminDashboard();
        } elseif ($role == 'worker') {
            return $this->workerDashboard();
        } elseif ($role == 'user') {
            return $this->userDashboard();
        } elseif ($role == 'owner') {
            return $this->ownerDashboard();
        } else {
            // Fallback for any other roles or if role is not set
            return redirect('/')->with('error', 'Akses tidak sah.');
        }
    }

    /**
     * Prepares and returns the data for the Admin dashboard.
     */
    private function adminDashboard()
    {
        // --- Key Metrics ---
        $userCount = User::where('role', 'user')->count();
        $workerCount = Worker::count();
        $orderCount = Order::count();
        $productCount = Product::count();
        $totalRevenue = Order::where('payment_status', 'paid')->sum('total_price');

        // --- Chart Data (Monthly Orders) ---
        $currentYear = Carbon::now()->year;
        $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];

        // ===================================================================
        // ======================== PERUBAHAN DI SINI ========================
        // ===================================================================
        // Cek tipe koneksi database default
        $connection = config('database.default');
        $driver = config("database.connections.{$connection}.driver");
        
        // Pilih fungsi tanggal yang sesuai dengan driver database
        if ($driver === 'sqlite') {
            $monthExpression = "strftime('%m', created_at)";
        } else {
            // Default untuk MySQL, PostgreSQL, dll.
            $monthExpression = "MONTH(created_at)";
        }

        $ordersPerMonth = Order::select(
                DB::raw("{$monthExpression} as month"),
                DB::raw("COUNT(*) as count")
            )
            ->whereYear('created_at', $currentYear)
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get()
            ->keyBy('month');
        // ===================================================================
        // ======================= AKHIR DARI PERUBAHAN ======================
        // ===================================================================


        $orderCounts = [];
        // Loop dari 1 sampai 12 untuk memastikan semua bulan ada
        foreach (range(1, 12) as $m) {
            // Format bulan '01', '02', dst. jika menggunakan strftime
            $monthKey = ($driver === 'sqlite') ? sprintf('%02d', $m) : $m;
            $orderCounts[] = $ordersPerMonth->get($monthKey)->count ?? 0;
        }
        
        // --- Latest Orders for dashboard table ---
        $latestOrders = Order::with('user')->orderBy('created_at', 'desc')->take(5)->get();

        return view('dashboards.dashboard', compact(
            'userCount', 'workerCount', 'orderCount', 'productCount', 'totalRevenue', 
            'orderCounts', 'months', 'latestOrders'
        ));
    }

    /**
     * Prepares and returns the data for the Worker dashboard.
     */
    private function workerDashboard()
    {
        $worker = Worker::where('user_id', Auth::id())->first();

        if (!$worker) {
            // Handle case where user has role 'worker' but no worker record
             return view('dashboards.dashboard')->with('error', 'Profil pekerja tidak ditemukan.');
        }

        // --- Worker's Task Metrics ---
        $totalTasks = TransactionHistory::where('worker_id', $worker->id)->count();
        $ongoingTasks = TransactionHistory::where('worker_id', $worker->id)->where('status', 'ongoing')->count();
        $completedTasks = TransactionHistory::where('worker_id', $worker->id)->where('status', 'completed')->count();

        // --- Recent assignments for dashboard table ---
        $recentAssignments = TransactionHistory::with('order.user')
            ->where('worker_id', $worker->id)
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();
            
        return view('dashboards.dashboard', compact('totalTasks', 'ongoingTasks', 'completedTasks', 'recentAssignments'));
    }

    /**
     * Prepares and returns the data for the regular User dashboard.
     */
    private function userDashboard()
    {
        // --- User's Order Metrics ---
        $orderCount = Order::where('user_id', Auth::id())->count();
        $pendingOrders = Order::where('user_id', Auth::id())->whereIn('status', ['pending', 'processing'])->count();
        $completedOrders = Order::where('user_id', Auth::id())->where('status', 'completed')->count();
        
        // --- Recent orders for dashboard table ---
        $recentOrders = Order::where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        return view('dashboards.dashboard', compact('orderCount', 'pendingOrders', 'completedOrders', 'recentOrders'));
    }
    /**
     * Prepares and returns the data for the Owner dashboard.
     */
    private function ownerDashboard()
    {
        // --- Owner's Key Metrics ---
        $userCount = User::where('role', 'user')->count();
        $workerCount = Worker::count();
        $orderCount = Order::count();
        $productCount = Product::count();
        $totalRevenue = Order::where('payment_status', 'paid')->sum('total_price');
        // --- Monthly Orders Chart Data ---
        $currentYear = Carbon::now()->year;
        $months = ['Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];  
        $ordersPerMonth = Order::select(
                DB::raw("MONTH(created_at) as month"),
                DB::raw("COUNT(*) as count")
            )
            ->whereYear('created_at', $currentYear)
            ->groupBy('month')
            ->orderBy('month', 'asc')
            ->get()
            ->keyBy('month');
        $orderCounts = [];
        // Loop dari 1 sampai 12 untuk memastikan semua bulan ada
        foreach (range(1, 12) as $m) {
            $orderCounts[] = $ordersPerMonth->get($m)->count ?? 0;
        }

        // --- Latest Orders for dashboard table ---
        $latestOrders = Order::with('user')->orderBy('created_at', 'desc')->take(5)->get();

        return view('dashboards.dashboard', compact(
            'userCount', 'workerCount', 'orderCount', 'productCount', 'totalRevenue', 'ordersPerMonth', 'months', 'orderCounts', 'latestOrders'
        ));
    }


    /**
     * Handle the request to show the owner dashboard.
     */
    public function ownerIndex()
    {
        return $this->ownerDashboard();
    }
}