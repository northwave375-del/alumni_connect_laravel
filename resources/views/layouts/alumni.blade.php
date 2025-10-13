<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Alumni Dashboard') - Alumni Connect SMK Bina Sriwijaya</title>
    
    <!-- Preload critical resources -->
    <link rel="preload" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap"></noscript>
    
    <!-- Critical CSS first -->
    @vite(['resources/css/app.css'])
    
    <!-- Non-critical CSS with async loading -->
    <link rel="preload" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" as="style" onload="this.onload=null;this.rel='stylesheet'">
    <noscript><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css"></noscript>
    
    <!-- Performance optimization meta tags -->
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="format-detection" content="telephone=no">
    
    @stack('styles')
    
    <!-- Inline critical CSS for faster rendering -->
    <style>
        /* Critical CSS for layout */
        .alumni-container {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }
        
        .alumni-sidebar { 
            width: 280px; 
            min-width: 280px;
            flex-shrink: 0;
            position: relative;
            z-index: 10;
        }
        
        .alumni-main { 
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            margin-left: 0;
            background-color: #f8fafc;
        }
        
        @media (max-width: 1024px) {
            .alumni-sidebar {
                position: fixed;
                left: -280px;
                top: 0;
                height: 100vh;
                transition: left 0.3s ease;
                z-index: 50;
            }
            
            .alumni-sidebar.open {
                left: 0;
            }
            
            .alumni-main {
                margin-left: 0;
            }
        }
        
        /* Loading state */
        .loading-spinner {
            border: 2px solid #f3f3f3;
            border-top: 2px solid #3498db;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            animation: spin 1s linear infinite;
        }
        
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
        
        /* Protect logout button from being removed */
        .logout-form, .logout-button {
            position: relative !important;
            display: flex !important;
            visibility: visible !important;
            opacity: 1 !important;
        }
    </style>
</head>
<body class="bg-gray-50 font-inter">
    <div class="alumni-container">
        <!-- Sidebar -->
        <aside class="alumni-sidebar bg-white shadow-xl border-r border-gray-200" id="sidebar">
            <!-- Logo Section -->
            <div class="flex items-center justify-center h-16 px-6 border-b border-gray-200">
                <div class="flex items-center space-x-3">
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-600 to-purple-600 rounded-lg flex items-center justify-center">
                        <i class="fas fa-graduation-cap text-white text-sm"></i>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold text-gray-900">Alumni Connect</h1>
                        <p class="text-xs text-gray-500">SMK Bina Sriwijaya</p>
                    </div>
                </div>
            </div>

            <!-- User Profile Section -->
            <div class="px-6 py-4 border-b border-gray-200">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-white text-sm"></i>
                    </div>
                    <div class="flex-1 min-w-0">
                        <p class="text-sm font-medium text-gray-900 truncate">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500 truncate">
                            @if(Auth::user()->alumniProfile && Auth::user()->alumniProfile->status_verifikasi == 'verified')
                                <i class="fas fa-check-circle text-green-500 mr-1"></i>Verified Alumni
                            @else
                                <i class="fas fa-clock text-yellow-500 mr-1"></i>Pending Verification
                            @endif
                        </p>
                    </div>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="mt-6 px-3">
                <div class="space-y-1">
                    <!-- Dashboard -->
                    <a href="{{ route('alumni.dashboard') }}" 
                       class="group flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('alumni.dashboard') ? 'bg-blue-50 text-blue-700 border-r-2 border-blue-600' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900' }}">
                        <i class="fas fa-home mr-3 text-sm {{ request()->routeIs('alumni.dashboard') ? 'text-blue-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i>
                        Dashboard
                    </a>

                    <!-- Profile -->
                    <a href="{{ route('alumni.profile') }}" 
                       class="group flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('alumni.profile') ? 'bg-blue-50 text-blue-700 border-r-2 border-blue-600' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900' }}">
                        <i class="fas fa-user-edit mr-3 text-sm {{ request()->routeIs('alumni.profile') ? 'text-blue-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i>
                        Profil Saya
                    </a>

                    <!-- Alumni Network -->
                    <a href="{{ route('alumni.network') }}" 
                       class="group flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('alumni.network*') ? 'bg-blue-50 text-blue-700 border-r-2 border-blue-600' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900' }}">
                        <i class="fas fa-users mr-3 text-sm {{ request()->routeIs('alumni.network*') ? 'text-blue-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i>
                        Jaringan Alumni
                    </a>

                    <!-- Divider -->
                    <div class="border-t border-gray-200 my-4"></div>

                    <!-- Public Pages -->
                    <div class="px-3 py-2">
                        <p class="text-xs font-semibold text-gray-400 uppercase tracking-wider">Konten</p>
                    </div>

                    <a href="{{ route('alumni.kegiatan') }}" 
                       class="group flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('alumni.kegiatan*') ? 'bg-blue-50 text-blue-700 border-r-2 border-blue-600' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900' }}">
                        <i class="fas fa-calendar-alt mr-3 text-sm {{ request()->routeIs('alumni.kegiatan*') ? 'text-blue-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i>
                        Kegiatan
                    </a>

                    <a href="{{ route('alumni.lowongan') }}" 
                       class="group flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('alumni.lowongan*') ? 'bg-blue-50 text-blue-700 border-r-2 border-blue-600' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900' }}">
                        <i class="fas fa-briefcase mr-3 text-sm {{ request()->routeIs('alumni.lowongan*') ? 'text-blue-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i>
                        Lowongan Kerja
                    </a>

                    <a href="{{ route('alumni.forum') }}" 
                       class="group flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('alumni.forum*') ? 'bg-blue-50 text-blue-700 border-r-2 border-blue-600' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900' }}">
                        <i class="fas fa-comments mr-3 text-sm {{ request()->routeIs('alumni.forum*') ? 'text-blue-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i>
                        Forum Diskusi
                    </a>

                    <a href="{{ route('alumni.galeri') }}" 
                       class="group flex items-center px-3 py-2 text-sm font-medium rounded-lg transition-all duration-200 {{ request()->routeIs('alumni.galeri*') ? 'bg-blue-50 text-blue-700 border-r-2 border-blue-600' : 'text-gray-700 hover:bg-gray-50 hover:text-gray-900' }}">
                        <i class="fas fa-images mr-3 text-sm {{ request()->routeIs('alumni.galeri*') ? 'text-blue-600' : 'text-gray-400 group-hover:text-gray-600' }}"></i>
                        Galeri
                    </a>

                    <!-- Divider -->
                    <div class="border-t border-gray-200 my-4"></div>

                    <!-- Logout -->
                    <form method="POST" action="{{ route('logout') }}" class="w-full logout-form">
                        @csrf
                        <button type="submit" 
                                class="logout-button group flex items-center w-full px-3 py-2 text-sm font-medium text-red-600 rounded-lg hover:bg-red-50 hover:text-red-700 transition-all duration-200">
                            <i class="fas fa-sign-out-alt mr-3 text-sm text-red-500 group-hover:text-red-600"></i>
                            Logout
                        </button>
                    </form>
                </div>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="alumni-main">
            <!-- Top Header -->
            <header class="bg-white shadow-sm border-b border-gray-200 sticky top-0 z-40">
                <div class="flex items-center justify-between h-16 px-6">
                    <!-- Mobile menu button -->
                    <button type="button" 
                            class="lg:hidden p-2 rounded-md text-gray-600 hover:text-gray-900 hover:bg-gray-100 focus:outline-none focus:ring-2 focus:ring-blue-500"
                            onclick="toggleSidebar()">
                        <i class="fas fa-bars text-lg"></i>
                    </button>

                    <!-- Page Title -->
                    <div class="flex-1 min-w-0 lg:ml-0 ml-4">
                        <h1 class="text-xl font-semibold text-gray-900">@yield('page-title', 'Dashboard')</h1>
                        @hasSection('page-description')
                            <p class="text-sm text-gray-600 mt-1">@yield('page-description')</p>
                        @endif
                    </div>

                    <!-- Header Actions -->
                    <div class="flex items-center space-x-4">
                        <!-- Notifications -->
                        <button class="p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-colors duration-200">
                            <i class="fas fa-bell text-lg"></i>
                        </button>

                        <!-- User Menu -->
                        <div class="relative">
                            <button class="flex items-center space-x-2 p-2 text-gray-600 hover:text-gray-900 hover:bg-gray-100 rounded-lg transition-colors duration-200">
                                <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-purple-600 rounded-full flex items-center justify-center">
                                    <i class="fas fa-user text-white text-xs"></i>
                                </div>
                                <span class="hidden md:block text-sm font-medium">{{ Auth::user()->name }}</span>
                                <i class="fas fa-chevron-down text-xs"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Content Area -->
            <div class="flex-1 overflow-auto">
                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="flash-message mx-6 mt-4 p-4 bg-green-50 border border-green-200 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-check-circle text-green-600 mr-2"></i>
                            <span class="text-green-800">{{ session('success') }}</span>
                        </div>
                    </div>
                @endif

                @if(session('error'))
                    <div class="flash-message mx-6 mt-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                        <div class="flex items-center">
                            <i class="fas fa-exclamation-circle text-red-600 mr-2"></i>
                            <span class="text-red-800">{{ session('error') }}</span>
                        </div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="flash-message mx-6 mt-4 p-4 bg-red-50 border border-red-200 rounded-lg">
                        <div class="flex items-start">
                            <i class="fas fa-exclamation-triangle text-red-600 mr-2 mt-0.5"></i>
                            <div>
                                <p class="text-red-800 font-medium mb-2">Terdapat kesalahan:</p>
                                <ul class="text-red-700 text-sm space-y-1">
                                    @foreach($errors->all() as $error)
                                        <li>• {{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- Main Content -->
                <div class="p-6">
                    @yield('content')
                </div>
            </div>
        </main>
    </div>

    <!-- Mobile Sidebar Overlay -->
    <div class="fixed inset-0 bg-black bg-opacity-50 z-40 lg:hidden hidden" id="sidebar-overlay" onclick="toggleSidebar()"></div>

    <!-- Scripts -->
    @vite(['resources/js/app.js'])
    
    <script>
        function toggleSidebar() {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            
            sidebar.classList.toggle('open');
            overlay.classList.toggle('hidden');
        }

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(event) {
            const sidebar = document.getElementById('sidebar');
            const overlay = document.getElementById('sidebar-overlay');
            const menuButton = event.target.closest('[onclick="toggleSidebar()"]');
            
            if (!menuButton && !sidebar.contains(event.target) && sidebar.classList.contains('open')) {
                sidebar.classList.remove('open');
                overlay.classList.add('hidden');
            }
        });

        // Auto-hide flash messages (exclude logout button)
        setTimeout(function() {
            const flashMessages = document.querySelectorAll('.flash-message');
            flashMessages.forEach(function(message) {
                // Double check it's not a logout element
                if (message.parentElement && 
                    !message.classList.contains('logout-form') && 
                    !message.classList.contains('logout-button') &&
                    !message.querySelector('.logout-button')) {
                    message.style.transition = 'opacity 0.5s ease';
                    message.style.opacity = '0';
                    setTimeout(function() {
                        message.remove();
                    }, 500);
                }
            });
        }, 5000);

        // Protect logout button from any removal attempts
        setInterval(function() {
            const logoutForm = document.querySelector('.logout-form');
            const logoutButton = document.querySelector('.logout-button');
            
            if (logoutForm && logoutForm.style.display === 'none') {
                logoutForm.style.display = 'flex';
            }
            if (logoutButton && logoutButton.style.display === 'none') {
                logoutButton.style.display = 'flex';
            }
        }, 1000);
    </script>

    @stack('scripts')
</body>
</html>
