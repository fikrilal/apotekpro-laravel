<?php

namespace App\Http\Controllers;

use App\Models\Drug;
use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class DrugController extends Controller
{
    /**
     * Display a listing of drugs.
     */
    public function index()
    {
        try {
            $drugs = Drug::with('supplier')->latest()->paginate(10);
            
            return view('drugs.index', compact('drugs'));
        } catch (\Exception $e) {
            Log::error('Error fetching drugs: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error loading drugs');
        }
    }

    /**
     * Show the form for creating a new drug.
     */
    public function create()
    {
        $suppliers = Supplier::all();
        return view('drugs.create', compact('suppliers'));
    }

    /**
     * Store a newly created drug in storage.
     */
    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'KdObat' => 'required|string|max:20|unique:tabel_obat,KdObat',
                'NmObat' => 'required|string|max:100',
                'Jenis' => 'required|string|max:50',
                'Satuan' => 'required|string|max:20',
                'HargaBeli' => 'required|numeric|min:0',
                'HargaJual' => 'required|numeric|min:0|gte:HargaBeli',
                'Stok' => 'required|integer|min:0',
                'KdSupplier' => 'required|string|exists:tabel_supplier,KdSupplier',
                'img' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'status' => 'sometimes|in:active,inactive',
                'TanggalKadaluarsa' => 'nullable|date|after:today'
            ]);

            // Handle image upload
            if ($request->hasFile('img')) {
                $image = $request->file('img');
                $imageName = time() . '_' . $image->getClientOriginalName();
                $image->storeAs('public/products', $imageName);
                $validatedData['img'] = 'storage/products/' . $imageName;
            }

            // Set default status if not provided
            $validatedData['status'] = $validatedData['status'] ?? 'active';

            $drug = Drug::create($validatedData);

            return redirect()->route('drugs.index')
                           ->with('success', 'Drug created successfully');
                           
        } catch (ValidationException $e) {
            return redirect()->back()
                           ->withErrors($e->errors())
                           ->withInput();
        } catch (\Exception $e) {
            Log::error('Error creating drug: ' . $e->getMessage());
            return redirect()->back()
                           ->with('error', 'Error creating drug')
                           ->withInput();
        }
    }

    /**
     * Display the specified drug.
     */
    public function show(string $id)
    {
        try {
            $drug = Drug::with('supplier')->findOrFail($id);
            
            return view('drugs.show', compact('drug'));
        } catch (\Exception $e) {
            Log::error('Error showing drug: ' . $e->getMessage());
            return redirect()->route('drugs.index')
                           ->with('error', 'Drug not found');
        }
    }

    /**
     * Show the form for editing the specified drug.
     */
    public function edit(string $id)
    {
        try {
            $drug = Drug::findOrFail($id);
            $suppliers = Supplier::all();
            
            return view('drugs.edit', compact('drug', 'suppliers'));
        } catch (\Exception $e) {
            Log::error('Error editing drug: ' . $e->getMessage());
            return redirect()->route('drugs.index')
                           ->with('error', 'Drug not found');
        }
    }

    /**
     * Update the specified drug in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $drug = Drug::findOrFail($id);
            
            $validatedData = $request->validate([
                'NmObat' => 'required|string|max:100',
                'Jenis' => 'required|string|max:50',
                'Satuan' => 'required|string|max:20',
                'HargaBeli' => 'required|numeric|min:0',
                'HargaJual' => 'required|numeric|min:0|gte:HargaBeli',
                'Stok' => 'required|integer|min:0',
                'KdSupplier' => 'required|string|exists:tabel_supplier,KdSupplier',
                'img' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'status' => 'sometimes|in:active,inactive',
                'TanggalKadaluarsa' => 'nullable|date|after:today'
            ]);

            // Handle image upload
            if ($request->hasFile('img')) {
                // Delete old image if exists
                if ($drug->img && Storage::disk('public')->exists(str_replace('storage/', '', $drug->img))) {
                    Storage::disk('public')->delete(str_replace('storage/', '', $drug->img));
                }
                
                $image = $request->file('img');
                $imageName = time() . '_' . $image->getClientOriginalName();
                $image->storeAs('public/products', $imageName);
                $validatedData['img'] = 'storage/products/' . $imageName;
            }

            $drug->update($validatedData);

            return redirect()->route('drugs.index')
                           ->with('success', 'Drug updated successfully');
                           
        } catch (ValidationException $e) {
            return redirect()->back()
                           ->withErrors($e->errors())
                           ->withInput();
        } catch (\Exception $e) {
            Log::error('Error updating drug: ' . $e->getMessage());
            return redirect()->back()
                           ->with('error', 'Error updating drug')
                           ->withInput();
        }
    }

    /**
     * Remove the specified drug from storage.
     */
    public function destroy(string $id)
    {
        try {
            $drug = Drug::findOrFail($id);
            
            // Check if drug has sales or purchase history
            $hasSales = $drug->saleDetails()->count() > 0;
            $hasPurchases = $drug->purchaseDetails()->count() > 0;
            
            if ($hasSales || $hasPurchases) {
                return redirect()->route('drugs.index')
                               ->with('error', 'Cannot delete drug with transaction history');
            }
            
            $drug->delete();

            return redirect()->route('drugs.index')
                           ->with('success', 'Drug deleted successfully');
                           
        } catch (\Exception $e) {
            Log::error('Error deleting drug: ' . $e->getMessage());
            return redirect()->route('drugs.index')
                           ->with('error', 'Error deleting drug');
        }
    }

    /**
     * Search drugs by name or code.
     */
    public function search(Request $request)
    {
        try {
            $query = $request->get('q', '');
            
            $drugs = Drug::with('supplier')
                        ->where('NmObat', 'LIKE', "%{$query}%")
                        ->orWhere('KdObat', 'LIKE', "%{$query}%")
                        ->paginate(10);
            
            return view('drugs.index', compact('drugs', 'query'));
        } catch (\Exception $e) {
            Log::error('Error searching drugs: ' . $e->getMessage());
            return redirect()->route('drugs.index')
                           ->with('error', 'Error searching drugs');
        }
    }

    /**
     * Get low stock drugs.
     */
    public function lowStock()
    {
        try {
            $lowStockThreshold = 10; // Can be made configurable
            
            $drugs = Drug::with('supplier')
                        ->where('Stok', '<=', $lowStockThreshold)
                        ->where('status', 'active')
                        ->latest()
                        ->paginate(10);
            
            return view('drugs.low-stock', compact('drugs', 'lowStockThreshold'));
        } catch (\Exception $e) {
            Log::error('Error fetching low stock drugs: ' . $e->getMessage());
            return redirect()->route('drugs.index')
                           ->with('error', 'Error loading low stock drugs');
        }
    }

    /**
     * Get expired drugs.
     */
    public function expired()
    {
        try {
            $drugs = Drug::with('supplier')
                        ->expired()
                        ->orderBy('TanggalKadaluarsa', 'desc')
                        ->paginate(15);
            
            return view('drugs.expired', compact('drugs'));
        } catch (\Exception $e) {
            Log::error('Error fetching expired drugs: ' . $e->getMessage());
            return redirect()->route('drugs.index')
                           ->with('error', 'Error loading expired drugs');
        }
    }
}
