<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Restaurant;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function index(Request $request)
    {
        $query = Order::with(['restaurant', 'details.food'])->latest();

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->where('customer_name', 'like', '%' . $request->search . '%');
        }

        $orders = $query->paginate(10);
        $totalOrders = Order::count();
        $totalRevenue = Order::sum('total_amount');
        $pendingOrders = Order::where('status', 'pending')->count();

        return view('orders.index', compact('orders', 'totalOrders', 'totalRevenue', 'pendingOrders'));
    }

    public function show(Order $order)
    {
        $order->load(['restaurant', 'details.food']);
        return view('orders.show', compact('order'));
    }

    public function create()
    {
        // For manual order creation if needed, though usually POS or online
        $restaurants = Restaurant::all();
        return view('orders.create', compact('restaurants'));
    }

    // Additional methods like store, update can be added as needed
}
