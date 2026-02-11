@php
    use Illuminate\Support\Facades\Auth;
    $user = Auth::user();
@endphp

@if($user)
<nav class="app-header" id="app-header">
    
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
            --gradient-danger: linear-gradient(135deg, #ef4444, #dc2626);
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
            --gradient-danger: linear-gradient(135deg, #f87171, #dc2626);
        }

        .app-header {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: 70px;
            background: var(--card);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
            box-shadow: 0 4px 20px var(--shadow);
            display: flex;
            align-items: center;
            padding: 0 30px;
            z-index: 999;
            transition: var(--transition);
            border-bottom: 1px solid var(--bg-secondary);
        }

        .header-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
        }

        /* LEFT SECTION */
        .header-left {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .sidebar-toggle {
            width: 45px;
            height: 45px;
            background: var(--bg-secondary);
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            cursor: pointer;
            transition: var(--transition);
            border: none;
            font-size: 20px;
        }

        .sidebar-toggle:hover {
            background: var(--primary);
            color: white;
            transform: rotate(90deg);
        }

        .brand-mini {
            display: flex;
            align-items: center;
            gap: 12px;
            text-decoration: none;
            padding: 8px 15px;
            border-radius: var(--radius);
            transition: var(--transition);
        }

        .brand-mini:hover {
            background: var(--bg-secondary);
        }

        .brand-icon-mini {
            width: 40px;
            height: 40px;
            background: var(--gradient-primary);
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: white;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.3);
        }

        .brand-text-mini {
            font-size: 20px;
            font-weight: 800;
            color: var(--title);
            font-family: 'Nunito', sans-serif;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .page-title {
            font-size: 22px;
            font-weight: 800;
            color: var(--title);
            display: flex;
            align-items: center;
            gap: 12px;
            margin-left: 10px;
            padding-left: 20px;
            border-left: 2px solid var(--bg-secondary);
            font-family: 'Nunito', sans-serif;
        }

        .page-title::before {
            content: '';
            display: inline-block;
            width: 8px;
            height: 8px;
            background: var(--gradient-primary);
            border-radius: 50%;
            margin-right: 5px;
        }

        /* RIGHT SECTION */
        .header-right {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .theme-toggle {
            width: 45px;
            height: 45px;
            background: var(--bg-secondary);
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text);
            cursor: pointer;
            transition: var(--transition);
            border: none;
            font-size: 18px;
        }

        .theme-toggle:hover {
            background: var(--primary);
            color: white;
            transform: rotate(30deg);
            box-shadow: 0 5px 15px var(--shadow-strong);
        }

        /* USER PROFILE */
        .user-profile {
            position: relative;
        }

        .user-toggle {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 8px 15px;
            background: var(--bg-secondary);
            border-radius: var(--radius);
            border: none;
            cursor: pointer;
            transition: var(--transition);
            font-family: 'Nunito', sans-serif;
            font-weight: 600;
            color: var(--text);
            min-width: 180px;
        }

        .user-toggle:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px var(--shadow-strong);
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: var(--gradient-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: 700;
            font-size: 18px;
            border: 3px solid var(--card);
            box-shadow: 0 4px 12px var(--shadow);
            overflow: hidden;
        }

        .user-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .user-name {
            font-size: 15px;
            font-weight: 700;
            flex: 1;
            text-align: left;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .user-toggle i {
            font-size: 12px;
            transition: var(--transition);
        }

        /* DROPDOWN */
        .user-dropdown {
            position: absolute;
            top: calc(100% + 10px);
            right: 0;
            width: 320px;
            background: var(--card);
            border-radius: var(--radius-lg);
            box-shadow: 0 20px 40px var(--shadow-strong);
            border: 1px solid var(--bg-secondary);
            opacity: 0;
            visibility: hidden;
            transform: translateY(-10px);
            transition: var(--transition);
            z-index: 1000;
            overflow: hidden;
        }

        .user-dropdown.active {
            opacity: 1;
            visibility: visible;
            transform: translateY(0);
        }

        /* DROPDOWN HEADER */
        .dropdown-header {
            background: var(--gradient-primary);
            padding: 30px;
            text-align: center;
            color: white;
            position: relative;
            overflow: hidden;
        }

        .dropdown-header::before {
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

        .user-avatar-large {
            width: 80px;
            height: 80px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.2);
            backdrop-filter: blur(10px);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 32px;
            font-weight: 700;
            margin: 0 auto 15px;
            border: 3px solid rgba(255, 255, 255, 0.3);
            position: relative;
            z-index: 2;
            overflow: hidden;
        }

        .user-avatar-large img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            border-radius: 50%;
        }

        .user-info {
            position: relative;
            z-index: 2;
        }

        .user-info h3 {
            margin: 0 0 5px 0;
            font-size: 20px;
            font-weight: 800;
            font-family: 'Nunito', sans-serif;
        }

        .user-info p {
            margin: 0 0 10px 0;
            opacity: 0.9;
            font-size: 14px;
            font-family: 'Nunito', sans-serif;
        }

        .user-meta {
            font-size: 12px;
            opacity: 0.8;
            font-family: 'Nunito', sans-serif;
        }

        /* DROPDOWN BODY */
        .dropdown-body {
            padding: 20px;
        }

        .menu-item {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            color: var(--text);
            text-decoration: none;
            border-radius: var(--radius);
            transition: var(--transition);
            font-weight: 600;
            font-family: 'Nunito', sans-serif;
            margin-bottom: 8px;
        }

        .menu-item:last-child {
            margin-bottom: 0;
        }

        .menu-item:hover {
            background: var(--bg-secondary);
            color: var(--primary);
            transform: translateX(5px);
        }

        .menu-icon {
            width: 40px;
            height: 40px;
            background: var(--bg-secondary);
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            transition: var(--transition);
            flex-shrink: 0;
        }

        .menu-item:hover .menu-icon {
            background: var(--primary);
            color: white;
        }

        /* DROPDOWN FOOTER */
        .dropdown-footer {
            padding: 20px;
            border-top: 1px solid var(--bg-secondary);
            display: flex;
            gap: 10px;
        }

        .profile-btn, .logout-btn {
            flex: 1;
            padding: 12px;
            border-radius: var(--radius);
            font-weight: 700;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            font-family: 'Nunito', sans-serif;
            font-size: 14px;
            border: 2px solid transparent;
        }

        .profile-btn {
            background: var(--bg-secondary);
            color: var(--primary);
        }

        .profile-btn:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(37, 99, 235, 0.2);
        }

        .logout-btn {
            background: var(--gradient-danger);
            color: white;
            border: none;
        }

        .logout-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(239, 68, 68, 0.3);
        }

        /* SEARCH BAR */
        .search-container {
            position: relative;
        }

        .search-input {
            width: 250px;
            padding: 12px 20px 12px 45px;
            background: var(--bg-secondary);
            border: 2px solid transparent;
            border-radius: var(--radius);
            font-family: 'Nunito', sans-serif;
            font-size: 14px;
            color: var(--text);
            transition: var(--transition);
        }

        .search-input:focus {
            outline: none;
            border-color: var(--primary);
            background: var(--card);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .search-icon {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text);
            opacity: 0.6;
        }

        /* NOTIFICATION BADGE */
        .notification-badge {
            position: relative;
        }

        .notification-icon {
            width: 45px;
            height: 45px;
            background: var(--bg-secondary);
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text);
            cursor: pointer;
            transition: var(--transition);
            border: none;
            font-size: 18px;
            position: relative;
        }

        .notification-icon:hover {
            background: var(--primary);
            color: white;
        }

        .badge {
            position: absolute;
            top: -5px;
            right: -5px;
            width: 20px;
            height: 20px;
            background: var(--gradient-danger);
            color: white;
            border-radius: 50%;
            font-size: 11px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }

        /* RESPONSIVE */
        @media (max-width: 768px) {
            .app-header {
                padding: 0 15px;
                height: 60px;
            }
            
            .brand-text-mini {
                display: none;
            }
            
            .page-title {
                display: none;
            }
            
            .user-name {
                display: none;
            }
            
            .user-toggle {
                min-width: auto;
                padding: 8px;
            }
            
            .user-dropdown {
                width: 300px;
                right: -10px;
            }
            
            .search-input {
                width: 200px;
            }
        }

        @media (max-width: 480px) {
            .user-dropdown {
                width: 280px;
            }
            
            .dropdown-footer {
                flex-direction: column;
            }
            
            .search-input {
                display: none;
            }
        }
    </style>

    <div class="header-content">
        <!-- LEFT SECTION -->
        <div class="header-left">
            <!-- Sidebar Toggle -->
            <button class="sidebar-toggle" id="header-sidebar-toggle">
                <i class="fas fa-bars"></i>
            </button>

            <!-- Brand -->
            <a href="/dashboard" class="brand-mini">
                <div class="brand-icon-mini">
                    <i class="fas fa-boxes-stacked"></i>
                </div>
                <div class="brand-text-mini">InventoryPro</div>
            </a>

            <!-- Page Title -->
            <div class="page-title" id="page-title">Dashboard</div>
        </div>

        <!-- RIGHT SECTION -->
        <div class="header-right">
            <!-- Theme Toggle -->
            <button class="theme-toggle" id="header-theme-toggle">
                <i class="fas fa-moon"></i>
            </button>

            <!-- Search (Optional) -->
            <div class="search-container d-none d-md-block">
                <i class="fas fa-search search-icon"></i>
                <input type="text" class="search-input" placeholder="Cari data...">
            </div>

            <!-- Notification (Optional) -->
            <div class="notification-badge d-none d-md-block">
                <button class="notification-icon">
                    <i class="fas fa-bell"></i>
                    <span class="badge">3</span>
                </button>
            </div>

            <!-- User Profile -->
            <div class="user-profile">
                <button class="user-toggle" id="user-toggle">
                    <div class="user-avatar">
                        @if($user->photo)
                            <img src="{{ asset('storage/'.$user->photo) }}" alt="{{ $user->name }}">
                        @else
                            {{ strtoupper(substr($user->name, 0, 1)) }}
                        @endif
                    </div>
                    <span class="user-name">{{ $user->name }}</span>
                    <i class="fas fa-chevron-down"></i>
                </button>

                <!-- Dropdown Menu -->
                <div class="user-dropdown" id="user-dropdown">
                    <!-- Header -->
                    <div class="dropdown-header">
                        <div class="user-avatar-large">
                            @if($user->photo)
                                <img src="{{ asset('storage/'.$user->photo) }}" alt="{{ $user->name }}">
                            @else
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            @endif
                        </div>
                        <div class="user-info">
                            <h3>{{ $user->name }}</h3>
                            <p>{{ $user->email }}</p>
                            <div class="user-meta">
                            </div>
                        </div>
                    </div>

                    <!-- Body -->
                    <div class="dropdown-body">
                        <a href="{{ route('profile') }}" class="menu-item">
                            <div class="menu-icon"><i class="fas fa-user"></i></div>
                            <div>
                                <div>Profil Saya</div>
                                <small style="opacity: 0.7;">Kelola informasi profil</small>
                            </div>
                        </a>

                        <a href="/settings" class="menu-item">
                            <div class="menu-icon"><i class="fas fa-cog"></i></div>
                            <div>
                                <div>Pengaturan</div>
                                <small style="opacity: 0.7;">Pengaturan aplikasi</small>
                            </div>
                        </a>
                    </div>

                    <!-- Footer -->
                    <div class="dropdown-footer">
                        <a href="{{ route('profile') }}" class="profile-btn">
                            <i class="fas fa-user-edit"></i> Edit Profil
                        </a>

                        <form action="{{ route('logout') }}" method="POST" class="logout-form">
                            @csrf
                            <button type="submit" class="logout-btn">
                                <i class="fas fa-sign-out-alt"></i> Logout
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>

<!-- JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const userToggle = document.getElementById('user-toggle');
        const userDropdown = document.getElementById('user-dropdown');
        const headerSidebarToggle = document.getElementById('header-sidebar-toggle');
        const headerThemeToggle = document.getElementById('header-theme-toggle');
        const pageTitle = document.getElementById('page-title');
        
        // Toggle user dropdown
        userToggle.addEventListener('click', function(e) {
            e.stopPropagation();
            userDropdown.classList.toggle('active');
            
            // Rotate chevron icon
            const chevron = this.querySelector('.fa-chevron-down');
            if (chevron) {
                chevron.classList.toggle('fa-chevron-down');
                chevron.classList.toggle('fa-chevron-up');
            }
        });
        
        // Close dropdown when clicking outside
        document.addEventListener('click', function(e) {
            if (!userDropdown.contains(e.target) && !userToggle.contains(e.target)) {
                userDropdown.classList.remove('active');
                
                // Reset chevron icon
                const chevron = userToggle.querySelector('.fa-chevron-up');
                if (chevron) {
                    chevron.classList.remove('fa-chevron-up');
                    chevron.classList.add('fa-chevron-down');
                }
            }
        });
        
        // Toggle sidebar
        headerSidebarToggle.addEventListener('click', function() {
            const sidebar = document.getElementById('app-sidebar');
            if (sidebar) {
                sidebar.classList.toggle('mobile-open');
                
                // Toggle mobile overlay
                const mobileOverlay = document.getElementById('mobile-overlay');
                if (mobileOverlay) {
                    mobileOverlay.classList.toggle('active');
                }
            }
        });
        
        // Theme toggle
        headerThemeToggle.addEventListener('click', function() {
            const html = document.documentElement;
            const currentTheme = html.dataset.theme;
            const newTheme = currentTheme === "dark" ? "light" : "dark";
            html.dataset.theme = newTheme;
            
            // Update icon
            const themeIcon = this.querySelector('i');
            themeIcon.className = newTheme === "dark" ? "fas fa-sun" : "fas fa-moon";
            
            // Save to localStorage
            localStorage.setItem('theme', newTheme);
            
            // Dispatch theme change event
            document.dispatchEvent(new Event('themeChanged'));
        });
        
        // Update page title based on current page
        function updatePageTitle() {
            const path = window.location.pathname;
            const titles = {
                '/dashboard': 'Dashboard',
                '/kategoris': 'Kategori Barang',
                '/barangs': 'Data Barang',
                '/supplier': 'Data Supplier',
                '/barang_masuk': 'Barang Masuk',
                '/barang_keluar': 'Barang Keluar',
                '/laporan': 'Laporan',
                '/profile': 'Profil Pengguna',
                '/settings': 'Pengaturan'
            };
            
            for (const [key, value] of Object.entries(titles)) {
                if (path === key || path.startsWith(key + '/')) {
                    pageTitle.textContent = value;
                    break;
                }
            }
        }
        
        // Update page title on load
        updatePageTitle();
        
        // Handle logout confirmation
        const logoutForms = document.querySelectorAll('.logout-form');
        logoutForms.forEach(form => {
            form.addEventListener('submit', function(e) {
                if (!confirm('Apakah Anda yakin ingin logout?')) {
                    e.preventDefault();
                }
            });
        });
        
        // Load saved theme
        const savedTheme = localStorage.getItem('theme') || 'light';
        document.documentElement.dataset.theme = savedTheme;
        
        const themeIcon = headerThemeToggle.querySelector('i');
        themeIcon.className = savedTheme === "dark" ? "fas fa-sun" : "fas fa-moon";
        
        // Add scroll effect to header
        let lastScrollTop = 0;
        window.addEventListener('scroll', function() {
            const header = document.querySelector('.app-header');
            const scrollTop = window.pageYOffset || document.documentElement.scrollTop;
            
            if (scrollTop > lastScrollTop && scrollTop > 100) {
                // Scroll down
                header.style.transform = 'translateY(-100%)';
            } else {
                // Scroll up
                header.style.transform = 'translateY(0)';
            }
            
            lastScrollTop = scrollTop;
        });
    });
</script>
@endif