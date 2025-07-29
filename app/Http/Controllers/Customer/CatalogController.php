<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\Drug;
use Illuminate\Http\Request;

class CatalogController extends Controller
{
    /**
     * Display the drug catalog for customers.
     */
    public function index(Request $request)
    {
        $query = Drug::active(); // Only show active drugs
        
        // Search functionality
        if ($request->filled('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('NmObat', 'like', "%{$search}%")
                  ->orWhere('KdObat', 'like', "%{$search}%");
            });
        }
        
        // Category filter (if we had categories)
        if ($request->filled('category')) {
            // Add category filtering when available
        }
        
        // Price range filter
        if ($request->filled('min_price')) {
            $query->where('HargaJual', '>=', $request->get('min_price'));
        }
        
        if ($request->filled('max_price')) {
            $query->where('HargaJual', '<=', $request->get('max_price'));
        }
        
        // Sort options
        $sort = $request->get('sort', 'name');
        switch ($sort) {
            case 'price_low':
                $query->orderBy('HargaJual', 'asc');
                break;
            case 'price_high':
                $query->orderBy('HargaJual', 'desc');
                break;
            case 'name':
            default:
                $query->orderBy('NmObat', 'asc');
                break;
        }
        
        $drugs = $query->paginate(12);
        
        return view('customer.catalog.index', compact('drugs'));
    }
    
    /**
     * Show a single drug details.
     */
    public function show($id)
    {
        $drug = Drug::active()->where('KdObat', $id)->firstOrFail();
        
        // Get related drugs (same category or similar name)
        $relatedDrugs = Drug::active()
            ->where('KdObat', '!=', $id)
            ->where(function ($query) use ($drug) {
                $query->where('NmObat', 'like', '%' . explode(' ', $drug->NmObat)[0] . '%');
            })
            ->limit(4)
            ->get();
        
        return view('customer.catalog.show', compact('drug', 'relatedDrugs'));
    }
}
