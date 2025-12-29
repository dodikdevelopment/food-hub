@extends('layouts.app')

@section('title', 'Edit Category')

@section('content')
<div class="flex-1 bg-white">
    <div class="p-4 md:p-6">
        <div class="bg-white rounded-card mb-6 pt-6 pb-6 px-6">
            <h1 class="text-foreground text-xl md:text-3xl font-extrabold mb-2">Edit Category</h1>
        </div>

        <div class="bg-muted rounded-card pt-4 md:pt-5 px-2 pb-2 mb-6 md:mb-12">
            <div class="bg-white rounded-card px-4 md:px-6 py-4 md:py-6 flex-1">
                <form action="{{ route('categories.update', $category) }}" method="POST" enctype="multipart/form-data" class="space-y-4 md:space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="space-y-2">
                        <label for="name" class="block text-foreground text-sm font-semibold">Category Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $category->name) }}" required class="w-full px-3 md:px-4 py-2.5 md:py-3 border border-border rounded-button focus:outline-none focus:border-primary transition-all duration-200">
                    </div>

                    <div class="space-y-2">
                        <label for="description" class="block text-foreground text-sm font-semibold">Description</label>
                        <textarea id="description" name="description" rows="3" class="w-full px-3 md:px-4 py-2.5 md:py-3 border border-border rounded-button focus:outline-none focus:border-primary transition-all duration-200">{{ old('description', $category->description) }}</textarea>
                    </div>

                    <div class="space-y-2">
                        <label for="image" class="block text-foreground text-sm font-semibold">Cover Image</label>
                        @if($category->image)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $category->image) }}" alt="Current Image" class="w-20 h-20 rounded-lg object-cover">
                        </div>
                        @endif
                        <input type="file" id="image" name="image" class="w-full px-3 md:px-4 py-2.5 md:py-3 border border-border rounded-button focus:outline-none focus:border-primary transition-all duration-200">
                    </div>

                    <div class="flex items-center gap-2">
                        <input type="hidden" name="is_active" value="0">
                        <input type="checkbox" id="is_active" name="is_active" value="1" {{ $category->is_active ? 'checked' : '' }} class="w-5 h-5 text-primary rounded border-gray-300 focus:ring-primary">
                        <label for="is_active" class="text-foreground text-sm font-medium">Active</label>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 md:gap-4 pt-4 md:pt-6">
                        <a href="{{ route('categories.index') }}" class="flex-1 text-center px-4 md:px-6 py-2.5 md:py-3 border border-border rounded-button text-foreground font-semibold hover:border-primary transition-all duration-300">Cancel</a>
                        <button type="submit" class="flex-1 px-4 md:px-6 py-2.5 md:py-3 bg-primary text-white rounded-button font-semibold hover:bg-primary-hover transition-all duration-300">Update Category</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection