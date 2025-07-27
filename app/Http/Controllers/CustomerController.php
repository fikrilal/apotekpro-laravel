<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class CustomerController extends Controller
{
    /**
     * Display a listing of customers.
     */
    public function index()
    {
        try {
            $customers = Customer::latest()->paginate(10);
            
            return view('customers.index', compact('customers'));
        } catch (\Exception $e) {
            Log::error('Error fetching customers: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error loading customers');
        }
    }

    /**
     * Show the form for creating a new customer.
     */
    public function create()
    {
        return view('customers.create');
    }

    /**
     * Store a newly created customer in storage.
     */
    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'KdPelanggan' => 'required|string|max:20|unique:tabel_pelanggan,KdPelanggan',
                'NmPelanggan' => 'required|string|max:100',
                'Alamat' => 'required|string|max:255',
                'Kota' => 'required|string|max:50',
                'Telpon' => 'required|string|max:20'
            ]);

            $customer = Customer::create($validatedData);

            return redirect()->route('customers.index')
                           ->with('success', 'Customer created successfully');
                           
        } catch (ValidationException $e) {
            return redirect()->back()
                           ->withErrors($e->errors())
                           ->withInput();
        } catch (\Exception $e) {
            Log::error('Error creating customer: ' . $e->getMessage());
            return redirect()->back()
                           ->with('error', 'Error creating customer')
                           ->withInput();
        }
    }

    /**
     * Display the specified customer.
     */
    public function show(string $id)
    {
        try {
            $customer = Customer::findOrFail($id);
            
            // Load related sales with pagination
            $sales = $customer->sales()->latest()->paginate(5);
            
            return view('customers.show', compact('customer', 'sales'));
        } catch (\Exception $e) {
            Log::error('Error showing customer: ' . $e->getMessage());
            return redirect()->route('customers.index')
                           ->with('error', 'Customer not found');
        }
    }

    /**
     * Show the form for editing the specified customer.
     */
    public function edit(string $id)
    {
        try {
            $customer = Customer::findOrFail($id);
            
            return view('customers.edit', compact('customer'));
        } catch (\Exception $e) {
            Log::error('Error editing customer: ' . $e->getMessage());
            return redirect()->route('customers.index')
                           ->with('error', 'Customer not found');
        }
    }

    /**
     * Update the specified customer in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $customer = Customer::findOrFail($id);
            
            $validatedData = $request->validate([
                'NmPelanggan' => 'required|string|max:100',
                'Alamat' => 'required|string|max:255',
                'Kota' => 'required|string|max:50',
                'Telpon' => 'required|string|max:20'
            ]);

            $customer->update($validatedData);

            return redirect()->route('customers.index')
                           ->with('success', 'Customer updated successfully');
                           
        } catch (ValidationException $e) {
            return redirect()->back()
                           ->withErrors($e->errors())
                           ->withInput();
        } catch (\Exception $e) {
            Log::error('Error updating customer: ' . $e->getMessage());
            return redirect()->back()
                           ->with('error', 'Error updating customer')
                           ->withInput();
        }
    }

    /**
     * Remove the specified customer from storage.
     */
    public function destroy(string $id)
    {
        try {
            $customer = Customer::findOrFail($id);
            
            // Check if customer has associated sales
            if ($customer->sales()->count() > 0) {
                return redirect()->route('customers.index')
                               ->with('error', 'Cannot delete customer with sales history');
            }
            
            $customer->delete();

            return redirect()->route('customers.index')
                           ->with('success', 'Customer deleted successfully');
                           
        } catch (\Exception $e) {
            Log::error('Error deleting customer: ' . $e->getMessage());
            return redirect()->route('customers.index')
                           ->with('error', 'Error deleting customer');
        }
    }
}
