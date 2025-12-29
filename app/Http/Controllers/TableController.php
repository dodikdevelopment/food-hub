<?php

namespace App\Http\Controllers;

use App\Models\Table;
use App\Models\Restaurant;
use Illuminate\Http\Request;
use Illuminate\Support\Str; // For Str::slug in view if used here, but actually used in Blade. Controller doesn't need it unless we use it. But wait, I used Str::slug in Blade view directly. Blade handles facades usually.

class TableController extends Controller
{
    public function index()
    {
        $tables = Table::all();
        // Group by floor for the view
        $floors = $tables->groupBy('floor');
        return view('tables.index', compact('tables', 'floors'));
    }

    public function create()
    {
        $restaurants = Restaurant::all();
        return view('tables.create', compact('restaurants'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'restaurant_id' => 'required|exists:restaurants,id',
            'name' => 'required|string|max:255',
            'floor' => 'required|string',
            'status' => 'required|string',
        ]);

        Table::create($validated);

        return redirect()->route('tables.index')->with('success', 'Table created successfully.');
    }

    public function edit(Table $table)
    {
        $restaurants = Restaurant::all();
        return view('tables.edit', compact('table', 'restaurants'));
    }

    public function update(Request $request, Table $table)
    {
        $validated = $request->validate([
            'name' => 'string|max:255',
            'floor' => 'string',
            'status' => 'string',
            'guest_name' => 'nullable|string',
            'guests' => 'nullable|integer',
        ]);

        $table->update($validated);

        return redirect()->back()->with('success', 'Table updated successfully.');
    }

    public function destroy(Table $table)
    {
        $table->delete();
        return redirect()->route('tables.index')->with('success', 'Table deleted successfully.');
    }
}
