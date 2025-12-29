@extends('layouts.app')

@section('title', 'Edit Restaurant')

@section('content')
<div class="flex-1 bg-white">
    <div class="p-4 md:p-6">
        <div class="bg-white rounded-card mb-6 pt-6 pb-6 px-6">
            <h1 class="text-foreground text-xl md:text-3xl font-extrabold mb-2">Edit Restaurant</h1>
        </div>

        <div class="bg-muted rounded-card pt-4 md:pt-5 px-2 pb-2 mb-6 md:mb-12">
            <div class="bg-white rounded-card px-4 md:px-6 py-4 md:py-6 flex-1">
                <form action="{{ route('restaurants.update', $restaurant) }}" method="POST" enctype="multipart/form-data" class="space-y-4 md:space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="space-y-2">
                        <label for="name" class="block text-foreground text-sm font-semibold">Restaurant Name</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $restaurant->name) }}" required class="w-full px-3 md:px-4 py-2.5 md:py-3 border border-border rounded-button focus:outline-none focus:border-primary transition-all duration-200">
                    </div>

                    <div class="space-y-2">
                        <label for="address" class="block text-foreground text-sm font-semibold">Address</label>
                        <input type="text" id="address" name="address" value="{{ old('address', $restaurant->address) }}" class="w-full px-3 md:px-4 py-2.5 md:py-3 border border-border rounded-button focus:outline-none focus:border-primary transition-all duration-200">
                    </div>

                    <div class="space-y-2">
                        <label for="phone" class="block text-foreground text-sm font-semibold">Phone</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $restaurant->phone) }}" class="w-full px-3 md:px-4 py-2.5 md:py-3 border border-border rounded-button focus:outline-none focus:border-primary transition-all duration-200">
                    </div>

                    <div class="space-y-2">
                        <label for="email" class="block text-foreground text-sm font-semibold">Email</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $restaurant->email) }}" class="w-full px-3 md:px-4 py-2.5 md:py-3 border border-border rounded-button focus:outline-none focus:border-primary transition-all duration-200">
                    </div>

                    <div class="space-y-2">
                        <label for="description" class="block text-foreground text-sm font-semibold">Description</label>
                        <textarea id="description" name="description" rows="3" class="w-full px-3 md:px-4 py-2.5 md:py-3 border border-border rounded-button focus:outline-none focus:border-primary transition-all duration-200">{{ old('description', $restaurant->description) }}</textarea>
                    </div>

                    <div class="space-y-2">
                        <label for="logo" class="block text-foreground text-sm font-semibold">Logo</label>
                        @if($restaurant->logo)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $restaurant->logo) }}" alt="Current Logo" class="w-20 h-20 rounded-lg object-cover">
                        </div>
                        @endif
                        <input type="file" id="logo" name="logo" class="w-full px-3 md:px-4 py-2.5 md:py-3 border border-border rounded-button focus:outline-none focus:border-primary transition-all duration-200">
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 md:gap-4 pt-4 md:pt-6">
                        <a href="{{ route('restaurants.index') }}" class="flex-1 text-center px-4 md:px-6 py-2.5 md:py-3 border border-border rounded-button text-foreground font-semibold hover:border-primary transition-all duration-300">Cancel</a>
                        <button type="submit" class="flex-1 px-4 md:px-6 py-2.5 md:py-3 bg-primary text-white rounded-button font-semibold hover:bg-primary-hover transition-all duration-300">Update Restaurant</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection