<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ReturnFlow - Gestion des Retours</title>
    @vite(['resources/css/app.css','resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
</head>
<body class="min-h-screen bg-gray-50 font-sans antialiased">
    <!-- Header -->
    <header class="sticky top-0 z-50 w-full border-b border-gray-200 bg-white/95 backdrop-blur supports-[backdrop-filter]:bg-white/80 shadow-sm">
        <div class="container mx-auto flex h-16 items-center px-4 sm:px-6 lg:px-8">
            <!-- Logo -->
            <div class="mr-8 flex">
                <a href="{{ route('dashboard') }}" class="flex items-center space-x-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-blue-600 to-blue-700 text-white font-bold text-lg shadow-lg">
                        RF
                    </div>
                    <span class="hidden font-bold text-xl text-gray-900 sm:inline-block">ReturnFlow</span>
                </a>
            </div>

            <!-- Navigation -->
            <div class="flex flex-1 items-center justify-between space-x-4 md:justify-end">
                <nav class="flex items-center space-x-1">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-2 rounded-lg px-4 py-2 text-sm font-medium text-gray-700 transition-all duration-200 hover:bg-gray-100 hover:text-gray-900 {{ request()->routeIs('dashboard') ? 'bg-blue-50 text-blue-700' : '' }}">
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="7" height="9" x="3" y="3" rx="1"/>
                            <rect width="7" height="5" x="14" y="3" rx="1"/>
                            <rect width="7" height="9" x="14" y="12" rx="1"/>
                            <rect width="7" height="5" x="3" y="16" rx="1"/>
                        </svg>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('returns.index') }}" class="flex items-center space-x-2 rounded-lg px-4 py-2 text-sm font-medium text-gray-700 transition-all duration-200 hover:bg-gray-100 hover:text-gray-900 {{ request()->routeIs('returns.*') ? 'bg-blue-50 text-blue-700' : '' }}">
                        <svg class="h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M16 4h2a2 2 0 0 1 2 2v14a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2h2"/>
                            <rect width="8" height="4" x="8" y="2" rx="1" ry="1"/>
                        </svg>
                        <span>Retours</span>
                    </a>
                </nav>
                
                <!-- New Return Button -->
                <a href="{{ route('returns.create') }}" class="inline-flex items-center justify-center rounded-xl bg-gradient-to-r from-blue-600 to-blue-700 px-6 py-2.5 text-sm font-semibold text-white shadow-lg transition-all duration-200 hover:from-blue-700 hover:to-blue-800 hover:shadow-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">
                    <svg class="mr-2 h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M5 12h14"/>
                        <path d="M12 5v14"/>
                    </svg>
                    Nouveau retour
                </a>
            </div>
        </div>
    </header>

    <!-- Main Content -->
    <div class="container mx-auto flex-1 items-start px-4 py-8 sm:px-6 lg:px-8">
        <!-- Main Content Area -->
        <main class="w-full">
            @include('components.flash')
            @yield('content')
        </main>
    </div>

    <!-- Footer -->
    <footer class="border-t border-gray-200 bg-white py-8">
        <div class="container mx-auto flex flex-col items-center justify-between gap-4 px-4 sm:px-6 lg:px-8 md:flex-row">
            <div class="flex flex-col items-center gap-4 md:flex-row md:gap-2">
                <p class="text-center text-sm text-gray-600 md:text-left">
                    © {{ date('Y') }} ReturnFlow. Tous droits réservés.
                </p>
            </div>
            <div class="flex items-center gap-4 text-sm text-gray-500">
                <span>Construit avec Laravel & Tailwind</span>
            </div>
        </div>
    </footer>
</body>
</html>