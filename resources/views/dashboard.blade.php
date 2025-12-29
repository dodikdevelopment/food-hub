@extends('layouts.app')

@section('title', 'Sales Overview')

@section('content')
<!-- Page Header -->
<div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-6 md:mb-8">
    <div>
        <h1 class="text-foreground text-2xl md:text-3xl font-bold mb-1">Sales Overview</h1>
        <p class="text-gray-500 text-sm md:text-base">Track revenue, performance, and sales analytics across all restaurants</p>
    </div>
    <div class="flex items-center gap-2 md:gap-3 ml-auto md:ml-0">
        <button class="flex items-center gap-2 px-4 py-2.5 border border-border rounded-button text-foreground font-medium hover:border-primary transition-all duration-200 cursor-pointer">
            <i data-lucide="download" class="w-4 h-4"></i>
            <span>Export Report</span>
        </button>
        <button class="flex items-center gap-2 px-4 py-2.5 bg-primary text-white rounded-button font-medium hover:bg-primary-hover transition-all duration-200 cursor-pointer">
            <i data-lucide="bar-chart-3" class="w-4 h-4"></i>
            <span>View Analytics</span>
        </button>
    </div>
</div>

<!-- Stats Cards -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 md:gap-6 mb-6 md:mb-8">
    <div class="bg-muted rounded-card pt-5 px-3 pb-3">
        <h3 class="text-foreground text-lg font-bold ml-3 mb-4">Total Revenue</h3>
        <div class="bg-white rounded-card p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-foreground text-4xl font-extrabold mb-1">$45K</p>
                    <p class="text-green-600 text-sm font-medium">+18% this month</p>
                </div>
                <div class="w-16 h-16 bg-accent-lime rounded-icon flex items-center justify-center">
                    <i data-lucide="dollar-sign" class="w-7 h-7 text-foreground"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-muted rounded-card pt-5 px-3 pb-3">
        <h3 class="text-foreground text-lg font-bold ml-3 mb-4">Total Orders</h3>
        <div class="bg-white rounded-card p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-foreground text-4xl font-extrabold mb-1">1,248</p>
                    <p class="text-green-600 text-sm font-medium">+12% this month</p>
                </div>
                <div class="w-16 h-16 bg-accent-teal rounded-icon flex items-center justify-center">
                    <i data-lucide="shopping-bag" class="w-7 h-7 text-foreground"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-muted rounded-card pt-5 px-3 pb-3">
        <h3 class="text-foreground text-lg font-bold ml-3 mb-4">Active Restaurants</h3>
        <div class="bg-white rounded-card p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-foreground text-4xl font-extrabold mb-1">24</p>
                    <p class="text-blue-600 text-sm font-medium">3 new this month</p>
                </div>
                <div class="w-16 h-16 bg-accent-peach rounded-icon flex items-center justify-center">
                    <i data-lucide="store" class="w-7 h-7 text-foreground"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="bg-muted rounded-card pt-5 px-3 pb-3">
        <h3 class="text-foreground text-lg font-bold ml-3 mb-4">Average Order</h3>
        <div class="bg-white rounded-card p-5">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-foreground text-4xl font-extrabold mb-1">$36</p>
                    <p class="text-green-600 text-sm font-medium">+8% this month</p>
                </div>
                <div class="w-16 h-16 bg-accent-lime rounded-icon flex items-center justify-center">
                    <i data-lucide="trending-up" class="w-7 h-7 text-foreground"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Charts Section -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-4 md:gap-6 mb-6 md:mb-8">
    <!-- Monthly Sales Trend -->
    <div class="bg-muted rounded-card pt-5 px-3 pb-3">
        <h3 class="text-foreground text-lg font-bold ml-3 mb-4">Monthly Sales Trend</h3>
        <div class="bg-white rounded-card p-4 md:p-5">
            <div class="w-full overflow-x-auto">
                <div class="min-w-70 h-55 sm:h-62 md:h-70">
                    <canvas id="salesTrendChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Top Selling Foods -->
    <div class="bg-muted rounded-card pt-5 px-3 pb-3">
        <h3 class="text-foreground text-lg font-bold ml-3 mb-4">Top Selling Foods</h3>
        <div class="bg-white rounded-card p-4 md:p-5">
            <div class="w-full overflow-x-auto">
                <div class="min-w-70 h-55 sm:h-62 md:h-70">
                    <canvas id="topFoodsChart"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Restaurant Performance Chart -->
<div class="bg-muted rounded-card pt-5 px-3 pb-3 mb-6 md:mb-8">
    <h3 class="text-foreground text-lg font-bold ml-3 mb-4">Restaurant Performance Comparison</h3>
    <div class="bg-white rounded-card p-4 md:p-5">
        <div class="w-full overflow-x-auto">
            <div class="min-w-70 h-55 sm:h-62 md:h-70">
                <canvas id="restaurantPerformanceChart"></canvas>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function initializeCharts() {
        // Monthly Sales Trend Chart
        const salesCtx = document.getElementById('salesTrendChart');
        if (salesCtx) {
            new Chart(salesCtx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr'],
                    datasets: [{
                            label: 'This Year',
                            data: [28, 65, 42, 78],
                            borderColor: '#EF3F09',
                            backgroundColor: 'rgba(239, 63, 9, 0.1)',
                            fill: true,
                            tension: 0.4
                        },
                        {
                            label: 'Last Year',
                            data: [35, 48, 58, 52],
                            borderColor: '#82D9D7',
                            backgroundColor: 'rgba(130, 217, 215, 0.1)',
                            fill: true,
                            tension: 0.4
                        }
                    ]
                },
                options: {
                    animation: false,
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return '$' + value + 'K';
                                }
                            }
                        }
                    }
                }
            });
        }

        // Top Selling Foods Chart
        const foodsCtx = document.getElementById('topFoodsChart');
        if (foodsCtx) {
            new Chart(foodsCtx, {
                type: 'doughnut',
                data: {
                    labels: ['Pizza', 'Burgers', 'Salads', 'Steaks'],
                    datasets: [{
                        data: [35, 25, 20, 20],
                        backgroundColor: ['#22C55E', '#C5E151', '#82D9D7', '#EAB308']
                    }]
                },
                options: {
                    animation: false,
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    }
                }
            });
        }

        // Restaurant Performance Chart
        const restCtx = document.getElementById('restaurantPerformanceChart');
        if (restCtx) {
            new Chart(restCtx, {
                type: 'bar',
                data: {
                    labels: ['Bella Vista', 'Ocean Breeze', 'Grill House', 'Green Garden'],
                    datasets: [{
                        label: 'Revenue ($K)',
                        data: [42, 35, 28, 22],
                        backgroundColor: ['#C5E151', '#82D9D7', '#FAAC7B', '#C5E151']
                    }]
                },
                options: {
                    animation: false,
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            position: 'bottom'
                        }
                    },
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return '$' + value + 'K';
                                }
                            }
                        }
                    }
                }
            });
        }
    }

    document.addEventListener('DOMContentLoaded', function() {
        initializeCharts();
    });
</script>
@endpush