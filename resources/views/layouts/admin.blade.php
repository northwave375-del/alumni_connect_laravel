<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') - {{ config('school.name') }}</title>
    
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
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    @stack('styles')
    
    <!-- Inline critical CSS for faster rendering -->
    <style>
        /* Critical CSS for layout */
        .admin-container {
            display: flex;
            min-height: 100vh;
            width: 100%;
        }
        
        .admin-sidebar { 
            width: 280px; 
            min-width: 280px;
            flex-shrink: 0;
            position: fixed;
            top: 0;
            left: 0;
            height: 100vh;
            overflow-y: auto;
            z-index: 40;
        }
        
        .admin-main { 
            flex: 1;
            min-width: 0;
            display: flex;
            flex-direction: column;
            margin-left: 280px;
            background-color: #f8fafc;
            overflow-x: auto;
        }
        
        .admin-main header {
            background-color: #ffffff;
            border-bottom: 1px solid #e2e8f0;
            box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1);
        }
        
        .admin-main main {
            flex: 1;
            overflow-y: auto;
            background-color: #f8fafc;
        }
        
        .admin-content {
            max-width: 100%;
            margin: 0 auto;
            padding: 1rem;
        }
        
        @media (max-width: 768px) {
            .admin-sidebar { 
                transform: translateX(-100%); 
                position: fixed; 
                z-index: 50; 
                height: 100vh;
                width: 280px;
                top: 0;
                left: 0;
            }
            .admin-sidebar.open { 
                transform: translateX(0); 
            }
            .admin-main { 
                margin-left: 0; 
            }
            .admin-content {
                padding: 0.75rem;
            }
        }
        
        @media (min-width: 768px) {
            .admin-content {
                padding: 1.5rem;
            }
        }
        
        @media (min-width: 1024px) {
            .admin-content {
                padding: 2rem;
            }
            .admin-sidebar {
                width: 280px;
                min-width: 280px;
            }
        }
        
        @media (min-width: 1200px) {
            .admin-content {
                padding: 2.5rem;
                max-width: 1400px;
            }
        }
        
        /* Additional responsive improvements */
        @media (min-width: 768px) and (max-width: 1023px) {
            .admin-sidebar {
                width: 260px;
                min-width: 260px;
            }
            .admin-content {
                padding: 1.25rem;
            }
        }
        
        /* Ensure proper spacing for cards and content */
        .admin-content .card,
        .admin-content .bg-white {
            margin-bottom: 1.5rem;
        }
        
        /* Improved grid responsiveness */
        .dashboard-grid {
            display: grid;
            gap: 1rem;
        }
        
        @media (min-width: 640px) {
            .dashboard-grid {
                gap: 1.5rem;
            }
        }
        
        @media (min-width: 1024px) {
            .dashboard-grid {
                gap: 2rem;
            }
        }
        
        /* Card hover effects */
        .dashboard-card {
            transition: all 0.2s ease-in-out;
        }
        
        .dashboard-card:hover {
            transform: translateY(-1px);
        }
        
        /* Ensure text doesn't overflow in small screens */
        .truncate-mobile {
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }
        
        @media (max-width: 640px) {
            .truncate-mobile {
                max-width: 120px;
            }
        }
        
        /* Fix for dropdown menus */
        .admin-sidebar .relative {
            position: relative;
        }
        
        /* Improve button spacing in sidebar */
        .admin-sidebar button,
        .admin-sidebar a {
            transition: all 0.2s ease-in-out;
        }
        
        /* Better focus states */
        .admin-sidebar button:focus,
        .admin-sidebar a:focus {
            outline: 2px solid #3b82f6;
            outline-offset: 2px;
        }
        
        /* Mobile overlay */
        #mobile-overlay {
            display: none;
        }
        
        @media (max-width: 768px) {
            #mobile-overlay {
                display: block;
            }
        }
        
        /* Smooth transitions for sidebar */
        .admin-sidebar {
            transition: transform 0.3s ease-in-out;
            scrollbar-width: thin;
            scrollbar-color: #cbd5e1 #f1f5f9;
        }
        
        /* Custom scrollbar for webkit browsers */
        .admin-sidebar::-webkit-scrollbar {
            width: 6px;
        }
        
        .admin-sidebar::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        
        .admin-sidebar::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 3px;
        }
        
        .admin-sidebar::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
        
        /* Ensure proper z-index stacking */
        .admin-sidebar {
            z-index: 40;
        }
        
        #mobile-overlay {
            z-index: 40;
        }
        /* Loading spinner */
        .page-loading {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.9);
            display: flex;
            align-items: center;
            justify-content: center;
            z-index: 9999;
        }
        .spinner {
            width: 40px;
            height: 40px;
            border: 4px solid #f3f4f6;
            border-top: 4px solid #3b82f6;
            border-radius: 50%;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body class="bg-office-light font-inter">
    <!-- Loading Indicator -->
    <div id="page-loading" class="page-loading" style="display: none;">
        <div class="spinner"></div>
    </div>
    
    <div class="admin-container">
        <!-- Sidebar -->
        <div class="admin-sidebar bg-white shadow-lg border-r border-gray-200 flex flex-col">
            <!-- Logo Section -->
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-office-blue rounded-lg flex items-center justify-center">
                        <span class="text-white text-xs font-bold">Logo</span>
                    </div>
                    <div>
                        <h1 class="text-lg font-bold text-office-dark">{{ config('school.system_name') }}</h1>
                        <p class="text-xs text-office-gray">Admin Panel</p>
                    </div>
                </div>
                <div class="mt-4">
                    <p class="text-sm font-medium text-office-gray">Menu Admin</p>
                </div>
            </div>

            <!-- Navigation Menu -->
            <nav class="flex-1 p-4 space-y-2">
                <a href="{{ route('admin.dashboard') }}" class="flex items-center space-x-3 px-3 py-2 rounded-lg {{ request()->routeIs('admin.dashboard') ? 'bg-office-blue text-white' : 'text-office-gray hover:bg-gray-100' }} transition-all">
                    <i class="fas fa-tachometer-alt w-5"></i>
                    <span>Dashboard</span>
                </a>
                
                <a href="{{ route('admin.alumni.index') }}" class="flex items-center justify-between px-3 py-2 rounded-lg {{ request()->routeIs('admin.alumni.*') ? 'bg-office-blue text-white' : 'text-office-gray hover:bg-gray-100' }} transition-all">
                    <div class="flex items-center space-x-3">
                        <i class="fas fa-users w-5"></i>
                        <span>Data Alumni</span>
                    </div>
                    <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">{{ $sidebarData['total_alumni'] ?? 0 }}</span>
                </a>
                
                <a href="{{ route('admin.lowongan.index') }}" class="flex items-center space-x-3 px-3 py-2 rounded-lg {{ request()->routeIs('admin.lowongan.*') ? 'bg-office-blue text-white' : 'text-office-gray hover:bg-gray-100' }} transition-all">
                    <i class="fas fa-briefcase w-5"></i>
                    <span>Lowongan kerja</span>
                </a>
                
                <a href="{{ route('admin.galeri.index') }}" class="flex items-center space-x-3 px-3 py-2 rounded-lg {{ request()->routeIs('admin.galeri.*') ? 'bg-office-blue text-white' : 'text-office-gray hover:bg-gray-100' }} transition-all">
                    <i class="fas fa-images w-5"></i>
                    <span>Galery</span>
                </a>
                
                <a href="{{ route('admin.forum.index') }}" class="flex items-center space-x-3 px-3 py-2 rounded-lg {{ request()->routeIs('admin.forum.*') ? 'bg-office-blue text-white' : 'text-office-gray hover:bg-gray-100' }} transition-all">
                    <i class="fas fa-comments w-5"></i>
                    <span>Forum Diskusi</span>
                </a>
                
                <a href="{{ route('admin.berita.index') }}" class="flex items-center space-x-3 px-3 py-2 rounded-lg {{ request()->routeIs('admin.berita.*') ? 'bg-office-blue text-white' : 'text-office-gray hover:bg-gray-100' }} transition-all">
                    <i class="fas fa-newspaper w-5"></i>
                    <span>Berita</span>
                </a>
                
                <a href="{{ route('admin.feedback.index') }}" class="flex items-center space-x-3 px-3 py-2 rounded-lg {{ request()->routeIs('admin.feedback.*') ? 'bg-office-blue text-white' : 'text-office-gray hover:bg-gray-100' }} transition-all">
                    <i class="fas fa-comment-dots w-5"></i>
                    <span>Feedback</span>
                </a>
                
                <a href="{{ route('admin.footer.index') }}" class="flex items-center space-x-3 px-3 py-2 rounded-lg {{ request()->routeIs('admin.footer.*') ? 'bg-office-blue text-white' : 'text-office-gray hover:bg-gray-100' }} transition-all">
                    <i class="fas fa-cog w-5"></i>
                    <span>Pengaturan Footer</span>
                </a>

                <!-- Manajemen Data Dropdown -->
                <div class="relative">
                    <button onclick="toggleDropdown('manajemenData')" class="flex items-center justify-between w-full px-3 py-2 rounded-lg {{ request()->routeIs('admin.jurusan.*') || request()->routeIs('admin.*pembayaran*') ? 'bg-office-blue text-white' : 'text-office-gray hover:bg-gray-100' }} transition-all">
                        <div class="flex items-center space-x-3">
                            <i class="fas fa-database w-5"></i>
                            <span>Manajemen Data</span>
                        </div>
                        <i class="fas fa-chevron-down text-xs transition-transform" id="manajemenDataIcon"></i>
                    </button>
                    <div id="manajemenDataDropdown" class="hidden mt-2 ml-6 space-y-1">
                        <a href="{{ route('admin.jurusan.index') }}" class="flex items-center space-x-3 px-3 py-2 rounded-lg {{ request()->routeIs('admin.jurusan.*') ? 'bg-office-blue text-white' : 'text-office-gray hover:bg-gray-100' }} transition-all text-sm">
                            <i class="fas fa-graduation-cap w-4"></i>
                            <span>Data Jurusan</span>
                        </a>
                        
                        <!-- Pembayaran Siswa Submenu -->
                        <div class="border-t border-gray-200 pt-2 mt-2">
                            <p class="text-xs text-office-gray px-3 py-1 font-medium">PEMBAYARAN SISWA</p>
                            <a href="{{ route('admin.pembayaran.dashboard') }}" class="flex items-center justify-between px-3 py-2 rounded-lg {{ request()->routeIs('admin.pembayaran.dashboard') ? 'bg-office-blue text-white' : 'text-office-gray hover:bg-gray-100' }} transition-all text-sm">
                                <div class="flex items-center space-x-3">
                                    <i class="fas fa-chart-pie w-4"></i>
                                    <span>Dashboard Pembayaran</span>
                                </div>
                                <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">{{ $sidebarData['total_students_with_payments'] ?? 0 }}</span>
                            </a>
                            <a href="{{ route('admin.jenis-pembayaran.index') }}" class="flex items-center space-x-3 px-3 py-2 rounded-lg {{ request()->routeIs('admin.jenis-pembayaran.*') ? 'bg-office-blue text-white' : 'text-office-gray hover:bg-gray-100' }} transition-all text-sm">
                                <i class="fas fa-list w-4"></i>
                                <span>Jenis Pembayaran</span>
                            </a>
                            <a href="{{ route('admin.pembayaran-siswa.index') }}" class="flex items-center justify-between px-3 py-2 rounded-lg {{ request()->routeIs('admin.pembayaran-siswa.*') ? 'bg-office-blue text-white' : 'text-office-gray hover:bg-gray-100' }} transition-all text-sm">
                                <div class="flex items-center space-x-3">
                                    <i class="fas fa-receipt w-4"></i>
                                    <span>Transaksi Pembayaran</span>
                                </div>
                                <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded-full">{{ $sidebarData['total_students_with_payments'] ?? 0 }}</span>
                            </a>
                            <a href="{{ route('admin.laporan-pembayaran.index') }}" class="flex items-center space-x-3 px-3 py-2 rounded-lg {{ request()->routeIs('admin.laporan-pembayaran.*') ? 'bg-office-blue text-white' : 'text-office-gray hover:bg-gray-100' }} transition-all text-sm">
                                <i class="fas fa-file-alt w-4"></i>
                                <span>Laporan Keuangan</span>
                            </a>
                            
                            <!-- Alumni Payments Section -->
                            <p class="text-xs text-office-gray px-3 py-1 font-medium mt-4">PEMBAYARAN ALUMNI</p>
                            <a href="{{ route('admin.alumni-payments.dashboard') }}" class="flex items-center justify-between px-3 py-2 rounded-lg {{ request()->routeIs('admin.alumni-payments.dashboard') ? 'bg-office-blue text-white' : 'text-office-gray hover:bg-gray-100' }} transition-all text-sm">
                                <div class="flex items-center space-x-3">
                                    <i class="fas fa-chart-line w-4"></i>
                                    <span>Dashboard Alumni</span>
                                </div>
                                <span class="text-xs bg-purple-100 text-purple-800 px-2 py-1 rounded-full">{{ $sidebarData['total_alumni_with_payments'] ?? 0 }}</span>
                            </a>
                            <a href="{{ route('admin.alumni-payments.index') }}" class="flex items-center justify-between px-3 py-2 rounded-lg {{ request()->routeIs('admin.alumni-payments.*') ? 'bg-office-blue text-white' : 'text-office-gray hover:bg-gray-100' }} transition-all text-sm">
                                <div class="flex items-center space-x-3">
                                    <i class="fas fa-credit-card w-4"></i>
                                    <span>Pembayaran Alumni</span>
                                </div>
                                <div class="flex items-center space-x-1">
                                    @if(($sidebarData['pending_payments'] ?? 0) > 0)
                                        <span class="text-xs bg-yellow-100 text-yellow-800 px-2 py-1 rounded-full">{{ $sidebarData['pending_payments'] }}</span>
                                    @endif
                                    @if(($sidebarData['overdue_payments'] ?? 0) > 0)
                                        <span class="text-xs bg-red-100 text-red-800 px-2 py-1 rounded-full">{{ $sidebarData['overdue_payments'] }}</span>
                                    @endif
                                    <span class="text-xs bg-blue-100 text-blue-800 px-2 py-1 rounded-full">{{ $sidebarData['total_alumni_with_payments'] ?? 0 }}</span>
                                </div>
                            </a>
                        </div>
                    </div>
                </div>
            </nav>

            <!-- User Profile Section -->
            <div class="p-4 border-t border-gray-200">
                <div class="flex items-center space-x-3 mb-3">
                    <div class="w-8 h-8 bg-office-blue rounded-full flex items-center justify-center">
                        <i class="fas fa-user text-white text-xs"></i>
                    </div>
                    <div class="flex-1">
                        <p class="text-sm font-medium text-office-dark">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-office-gray">Role : Admin</p>
                    </div>
                </div>
                
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex items-center space-x-3 px-3 py-2 rounded-lg text-red-600 hover:bg-red-50 transition-all w-full">
                        <i class="fas fa-sign-out-alt w-5"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Content -->
        <div class="admin-main">
            <!-- Top Header -->
            <header class="px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <!-- Mobile Menu Button -->
                        <button id="mobile-menu-btn" class="md:hidden mr-4 text-office-gray hover:text-office-dark">
                            <i class="fas fa-bars text-xl"></i>
                        </button>
                        <div>
                            <h1 class="text-2xl font-bold text-office-dark">@yield('page-title', 'Dashboard Admin')</h1>
                            <p class="text-office-gray">@yield('page-description', 'Sistem Informasi Alumni')</p>
                        </div>
                    </div>
                    
                    @yield('header-actions')
                </div>
            </header>

            <!-- Page Content -->
            <main>
                <div class="admin-content">
                    <!-- Success/Error Messages -->
                    @if(session('success'))
                        <div class="mb-6 bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-lg flex items-center">
                            <i class="fas fa-check-circle mr-2"></i>
                            {{ session('success') }}
                            <button onclick="this.parentElement.remove()" class="ml-auto text-green-500 hover:text-green-700">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    @endif

                    @if(session('error'))
                        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg flex items-center">
                            <i class="fas fa-exclamation-circle mr-2"></i>
                            {{ session('error') }}
                            <button onclick="this.parentElement.remove()" class="ml-auto text-red-500 hover:text-red-700">
                                <i class="fas fa-times"></i>
                            </button>
                        </div>
                    @endif

                    @if($errors->any())
                        <div class="mb-6 bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                            <div class="flex items-center mb-2">
                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                <strong>Terdapat kesalahan dalam form:</strong>
                                <button onclick="this.parentElement.parentElement.remove()" class="ml-auto text-red-500 hover:text-red-700">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            <ul class="list-disc list-inside text-sm">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    
                    @yield('content')
                </div>
            </main>
        </div>
    </div>

    <script>
        function toggleDropdown(dropdownId) {
            console.log('Toggling dropdown:', dropdownId);
            const dropdown = document.getElementById(dropdownId + 'Dropdown');
            const icon = document.getElementById(dropdownId + 'Icon');
            
            console.log('Dropdown element:', dropdown);
            console.log('Icon element:', icon);
            
            if (dropdown && icon) {
                if (dropdown.classList.contains('hidden')) {
                    dropdown.classList.remove('hidden');
                    icon.classList.add('rotate-180');
                    console.log('Dropdown opened');
                } else {
                    dropdown.classList.add('hidden');
                    icon.classList.remove('rotate-180');
                    console.log('Dropdown closed');
                }
            } else {
                console.error('Dropdown or icon element not found');
            }
        }

        // Mobile menu toggle
        document.addEventListener('DOMContentLoaded', function() {
            const mobileMenuBtn = document.getElementById('mobile-menu-btn');
            const sidebar = document.querySelector('.admin-sidebar');
            
            if (mobileMenuBtn && sidebar) {
                mobileMenuBtn.addEventListener('click', function(e) {
                    e.preventDefault();
                    sidebar.classList.toggle('open');
                    
                    // Add overlay for mobile
                    if (sidebar.classList.contains('open')) {
                        createMobileOverlay();
                    } else {
                        removeMobileOverlay();
                    }
                });
                
                // Close sidebar when clicking outside on mobile
                document.addEventListener('click', function(e) {
                    if (window.innerWidth <= 768 && 
                        !sidebar.contains(e.target) && 
                        !mobileMenuBtn.contains(e.target)) {
                        sidebar.classList.remove('open');
                        removeMobileOverlay();
                    }
                });
                
                // Close sidebar on window resize
                window.addEventListener('resize', function() {
                    if (window.innerWidth > 768) {
                        sidebar.classList.remove('open');
                        removeMobileOverlay();
                    }
                });
            }
            
            // Create mobile overlay
            function createMobileOverlay() {
                if (!document.getElementById('mobile-overlay')) {
                    const overlay = document.createElement('div');
                    overlay.id = 'mobile-overlay';
                    overlay.className = 'fixed inset-0 bg-black bg-opacity-50 z-40';
                    overlay.addEventListener('click', function() {
                        sidebar.classList.remove('open');
                        removeMobileOverlay();
                    });
                    document.body.appendChild(overlay);
                }
            }
            
            // Remove mobile overlay
            function removeMobileOverlay() {
                const overlay = document.getElementById('mobile-overlay');
                if (overlay) {
                    overlay.remove();
                }
            }
            
            // Auto-expand dropdown if current route matches
            @if(request()->routeIs('admin.jurusan.*') || request()->routeIs('admin.*pembayaran*'))
                const dropdown = document.getElementById('manajemenDataDropdown');
                const icon = document.getElementById('manajemenDataIcon');
                if (dropdown && icon) {
                    dropdown.classList.remove('hidden');
                    icon.classList.add('rotate-180');
                }
            @endif
        });
    </script>

    <!-- Defer non-critical JavaScript -->
    @vite(['resources/js/app.js'])
    <script src="https://code.jquery.com/jquery-3.6.0.min.js" defer></script>
    
    <!-- Performance optimization script -->
    <script>
        // Show loading indicator on navigation
        document.addEventListener('DOMContentLoaded', function() {
            const loading = document.getElementById('page-loading');
            const links = document.querySelectorAll('a[href]:not([href^="#"]):not([href^="javascript:"]):not([target="_blank"])');
            
            // Add loading indicator to navigation links
            links.forEach(link => {
                link.addEventListener('click', function(e) {
                    // Don't show loading for same page links
                    if (this.href === window.location.href) {
                        return;
                    }
                    
                    // Show loading indicator
                    loading.style.display = 'flex';
                    
                    // Hide loading after 5 seconds as fallback
                    setTimeout(() => {
                        loading.style.display = 'none';
                    }, 5000);
                });
            });
            
            // Hide loading indicator when page loads
            window.addEventListener('load', function() {
                loading.style.display = 'none';
            });
            
            // Hide loading on back/forward navigation
            window.addEventListener('pageshow', function() {
                loading.style.display = 'none';
            });
        });
        
        // Prefetch important pages on hover
        document.addEventListener('DOMContentLoaded', function() {
            const importantLinks = document.querySelectorAll('a[href*="/admin/"]');
            const prefetched = new Set();
            
            importantLinks.forEach(link => {
                link.addEventListener('mouseenter', function() {
                    const href = this.href;
                    if (!prefetched.has(href) && href !== window.location.href) {
                        const prefetchLink = document.createElement('link');
                        prefetchLink.rel = 'prefetch';
                        prefetchLink.href = href;
                        document.head.appendChild(prefetchLink);
                        prefetched.add(href);
                    }
                });
            });
        });
        
        // Optimize images loading
        document.addEventListener('DOMContentLoaded', function() {
            const images = document.querySelectorAll('img[data-src]');
            const imageObserver = new IntersectionObserver((entries, observer) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        img.classList.remove('lazy');
                        imageObserver.unobserve(img);
                    }
                });
            });
            
            images.forEach(img => imageObserver.observe(img));
        });
    </script>

    @stack('scripts')
    @yield('scripts')

    <!-- Debug Panel -->
    @include('components.debug-panel')
</body>
</html>
