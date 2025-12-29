@extends('layouts.app')

@section('title', 'Order Details')

@section('content')
<!-- Breadcrumb Navigation -->
<div class="flex items-center gap-2 text-sm mb-6">
    <a href="{{ route('dashboard') }}" class="cursor-pointer">
        <span class="text-gray-500 hover:text-primary transition-all duration-200">Dashboard</span>
    </a>
    <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400"></i>
    <a href="{{ route('orders.index') }}" class="cursor-pointer">
        <span class="text-gray-500 hover:text-primary transition-all duration-200">Orders</span>
    </a>
    <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400"></i>
    <span class="text-foreground font-medium">Order Details</span>
</div>

<!-- Page Header -->
<div class="bg-white rounded-card p-6 mb-6">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <div class="flex items-center gap-4">
            <div class="w-20 h-20 bg-accent-peach rounded-icon flex items-center justify-center flex-shrink-0">
                <i data-lucide="shopping-bag" class="w-10 h-10 text-foreground"></i>
            </div>
            <div>
                <h1 class="text-foreground text-2xl md:text-3xl font-extrabold mb-2">Order #ORD-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }}</h1>
                <p class="text-foreground text-sm md:text-base">
                    {{ $order->created_at->format('M d, Y h:i A') }} • {{ $order->restaurant->name ?? 'Unknown Restaurant' }}
                </p>
            </div>
        </div>
        <div class="flex items-center gap-2 md:gap-3 ml-auto md:ml-0">
            <a href="{{ route('orders.index') }}" class="cursor-pointer">
                <div class="flex items-center gap-2 px-4 py-2.5 border border-border rounded-button text-foreground font-medium hover:border-primary transition-all duration-200">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    <span>Back</span>
                </div>
            </a>
            <button onclick="window.print()" class="flex items-center gap-2 px-4 py-2.5 bg-primary text-white rounded-button font-medium hover:bg-primary-hover transition-all duration-200 cursor-pointer">
                <i data-lucide="printer" class="w-4 h-4"></i>
                <span>Print Invoice</span>
            </button>
        </div>
    </div>
</div>

<!-- Order Status & Info -->
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
    <div class="bg-muted rounded-card pt-5 px-3 pb-3">
        <h3 class="text-foreground text-lg font-bold ml-3 mb-4">Order Status</h3>
        <div class="bg-white rounded-card p-5">
            <div class="text-center">
                <div class="w-16 h-16 {{ $order->status == 'completed' ? 'bg-success-light' : 'bg-warning-light' }} rounded-full flex items-center justify-center mx-auto mb-3">
                    <i data-lucide="{{ $order->status == 'completed' ? 'check-circle' : 'clock' }}" class="w-8 h-8 {{ $order->status == 'completed' ? 'text-success' : 'text-warning-dark' }}"></i>
                </div>
                <span class="{{ $order->status == 'completed' ? 'bg-success-light text-success-dark' : 'bg-warning-light text-warning-dark' }} text-sm font-medium px-4 py-2 rounded-full capitalize">{{ $order->status }}</span>
                <p class="text-gray-500 text-sm mt-3">Payment: <span class="uppercase font-bold">{{ $order->payment_status }}</span></p>
            </div>
        </div>
    </div>

    <div class="bg-muted rounded-card pt-5 px-3 pb-3">
        <h3 class="text-foreground text-lg font-bold ml-3 mb-4">Order Total</h3>
        <div class="bg-white rounded-card p-5">
            <div class="text-center">
                <p class="text-foreground text-3xl font-extrabold mb-1">${{ number_format($order->total_amount, 2) }}</p>
                <p class="text-gray-500 text-sm mb-2">Total Amount</p>
            </div>
        </div>
    </div>

    <div class="bg-muted rounded-card pt-5 px-3 pb-3">
        <h3 class="text-foreground text-lg font-bold ml-3 mb-4">Customer</h3>
        <div class="bg-white rounded-card p-5">
            <div class="text-center">
                <p class="text-foreground text-xl font-bold mb-1">{{ $order->customer_name ?? 'Guest' }}</p>
                <p class="text-gray-500 text-sm">Table: {{ $order->table_no ?? 'N/A' }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Order Items -->
<div class="bg-muted rounded-card pt-5 px-3 pb-3 mb-6">
    <h3 class="text-foreground text-lg font-bold ml-3 mb-4">Order Items</h3>
    <div class="bg-white rounded-card p-5">
        <div class="space-y-4">
            @foreach($order->details as $detail)
            <div class="flex gap-4 pb-4 border-b border-gray-100 last:border-0 last:pb-0">
                <img src="{{ $detail->food && $detail->food->image ? asset('storage/'.$detail->food->image) : 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=100&h=100&fit=crop' }}" alt="{{ $detail->food->name ?? 'Food' }}" class="w-16 h-16 rounded-lg object-cover flex-shrink-0">
                <div class="flex-1 min-w-0">
                    <h4 class="text-foreground text-sm font-bold mb-1 truncate">{{ $detail->food->name ?? 'Unknown Item' }}</h4>
                    <p class="text-gray-500 text-xs mb-2">Price: ${{ number_format($detail->price, 2) }}</p>
                    <div class="flex items-center justify-between">
                        <span class="text-gray-400 text-xs">Qty: {{ $detail->quantity }}</span>
                        <span class="text-foreground font-semibold text-sm">${{ number_format($detail->subtotal, 2) }}</span>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>
@endsection