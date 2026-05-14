<?php

namespace App\Http\Controllers;

use App\Models\Medicine;
use Illuminate\Http\Request;

class MedicineController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $medicines = Medicine::query()
            // SEARCH
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('medicine_name', 'like', "%{$search}%")
                        ->orWhere('generic_name', 'like', "%{$search}%");
                });
            })
            // CATEGORY FILTER
            ->when($request->category, function ($query, $category) {
                $query->where('category', $category);
            })
            // STATUS FILTER
            ->when($request->exp_status, function ($query, $exp_status) {
                $query->where('exp_status', $exp_status);
            })
            ->get();
        return view('medicine.index', compact('medicines'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('medicine.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'medicine_name' => 'required|string|max:100',
            'generic_name' => 'required|string|max:100',
            'category' => 'required|string|max:100',
            'quantity' => 'required|integer|min:0',
            'exp_date' => 'required|date',
            'exp_status' => 'required|string|max:100',
            'price' => 'required|numeric|min:1',
        ]);

        Medicine::create([
            'medicine_name' => $request->medicine_name,
            'generic_name' => $request->generic_name,
            'category' => $request->category,
            'quantity' => $request->quantity,
            'exp_date' => $request->exp_date,
            'exp_status' => $request->exp_status,
            'price' => $request->price
        ]);

        return redirect()->route('medicine.index')->with('success', 'Medicine added successfully!');
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Medicine $medicine)
    {
        return view('medicine.edit', compact('medicine'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Medicine $medicine)
    {
        $request->validate([
            'medicine_name' => 'required|string|max:100',
            'generic_name' => 'required|string|max:100',
            'category' => 'required|string|max:100',
            'quantity' => 'required|integer|min:0',
            'exp_date' => 'required|date',
            'exp_status' => 'required|string|max:100',
            'price' => 'required|numeric|min:1',
        ]);

        $medicine->update([
            'medicine_name' => $request->medicine_name,
            'generic_name' => $request->generic_name,
            'category' => $request->category,
            'quantity' => $request->quantity,
            'exp_date' => $request->exp_date,
            'exp_status' => $request->exp_status,
            'price' => $request->price
        ]);

        return redirect()->route('medicine.index')->with('success', 'Medicine updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Medicine $medicine)
    {
        $medicine->delete();
        return redirect()->route('medicine.index')->with('success', 'Medicine deleted successfully!');
    }
}
