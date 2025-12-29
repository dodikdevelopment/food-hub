@extends('layouts.app')

@section('title', 'Category Details')

@section('content')
<div class="flex-1 bg-white">
    <!-- Breadcrumb Navigation -->
    <div class="p-4 md:p-6 mb-0">
        <div class="flex items-center gap-2 text-sm mb-6">
            <a href="{{ route('dashboard') }}" class="cursor-pointer">
                <span class="text-gray-500 hover:text-primary transition-all duration-200">Dashboard</span>
            </a>
            <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400"></i>
            <a href="{{ route('categories.index') }}" class="cursor-pointer">
                <span class="text-gray-500 hover:text-primary transition-all duration-200">Categories</span>
            </a>
            <i data-lucide="chevron-right" class="w-4 h-4 text-gray-400"></i>
            <span class="text-foreground font-medium">{{ $category->name }}</span>
        </div>
    </div>

    <!-- Content -->
    <div class="px-4 md:px-6 pb-6">
        <div class="bg-white rounded-card border border-gray-200 overflow-hidden max-w-2xl mx-auto md:mx-0">
            <div class="relative h-64 bg-gray-100">
                @if($category->image)
                <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="w-full h-full object-cover">
                @else
                <div class="w-full h-full flex items-center justify-center bg-gray-100 text-gray-400">
                    <i data-lucide="image" class="w-16 h-16"></i>
                </div>
                @endif
                <div class="absolute top-4 right-4">
                    <span class="px-3 py-1.5 text-sm font-bold rounded-full {{ $category->is_active ? 'bg-success-light text-success-dark' : 'bg-gray-200 text-gray-600' }}">
                        {{ $category->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>
            </div>
            <div class="p-6 md:p-8">
                <div class="flex items-center justify-between mb-4">
                    <h1 class="text-foreground text-2xl md:text-3xl font-extrabold">{{ $category->name }}</h1>
                    <div class="flex gap-2">
                        <a href="{{ route('categories.edit', $category) }}" class="flex items-center gap-2 px-4 py-2 border border-border rounded-button text-foreground text-sm font-medium hover:border-primary transition-all duration-200 cursor-pointer">
                            <i data-lucide="edit-2" class="w-4 h-4"></i>
                            <span>Edit</span>
                        </a>
                    </div>
                </div>

                <div class="mb-6">
                    <h3 class="text-foreground text-sm font-bold uppercase tracking-wider mb-2">Description</h3>
                    <p class="text-gray-600 text-base leading-relaxed">
                        {{ $category->description ?? 'No description provided.' }}
                    </p>
                </div>

                <div>
                    <h3 class="text-foreground text-sm font-bold uppercase tracking-wider mb-3">Related Stats</h3>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="p-4 bg-gray-50 rounded-card">
                            <p class="text-3xl font-extrabold text-foreground mb-1">{{ $category->foods->count() }}</p>
                            <p class="text-sm text-gray-500">Food Items</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection