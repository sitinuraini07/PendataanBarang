<aside class="app-sidebar" id="app-sidebar">

    <style>
        :root {
            --bg: #f8fafc;
            --bg-secondary: #eef2ff;
            --card: #ffffff;
            --text: #334155;
            --title: #0f172a;
            --primary: #2563eb;
            --primary-light: #3b82f6;
            --primary-dark: #1d4ed8;
            --success: #16a34a;
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #06b6d4;
            --shadow: rgba(0,0,0,.12);
            --shadow-strong: rgba(0,0,0,.2);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --radius: 12px;
            --radius-lg: 20px;
            --gradient-primary: linear-gradient(135deg, #2563eb, #4f46e5);
            --gradient-success: linear-gradient(135deg, #16a34a, #22c55e);
            --gradient-dark: linear-gradient(135deg, #020617, #1e293b);
        }

        [data-theme="dark"] {
            --bg: #0f172a;
            --bg-secondary: #1e293b;
            --card: #1e293b;
            --text: #cbd5e1;
            --title: #f1f5f9;
            --primary: #60a5fa;
            --primary-light: #93c5fd;
            --primary-dark: #3b82f6;
            --success: #34d399;
            --warning: #fbbf24;
            --danger: #f87171;
            --info: #22d3ee;
            --shadow: rgba(0,0,0,.3);
            --shadow-strong: rgba(0,0,0,.5);
            --gradient-primary: linear-gradient(135deg, #60a5fa, #818cf8);
            --gradient-success: linear-gradient(135deg, #34d399, #22c55e);
            --gradient-dark: linear-gradient(135deg, #1e293b, #334155);
        }

        .app-sidebar {
            width: 280px;
            height: 100vh;
            position: fixed;
            left: 0;
            top: 0;
            z-index: 1000;
            background: var(--card);
            box-shadow: 5px 0 30px var(--shadow);
            display: flex;
            flex-direction: column;
            transition: var(--transition);
            border-right: 1px solid var(--bg-secondary);
        }

        /* Brand Section */
        .sidebar-brand {
            padding: 25px 20px;
            background: var(--gradient-primary);
            position: relative;
            overflow: hidden;
        }

        .sidebar-brand::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 30px 30px;
            opacity: 0.2;
        }

        .brand-link {
            display: flex;
            align-items: center;
            gap: 15px;
            text-decoration: none;
            position: relative;
            z-index: 2;
        }

        .brand-icon {
            width: 50px;
            height: 50px;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .brand-text {
            color: white;
            font-size: 22px;
            font-weight: 800;
            font-family: 'Nunito', sans-serif;
        }

        /* Sidebar Content */
        .sidebar-content {
            flex: 1;
            padding: 25px 0;
            overflow-y: auto;
        }

        /* Navigation Menu */
        .sidebar-nav {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .nav-header {
            padding: 15px 25px 10px;
            font-size: 12px;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: var(--text);
            opacity: 0.6;
            margin-top: 15px;
        }

        .nav-header:first-child {
            margin-top: 0;
        }

        .nav-item {
            margin: 5px 15px;
        }

        .nav-link {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 14px 20px;
            color: var(--text);
            text-decoration: none;
            border-radius: var(--radius);
            transition: var(--transition);
            font-family: 'Nunito', sans-serif;
            font-weight: 600;
            font-size: 15px;
            position: relative;
            overflow: hidden;
        }

        .nav-link::before {
            content: '';
            position: absolute;
            left: 0;
            top: 0;
            height: 100%;
            width: 4px;
            background: var(--primary);
            transform: scaleY(0);
            transition: var(--transition);
            border-radius: 0 var(--radius) var(--radius) 0;
        }

        .nav-link:hover {
            background: var(--bg-secondary);
            color: var(--primary);
            transform: translateX(5px);
        }

        .nav-link:hover::before {
            transform: scaleY(1);
        }

        .nav-link.active {
            background: var(--gradient-primary);
            color: white;
            box-shadow: 0 5px 15px rgba(37, 99, 235, 0.3);
        }

        .nav-link.active::before {
            transform: scaleY(1);
            background: white;
        }

        .nav-link.active:hover {
            background: var(--gradient-primary);
            color: white;
            transform: translateX(5px);
        }

        .nav-icon {
            width: 40px;
            height: 40px;
            border-radius: var(--radius);
            background: var(--bg-secondary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: var(--primary);
            transition: var(--transition);
            flex-shrink: 0;
        }

        .nav-link:hover .nav-icon {
            background: var(--primary);
            color: white;
        }

        .nav-link.active .nav-icon {
            background: rgba(255, 255, 255, 0.2);
            color: white;
        }

        .nav-text {
            flex: 1;
        }

        /* User Section */
        .user-section {
            padding: 25px 20px;
            margin-top: auto;
            border-top: 1px solid var(--bg-secondary);
            background: var(--card);
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .user-avatar {
            width: 50px;
            height: 50px;
            background: var(--gradient-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: white;
            font-weight: 700;
        }

        .user-details h4 {
            margin: 0;
            font-size: 16px;
            font-weight: 700;
            color: var(--title);
        }

        .user-details p {
            margin: 5px 0 0 0;
            font-size: 13px;
            color: var(--text);
            opacity: 0.7;
        }

        /* Logout Button */
        .logout-section {
            padding: 0 20px 25px;
        }

        .logout-btn {
            width: 100%;
            background: var(--gradient-danger);
            color: white;
            border: none;
            padding: 14px;
            border-radius: var(--radius);
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            font-family: 'Nunito', sans-serif;
            box-shadow: 0 5px 15px rgba(239, 68, 68, 0.2);
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(239, 68, 68, 0.3);
        }

        /* Collapse Toggle */
        .sidebar-toggle {
            position: absolute;
            top: 20px;
            right: -15px;
            width: 30px;
            height: 30px;
            background: var(--gradient-primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            cursor: pointer;
            z-index: 1001;
            box-shadow: 0 3px 10px var(--shadow);
            transition: var(--transition);
        }

        .sidebar-toggle:hover {
            transform: scale(1.1);
        }

        /* Collapsed State */
        .app-sidebar.collapsed {
            width: 80px;
        }

        .app-sidebar.collapsed .brand-text,
        .app-sidebar.collapsed .nav-text,
        .app-sidebar.collapsed .nav-header,
        .app-sidebar.collapsed .user-details,
        .app-sidebar.collapsed .logout-btn span {
            display: none;
        }

        .app-sidebar.collapsed .brand-link {
            justify-content: center;
        }

        .app-sidebar.collapsed .nav-link {
            justify-content: center;
            padding: 14px;
        }

        .app-sidebar.collapsed .nav-link:hover .nav-text {
            display: block;
            position: absolute;
            left: 100%;
            top: 50%;
            transform: translateY(-50%);
            background: var(--card);
            padding: 8px 15px;
            border-radius: var(--radius);
            box-shadow: 0 5px 15px var(--shadow);
            white-space: nowrap;
            margin-left: 15px;
            z-index: 1000;
        }

        .app-sidebar.collapsed .user-section {
            padding: 25px 15px;
        }

        .app-sidebar.collapsed .user-info {
            justify-content: center;
        }

        .app-sidebar.collapsed .logout-btn {
            padding: 14px;
            justify-content: center;
        }

        /* Mobile Responsive */
        @media (max-width: 768px) {
            .app-sidebar {
                transform: translateX(-100%);
            }
            
            .app-sidebar.mobile-open {
                transform: translateX(0);
            }
            
            .mobile-overlay {
                display: none;
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background: rgba(0, 0, 0, 0.5);
                z-index: 999;
            }
            
            .mobile-overlay.active {
                display: block;
            }
            
            .mobile-toggle {
                position: fixed;
                top: 20px;
                left: 20px;
                width: 50px;
                height: 50px;
                background: var(--gradient-primary);
                border-radius: var(--radius);
                display: flex;
                align-items: center;
                justify-content: center;
                color: white;
                cursor: pointer;
                z-index: 998;
                box-shadow: 0 5px 15px var(--shadow);
            }
        }

        /* Scrollbar Styling */
        .sidebar-content::-webkit-scrollbar {
            width: 6px;
        }

        .sidebar-content::-webkit-scrollbar-track {
            background: var(--bg-secondary);
            border-radius: 3px;
        }

        .sidebar-content::-webkit-scrollbar-thumb {
            background: var(--primary);
            border-radius: 3px;
        }

        .sidebar-content::-webkit-scrollbar-thumb:hover {
            background: var(--primary-dark);
        }
    </style>

    <!-- Brand Section -->
    <div class="sidebar-brand">
        <div class="brand-link">
            <div class="brand-icon">
                <i class="fas fa-boxes-stacked"></i>
            </div>
            <div class="brand-text">InventoryPro</div>
        </div>
        
        <!-- Collapse Toggle -->
        <div class="sidebar-toggle" id="sidebar-toggle">
            <i class="fas fa-chevron-left" id="toggle-icon"></i>
        </div>
    </div>

    <!-- Sidebar Content -->
    <div class="sidebar-content">
        <ul class="sidebar-nav">
            
            <!-- Dashboard -->
            <li class="nav-item">
                <a href="/dashboard" 
                   class="nav-link {{ request()->is('dashboard') ? 'active' : '' }}">
                    <div class="nav-icon">
                        <i class="fas fa-tachometer-alt"></i>
                    </div>
                    <span class="nav-text">Dashboard</span>
                </a>
            </li>

            <!-- Master Data Header -->
            <li class="nav-header">
                <span>Master Data</span>
            </li>

            <!-- Kategori -->
            <li class="nav-item">
                <a href="/kategoris" 
                   class="nav-link {{ request()->is('kategoris*') ? 'active' : '' }}">
                    <div class="nav-icon">
                        <i class="fas fa-tags"></i>
                    </div>
                    <span class="nav-text">Kategori</span>
                </a>
            </li>

            <!-- Barang -->
            <li class="nav-item">
                <a href="/barangs" 
                   class="nav-link {{ request()->is('barangs*') ? 'active' : '' }}">
                    <div class="nav-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <span class="nav-text">Barang</span>
                </a>
            </li>

            <!-- Supplier -->
            <li class="nav-item">
                <a href="/supplier" 
                   class="nav-link {{ request()->is('supplier*') ? 'active' : '' }}">
                    <div class="nav-icon">
                        <i class="fas fa-truck"></i>
                    </div>
                    <span class="nav-text">Supplier</span>
                </a>
            </li>

            <!-- Transaksi Header -->
            <li class="nav-header">
                <span>Transaksi</span>
            </li>

            <!-- Barang Masuk -->
            <li class="nav-item">
                <a href="/barang_masuk" 
                   class="nav-link {{ request()->is('barang_masuk*') ? 'active' : '' }}">
                    <div class="nav-icon">
                        <i class="fas fa-arrow-down"></i>
                    </div>
                    <span class="nav-text">Barang Masuk</span>
                </a>
            </li>

            <!-- Barang Keluar -->
            <li class="nav-item">
                <a href="/barang_keluar" 
                   class="nav-link {{ request()->is('barang_keluar*') ? 'active' : '' }}">
                    <div class="nav-icon">
                        <i class="fas fa-arrow-up"></i>
                    </div>
                    <span class="nav-text">Barang Keluar</span>
                </a>
            </li>

    <!-- User Section -->
    <div class="user-section">
        <div class="user-info">
            <div class="user-avatar">
                {{ substr(Auth::user()->name, 0, 1) }}
            </div>
            <div class="user-details">
                <h4>{{ Auth::user()->name }}</h4>
                <p>Admin Inventory</p>
            </div>
        </div>
    </div>

    <!-- Logout Section -->
    <div class="logout-section">
        <form method="POST" action="{{ route('logout') }}" id="logout-form">
            @csrf
            <button type="submit" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i>
                <span>Logout</span>
            </button>
        </form>
    </div>

</aside>

<!-- Mobile Overlay -->
<div class="mobile-overlay" id="mobile-overlay"></div>

<!-- Mobile Toggle Button -->
<div class="mobile-toggle" id="mobile-toggle">
    <i class="fas fa-bars"></i>
</div>

<!-- Font Awesome -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

<script>
    // Sidebar Toggle Functionality
    document.addEventListener('DOMContentLoaded', function() {
        const sidebar = document.getElementById('app-sidebar');
        const toggleBtn = document.getElementById('sidebar-toggle');
        const toggleIcon = document.getElementById('toggle-icon');
        const mobileToggle = document.getElementById('mobile-toggle');
        const mobileOverlay = document.getElementById('mobile-overlay');
        
        // Toggle sidebar collapse
        toggleBtn.addEventListener('click', function(e) {
            e.stopPropagation();
            sidebar.classList.toggle('collapsed');
            toggleIcon.classList.toggle('fa-chevron-left');
            toggleIcon.classList.toggle('fa-chevron-right');
            
            // Save state to localStorage
            const isCollapsed = sidebar.classList.contains('collapsed');
            localStorage.setItem('sidebarCollapsed', isCollapsed);
        });
        
        // Mobile toggle
        mobileToggle.addEventListener('click', function() {
            sidebar.classList.add('mobile-open');
            mobileOverlay.classList.add('active');
        });
        
        // Close sidebar when clicking on overlay
        mobileOverlay.addEventListener('click', function() {
            sidebar.classList.remove('mobile-open');
            mobileOverlay.classList.remove('active');
        });
        
        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', function(e) {
            if (window.innerWidth <= 768 && 
                !sidebar.contains(e.target) && 
                !mobileToggle.contains(e.target)) {
                sidebar.classList.remove('mobile-open');
                mobileOverlay.classList.remove('active');
            }
        });
        
        // Load saved sidebar state
        const savedState = localStorage.getItem('sidebarCollapsed');
        if (savedState === 'true') {
            sidebar.classList.add('collapsed');
            toggleIcon.classList.remove('fa-chevron-left');
            toggleIcon.classList.add('fa-chevron-right');
        }
        
        // Handle logout confirmation
        const logoutForm = document.getElementById('logout-form');
        if (logoutForm) {
            logoutForm.addEventListener('submit', function(e) {
                if (!confirm('Apakah Anda yakin ingin logout?')) {
                    e.preventDefault();
                }
            });
        }
        
        // Update active link based on current URL
        function updateActiveLink() {
            const currentPath = window.location.pathname;
            const navLinks = document.querySelectorAll('.nav-link');
            
            navLinks.forEach(link => {
                link.classList.remove('active');
                
                // Check if current path matches link href
                const linkPath = link.getAttribute('href');
                if (currentPath === linkPath || 
                    (linkPath !== '/' && currentPath.startsWith(linkPath))) {
                    link.classList.add('active');
                }
                
                // Special case for dashboard
                if (currentPath === '/' && linkPath === '/dashboard') {
                    link.classList.add('active');
                }
            });
        }
        
        // Update on page load
        updateActiveLink();
        
        // Listen for theme changes
        const themeToggle = document.querySelector('.theme-toggle');
        if (themeToggle) {
            themeToggle.addEventListener('click', function() {
                setTimeout(updateActiveLink, 100);
            });
        }
    });
    
    // Handle window resize
    window.addEventListener('resize', function() {
        const sidebar = document.getElementById('app-sidebar');
        const mobileOverlay = document.getElementById('mobile-overlay');
        
        if (window.innerWidth > 768) {
            sidebar.classList.remove('mobile-open');
            mobileOverlay.classList.remove('active');
        }
    });
</script>