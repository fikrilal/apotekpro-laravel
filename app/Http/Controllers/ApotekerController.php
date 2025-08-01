<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class ApotekerController extends Controller
{
    /**
     * Display a listing of apoteker.
     */
    public function index()
    {
        try {
            $apoteker = User::where('role', 'pharmacist')->latest()->paginate(10);
            
            return view('apoteker.index', compact('apoteker'));
        } catch (\Exception $e) {
            Log::error('Error fetching apoteker: ' . $e->getMessage());
            return redirect()->back()->with('error', 'Error loading apoteker data');
        }
    }

    /**
     * Show the form for creating a new apoteker.
     */
    public function create()
    {
        return view('apoteker.create');
    }

    /**
     * Store a newly created apoteker in storage.
     */
    public function store(Request $request)
    {
        try {
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users,email',
                'password' => 'required|string|min:8|confirmed',
                'phone' => 'nullable|string|max:20',
                'address' => 'nullable|string|max:255',
                'license_number' => 'nullable|string|max:50',
            ]);

            $user = User::create([
                'name' => $validatedData['name'],
                'email' => $validatedData['email'],
                'password' => Hash::make($validatedData['password']),
                'role' => 'pharmacist',
                'phone' => $validatedData['phone'] ?? null,
                'address' => $validatedData['address'] ?? null,
                'license_number' => $validatedData['license_number'] ?? null,
            ]);

            return redirect()->route('apoteker.index')
                           ->with('success', 'Apoteker created successfully');
                           
        } catch (ValidationException $e) {
            return redirect()->back()
                           ->withErrors($e->errors())
                           ->withInput();
        } catch (\Exception $e) {
            Log::error('Error creating apoteker: ' . $e->getMessage());
            return redirect()->back()
                           ->with('error', 'Error creating apoteker')
                           ->withInput();
        }
    }

    /**
     * Display the specified apoteker.
     */
    public function show(string $id)
    {
        try {
            $apoteker = User::where('role', 'pharmacist')->findOrFail($id);
            
            return view('apoteker.show', compact('apoteker'));
        } catch (\Exception $e) {
            Log::error('Error showing apoteker: ' . $e->getMessage());
            return redirect()->route('apoteker.index')
                           ->with('error', 'Apoteker not found');
        }
    }

    /**
     * Show the form for editing the specified apoteker.
     */
    public function edit(string $id)
    {
        try {
            $apoteker = User::where('role', 'pharmacist')->findOrFail($id);
            
            return view('apoteker.edit', compact('apoteker'));
        } catch (\Exception $e) {
            Log::error('Error editing apoteker: ' . $e->getMessage());
            return redirect()->route('apoteker.index')
                           ->with('error', 'Apoteker not found');
        }
    }

    /**
     * Update the specified apoteker in storage.
     */
    public function update(Request $request, string $id)
    {
        try {
            $apoteker = User::where('role', 'apoteker')->findOrFail($id);
            
            $validatedData = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|string|email|max:255|unique:users,email,' . $id,
                'phone' => 'nullable|string|max:20',
                'address' => 'nullable|string|max:255',
                'license_number' => 'nullable|string|max:50',
                'password' => 'nullable|string|min:8|confirmed',
            ]);

            $updateData = [
                'name' => $validatedData['name'],
                'email' => $validatedData['email'],
                'phone' => $validatedData['phone'] ?? null,
                'address' => $validatedData['address'] ?? null,
                'license_number' => $validatedData['license_number'] ?? null,
            ];

            if (!empty($validatedData['password'])) {
                $updateData['password'] = Hash::make($validatedData['password']);
            }

            $apoteker->update($updateData);

            return redirect()->route('apoteker.index')
                           ->with('success', 'Apoteker updated successfully');
                           
        } catch (ValidationException $e) {
            return redirect()->back()
                           ->withErrors($e->errors())
                           ->withInput();
        } catch (\Exception $e) {
            Log::error('Error updating apoteker: ' . $e->getMessage());
            return redirect()->back()
                           ->with('error', 'Error updating apoteker')
                           ->withInput();
        }
    }

    /**
     * Remove the specified apoteker from storage.
     */
    public function destroy(string $id)
    {
        try {
            $apoteker = User::where('role', 'pharmacist')->findOrFail($id);
            
            $apoteker->delete();

            return redirect()->route('apoteker.index')
                           ->with('success', 'Apoteker deleted successfully');
                           
        } catch (\Exception $e) {
            Log::error('Error deleting apoteker: ' . $e->getMessage());
            return redirect()->route('apoteker.index')
                           ->with('error', 'Error deleting apoteker');
        }
    }
} 