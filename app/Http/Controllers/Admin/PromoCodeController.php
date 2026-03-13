<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PromoCode;
use Illuminate\Http\Request;

class PromoCodeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $promoCodes = PromoCode::latest()->paginate(10);
        return view('admin.promo_codes.index', compact('promoCodes'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.promo_codes.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'code' => 'required|string|unique:promo_codes,code|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:fixed,percent',
            'amount' => 'required|numeric|min:0',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date|after_or_equal:valid_from',
            'max_usage' => 'nullable|integer|min:0',
            'max_usage_per_user' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);

        // Checkbox handling for boolean
        $validated['is_active'] = $request->has('is_active');

        PromoCode::create($validated);

        return redirect()->route('promo-codes.index')
            ->with('success', 'Promo code created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $promoCode = PromoCode::findOrFail($id);
        return view('admin.promo_codes.edit', compact('promoCode'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $promoCode = PromoCode::findOrFail($id);

        $validated = $request->validate([
            'code' => 'required|string|max:255|unique:promo_codes,code,' . $id,
            'description' => 'nullable|string',
            'type' => 'required|in:fixed,percent',
            'amount' => 'required|numeric|min:0',
            'valid_from' => 'nullable|date',
            'valid_until' => 'nullable|date|after_or_equal:valid_from',
            'max_usage' => 'nullable|integer|min:0',
            'max_usage_per_user' => 'nullable|integer|min:0',
            'is_active' => 'boolean',
        ]);
        
        // Checkbox handling
        $validated['is_active'] = $request->has('is_active');

        $promoCode->update($validated);

        return redirect()->route('promo-codes.index')
            ->with('success', 'Promo code updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $promoCode = PromoCode::findOrFail($id);
        $promoCode->delete();

        return redirect()->route('promo-codes.index')
            ->with('success', 'Promo code deleted successfully.');
    }
}
