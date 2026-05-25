<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use Illuminate\Http\Request;

class EquipmentController extends Controller
{
    public function index()
    {
        $equipment = Equipment::latest()->paginate(10);
        return view('equipment.index', compact('equipment'));
    }
    public function create()
    {
        return view('equipment.create');
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:available,in_use,maintenance',
            'quantity'    => 'required|integer|min:1',
        ]);
        Equipment::create($validated);
        return redirect()->route('equipment.index')->with('success', 'Equipment added.');
    }
    public function edit(Equipment $equipment)
    {
        return view('equipment.edit', compact('equipment'));
    }
    public function update(Request $request, Equipment $equipment)
    {
        $validated = $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'status'      => 'required|in:available,in_use,maintenance',
            'quantity'    => 'required|integer|min:1',
        ]);
        $equipment->update($validated);
        return redirect()->route('equipment.index')->with('success', 'Equipment updated.');
    }
    public function destroy(Equipment $equipment)
    {
        $equipment->delete();
        return redirect()->route('equipment.index')->with('success', 'Equipment deleted.');
    }
}