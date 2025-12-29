@extends('layouts.app')

@section('title', 'Orders Management')

@section('content')
<!-- Page Header -->
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6 md:mb-8">
    <div>
        <h1 class="text-foreground text-2xl md:text-3xl font-bold mb-1">Orders Management</h1>
        <p class="text-gray-500 text-sm md:text-base">Monitor and manage all customer orders</p>
    </div>
    <div class="flex items-center gap-2 md:gap-3 ml-auto md:ml-0">
        <a href="{{ route('orders.create') }}" class="flex items-center gap-2 px-4 py-2.5 bg-primary text-white rounded-button font-medium hover:bg-primary-hover transition-all duration-200 cursor-pointer">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>New Order</span>
        </a>
    </div>
</div>

<!-- Stats Overview -->
<div class="bg-muted rounded-card pt-5 px-3 pb-3 mb-6 md:mb-8">
    <h3 class="text-foreground text-lg font-bold ml-3 mb-4">Orders Overview</h3>
    <div class="bg-white rounded-card p-5">
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
            <div class="text-center">
                <div class="w-16 h-16 bg-accent-lime rounded-icon flex items-center justify-center mx-auto mb-3">
                    <i data-lucide="shopping-bag" class="w-7 h-7 text-foreground"></i>
                </div>
                <p class="text-foreground text-3xl font-extrabold mb-1">{{ $totalOrders }}</p>
                <p class="text-gray-500 text-sm">Total Orders</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-accent-teal rounded-icon flex items-center justify-center mx-auto mb-3">
                    <i data-lucide="dollar-sign" class="w-7 h-7 text-foreground"></i>
                </div>
                <p class="text-foreground text-3xl font-extrabold mb-1">${{ number_format($totalRevenue, 2) }}</p>
                <p class="text-gray-500 text-sm">Total Revenue</p>
            </div>
            <div class="text-center">
                <div class="w-16 h-16 bg-accent-peach rounded-icon flex items-center justify-center mx-auto mb-3">
                    <i data-lucide="clock" class="w-7 h-7 text-foreground"></i>
                </div>
                <p class="text-foreground text-3xl font-extrabold mb-1">{{ $pendingOrders }}</p>
                <p class="text-gray-500 text-sm">Pending Orders</p>
            </div>
        </div>
    </div>
</div>

<!-- Orders Table -->
<div class="bg-muted rounded-card pt-5 px-3 pb-3">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4 px-3">
        <h3 class="text-foreground text-lg font-bold">All Orders</h3>
    </div>
    <div class="bg-white rounded-card overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[800px]">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Order ID</th>
                        <th class="px-4 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Customer</th>
                        <th class="px-4 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Restaurant</th>
                        <th class="px-4 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                        <th class="px-4 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Date</th>
                        <th class="px-4 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Total</th>
                        <th class="px-4 py-4 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($orders as $order)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-4">
                            <span class="text-foreground text-sm font-medium">#ORD-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</span>
                        </td>
                        <td class="px-4 py-4">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center text-primary font-bold text-xs">
                                    {{ substr($order->customer_name ?? 'G', 0, 1) }}
                                </div>
                                <div>
                                    <p class="text-foreground text-sm font-medium">{{ $order->customer_name ?? 'Guest' }}</p>
                                    @if($order->table_no)<p class="text-gray-500 text-xs">Table: {{ $order->table_no }}</p>@endif
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-4">
                            <span class="text-sm text-gray-600">{{ $order->restaurant->name ?? 'N/A' }}</span>
                        </td>
                        <td class="px-4 py-4">
                            <span class="px-2 py-1 rounded-full text-xs font-medium 
                    @if($order->status == 'completed') bg-success-light text-success-dark
                    @elseif($order->status == 'pending') bg-warning-light text-warning-dark
                    @elseif($order->status == 'cancelled') bg-error-light text-error-dark
                    @else bg-info-light text-info-dark @endif
                  ">
                                {{ ucfirst($order->status) }}
                            </span>
                        </td>
                        <td class="px-4 py-4">
                            <span class="text-gray-600 text-sm">{{ $order->created_at->format('M d, Y') }}</span>
                        </td>
                        <td class="px-4 py-4">
                            <span class="text-foreground text-sm font-semibold">${{ number_format($order->total_amount, 2) }}</span>
                        </td>
                        <td class="px-4 py-4 text-right">
                            <a href="{{ route('orders.show', $order) }}" class="text-primary hover:text-primary-hover text-sm font-medium cursor-pointer">View Details</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            <div class="p-4">
                {{ $orders->links() }}
            </div>
        </div>
    </div>
</div>
@endsection