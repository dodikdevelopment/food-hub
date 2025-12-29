@extends('layouts.app')

@section('title', 'Table Management')

@section('content')
<!-- Page Header -->
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6 md:mb-8">
    <div>
        <h1 class="text-foreground text-2xl md:text-3xl font-bold mb-1">Table Management</h1>
        <p class="text-gray-500 text-sm md:text-base">Manage restaurant tables and reservations</p>
    </div>
    <div class="flex items-center gap-2 md:gap-3 ml-auto md:ml-0">
        <a href="{{ route('tables.index') }}" class="flex items-center gap-2 px-4 py-2.5 border border-border rounded-button text-foreground font-medium hover:border-primary transition-all duration-200 cursor-pointer">
            <i data-lucide="refresh-cw" class="w-4 h-4"></i>
            <span>Refresh</span>
        </a>
        <a href="{{ route('tables.create') }}" class="flex items-center gap-2 px-4 py-2.5 bg-primary text-white rounded-button font-medium hover:bg-primary-hover transition-all duration-200 cursor-pointer">
            <i data-lucide="plus" class="w-4 h-4"></i>
            <span>Add Table</span>
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-4 md:gap-6">
    <!-- Left Column - Restaurant Info & Floor Selection -->
    <div class="lg:col-span-4 space-y-4 md:space-y-6">
        <!-- Restaurant Information -->
        <div class="bg-muted rounded-card pt-5 px-3 pb-3">
            <h3 class="text-foreground text-lg font-bold ml-3 mb-4">Restaurant Information</h3>
            <div class="bg-white rounded-card p-5">
                <div class="grid grid-cols-2 gap-4">
                    <div class="text-center p-3 bg-gray-50 rounded-card">
                        <p class="text-foreground text-2xl font-bold">{{ $tables->count() }}</p>
                        <p class="text-gray-500 text-xs">Total Tables</p>
                    </div>
                    <div class="text-center p-3 bg-gray-50 rounded-card">
                        <p class="text-foreground text-2xl font-bold">{{ $tables->where('status', 'available')->count() }}</p>
                        <p class="text-gray-500 text-xs">Available</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Floor Selection -->
        <div class="bg-muted rounded-card pt-5 px-3 pb-3">
            <h3 class="text-foreground text-lg font-bold ml-3 mb-4">Floors</h3>
            <div class="bg-white rounded-card p-5">
                <div class="space-y-2">
                    @foreach($floors as $floorName => $floorTables)
                    <button onclick="switchFloor('{{ Str::slug($floorName) }}')" id="btn-{{ Str::slug($floorName) }}" class="w-full flex items-center justify-between p-4 {{ $loop->first ? 'bg-primary text-white' : 'bg-gray-100 text-foreground' }} rounded-card font-medium transition-all duration-200 cursor-pointer floor-btn">
                        <div class="flex items-center gap-3">
                            <i data-lucide="layers" class="w-5 h-5"></i>
                            <span class="capitalize">{{ $floorName }}</span>
                        </div>
                        <span class="text-sm">{{ $floorTables->count() }} Tables</span>
                    </button>
                    @endforeach
                </div>
            </div>
        </div>
    </div>

    <!-- Right Column - Tables Grid -->
    <div class="lg:col-span-8">
        <div class="bg-muted rounded-card pt-5 px-3 pb-3">
            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3 mb-4 px-3">
                <h3 class="text-foreground text-lg font-bold">Tables</h3>
                <div class="flex items-center gap-4 text-sm">
                    <div class="flex items-center gap-2">
                        <div class="w-4 h-4 bg-success rounded-full"></div>
                        <span class="text-gray-600">Available</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-4 h-4 bg-error rounded-full"></div>
                        <span class="text-gray-600">Occupied</span>
                    </div>
                    <div class="flex items-center gap-2">
                        <div class="w-4 h-4 bg-warning rounded-full"></div>
                        <span class="text-gray-600">Reserved</span>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-card p-5">
                @foreach($floors as $floorName => $floorTables)
                <div id="floor-{{ Str::slug($floorName) }}" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-3 floor-container {{ $loop->first ? '' : 'hidden' }}">
                    @foreach($floorTables as $table)
                    @php
                    $statusColor = match($table->status) {
                    'available' => 'bg-success',
                    'occupied' => 'bg-error',
                    'reserved' => 'bg-warning',
                    default => 'bg-gray-400'
                    };
                    $clickable = $table->status === 'available' ? 'cursor-pointer hover:scale-105 table-available' : 'cursor-pointer opacity-90';
                    @endphp
                    <div class="relative p-4 border-2 border-gray-200 rounded-card text-center transition-all duration-200 {{ $clickable }}">
                        <div class="w-3 h-3 {{ $statusColor }} rounded-full absolute top-2 right-2"></div>
                        <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-2">
                            <i data-lucide="utensils" class="w-6 h-6 text-gray-600"></i>
                        </div>
                        <h4 class="text-foreground text-sm font-bold mb-1">{{ $table->name }}</h4>
                        <p class="text-gray-500 text-xs mb-1 capitalize">{{ $table->status }}</p>
                        @if($table->status === 'occupied')
                        <p class="text-gray-600 text-xs font-medium">{{ $table->guest_name }}</p>
                        <p class="text-gray-500 text-xs">{{ $table->guests }} guests</p>
                        @endif
                        <div class="mt-2 flex justify-center gap-2">
                            <a href="{{ route('tables.edit', $table) }}" class="text-xs text-primary hover:underline">Edit</a>
                            <form action="{{ route('tables.destroy', $table) }}" method="POST" onsubmit="return confirm('Delete table?');" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit" class="text-xs text-red-500 hover:underline">Del</button>
                            </form>
                        </div>
                    </div>
                    @endforeach
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function switchFloor(floorSlug) {
        // Hide all floor containers
        document.querySelectorAll('.floor-container').forEach(el => el.classList.add('hidden'));
        // Show selected floor container
        document.getElementById('floor-' + floorSlug).classList.remove('hidden');

        // Reset all buttons
        document.querySelectorAll('.floor-btn').forEach(btn => {
            btn.classList.remove('bg-primary', 'text-white');
            btn.classList.add('bg-gray-100', 'text-foreground');
        });
        // Highlight selected button
        const activeBtn = document.getElementById('btn-' + floorSlug);
        activeBtn.classList.remove('bg-gray-100', 'text-foreground');
        activeBtn.classList.add('bg-primary', 'text-white');
    }
</script>
@endpush
@endsection