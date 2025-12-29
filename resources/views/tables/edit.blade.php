@extends('layouts.app')

@section('title', 'Edit Table')

@section('content')
<div class="flex-1 bg-white">
    <div class="p-4 md:p-6">
        <div class="bg-white rounded-card mb-6 pt-6 pb-6 px-6">
            <h1 class="text-foreground text-xl md:text-3xl font-extrabold mb-2">Edit Table</h1>
        </div>

        <div class="bg-muted rounded-card pt-4 md:pt-5 px-2 pb-2 mb-6 md:mb-12">
            <div class="bg-white rounded-card px-4 md:px-6 py-4 md:py-6 flex-1">
                <form action="{{ route('tables.update', $table) }}" method="POST" class="space-y-4 md:space-y-6">
                    @csrf
                    @method('PUT')

                    <div class="space-y-2">
                        <label for="restaurant_id" class="block text-foreground text-sm font-semibold">Restaurant</label>
                        <select id="restaurant_id" name="restaurant_id" disabled class="w-full px-3 md:px-4 py-2.5 md:py-3 border border-border rounded-button bg-gray-100 cursor-not-allowed">
                            <option>{{ $table->restaurant->name ?? 'Unknown' }}</option>
                        </select>
                        <p class="text-xs text-gray-500">Restaurant cannot be changed.</p>
                    </div>

                    <div class="space-y-2">
                        <label for="name" class="block text-foreground text-sm font-semibold">Table Name/Number</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $table->name) }}" required class="w-full px-3 md:px-4 py-2.5 md:py-3 border border-border rounded-button focus:outline-none focus:border-primary transition-all duration-200">
                    </div>

                    <div class="space-y-2">
                        <label for="floor" class="block text-foreground text-sm font-semibold">Floor</label>
                        <div class="relative">
                            <select id="floor" name="floor" required class="w-full px-3 md:px-4 py-2.5 md:py-3 border border-border rounded-button appearance-none focus:outline-none focus:border-primary transition-all duration-200">
                                <option value="Ground Floor" {{ $table->floor == 'Ground Floor' ? 'selected' : '' }}>Ground Floor</option>
                                <option value="Second Floor" {{ $table->floor == 'Second Floor' ? 'selected' : '' }}>Second Floor</option>
                                <option value="Rooftop" {{ $table->floor == 'Rooftop' ? 'selected' : '' }}>Rooftop</option>
                            </select>
                            <i data-lucide="chevron-down" class="w-4 h-4 text-gray-500 absolute right-4 top-1/2 transform -translate-y-1/2 pointer-events-none"></i>
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label for="status" class="block text-foreground text-sm font-semibold">Status</label>
                        <div class="relative">
                            <select id="status" name="status" required class="w-full px-3 md:px-4 py-2.5 md:py-3 border border-border rounded-button appearance-none focus:outline-none focus:border-primary transition-all duration-200" onchange="toggleGuestFields()">
                                <option value="available" {{ $table->status == 'available' ? 'selected' : '' }}>Available</option>
                                <option value="occupied" {{ $table->status == 'occupied' ? 'selected' : '' }}>Occupied</option>
                                <option value="reserved" {{ $table->status == 'reserved' ? 'selected' : '' }}>Reserved</option>
                            </select>
                            <i data-lucide="chevron-down" class="w-4 h-4 text-gray-500 absolute right-4 top-1/2 transform -translate-y-1/2 pointer-events-none"></i>
                        </div>
                    </div>

                    <div id="guest-fields" class="{{ $table->status == 'available' ? 'hidden' : '' }} space-y-4">
                        <div class="space-y-2">
                            <label for="guest_name" class="block text-foreground text-sm font-semibold">Guest Name</label>
                            <input type="text" id="guest_name" name="guest_name" value="{{ old('guest_name', $table->guest_name) }}" class="w-full px-3 md:px-4 py-2.5 md:py-3 border border-border rounded-button focus:outline-none focus:border-primary transition-all duration-200">
                        </div>
                        <div class="space-y-2">
                            <label for="guests" class="block text-foreground text-sm font-semibold">Number of Guests</label>
                            <input type="number" id="guests" name="guests" value="{{ old('guests', $table->guests) }}" min="1" class="w-full px-3 md:px-4 py-2.5 md:py-3 border border-border rounded-button focus:outline-none focus:border-primary transition-all duration-200">
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row gap-3 md:gap-4 pt-4 md:pt-6">
                        <a href="{{ route('tables.index') }}" class="flex-1 text-center px-4 md:px-6 py-2.5 md:py-3 border border-border rounded-button text-foreground font-semibold hover:border-primary transition-all duration-300">Cancel</a>
                        <button type="submit" class="flex-1 px-4 md:px-6 py-2.5 md:py-3 bg-primary text-white rounded-button font-semibold hover:bg-primary-hover transition-all duration-300">Update Table</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function toggleGuestFields() {
        const status = document.getElementById('status').value;
        const guestFields = document.getElementById('guest-fields');
        if (status === 'available') {
            guestFields.classList.add('hidden');
        } else {
            guestFields.classList.remove('hidden');
        }
    }
</script>
@endpush
@endsection