@extends('layouts.app')

@section('title', 'Food Menu')

@section('content')
<!-- Page Header -->
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6 md:mb-8">
    <div>
        <h1 class="text-foreground text-2xl md:text-3xl font-bold mb-1">Food Menu</h1>
        <p class="text-gray-500 text-sm md:text-base">Manage your food items and categories</p>
    </div>
    <div class="flex items-center gap-2 md:gap-3 ml-auto md:ml-0">
        <a href="{{ route('foods.create') }}" class="flex items-center gap-2 px-4 py-2.5 bg-primary text-white rounded-button font-medium hover:bg-primary-hover transition-all duration-200 cursor-pointer">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Add New Item</span>
        </a>
    </div>
</div>

<!-- Food Table -->
<div class="bg-muted rounded-card pt-5 px-3 pb-3">
    <div class="bg-white rounded-card overflow-hidden">
        <table class="w-full table-fixed">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-4 py-4 text-left text-xs font-semibold text-gray-500 uppercase w-[40%]">Food Item</th>
                    <th class="px-4 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Category</th>
                    <th class="px-4 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Price</th>
                    <th class="px-4 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Status</th>
                    <th class="px-4 py-4 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @foreach($foods as $food)
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-4">
                        <div class="flex items-center gap-3 min-w-0">
                            <img src="{{ $food->image ? asset('storage/'.$food->image) : 'https://images.unsplash.com/photo-1546069901-ba9599a7e63c?w=100&h=100&fit=crop' }}" alt="{{ $food->name }}" class="w-10 h-10 rounded-lg object-cover flex-shrink-0">
                            <div class="min-w-0 flex-1">
                                <p class="font-medium text-foreground truncate">{{ $food->name }}</p>
                                <p class="text-gray-500 text-xs truncate">{{ $food->restaurant->name ?? 'N/A' }}</p>
                            </div>
                        </div>
                    </td>
                    <td class="px-4 py-4"><span class="capitalize">{{ $food->category ?? 'Unknown' }}</span></td>
                    <td class="px-4 py-4 font-medium">${{ number_format($food->price, 2) }}</td>
                    <td class="px-4 py-4">
                        <span class="px-2 py-1 rounded-full text-xs font-medium {{ $food->is_available ? 'bg-success-light text-success-dark' : 'bg-gray-100 text-gray-500' }}">
                            {{ $food->is_available ? 'Available' : 'Unavailable' }}
                        </span>
                    </td>
                    <td class="px-4 py-4 text-right">
                        <div class="flex items-center justify-end gap-2">
                            <a href="{{ route('foods.edit', $food) }}" class="px-3 py-1.5 border border-border text-foreground text-xs font-medium rounded-button hover:border-primary hover:text-primary transition-all duration-200 cursor-pointer">Edit</a>
                            <form action="{{ route('foods.destroy', $food) }}" method="POST" onsubmit="return confirm('Are you sure?');" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="px-3 py-1.5 border border-red-200 text-red-600 text-xs font-medium rounded-button hover:bg-red-50 transition-all duration-200 cursor-pointer">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
        <div class="p-4">
            {{ $foods->links() }}
        </div>
    </div>
</div>
@endsection