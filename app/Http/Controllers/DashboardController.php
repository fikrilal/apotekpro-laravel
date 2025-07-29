<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\Customer;
use App\Models\Drug;
use App\Models\Sale;
use App\Models\Purchase;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display the main dashboard.
     */
    public function index()
    {
        try {
            // Basic statistics
            $stats = [
                'total_suppliers' => Supplier::count(),
                'total_customers' => Customer::count(),
                'total_drugs' => Drug::count(),
                'active_drugs' => Drug::where('Stok', '>', 0)->count(),
                'total_purchases' => Purchase::count(),
            ];

            // Low stock drugs (stock < 10)
            $lowStockDrugs = Drug::with('supplier')
                                ->where('Stok', '<', 10)
                                ->orderBy('Stok', 'asc')
                                ->get();

            return view('dashboard', compact('stats', 'lowStockDrugs'));
            
        } catch (\Exception $e) {
            Log::error('Error loading dashboard: ' . $e->getMessage());
            
            // Return dashboard with minimal data if there's an error
            $stats = [
                'total_suppliers' => 0,
                'total_customers' => 0,
                'total_drugs' => 0,
                'active_drugs' => 0,
                'total_purchases' => 0,
            ];
            
            $lowStockDrugs = collect(); // Empty collection
            
            return view('dashboard', compact('stats', 'lowStockDrugs'))
                  ->with('error', 'Some dashboard data could not be loaded');
        }
    }

    /**
     * Get dashboard data as JSON (for AJAX requests).
     */
    public function data()
    {
        try {
            $data = [
                'stats' => [
                    'total_suppliers' => Supplier::count(),
                    'total_customers' => Customer::count(),
                    'total_drugs' => Drug::count(),
                    'active_drugs' => Drug::where('Stok', '>', 0)->count(),
                    'total_purchases' => Purchase::count(),
                    'low_stock_count' => Drug::where('Stok', '<', 10)->count()
                ],
                'recent_activities' => [
                    'latest_drug' => Drug::latest()->first(['KdObat', 'NmObat', 'created_at']),
                    'latest_customer' => Customer::latest()->first(['KdPelanggan', 'NmPelanggan', 'created_at']),
                    'latest_supplier' => Supplier::latest()->first(['KdSupplier', 'NmSupplier', 'created_at']),
                    'latest_purchase' => Purchase::latest()->first(['id', 'supplier_id', 'total_amount', 'created_at'])
                ]
            ];

            return response()->json($data);
            
        } catch (\Exception $e) {
            Log::error('Error fetching dashboard data: ' . $e->getMessage());
            return response()->json(['error' => 'Unable to fetch dashboard data'], 500);
        }
    }

    /**
     * Get system health check.
     */
    public function health()
    {
        try {
            $health = [
                'database' => $this->checkDatabaseConnection(),
                'storage' => $this->checkStorageWritable(),
                'cache' => $this->checkCacheWorking(),
                'timestamp' => now()->toISOString()
            ];

            $allHealthy = collect($health)->except('timestamp')->every(function ($status) {
                return $status === true;
            });

            return response()->json([
                'status' => $allHealthy ? 'healthy' : 'degraded',
                'checks' => $health
            ], $allHealthy ? 200 : 503);
            
        } catch (\Exception $e) {
            Log::error('Health check failed: ' . $e->getMessage());
            return response()->json([
                'status' => 'unhealthy',
                'error' => 'Health check failed'
            ], 500);
        }
    }

    /**
     * Check database connection.
     */
    private function checkDatabaseConnection()
    {
        try {
            DB::connection()->getPdo();
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Check if storage is writable.
     */
    private function checkStorageWritable()
    {
        try {
            $testFile = storage_path('app/health_check.txt');
            file_put_contents($testFile, 'test');
            unlink($testFile);
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    /**
     * Check if cache is working.
     */
    private function checkCacheWorking()
    {
        try {
            cache(['health_check' => 'test'], 1);
            $value = cache('health_check');
            return $value === 'test';
        } catch (\Exception $e) {
            return false;
        }
    }
}
