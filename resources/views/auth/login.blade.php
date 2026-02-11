<x-guest-layout>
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

        body {
            font-family: 'Nunito', -apple-system, BlinkMacSystemFont, sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            margin: 0;
            padding: 0;
            line-height: 1.6;
        }

        .login-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: var(--bg-secondary);
        }

        .login-wrapper {
            display: flex;
            width: 100%;
            max-width: 1200px;
            min-height: 700px;
            background: var(--card);
            border-radius: var(--radius-lg);
            box-shadow: 0 25px 50px var(--shadow);
            overflow: hidden;
            animation: fadeSlide 0.8s ease-out;
        }

        @keyframes fadeSlide {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Left Panel - Decorative */
        .login-hero {
            flex: 1;
            background: var(--gradient-primary);
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .login-hero::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
            background-size: 40px 40px;
            opacity: 0.2;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            color: white;
        }

        .hero-logo {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 40px;
        }

        .hero-logo i {
            font-size: 42px;
            color: white;
        }

        .hero-logo h1 {
            font-size: 36px;
            font-weight: 900;
            margin: 0;
            color: white;
        }

        .hero-content h2 {
            font-size: 42px;
            font-weight: 800;
            line-height: 1.2;
            margin-bottom: 20px;
            color: white;
        }

        .hero-content p {
            font-size: 18px;
            opacity: 0.9;
            margin-bottom: 40px;
            line-height: 1.7;
        }

        .features-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 25px;
            margin-top: 40px;
        }

        .feature-item {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 20px;
            border-radius: var(--radius);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: var(--transition);
        }

        .feature-item:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-5px);
        }

        .feature-item h4 {
            font-size: 16px;
            font-weight: 700;
            margin: 0 0 8px 0;
            color: white;
        }

        .feature-item p {
            font-size: 14px;
            opacity: 0.8;
            margin: 0;
            line-height: 1.5;
        }

        /* Right Panel - Form */
        .login-form-container {
            flex: 1;
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: var(--card);
        }

        .form-header {
            text-align: center;
            margin-bottom: 40px;
        }

        .form-header h2 {
            font-size: 32px;
            font-weight: 800;
            color: var(--title);
            margin-bottom: 10px;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .form-header p {
            color: var(--text);
            font-size: 16px;
            opacity: 0.8;
        }

        .form-wrapper {
            max-width: 400px;
            margin: 0 auto;
            width: 100%;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: var(--title);
            margin-bottom: 8px;
        }

        .input-with-icon {
            position: relative;
        }

        .input-with-icon i {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text);
            opacity: 0.6;
            font-size: 18px;
        }

        .form-input {
            width: 100%;
            padding: 16px 16px 16px 50px;
            border: 2px solid var(--bg-secondary);
            border-radius: var(--radius);
            font-size: 15px;
            font-family: 'Nunito', sans-serif;
            transition: var(--transition);
            background: var(--bg);
            color: var(--text);
        }

        .form-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
            background: var(--card);
        }

        .form-input.error {
            border-color: var(--danger);
        }

        .form-options {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .remember-me input {
            width: 18px;
            height: 18px;
            border: 2px solid var(--bg-secondary);
            border-radius: 4px;
            cursor: pointer;
            transition: var(--transition);
        }

        .remember-me input:checked {
            background-color: var(--primary);
            border-color: var(--primary);
        }

        .remember-me label {
            font-size: 14px;
            color: var(--text);
            cursor: pointer;
        }

        .forgot-link {
            font-size: 14px;
            color: var(--primary);
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
        }

        .forgot-link:hover {
            text-decoration: underline;
            color: var(--primary-dark);
        }

        /* CAPTCHA */
        .captcha-section {
            background: var(--bg);
            border-radius: var(--radius);
            padding: 25px;
            margin-bottom: 30px;
            border: 1px solid var(--bg-secondary);
        }

        .captcha-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .captcha-image {
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: var(--card);
            border-radius: var(--radius);
            border: 1px solid var(--bg-secondary);
            margin-bottom: 20px;
            min-height: 70px;
        }

        .captcha-image img {
            max-height: 60px;
            filter: drop-shadow(0 2px 4px rgba(0,0,0,0.1));
        }

        .refresh-btn {
            background: var(--bg);
            border: 2px solid var(--bg-secondary);
            color: var(--text);
            padding: 8px 16px;
            border-radius: var(--radius);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            display: flex;
            align-items: center;
            gap: 8px;
            transition: var(--transition);
        }

        .refresh-btn:hover {
            background: var(--bg-secondary);
            border-color: var(--primary);
            color: var(--primary);
        }

        .refresh-btn i {
            font-size: 14px;
        }

        .captcha-hint {
            font-size: 12px;
            color: var(--text);
            opacity: 0.6;
            margin-top: 10px;
            display: block;
        }

        /* Buttons */
        .login-btn {
            width: 100%;
            background: var(--gradient-primary);
            color: white;
            border: none;
            padding: 18px;
            border-radius: var(--radius);
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
            margin-bottom: 20px;
            font-family: 'Nunito', sans-serif;
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.2);
        }

        .login-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(37, 99, 235, 0.3);
        }

        .google-btn {
            width: 100%;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 12px;
            background: var(--card);
            color: var(--text);
            border: 2px solid var(--bg-secondary);
            padding: 16px;
            border-radius: var(--radius);
            font-size: 15px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            margin-bottom: 25px;
        }

        .google-btn:hover {
            background: var(--bg-secondary);
            border-color: var(--primary);
            transform: translateY(-2px);
        }

        .google-btn img {
            width: 20px;
            height: 20px;
        }

        /* Register Link */
        .register-section {
            text-align: center;
            padding-top: 25px;
            border-top: 1px solid var(--bg-secondary);
        }

        .register-link {
            font-size: 15px;
            color: var(--text);
        }

        .register-link a {
            color: var(--primary);
            font-weight: 700;
            text-decoration: none;
            margin-left: 5px;
            transition: var(--transition);
        }

        .register-link a:hover {
            text-decoration: underline;
            color: var(--primary-dark);
        }

        /* Messages */
        .alert-message {
            padding: 16px 20px;
            border-radius: var(--radius);
            margin-bottom: 25px;
            font-size: 14px;
            animation: slideDown 0.3s ease;
            border-left: 4px solid transparent;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-success {
            background: linear-gradient(135deg, rgba(22, 163, 74, 0.1), rgba(34, 197, 94, 0.1));
            border-left-color: var(--success);
            color: var(--text);
        }

        .alert-error {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(220, 38, 38, 0.1));
            border-left-color: var(--danger);
            color: var(--text);
        }

        /* Responsive */
        @media (max-width: 992px) {
            .login-wrapper {
                flex-direction: column;
                max-width: 500px;
                min-height: auto;
            }
            
            .login-hero {
                padding: 40px 30px;
            }
            
            .login-form-container {
                padding: 40px 30px;
            }
            
            .features-grid {
                grid-template-columns: 1fr;
                gap: 15px;
            }
        }

        @media (max-width: 480px) {
            .login-container {
                padding: 10px;
            }
            
            .login-hero {
                padding: 30px 20px;
            }
            
            .login-form-container {
                padding: 30px 20px;
            }
            
            .form-options {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
            
            .hero-content h2 {
                font-size: 32px;
            }
            
            .form-header h2 {
                font-size: 28px;
            }
        }

        /* Theme Toggle */
        .theme-toggle-container {
            position: absolute;
            top: 30px;
            right: 30px;
            z-index: 100;
        }

        .theme-toggle {
            background: rgba(255, 255, 255, 0.2);
            border: 2px solid rgba(255, 255, 255, 0.3);
            color: white;
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
            font-size: 20px;
        }

        .theme-toggle:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: rotate(30deg);
        }

        [data-theme="dark"] .login-hero .theme-toggle {
            background: rgba(0, 0, 0, 0.2);
            border-color: rgba(255, 255, 255, 0.1);
        }
    </style>

    <!-- Theme Toggle -->
    <div class="theme-toggle-container">
        <button class="theme-toggle" onclick="toggleTheme()" title="Ubah tema">
            <i class="fas fa-moon"></i>
        </button>
    </div>

    <div class="login-container">
        <div class="login-wrapper">
            <!-- Left Panel - Hero Section -->
            <div class="login-hero">
                <div class="hero-content">
                    <div class="hero-logo">
                        <i class="fas fa-boxes-stacked"></i>
                        <h1>InventoryPro</h1>
                    </div>
                    
                    <h2>Kelola Inventori Anda Dengan Lebih Mudah & Efisien</h2>
                    <p>
                        Sistem manajemen inventori modern untuk mengelola stok barang, 
                        melacak barang masuk & keluar, mengelola supplier, dan menghasilkan 
                        laporan detail secara real-time. Solusi terpadu untuk bisnis Anda.
                    </p>

                    <div class="features-grid">
                        <div class="feature-item">
                            <h4>Data Barang</h4>
                            <p>Kelola stok dengan mudah</p>
                        </div>
                        <div class="feature-item">
                            <h4>Barang Masuk</h4>
                            <p>Input otomatis</p>
                        </div>
                        <div class="feature-item">
                            <h4>Laporan</h4>
                            <p>PDF & Excel siap cetak</p>
                        </div>
                        <div class="feature-item">
                            <h4>Supplier</h4>
                            <p>Data terstruktur</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Panel - Login Form -->
            <div class="login-form-container">
                <div class="form-header">
                    <h2>Selamat Datang Kembali</h2>
                    <p>Masuk ke akun Anda untuk melanjutkan</p>
                </div>

                <div class="form-wrapper">
                    <!-- Session Status -->
                    @if (session('status'))
                        <div class="alert-message alert-success">
                            {{ session('status') }}
                        </div>
                    @endif

                    <!-- Validation Errors -->
                    @if ($errors->any())
                        <div class="alert-message alert-error">
                            <strong>Mohon periksa kembali:</strong>
                            <ul style="margin: 8px 0 0 20px; padding: 0;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('login') }}" id="loginForm">
                        @csrf

                        <!-- Email -->
                        <div class="form-group">
                            <label for="email" class="form-label">Email</label>
                            <div class="input-with-icon">
                                <i class="fas fa-envelope"></i>
                                <input 
                                    id="email" 
                                    type="email" 
                                    name="email"
                                    value="{{ old('email') }}" 
                                    required 
                                    autofocus
                                    class="form-input {{ $errors->has('email') ? 'error' : '' }}"
                                    placeholder="nama@email.com"
                                >
                            </div>
                        </div>

                        <!-- Password -->
                        <div class="form-group">
                            <label for="password" class="form-label">Password</label>
                            <div class="input-with-icon">
                                <i class="fas fa-lock"></i>
                                <input 
                                    id="password" 
                                    type="password" 
                                    name="password"
                                    required 
                                    autocomplete="current-password"
                                    class="form-input {{ $errors->has('password') ? 'error' : '' }}"
                                    placeholder="••••••••"
                                >
                            </div>
                        </div>

                        <!-- Remember Me & Forgot Password -->
                        <div class="form-options">
                            <div class="remember-me">
                                <input id="remember_me" type="checkbox" name="remember">
                                <label for="remember_me">Ingat saya</label>
                            </div>
                            
                            @if (Route::has('password.request'))
                                <a href="{{ route('password.request') }}" class="forgot-link">
                                    Lupa password?
                                </a>
                            @endif
                        </div>

                        <!-- CAPTCHA -->
                        <div class="form-group">
                            <div class="captcha-section">
                                <div class="captcha-header">
                                    <label class="form-label">Kode Keamanan</label>
                                    <button type="button" class="refresh-btn" onclick="refreshCaptcha()">
                                        <i class="fas fa-redo-alt"></i>
                                        Segarkan
                                    </button>
                                </div>
                                
                                <div class="captcha-image" id="captcha-image">
                                    {!! captcha_img() !!}
                                </div>
                                
                                <input 
                                    id="captcha" 
                                    type="text" 
                                    name="captcha"
                                    required 
                                    autocomplete="off"
                                    class="form-input {{ $errors->has('captcha') ? 'error' : '' }}"
                                    placeholder="Masukkan kode di atas"
                                >
                                
                                <small class="captcha-hint">
                                    Contoh: 1cab7, a3f9b (huruf kecil, tanpa spasi)
                                </small>
                            </div>
                        </div>

                        <!-- Login Button -->
                        <button type="submit" class="login-btn">
                            <i class="fas fa-sign-in-alt"></i>
                            Masuk
                        </button>

                        <!-- Google Login -->
                        <a href="{{ url('/auth/google') }}" class="google-btn">
                            <img src="https://www.google.com/favicon.ico" alt="Google">
                            Masuk dengan Google
                        </a>
                    </form>

                    <!-- Register Link -->
                    @if (Route::has('register'))
                        <div class="register-section">
                            <div class="register-link">
                                Belum punya akun?
                                <a href="{{ route('register') }}">Daftar Gratis</a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        // Theme Toggle Function
        function toggleTheme() {
            const html = document.documentElement;
            const currentTheme = html.dataset.theme;
            const newTheme = currentTheme === "dark" ? "light" : "dark";
            html.dataset.theme = newTheme;
            
            // Update icon
            const themeIcon = document.querySelector('.theme-toggle i');
            themeIcon.className = newTheme === "dark" ? "fas fa-sun" : "fas fa-moon";
            
            // Save to localStorage
            localStorage.setItem('theme', newTheme);
        }

        // Load saved theme
        document.addEventListener('DOMContentLoaded', function() {
            const savedTheme = localStorage.getItem('theme') || 'light';
            document.documentElement.dataset.theme = savedTheme;
            
            const themeIcon = document.querySelector('.theme-toggle i');
            themeIcon.className = savedTheme === "dark" ? "fas fa-sun" : "fas fa-moon";
        });

        // CAPTCHA Refresh
        function refreshCaptcha() {
            $.ajax({
                url: "{{ route('refresh.captcha') }}",
                type: 'GET',
                beforeSend: function() {
                    $('#captcha-image').html('<div style="color: var(--text); opacity: 0.6;">Memuat...</div>');
                },
                success: function(data) {
                    $('#captcha-image').html(data.captcha);
                    $('#captcha').val('');
                    $('#captcha').focus();
                },
                error: function() {
                    $('#captcha-image').html('<div style="color: var(--danger);">Gagal memuat captcha</div>');
                }
            });
        }

        // Refresh captcha on error
        @if($errors->has('captcha'))
            $(document).ready(function() {
                refreshCaptcha();
                $('#captcha').addClass('error');
                $('#captcha').focus();
            });
        @endif

        // Form handling
        $(document).ready(function() {
            // Form submission
            $('#loginForm').on('submit', function() {
                $('.login-btn').html('<i class="fas fa-spinner fa-spin"></i> Memproses...');
                $('.login-btn').prop('disabled', true);
            });

            // Auto-refresh captcha every 2 minutes
            setInterval(refreshCaptcha, 120000);

            // Clear errors on input
            $('.form-input').on('input', function() {
                $(this).removeClass('error');
            });

            // Enter key submits form
            $(document).on('keypress', function(e) {
                if (e.which === 13 && $('#loginForm').find(':focus').length) {
                    $('#loginForm').submit();
                }
            });
        });
    </script>
</x-guest-layout>