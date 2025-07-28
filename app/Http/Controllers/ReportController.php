<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\Drug;
use App\Models\Supplier;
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
            $supplierId = $request->get('supplier_id');
            
            // Validate date range
            if (Carbon::parse($startDate)->gt(Carbon::parse($endDate))) {
                return back()->with('error', 'Start date cannot be after end date.');
            }

            // Base query for purchases in date range
            $purchasesQuery = Purchase::with(['supplier', 'purchaseDetails.drug'])
                ->whereBetween('TglNota', [$startDate, $endDate]);

            // Apply supplier filter if provided
            if ($supplierId) {
                $purchasesQuery->where('KdSupplier', $supplierId);
            }

            // Get purchases with pagination
            $purchases = $purchasesQuery->orderBy('TglNota', 'desc')->paginate(10);

            // Calculate summary statistics
            $totalPurchases = $purchasesQuery->count();
            
            // Calculate total amount using drug purchase prices
            $allPurchases = $purchasesQuery->with('purchaseDetails.drug')->get();
            $totalAmount = 0;
            
            foreach ($allPurchases as $purchase) {
                // Calculate using drug purchase prices
                $subtotal = $purchase->purchaseDetails->sum(function ($detail) {
                    return $detail->Jumlah * ($detail->drug->HargaBeli ?? 0);
                });
                $totalAmount += $subtotal - ($purchase->Diskon ?? 0);
            }
            
            $averageOrderValue = $totalPurchases > 0 ? $totalAmount / $totalPurchases : 0;

            // Get top suppliers by purchase volume
            $topSuppliers = Purchase::select('KdSupplier', DB::raw('COUNT(*) as order_count'))
                ->with('supplier')
                ->whereBetween('TglNota', [$startDate, $endDate])
                ->groupBy('KdSupplier')
                ->orderBy('order_count', 'desc')
                ->take(5)
                ->get();

            // Calculate total spent for each supplier
            foreach ($topSuppliers as $supplier) {
                $supplierPurchases = Purchase::where('KdSupplier', $supplier->KdSupplier)
                    ->whereBetween('TglNota', [$startDate, $endDate])
                    ->with('purchaseDetails.drug')
                    ->get();
                
                $totalSpent = 0;
                foreach ($supplierPurchases as $purchase) {
                    $subtotal = $purchase->purchaseDetails->sum(function ($detail) {
                        return $detail->Jumlah * ($detail->drug->HargaBeli ?? 0);
                    });
                    $totalSpent += $subtotal - ($purchase->Diskon ?? 0);
                }
                $supplier->total_spent = $totalSpent;
            }

            // Get most purchased drugs
            $topDrugs = DB::table('pembelian_detail')
                ->join('pembelian', 'pembelian_detail.Nota', '=', 'pembelian.Nota')
                ->join('tabel_obat', 'pembelian_detail.KdObat', '=', 'tabel_obat.KdObat')
                ->select('tabel_obat.NmObat', 'tabel_obat.KdObat', 
                    DB::raw('SUM(pembelian_detail.Jumlah) as total_quantity'),
                    DB::raw('SUM(pembelian_detail.Jumlah * tabel_obat.HargaBeli) as total_value'))
                ->whereBetween('pembelian.TglNota', [$startDate, $endDate])
                ->groupBy('tabel_obat.KdObat', 'tabel_obat.NmObat')
                ->orderBy('total_value', 'desc')
                ->take(5)
                ->get();

            // Monthly trend data for charts (last 12 months)
            $monthlyData = Purchase::select(
                    DB::raw('YEAR(TglNota) as year'),
                    DB::raw('MONTH(TglNota) as month'),
                    DB::raw('COUNT(*) as order_count')
                )
                ->where('TglNota', '>=', Carbon::now()->subMonths(12))
                ->groupBy('year', 'month')
                ->orderBy('year')
                ->orderBy('month')
                ->get();

            // Get all suppliers for filter dropdown
            $suppliers = Supplier::orderBy('NmSupplier')->get();

            return view('reports.sales', compact(
                'purchases',
                'totalPurchases',
                'totalAmount',
                'averageOrderValue',
                'topSuppliers',
                'topDrugs',
                'monthlyData',
                'suppliers',
                'startDate',
                'endDate',
                'supplierId'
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

    /**
     * Display inventory report.
     */
    public function inventoryReport()
    {
        // Placeholder for inventory report
        return back()->with('info', 'Inventory report functionality will be available soon.');
    }

    /**
     * Display financial report.
     */
    public function financialReport()
    {
        // Placeholder for financial report
        return back()->with('info', 'Financial report functionality will be available soon.');
    }
}
