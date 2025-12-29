@extends('layouts.app')

@section('title', 'Categories')

@section('content')
<!-- Page Header -->
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6 md:mb-8">
    <div>
        <h1 class="text-foreground text-2xl md:text-3xl font-bold mb-1">Categories</h1>
        <p class="text-gray-500 text-sm md:text-base">Manage food categories</p>
    </div>
    <div class="flex items-center gap-2 md:gap-3 ml-auto md:ml-0">
        <a href="{{ route('categories.create') }}" class="flex items-center gap-2 px-4 py-2.5 bg-primary text-white rounded-button font-medium hover:bg-primary-hover transition-all duration-200 cursor-pointer">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Add Category</span>
        </a>
    </div>
</div>

<!-- Categories Grid -->
<div class="bg-muted rounded-card pt-5 px-3 pb-3">
    <h3 class="text-foreground text-lg font-bold ml-3 mb-4">All Categories</h3>
    <div class="bg-white rounded-card p-5">
        @if($categories->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($categories as $category)
            <div class="border border-gray-200 rounded-card overflow-hidden hover:shadow-lg transition-all duration-300 group">
                <div class="relative h-40 bg-gray-100 overflow-hidden">
                    @if($category->image)
                    <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->name }}" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-500">
                    @else
                    <div class="w-full h-full flex items-center justify-center bg-gray-100 text-gray-400">
                        <i data-lucide="image" class="w-10 h-10"></i>
                    </div>
                    @endif
                    <div class="absolute top-2 right-2">
                        <span class="px-2 py-1 text-xs font-bold rounded-full {{ $category->is_active ? 'bg-success-light text-success-dark' : 'bg-gray-200 text-gray-600' }}">
                            {{ $category->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>
                </div>
                <div class="p-4">
                    <h3 class="text-foreground text-lg font-bold mb-1 truncate">{{ $category->name }}</h3>
                    <p class="text-gray-500 text-sm line-clamp-2 mb-4 h-10">{{ $category->description ?? 'No description' }}</p>

                    <div class="flex gap-2">
                        <a href="{{ route('categories.edit', $category) }}" class="flex-1 flex items-center justify-center gap-2 px-3 py-2 border border-border rounded-button text-foreground text-sm font-medium hover:border-primary transition-all duration-200 cursor-pointer">
                            <i data-lucide="edit-2" class="w-4 h-4"></i>
                            <span>Edit</span>
                        </a>
                        <form action="{{ route('categories.destroy', $category) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this category?');" class="flex-1">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="w-full flex items-center justify-center gap-2 px-3 py-2 bg-red-50 text-red-600 rounded-button text-sm font-medium hover:bg-red-100 transition-all duration-200 cursor-pointer">
                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                <span>Delete</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="mt-6">
            {{ $categories->links() }}
        </div>
        @else
        <div class="text-center py-10">
            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <i data-lucide="folder-open" class="w-8 h-8 text-gray-500"></i>
            </div>
            <h3 class="text-foreground text-lg font-bold mb-2">No Categories Found</h3>
            <p class="text-gray-500 text-sm mb-6">Start by adding a new category for your menu items.</p>
            <a href="{{ route('categories.create') }}" class="px-6 py-3 bg-primary text-white rounded-button font-medium hover:bg-primary-hover transition-all duration-200 cursor-pointer">
                Add Category
            </a>
        </div>
        @endif
    </div>
</div>
@endsection