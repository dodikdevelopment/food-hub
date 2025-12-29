@extends('layouts.app')

@section('title', 'Add New Food Item')

@section('content')
<div class="flex-1 bg-white">
    <div class="p-4 md:p-6">

        <!-- Page Header -->
        <div class="bg-white rounded-card mb-6 pt-6 pb-6 px-6">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 relative flex items-center justify-center rounded-card overflow-hidden">
                    <div class="w-full h-full absolute bg-accent-lime rounded-card"></div>
                    <i data-lucide="plus-circle" class="w-8 h-8 text-foreground relative z-10"></i>
                </div>
                <div>
                    <h1 class="text-foreground text-xl md:text-3xl font-extrabold mb-2">Add New Food Item</h1>
                    <p class="text-foreground text-sm md:text-base font-normal">Create a new menu item for your restaurant</p>
                </div>
            </div>
        </div>

        <!-- Form Content -->
        <div class="bg-muted rounded-card pt-4 md:pt-5 px-2 pb-2 mb-6 md:mb-12">
            <div class="mb-3 md:mb-4">
                <h3 class="text-foreground text-base md:text-lg font-bold ml-3 md:ml-5">Basic Information</h3>
            </div>

            <div class="bg-white rounded-card px-4 md:px-6 py-4 md:py-6 flex-1">
                <form action="{{ route('foods.store') }}" method="POST" enctype="multipart/form-data" class="space-y-4 md:space-y-6">
                    @csrf

                    <!-- Restaurant Selection (Added for backend link) -->
                    <div class="space-y-2">
                        <label for="restaurant_id" class="block text-foreground text-sm font-semibold">
                            Restaurant <span class="text-primary">*</span>
                        </label>
                        <select id="restaurant_id" name="restaurant_id" required class="w-full px-3 md:px-4 py-2.5 md:py-3 text-sm md:text-base border border-border rounded-button focus:bg-white hover:border-primary focus:border-primary transition-all duration-300 font-semibold cursor-pointer">
                            <option value="">Select Restaurant...</option>
                            @foreach($restaurants as $restaurant)
                            <option value="{{ $restaurant->id }}">{{ $restaurant->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Food Name -->
                    <div class="space-y-2">
                        <label for="inputFoodName" class="block text-foreground text-sm font-semibold">
                            Food Name <span class="text-primary">*</span>
                        </label>
                        <input type="text" id="inputFoodName" name="name" required
                            class="w-full px-3 md:px-4 py-2.5 md:py-3 text-sm md:text-base border border-border rounded-button focus:bg-white hover:border-primary focus:border-primary transition-all duration-300 font-semibold"
                            placeholder="Enter food item name">
                    </div>

                    <!-- Category Selection -->
                    <div class="space-y-2">
                        <label for="selectCategory" class="block text-foreground text-sm font-semibold">
                            Category <span class="text-primary">*</span>
                        </label>
                        <select id="selectCategory" name="category" required
                            class="w-full px-3 md:px-4 py-2.5 md:py-3 text-sm md:text-base border border-border rounded-button focus:bg-white hover:border-primary focus:border-primary transition-all duration-300 font-semibold cursor-pointer">
                            <option value="">Select a category...</option>
                            <option value="appetizer">Appetizer</option>
                            <option value="main-course">Main Course</option>
                            <option value="dessert">Dessert</option>
                            <option value="beverage">Beverage</option>
                            <option value="salad">Salad</option>
                            <option value="soup">Soup</option>
                        </select>
                    </div>

                    <!-- Price -->
                    <div class="space-y-2">
                        <label for="inputPrice" class="block text-foreground text-sm font-semibold">
                            Price ($) <span class="text-primary">*</span>
                        </label>
                        <input type="number" id="inputPrice" name="price" step="0.01" required
                            class="w-full px-3 md:px-4 py-2.5 md:py-3 text-sm md:text-base border border-border rounded-button focus:bg-white hover:border-primary focus:border-primary transition-all duration-300 font-semibold"
                            placeholder="0.00">
                    </div>

                    <!-- Description -->
                    <div class="space-y-2">
                        <label for="inputDescription" class="block text-foreground text-sm font-semibold">
                            Description
                        </label>
                        <textarea id="inputDescription" name="description" rows="4"
                            class="w-full px-3 md:px-4 py-2.5 md:py-3 text-sm md:text-base border border-border rounded-button focus:bg-white hover:border-primary focus:border-primary transition-all duration-300 font-semibold resize-none"
                            placeholder="Describe the food item..."></textarea>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex flex-col sm:flex-row gap-3 md:gap-4 pt-4 md:pt-6">
                        <a href="{{ route('foods.index') }}"
                            class="flex-1 text-center px-4 md:px-6 py-2.5 md:py-3 text-sm md:text-base border border-border rounded-button text-foreground font-semibold hover:border-primary transition-all duration-300 cursor-pointer order-2 sm:order-1">
                            Cancel
                        </a>
                        <button type="submit"
                            class="flex-1 px-4 md:px-6 py-2.5 md:py-3 text-sm md:text-base bg-primary text-white rounded-button font-semibold hover:bg-primary-hover transition-all duration-300 cursor-pointer order-1 sm:order-2">
                            Save Food Item
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection