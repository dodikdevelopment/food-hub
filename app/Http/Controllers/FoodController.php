<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Food;
use App\Models\Restaurant;

class FoodController extends Controller
{

    public function index()
    {
        $foods = Food::with('restaurant')->latest()->paginate(10);
        return view('foods.index', compact('foods'));
    }

    public function create()
    {
        $restaurants = Restaurant::all();
        return view('foods.create', compact('restaurants'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'restaurant_id' => 'required|exists:restaurants,id',
            'price' => 'required|numeric',
            'category' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        Food::create($validated);

        return redirect()->route('foods.index')->with('success', 'Food created successfully.');
    }

    public function show(Food $food)
    {
        return view('foods.show', compact('food'));
    }

    public function edit(Food $food)
    {
        $restaurants = Restaurant::all();
        return view('foods.edit', compact('food', 'restaurants'));
    }

    public function update(Request $request, Food $food)
    {
        $validated = $request->validate([
            'name' => 'string|max:255',
            'price' => 'numeric',
            'category' => 'nullable|string',
            'description' => 'nullable|string',
        ]);

        $food->update($validated);

        return redirect()->route('foods.index')->with('success', 'Food updated successfully.');
    }

    public function destroy(Food $food)
    {
        $food->delete();
        return redirect()->route('foods.index')->with('success', 'Food deleted successfully.');
    }
}
