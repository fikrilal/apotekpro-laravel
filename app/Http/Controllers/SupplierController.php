<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class SupplierController extends Controller
{
    /**
     * Display a listing of suppliers.
     */
    public function index()
    {
        try {
            $suppliers = Supplier::latest()->paginate(10);
            
            return view('suppliers.index', compact('suppliers'));
        } catch (\Exception $e) {
            Log::error('Error fetching suppliers: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error loading suppliers');
        }
    }

    /**
     * Show the form for creating a new supplier.
     */
    public function create()
    {
        return view('suppliers.create');
    }

    /**
     * Store a newly created supplier in storage.
     */
    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'KdSupplier' => 'required|string|max:20|unique:tabel_supplier,KdSupplier',
                'NmSupplier' => 'required|string|max:100',
                'Alamat' => 'required|string|max:255',
                'Kota' => 'required|string|max:50',
                'Telpon' => 'required|string|max:20'
            ]);

            $supplier = Supplier::create($validatedData);

            return redirect()->route('suppliers.index')
                           ->with('success', 'Supplier created successfully');
                           
        } catch (ValidationException $e) {
            return redirect()->back()
                           ->withErrors($e->errors())
                           ->withInput();
        } catch (\Exception $e) {
            Log::error('Error creating supplier: ' . $e->getMessage());
            return redirect()->back()
                           ->with('error', 'Error creating supplier')
                           ->withInput();
        }
    }

    /**
     * Display the specified supplier.
     */
    public function show(string $id)
    {
        try {
            $supplier = Supplier::findOrFail($id);
            
            // Load related drugs with pagination
            $drugs = $supplier->drugs()->paginate(5);
            
            return view('suppliers.show', compact('supplier', 'drugs'));
        } catch (\Exception $e) {
            Log::error('Error showing supplier: ' . $e->getMessage());
            return redirect()->route('suppliers.index')
                           ->with('error', 'Supplier not found');
        }
    }

    /**
     * Show the form for editing the specified supplier.
     */
    public function edit(string $id)
    {
        try {
            $supplier = Supplier::findOrFail($id);
            
            return view('suppliers.edit', compact('supplier'));
        } catch (\Exception $e) {
            Log::error('Error editing supplier: ' . $e->getMessage());
            return redirect()->route('suppliers.index')
                           ->with('error', 'Supplier not found');
        }
    }

    /**
     * Update the specified supplier in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $supplier = Supplier::findOrFail($id);
            
            $validatedData = $request->validate([
                'NmSupplier' => 'required|string|max:100',
                'Alamat' => 'required|string|max:255',
                'Kota' => 'required|string|max:50',
                'Telpon' => 'required|string|max:20'
            ]);

            $supplier->update($validatedData);

            return redirect()->route('suppliers.index')
                           ->with('success', 'Supplier updated successfully');
                           
        } catch (ValidationException $e) {
            return redirect()->back()
                           ->withErrors($e->errors())
                           ->withInput();
        } catch (\Exception $e) {
            Log::error('Error updating supplier: ' . $e->getMessage());
            return redirect()->back()
                           ->with('error', 'Error updating supplier')
                           ->withInput();
        }
    }

    /**
     * Remove the specified supplier from storage.
     */
    public function destroy(string $id)
    {
        try {
            $supplier = Supplier::findOrFail($id);
            
            // Check if supplier has associated drugs
            if ($supplier->drugs()->count() > 0) {
                return redirect()->route('suppliers.index')
                               ->with('error', 'Cannot delete supplier with associated drugs');
            }
            
            $supplier->delete();

            return redirect()->route('suppliers.index')
                           ->with('success', 'Supplier deleted successfully');
                           
        } catch (\Exception $e) {
            Log::error('Error deleting supplier: ' . $e->getMessage());
            return redirect()->route('suppliers.index')
                           ->with('error', 'Error deleting supplier');
        }
    }
}
