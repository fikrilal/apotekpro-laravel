<?php

namespace App\Http\Controllers;

use App\Models\Purchase;
use App\Models\PurchaseDetail;
use App\Models\Supplier;
use App\Models\Drug;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class PurchaseController extends Controller
{
    /**
     * Display a listing of purchases.
     */
    public function index()
    {
        try {
            $purchases = Purchase::with(['supplier', 'purchaseDetails'])
                               ->latest('TglNota')
                               ->paginate(10);
            
            return view('purchases.index', compact('purchases'));
        } catch (\Exception $e) {
            Log::error('Error fetching purchases: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error loading purchases');
        }
    }

    /**
     * Show the form for creating a new purchase.
     */
    public function create()
    {
        try {
            $suppliers = Supplier::orderBy('NmSupplier')->get();
            $drugs = Drug::with('supplier')->where('status', 'active')->orderBy('NmObat')->get();
            
            // Generate purchase order number
            $lastPurchase = Purchase::latest('Nota')->first();
            $nextNumber = $lastPurchase ? 
                (int)substr($lastPurchase->Nota, 3) + 1 : 1;
            $purchaseNumber = 'PO-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
            
            return view('purchases.create', compact('suppliers', 'drugs', 'purchaseNumber'));
        } catch (\Exception $e) {
            Log::error('Error preparing purchase creation: ' . $e->getMessage());
            return redirect()->route('purchases.index')
                           ->with('error', 'Error preparing purchase form');
        }
    }

    /**
     * Store a newly created purchase in storage.
     */
    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'Nota' => 'required|string|max:20|unique:pembelian,Nota',
                'TglNota' => 'required|date',
                'KdSupplier' => 'required|string|exists:tabel_supplier,KdSupplier',
                'Diskon' => 'nullable|numeric|min:0',
                'drugs' => 'required|array|min:1',
                'drugs.*.KdObat' => 'required|string|exists:tabel_obat,KdObat',
                'drugs.*.Jumlah' => 'required|integer|min:1',
            ]);

            DB::beginTransaction();

            // Create purchase header
            $purchase = Purchase::create([
                'Nota' => $validatedData['Nota'],
                'TglNota' => $validatedData['TglNota'],
                'KdSupplier' => $validatedData['KdSupplier'],
                'Diskon' => $validatedData['Diskon'] ?? 0,
            ]);

            // Create purchase details
            foreach ($validatedData['drugs'] as $drugData) {
                PurchaseDetail::create([
                    'Nota' => $purchase->Nota,
                    'KdObat' => $drugData['KdObat'],
                    'Jumlah' => $drugData['Jumlah'],
                ]);

                // Update drug stock
                $drug = Drug::where('KdObat', $drugData['KdObat'])->first();
                if ($drug) {
                    $drug->increment('Stok', $drugData['Jumlah']);
                }
            }

            DB::commit();

            return redirect()->route('purchases.index')
                           ->with('success', 'Purchase order created successfully');
                           
        } catch (ValidationException $e) {
            DB::rollBack();
            return redirect()->back()
                           ->withErrors($e->errors())
                           ->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating purchase: ' . $e->getMessage());
            return redirect()->back()
                           ->with('error', 'Error creating purchase order')
                           ->withInput();
        }
    }

    /**
     * Display the specified purchase.
     */
    public function show(string $id)
    {
        try {
            $purchase = Purchase::with(['supplier', 'purchaseDetails.drug'])
                              ->findOrFail($id);
            
            return view('purchases.show', compact('purchase'));
        } catch (\Exception $e) {
            Log::error('Error showing purchase: ' . $e->getMessage());
            return redirect()->route('purchases.index')
                           ->with('error', 'Purchase order not found');
        }
    }

    /**
     * Show the form for editing the specified purchase.
     */
    public function edit(string $id)
    {
        try {
            $purchase = Purchase::with(['supplier', 'purchaseDetails.drug'])
                              ->findOrFail($id);
            $suppliers = Supplier::orderBy('NmSupplier')->get();
            $drugs = Drug::with('supplier')->where('status', 'active')->orderBy('NmObat')->get();
            
            return view('purchases.edit', compact('purchase', 'suppliers', 'drugs'));
        } catch (\Exception $e) {
            Log::error('Error editing purchase: ' . $e->getMessage());
            return redirect()->route('purchases.index')
                           ->with('error', 'Purchase order not found');
        }
    }

    /**
     * Update the specified purchase in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $purchase = Purchase::findOrFail($id);
            
            $validatedData = $request->validate([
                'TglNota' => 'required|date',
                'KdSupplier' => 'required|string|exists:tabel_supplier,KdSupplier',
                'Diskon' => 'nullable|numeric|min:0',
                'drugs' => 'required|array|min:1',
                'drugs.*.KdObat' => 'required|string|exists:tabel_obat,KdObat',
                'drugs.*.Jumlah' => 'required|integer|min:1',
            ]);

            DB::beginTransaction();

            // Restore old stock before updating
            foreach ($purchase->purchaseDetails as $detail) {
                $drug = Drug::where('KdObat', $detail->KdObat)->first();
                if ($drug) {
                    $drug->decrement('Stok', $detail->Jumlah);
                }
            }

            // Delete old purchase details
            $purchase->purchaseDetails()->delete();

            // Update purchase header
            $purchase->update([
                'TglNota' => $validatedData['TglNota'],
                'KdSupplier' => $validatedData['KdSupplier'],
                'Diskon' => $validatedData['Diskon'] ?? 0,
            ]);

            // Create new purchase details
            foreach ($validatedData['drugs'] as $drugData) {
                PurchaseDetail::create([
                    'Nota' => $purchase->Nota,
                    'KdObat' => $drugData['KdObat'],
                    'Jumlah' => $drugData['Jumlah'],
                ]);

                // Update drug stock
                $drug = Drug::where('KdObat', $drugData['KdObat'])->first();
                if ($drug) {
                    $drug->increment('Stok', $drugData['Jumlah']);
                }
            }

            DB::commit();

            return redirect()->route('purchases.index')
                           ->with('success', 'Purchase order updated successfully');
                           
        } catch (ValidationException $e) {
            DB::rollBack();
            return redirect()->back()
                           ->withErrors($e->errors())
                           ->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error updating purchase: ' . $e->getMessage());
            return redirect()->back()
                           ->with('error', 'Error updating purchase order')
                           ->withInput();
        }
    }

    /**
     * Remove the specified purchase from storage.
     */
    public function destroy(string $id)
    {
        try {
            $purchase = Purchase::with('purchaseDetails')->findOrFail($id);
            
            DB::beginTransaction();

            // Restore stock for all drugs in this purchase
            foreach ($purchase->purchaseDetails as $detail) {
                $drug = Drug::where('KdObat', $detail->KdObat)->first();
                if ($drug) {
                    $drug->decrement('Stok', $detail->Jumlah);
                }
            }

            // Delete purchase details first (foreign key constraint)
            $purchase->purchaseDetails()->delete();
            
            // Delete purchase
            $purchase->delete();

            DB::commit();

            return redirect()->route('purchases.index')
                           ->with('success', 'Purchase order deleted successfully');
                           
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting purchase: ' . $e->getMessage());
            return redirect()->route('purchases.index')
                           ->with('error', 'Error deleting purchase order');
        }
    }

    /**
     * Search drugs for purchase order creation.
     */
    public function searchDrugs(Request $request)
    {
        try {
            $query = $request->get('q', '');
            
            $drugs = Drug::with('supplier')
                        ->where('status', 'active')
                        ->where(function($q) use ($query) {
                            $q->where('NmObat', 'LIKE', "%{$query}%")
                              ->orWhere('KdObat', 'LIKE', "%{$query}%");
                        })
                        ->limit(10)
                        ->get();
            
            return response()->json($drugs);
        } catch (\Exception $e) {
            Log::error('Error searching drugs: ' . $e->getMessage());
            return response()->json(['error' => 'Error searching drugs'], 500);
        }
    }

    /**
     * Generate purchase receipt/document.
     */
    public function receipt(string $id)
    {
        try {
            $purchase = Purchase::with(['supplier', 'purchaseDetails.drug'])
                              ->findOrFail($id);
            
            return view('purchases.receipt', compact('purchase'));
        } catch (\Exception $e) {
            Log::error('Error generating purchase receipt: ' . $e->getMessage());
            return redirect()->route('purchases.index')
                           ->with('error', 'Error generating purchase receipt');
        }
    }

    /**
     * Get purchase statistics for dashboard.
     */
    public function statistics()
    {
        try {
            $stats = [
                'total_purchases' => Purchase::count(),
                'today_purchases' => Purchase::whereDate('TglNota', today())->count(),
                'this_month_purchases' => Purchase::whereMonth('TglNota', now()->month)
                                                ->whereYear('TglNota', now()->year)
                                                ->count(),
                'total_purchase_amount' => Purchase::with('purchaseDetails.drug')
                                                 ->get()
                                                 ->sum('total_amount'),
                'top_suppliers' => Supplier::withCount('purchases')
                                         ->orderBy('purchases_count', 'desc')
                                         ->take(5)
                                         ->get()
            ];
            
            return response()->json($stats);
        } catch (\Exception $e) {
            Log::error('Error fetching purchase statistics: ' . $e->getMessage());
            return response()->json(['error' => 'Error fetching statistics'], 500);
        }
    }
}
