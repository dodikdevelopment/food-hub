<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>FoodHub - Chef Login</title>
  <meta name="description" content="FoodHub chef login page for accessing the kitchen management dashboard.">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
  <script src="https://unpkg.com/lucide@latest/dist/umd/lucide.js"></script>
  <style type="text/tailwindcss">
    @theme inline {
    --color-primary: var(--primary);
    --color-primary-hover: var(--primary-hover);
    --color-foreground: var(--foreground);
    --color-muted: var(--muted);
    --color-border: var(--border);
    --color-accent-lime: var(--accent-lime);
    --color-accent-teal: var(--accent-teal);
    --color-accent-peach: var(--accent-peach);
    --color-success: var(--success);
    --color-success-light: var(--success-light);
    --color-success-dark: var(--success-dark);
    --color-error: var(--error);
    --color-error-light: var(--error-light);
    --color-error-lighter: var(--error-lighter);
    --color-error-dark: var(--error-dark);
    --color-warning: var(--warning);
    --color-warning-light: var(--warning-light);
    --color-warning-dark: var(--warning-dark);
    --color-info: var(--info);
    --color-info-light: var(--info-light);
    --color-info-dark: var(--info-dark);
    --color-alert: var(--alert);
    --color-alert-light: var(--alert-light);
    --color-alert-dark: var(--alert-dark);
    --color-gray-50: var(--gray-50);
    --color-gray-100: var(--gray-100);
    --color-gray-200: var(--gray-200);
    --color-gray-500: var(--gray-500);
    --color-gray-600: var(--gray-600);
    --color-gray-700: var(--gray-700);
    --font-sans: var(--font-sans);
    --radius-card: 20px;
    --radius-button: 16px;
    --radius-icon: 22px;
  }
  :root {
    --primary: #EF3F09;
    --primary-hover: #d63608;
    --foreground: #0C1C3C;
    --muted: #F7F7F7;
    --border: #DCDEDD;
    --accent-lime: #C5E151;
    --accent-teal: #82D9D7;
    --accent-peach: #FAAC7B;
    --success: #22C55E;
    --success-light: #DCFCE7;
    --success-dark: #166534;
    --error: #EF4444;
    --error-light: #FEE2E2;
    --error-lighter: #FEF2F2;
    --error-dark: #991B1B;
    --warning: #EAB308;
    --warning-light: #FEF9C3;
    --warning-dark: #854D0E;
    --info: #3B82F6;
    --info-light: #DBEAFE;
    --info-dark: #1E40AF;
    --alert: #F97316;
    --alert-light: #FFEDD5;
    --alert-dark: #9A3412;
    --gray-50: #F9FAFB;
    --gray-100: #F3F4F6;
    --gray-200: #E5E7EB;
    --gray-500: #6B7280;
    --gray-600: #4B5563;
    --gray-700: #374151;
    --font-sans: 'Plus Jakarta Sans', sans-serif;
  }
  select {
    @apply appearance-none bg-no-repeat cursor-pointer;
    background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%236B7280' stroke-width='2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
    background-position: right 10px center;
    padding-right: 40px;
  }
  .scrollbar-hide::-webkit-scrollbar { display: none; }
  .scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
</style>
</head>

<body class="font-sans bg-white min-h-screen overflow-x-hidden">

  <div class="flex min-h-screen">
    <!-- LEFT SIDE - Kitchen Image -->
    <div class="hidden lg:flex lg:w-1/2 relative">
      <img src="https://images.unsplash.com/photo-1556909114-f6e7ad7d3136?w=800&h=1200&fit=crop" alt="Professional kitchen" class="w-full h-full object-cover">
      <div class="absolute inset-0 bg-black/20"></div>
      <div class="absolute bottom-8 left-8 text-white">
        <h2 class="text-3xl font-bold mb-2">Welcome to FoodHub Kitchen</h2>
        <p class="text-lg opacity-90">Manage your culinary creations with ease</p>
      </div>
    </div>

    <!-- RIGHT SIDE - Login Form -->
    <div class="flex-1 lg:w-1/2 flex items-center justify-center p-8">
      <div class="w-full max-w-md">
        <!-- Logo -->
        <div class="text-center mb-8">
          <div class="flex items-center justify-center gap-4 mb-4">
            <div class="w-14 h-14 bg-primary rounded-full flex items-center justify-center">
              <i data-lucide="utensils" class="w-7 h-7 text-white"></i>
            </div>
            <div>
              <h1 class="text-foreground text-2xl font-bold">FoodHub</h1>
              <p class="text-foreground text-sm font-normal">Chef Portal</p>
            </div>
          </div>
        </div>

        <!-- Login Card -->
        <div class="bg-white border border-border rounded-card p-8 shadow-lg">
          <!-- Chef Icon -->
          <div class="text-center mb-6">
            <div class="w-20 h-20 bg-accent-peach rounded-full flex items-center justify-center mx-auto mb-4">
              <i data-lucide="chef-hat" class="w-10 h-10 text-foreground"></i>
            </div>
            <h2 class="text-foreground text-2xl font-bold mb-2">Chef Login</h2>
            <p class="text-gray-500 text-sm">Access your kitchen dashboard</p>
          </div>

          <!-- Login Form -->
          <form class="space-y-6" action="{{ route('login') }}" method="POST">
            @csrf
            <div>
              <label for="email" class="block text-foreground text-sm font-medium mb-2">Email Address</label>
              <input type="email" id="email" name="email" required class="w-full px-4 py-3 border border-border rounded-button focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="chef@restaurant.com" value="{{ old('email') }}">
              @error('email')
              <span class="text-red-500 text-sm">{{ $message }}</span>
              @enderror
            </div>

            <div>
              <label for="password" class="block text-foreground text-sm font-medium mb-2">Password</label>
              <input type="password" id="password" name="password" required class="w-full px-4 py-3 border border-border rounded-button focus:outline-none focus:ring-2 focus:ring-primary focus:border-transparent" placeholder="Enter your password">
              @error('password')
              <span class="text-red-500 text-sm">{{ $message }}</span>
              @enderror
            </div>

            <div class="flex items-center justify-between">
              <label class="flex items-center">
                <input type="checkbox" name="remember" class="w-4 h-4 text-primary border-border rounded focus:ring-primary">
                <span class="ml-2 text-sm text-gray-600">Remember me</span>
              </label>
              <a href="#" class="text-sm text-primary hover:text-primary-hover cursor-pointer">Forgot password?</a>
            </div>

            <button type="submit" class="w-full bg-primary text-white py-3 px-4 rounded-button font-medium hover:bg-primary-hover transition-all duration-200 cursor-pointer">
              Sign In to Kitchen
            </button>
          </form>

          <!-- Additional Links -->
          <div class="mt-6 text-center">
            <p class="text-gray-500 text-sm">
              Need help?
              <a href="#" class="text-primary hover:text-primary-hover cursor-pointer">Contact Support</a>
            </p>
          </div>
        </div>

        <!-- Footer -->
        <div class="text-center mt-8">
          <p class="text-gray-400 text-xs">© 2024 FoodHub. All rights reserved.</p>
        </div>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      lucide.createIcons();
    });
  </script>
</body>

</html>