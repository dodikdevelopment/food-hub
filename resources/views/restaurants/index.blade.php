@extends('layouts.app')

@section('title', 'Restaurant Management')

@section('content')
<!-- Page Header -->
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6 md:mb-8">
    <div>
        <h1 class="text-foreground text-2xl md:text-3xl font-bold mb-1">Restaurant Management</h1>
        <p class="text-gray-500 text-sm md:text-base">Manage and monitor your restaurant locations</p>
    </div>
    <div class="flex items-center gap-2 md:gap-3 ml-auto md:ml-0">
        <a href="{{ route('restaurants.create') }}" class="flex items-center gap-2 px-4 py-2.5 bg-primary text-white rounded-button font-medium hover:bg-primary-hover transition-all duration-200 cursor-pointer">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Add Restaurant</span>
        </a>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-6">
    <div class="bg-muted rounded-card pt-5 px-3 pb-3">
        <h3 class="text-foreground text-lg font-bold ml-3 mb-4">Total Restaurants</h3>
        <div class="bg-white rounded-card p-5">
            <p class="text-foreground text-4xl font-extrabold mb-1">{{ $restaurants->total() }}</p>
        </div>
    </div>
</div>

<!-- Restaurant Table (Desktop) -->
<div class="hidden md:block">
    <div class="bg-muted rounded-card pt-5 px-3 pb-3">
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4 px-3">
            <h3 class="text-foreground text-lg font-bold">Restaurant Locations</h3>
        </div>
        <div class="bg-white rounded-card overflow-hidden">
            <table class="w-full table-fixed">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-4 text-left text-xs font-semibold text-gray-500 uppercase w-[35%]">Restaurant</th>
                        <th class="px-4 py-4 text-left text-xs font-semibold text-gray-500 uppercase hidden md:table-cell">Location</th>
                        <th class="px-4 py-4 text-left text-xs font-semibold text-gray-500 uppercase">Phone</th>
                        <th class="px-4 py-4 text-right text-xs font-semibold text-gray-500 uppercase">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @foreach($restaurants as $restaurant)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-4">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-10 h-10 bg-primary/10 rounded-lg flex items-center justify-center text-primary font-bold">
                                    {{ substr($restaurant->name, 0, 1) }}
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="font-medium text-foreground truncate">{{ $restaurant->name }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-4 py-4 hidden md:table-cell"><span class="truncate block">{{ $restaurant->address }}</span></td>
                        <td class="px-4 py-4 whitespace-nowrap">{{ $restaurant->phone }}</td>
                        <td class="px-4 py-4 text-right">
                            <div class="flex items-center justify-end gap-2">
                                <a href="{{ route('restaurants.edit', $restaurant) }}" class="px-3 py-1.5 border border-border text-foreground text-xs font-medium rounded-button hover:border-primary hover:text-primary transition-all duration-200 cursor-pointer">Edit</a>
                                <form action="{{ route('restaurants.destroy', $restaurant) }}" method="POST" onsubmit="return confirm('Are you sure?');" class="inline">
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
                {{ $restaurants->links() }}
            </div>
        </div>
    </div>
</div>
@endsection