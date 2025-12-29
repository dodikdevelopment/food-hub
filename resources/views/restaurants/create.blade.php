@extends('layouts.app')

@section('title', 'Add New Restaurant')

@section('content')
<div class="flex-1 bg-white">
    <div class="p-4 md:p-6">

        <!-- Page Header -->
        <div class="bg-white rounded-card mb-6 pt-6 pb-6 px-6">
            <div class="flex items-center gap-4">
                <div class="w-16 h-16 relative flex items-center justify-center rounded-card overflow-hidden">
                    <div class="w-full h-full absolute bg-accent-peach rounded-card"></div>
                    <i data-lucide="store" class="w-8 h-8 text-foreground relative z-10"></i>
                </div>
                <div>
                    <h1 class="text-foreground text-xl md:text-3xl font-extrabold mb-2">Add New Restaurant</h1>
                    <p class="text-foreground text-sm md:text-base font-normal">Register a new restaurant location.</p>
                </div>
            </div>
        </div>

        <!-- Form Content -->
        <div class="bg-muted rounded-card pt-4 md:pt-5 px-2 pb-2 mb-6 md:mb-12">
            <div class="bg-white rounded-card px-4 md:px-6 py-4 md:py-6 flex-1">
                <form action="{{ route('restaurants.store') }}" method="POST" class="space-y-4 md:space-y-6">
                    @csrf

                    <!-- Name -->
                    <div class="space-y-2">
                        <label for="inputName" class="block text-foreground text-sm font-semibold">
                            Restaurant Name <span class="text-primary">*</span>
                        </label>
                        <input type="text" id="inputName" name="name" required
                            class="w-full px-3 md:px-4 py-2.5 md:py-3 text-sm md:text-base border border-border rounded-button focus:bg-white hover:border-primary focus:border-primary transition-all duration-300 font-semibold"
                            placeholder="Enter restaurant name">
                    </div>

                    <!-- Address -->
                    <div class="space-y-2">
                        <label for="inputAddress" class="block text-foreground text-sm font-semibold">
                            Address
                        </label>
                        <input type="text" id="inputAddress" name="address"
                            class="w-full px-3 md:px-4 py-2.5 md:py-3 text-sm md:text-base border border-border rounded-button focus:bg-white hover:border-primary focus:border-primary transition-all duration-300 font-semibold"
                            placeholder="Address">
                    </div>

                    <!-- Phone -->
                    <div class="space-y-2">
                        <label for="inputPhone" class="block text-foreground text-sm font-semibold">
                            Phone
                        </label>
                        <input type="text" id="inputPhone" name="phone"
                            class="w-full px-3 md:px-4 py-2.5 md:py-3 text-sm md:text-base border border-border rounded-button focus:bg-white hover:border-primary focus:border-primary transition-all duration-300 font-semibold"
                            placeholder="Phone number">
                    </div>

                    <!-- Description -->
                    <div class="space-y-2">
                        <label for="inputDescription" class="block text-foreground text-sm font-semibold">
                            Description
                        </label>
                        <textarea id="inputDescription" name="description" rows="3"
                            class="w-full px-3 md:px-4 py-2.5 md:py-3 text-sm md:text-base border border-border rounded-button focus:bg-white hover:border-primary focus:border-primary transition-all duration-300 font-semibold resize-none"
                            placeholder="Short description..."></textarea>
                    </div>

                    <!-- Form Actions -->
                    <div class="flex flex-col sm:flex-row gap-3 md:gap-4 pt-4 md:pt-6">
                        <a href="{{ route('restaurants.index') }}"
                            class="flex-1 text-center px-4 md:px-6 py-2.5 md:py-3 text-sm md:text-base border border-border rounded-button text-foreground font-semibold hover:border-primary transition-all duration-300 cursor-pointer order-2 sm:order-1">
                            Cancel
                        </a>
                        <button type="submit"
                            class="flex-1 px-4 md:px-6 py-2.5 md:py-3 text-sm md:text-base bg-primary text-white rounded-button font-semibold hover:bg-primary-hover transition-all duration-300 cursor-pointer order-1 sm:order-2">
                            Save Restaurant
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection