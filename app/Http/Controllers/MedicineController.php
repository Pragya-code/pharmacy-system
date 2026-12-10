<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $medicines = Medicine::query()
            ->when($search, function ($query, $search) {
                $query->where('brand_name', 'like', "%{$search}%")
                    ->orWhere('generic_name', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('medicines.index', compact('medicines', 'search'));
    }

    public function create()
    {
        return view('medicines.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'brand_name' => 'required|string|max:255',
            'generic_name' => 'required|string|max:255',
            'strength' => 'required|string|max:255',
            'form' => 'required|string|max:255',
            'tablets_per_strip' => 'nullable|integer|min:1|max:65535',
            'selling_price' => 'required|numeric|min:0|max:99999999.99',
            'prescription_type' => 'required|in:Rx,OTC',
            'shelf_location' => 'nullable|string|max:255',
        ]);

        Medicine::create($validated);

        return redirect()->route('medicines.index')
            ->with('success', 'Medicine added successfully.');
    }

    public function show(Medicine $medicine)
    {
        return redirect()->route('medicines.edit', $medicine);
    }

    public function edit(Medicine $medicine)
    {
        return view('medicines.edit', compact('medicine'));
    }

    public function update(Request $request, Medicine $medicine)
    {
        $validated = $request->validate([
            'brand_name' => 'required|string|max:255',
            'generic_name' => 'required|string|max:255',
            'strength' => 'required|string|max:255',
            'form' => 'required|string|max:255',
            'tablets_per_strip' => 'nullable|integer|min:1|max:65535',
            'selling_price' => 'required|numeric|min:0|max:99999999.99',
            'prescription_type' => 'required|in:Rx,OTC',
            'shelf_location' => 'nullable|string|max:255',
        ]);

        $medicine->update($validated);

        return redirect()->route('medicines.index')
            ->with('success', 'Medicine updated successfully.');
    }

    public function destroy(Medicine $medicine)
    {
        $medicine->delete();

        return redirect()->route('medicines.index')
            ->with('success', 'Medicine deleted successfully.');
    }
}
