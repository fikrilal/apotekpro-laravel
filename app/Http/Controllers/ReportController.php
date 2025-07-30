<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Drug;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ReportController extends Controller
{
    /**
     * Display sales report with filters and analytics.
     */
    public function salesReport(Request $request)
    {
        try {
            // Get filter parameters
            $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
            $endDate = $request->get('end_date', Carbon::now()->format('Y-m-d'));
            $customerId = $request->get('customer_id');
            
            // Validate date range
            if (Carbon::parse($startDate)->gt(Carbon::parse($endDate))) {
                return back()->with('error', 'Start date cannot be after end date.');
            }

            // Base query for sales in date range
            $salesQuery = Sale::with(['customer', 'saleDetails.drug'])
                ->whereBetween('TglNota', [$startDate, $endDate]);

            // Apply customer filter if provided
            if ($customerId) {
                $salesQuery->where('KdPelanggan', $customerId);
            }

            // Get sales with pagination
            $sales = $salesQuery->orderBy('TglNota', 'desc')->paginate(15);

            // Calculate summary statistics
            $totalSales = $salesQuery->count();
            
            // Calculate total revenue using stored sale prices
            $allSales = $salesQuery->with('saleDetails')->get();
            $totalRevenue = 0;
            
            foreach ($allSales as $sale) {
                // Calculate using stored sale prices
                $subtotal = $sale->saleDetails->sum(function ($detail) {
                    return $detail->Jumlah * $detail->HargaJual;
                });
                $totalRevenue += $subtotal - ($sale->Diskon ?? 0);
            }
            
            $averageOrderValue = $totalSales > 0 ? $totalRevenue / $totalSales : 0;

            // Get top customers by purchase volume
            $topCustomers = Sale::select('KdPelanggan', DB::raw('COUNT(*) as order_count'))
                ->with('customer')
                ->whereBetween('TglNota', [$startDate, $endDate])
                ->groupBy('KdPelanggan')
                ->orderByDesc('order_count')
                ->take(5)
                ->get();

            // Calculate total spent for each customer
            foreach ($topCustomers as $customer) {
                $customerSales = Sale::where('KdPelanggan', $customer->KdPelanggan)
                    ->whereBetween('TglNota', [$startDate, $endDate])
                    ->with('saleDetails')
                    ->get();
                
                $totalSpent = 0;
                foreach ($customerSales as $sale) {
                    $subtotal = $sale->saleDetails->sum(function ($detail) {
                        return $detail->Jumlah * $detail->HargaJual;
                    });
                    $totalSpent += $subtotal - ($sale->Diskon ?? 0);
                }
                $customer->total_spent = $totalSpent;
            }

            // Get best selling drugs
            $topDrugs = DB::table('penjualan_detail')
                ->join('penjualan', 'penjualan_detail.Nota', '=', 'penjualan.Nota')
                ->join('tabel_obat', 'penjualan_detail.KdObat', '=', 'tabel_obat.KdObat')
                ->select('tabel_obat.NmObat', 'tabel_obat.KdObat', 
                    DB::raw('SUM(penjualan_detail.Jumlah) as total_quantity'),
                    DB::raw('SUM(penjualan_detail.Jumlah * penjualan_detail.HargaJual) as total_revenue'))
                ->whereBetween('penjualan.TglNota', [$startDate, $endDate])
                ->groupBy('tabel_obat.KdObat', 'tabel_obat.NmObat')
                ->orderByDesc('total_revenue')
                ->take(5)
                ->get();

            // Monthly trend data for charts (last 12 months)
            $monthlyData = Sale::select(
                    DB::raw('YEAR(TglNota) as year'),
                    DB::raw('MONTH(TglNota) as month'),
                    DB::raw('COUNT(*) as sales_count'),
                    DB::raw('SUM(Total) as total_revenue')
                )
                ->where('TglNota', '>=', Carbon::now()->subMonths(12))
                ->groupBy('year', 'month')
                ->orderBy('year')
                ->orderBy('month')
                ->get();

            // Get all customers for filter dropdown
            $customers = Customer::orderBy('NmPelanggan')->get();

            return view('reports.sales', compact(
                'sales',
                'totalSales',
                'totalRevenue',
                'averageOrderValue',
                'topCustomers',
                'topDrugs',
                'monthlyData',
                'customers',
                'startDate',
                'endDate',
                'customerId'
            ));

        } catch (\Exception $e) {
            \Log::error('Error loading sales report: ' . $e->getMessage());
            return redirect()->route('dashboard')
                ->with('error', 'Error loading sales report: ' . $e->getMessage());
        }
    }

    /**
     * Export sales report to PDF or Excel.
     */
    public function exportSalesReport(Request $request)
    {
        // This will be implemented later for export functionality
        return back()->with('info', 'Export functionality will be available soon.');
    }
}
