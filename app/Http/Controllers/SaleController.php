<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\SaleDetail;
use App\Models\Drug;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Carbon\Carbon;

class SaleController extends Controller
{
    /**
     * Display a listing of sales.
     */
    public function index()
    {
        try {
            $sales = Sale::with(['customer', 'saleDetails.drug'])
                        ->latest('TglNota')
                        ->paginate(15);
            
            return view('sales.index', compact('sales'));
        } catch (\Exception $e) {
            Log::error('Error fetching sales: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error loading sales');
        }
    }

    /**
     * Show the form for creating a new sale.
     */
    public function create()
    {
        try {
            $customers = Customer::orderBy('NmPelanggan')->get();
            
            // Generate sale transaction number
            $lastSale = Sale::latest('Nota')->first();
            $nextNumber = $lastSale ? 
                (int)substr($lastSale->Nota, 4) + 1 : 1;
            $saleNumber = 'SAL-' . str_pad($nextNumber, 6, '0', STR_PAD_LEFT);
            
            return view('sales.create', compact('customers', 'saleNumber'));
        } catch (\Exception $e) {
            Log::error('Error preparing sale creation: ' . $e->getMessage());
            return redirect()->route('sales.index')
                           ->with('error', 'Error preparing sale form');
        }
    }

    /**
     * Store a newly created sale in storage.
     */
    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'Nota' => 'required|string|max:20|unique:penjualan,Nota',
                'TglNota' => 'required|date',
                'KdPelanggan' => 'required|string|exists:tabel_pelanggan,KdPelanggan',
                'drugs' => 'required|array|min:1',
                'drugs.*.KdObat' => 'required|string|exists:tabel_obat,KdObat',
                'drugs.*.Jumlah' => 'required|integer|min:1',
                'drugs.*.HargaJual' => 'required|numeric|min:0',
            ]);

            DB::beginTransaction();

            // Calculate total
            $total = 0;
            foreach ($validatedData['drugs'] as $drugData) {
                // Check stock availability
                $drug = Drug::where('KdObat', $drugData['KdObat'])->first();
                if (!$drug || $drug->Stok < $drugData['Jumlah']) {
                    throw ValidationException::withMessages([
                        'drugs' => "Insufficient stock for {$drug->NmObat}. Available: {$drug->Stok}"
                    ]);
                }
                $total += $drugData['Jumlah'] * $drugData['HargaJual'];
            }

            // Create sale header
            $sale = Sale::create([
                'Nota' => $validatedData['Nota'],
                'TglNota' => $validatedData['TglNota'],
                'KdPelanggan' => $validatedData['KdPelanggan'],
                'Total' => $total,
            ]);

            // Create sale details and update stock
            foreach ($validatedData['drugs'] as $drugData) {
                SaleDetail::create([
                    'Nota' => $sale->Nota,
                    'KdObat' => $drugData['KdObat'],
                    'Jumlah' => $drugData['Jumlah'],
                    'HargaJual' => $drugData['HargaJual'],
                ]);

                // Update drug stock (decrease)
                $drug = Drug::where('KdObat', $drugData['KdObat'])->first();
                if ($drug) {
                    $drug->decrement('Stok', $drugData['Jumlah']);
                }
            }

            DB::commit();

            return redirect()->route('sales.show', $sale->Nota)
                           ->with('success', 'Sale transaction created successfully!');

        } catch (ValidationException $e) {
            DB::rollBack();
            return redirect()->back()
                           ->withErrors($e->errors())
                           ->withInput();
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error creating sale: ' . $e->getMessage());
            return redirect()->back()
                           ->with('error', 'Error creating sale transaction')
                           ->withInput();
        }
    }

    /**
     * Display the specified sale.
     */
    public function show($nota)
    {
        try {
            $sale = Sale::with(['customer', 'saleDetails.drug'])
                       ->where('Nota', $nota)
                       ->firstOrFail();
            
            return view('sales.show', compact('sale'));
        } catch (\Exception $e) {
            Log::error('Error fetching sale: ' . $e->getMessage());
            return redirect()->route('sales.index')
                           ->with('error', 'Sale not found');
        }
    }

    /**
     * Show the form for editing the specified sale.
     */
    public function edit($nota)
    {
        // For simplicity, we'll not allow editing of completed sales
        // In a real-world scenario, you might want to implement this with proper business rules
        return redirect()->route('sales.show', $nota)
                       ->with('info', 'Sales transactions cannot be edited once completed');
    }

    /**
     * Update the specified sale in storage.
     */
    public function update(Request $request, $nota)
    {
        // For simplicity, we'll not allow updating of completed sales
        return redirect()->route('sales.show', $nota)
                       ->with('info', 'Sales transactions cannot be updated once completed');
    }

    /**
     * Remove the specified sale from storage.
     */
    public function destroy($nota)
    {
        try {
            DB::beginTransaction();

            $sale = Sale::with('saleDetails')->where('Nota', $nota)->firstOrFail();

            // Restore stock for each item
            foreach ($sale->saleDetails as $detail) {
                $drug = Drug::where('KdObat', $detail->KdObat)->first();
                if ($drug) {
                    $drug->increment('Stok', $detail->Jumlah);
                }
            }

            // Delete sale details first (foreign key constraint)
            SaleDetail::where('Nota', $nota)->delete();
            
            // Delete sale
            $sale->delete();

            DB::commit();

            return redirect()->route('sales.index')
                           ->with('success', 'Sale transaction deleted and stock restored');

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error deleting sale: ' . $e->getMessage());
            return redirect()->route('sales.index')
                           ->with('error', 'Error deleting sale transaction');
        }
    }

    /**
     * Generate receipt for the sale.
     */
    public function receipt($nota)
    {
        try {
            $sale = Sale::with(['customer', 'saleDetails.drug'])
                       ->where('Nota', $nota)
                       ->firstOrFail();
            
            return view('sales.receipt', compact('sale'));
        } catch (\Exception $e) {
            Log::error('Error generating receipt: ' . $e->getMessage());
            return redirect()->route('sales.index')
                           ->with('error', 'Error generating receipt');
        }
    }

    /**
     * Get drug information for AJAX requests.
     */
    public function searchDrugs(Request $request)
    {
        try {
            $query = $request->get('q', '');
            
            $drugs = Drug::where('status', 'active')
                        ->where('Stok', '>', 0)
                        ->where(function($q) use ($query) {
                            $q->where('NmObat', 'like', "%{$query}%")
                              ->orWhere('KdObat', 'like', "%{$query}%");
                        })
                        ->limit(10)
                        ->get(['KdObat', 'NmObat', 'HargaJual', 'Stok', 'Satuan']);
            
            return response()->json($drugs);
        } catch (\Exception $e) {
            Log::error('Error searching drugs: ' . $e->getMessage());
            return response()->json(['error' => 'Error searching drugs'], 500);
        }
    }
}
