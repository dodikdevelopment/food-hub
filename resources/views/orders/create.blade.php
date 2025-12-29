@extends('layouts.app')

@section('title', 'Create New Order')

@section('content')
<div class="flex-1 bg-white">
    <div class="p-4 md:p-6">
        <div class="bg-white rounded-card mb-6 pt-6 pb-6 px-6">
            <h1 class="text-foreground text-xl md:text-3xl font-extrabold mb-2">New Order</h1>
            <p class="text-foreground text-sm md:text-base font-normal">Create a new order for a customer</p>
        </div>

        <div class="bg-muted rounded-card pt-4 md:pt-5 px-2 pb-2 mb-6 md:mb-12">
            <div class="bg-white rounded-card px-4 md:px-6 py-4 md:py-6 flex-1">
                <div class="text-center py-10">
                    <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i data-lucide="shopping-cart" class="w-8 h-8 text-gray-500"></i>
                    </div>
                    <h3 class="text-foreground text-lg font-bold mb-2">POS System Needed</h3>
                    <p class="text-gray-500 text-sm max-w-md mx-auto mb-6">
                        To create orders, please use the Point of Sale (POS) system or the customer frontend app.
                        This dashboard is for managing existing orders.
                    </p>
                    <a href="{{ route('orders.index') }}" class="px-6 py-3 bg-primary text-white rounded-button font-medium hover:bg-primary-hover transition-all duration-200 cursor-pointer">
                        Back to Orders
                    </a>
                </div>
                <!-- 
            Note: Actual order creation usually happens via a POS interface or customer app. 
            For this simplified backend, we'll placeholder it or could implement a simple form later if requested.
            -->
            </div>
        </div>
    </div>
</div>
@endsection