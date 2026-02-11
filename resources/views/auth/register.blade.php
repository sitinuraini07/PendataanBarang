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

        .register-container {
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: var(--bg-secondary);
        }

        .register-wrapper {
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
        .register-hero {
            flex: 1;
            background: var(--gradient-primary);
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .register-hero::before {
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

        .benefits-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 20px;
            margin-top: 40px;
        }

        .benefit-item {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            padding: 20px;
            border-radius: var(--radius);
            border: 1px solid rgba(255, 255, 255, 0.2);
            transition: var(--transition);
        }

        .benefit-item:hover {
            background: rgba(255, 255, 255, 0.15);
            transform: translateY(-5px);
        }

        .benefit-item h4 {
            font-size: 18px;
            font-weight: 700;
            margin: 0 0 10px 0;
            color: white;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .benefit-item p {
            font-size: 14px;
            opacity: 0.9;
            margin: 0;
            line-height: 1.5;
        }

        /* Right Panel - Form */
        .register-form-container {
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

        .password-strength {
            margin-top: 8px;
            font-size: 13px;
        }

        .strength-bar {
            height: 6px;
            background: var(--bg-secondary);
            border-radius: 3px;
            margin-top: 5px;
            overflow: hidden;
        }

        .strength-fill {
            height: 100%;
            width: 0%;
            background: var(--danger);
            transition: var(--transition);
            border-radius: 3px;
        }

        .strength-fill.weak { width: 33%; background: var(--danger); }
        .strength-fill.medium { width: 66%; background: var(--warning); }
        .strength-fill.strong { width: 100%; background: var(--success); }

        .password-requirements {
            margin-top: 15px;
            padding: 15px;
            background: var(--bg);
            border-radius: var(--radius);
            border: 1px solid var(--bg-secondary);
        }

        .password-requirements h4 {
            font-size: 14px;
            font-weight: 600;
            color: var(--title);
            margin-bottom: 10px;
        }

        .requirement-item {
            display: flex;
            align-items: center;
            gap: 8px;
            font-size: 13px;
            margin-bottom: 5px;
            color: var(--text);
        }

        .requirement-item i {
            font-size: 12px;
            color: var(--success);
        }

        .requirement-item.invalid i {
            color: var(--danger);
        }

        /* Buttons */
        .register-btn {
            width: 100%;
            background: var(--gradient-success);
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
            box-shadow: 0 8px 20px rgba(22, 163, 74, 0.2);
        }

        .register-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(22, 163, 74, 0.3);
        }

        .register-btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none;
            box-shadow: none;
        }

        /* Login Link */
        .login-section {
            text-align: center;
            padding-top: 25px;
            border-top: 1px solid var(--bg-secondary);
        }

        .login-link {
            font-size: 15px;
            color: var(--text);
        }

        .login-link a {
            color: var(--primary);
            font-weight: 700;
            text-decoration: none;
            margin-left: 5px;
            transition: var(--transition);
        }

        .login-link a:hover {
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

        .alert-error {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(220, 38, 38, 0.1));
            border-left-color: var(--danger);
            color: var(--text);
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

        [data-theme="dark"] .register-hero .theme-toggle {
            background: rgba(0, 0, 0, 0.2);
            border-color: rgba(255, 255, 255, 0.1);
        }

        /* Responsive */
        @media (max-width: 992px) {
            .register-wrapper {
                flex-direction: column;
                max-width: 500px;
                min-height: auto;
            }
            
            .register-hero {
                padding: 40px 30px;
            }
            
            .register-form-container {
                padding: 40px 30px;
            }
            
            .hero-content h2 {
                font-size: 32px;
            }
            
            .form-header h2 {
                font-size: 28px;
            }
        }

        @media (max-width: 480px) {
            .register-container {
                padding: 10px;
            }
            
            .register-hero {
                padding: 30px 20px;
            }
            
            .register-form-container {
                padding: 30px 20px;
            }
            
            .hero-content h2 {
                font-size: 28px;
            }
            
            .form-header h2 {
                font-size: 24px;
            }
        }
    </style>

    <!-- Theme Toggle -->
    <div class="theme-toggle-container">
        <button class="theme-toggle" onclick="toggleTheme()" title="Ubah tema">
            <i class="fas fa-moon"></i>
        </button>
    </div>

    <div class="register-container">
        <div class="register-wrapper">
            <!-- Left Panel - Hero Section -->
            <div class="register-hero">
                <div class="hero-content">
                    <div class="hero-logo">
                        <i class="fas fa-boxes-stacked"></i>
                        <h1>InventoryPro</h1>
                    </div>
                    
                    <h2>Bergabung dengan InventoryPro</h2>
                    <p>
                        Daftar sekarang untuk mulai mengelola inventori bisnis Anda 
                        dengan sistem yang modern, efisien, dan profesional.
                    </p>

                    <div class="benefits-grid">
                        <div class="benefit-item">
                            <h4><i class="fas fa-rocket"></i> Akses Cepat</h4>
                            <p>Mulai dalam hitungan menit, tidak perlu konfigurasi kompleks</p>
                        </div>
                        <div class="benefit-item">
                            <h4><i class="fas fa-chart-line"></i> Analisis Real-time</h4>
                            <p>Pantau stok dan laporan secara real-time dari dashboard</p>
                        </div>
                        <div class="benefit-item">
                            <h4><i class="fas fa-shield-alt"></i> Keamanan Data</h4>
                            <p>Data Anda aman dengan enkripsi tingkat tinggi</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right Panel - Register Form -->
            <div class="register-form-container">
                <div class="form-header">
                    <h2>Buat Akun Baru</h2>
                    <p>Isi data diri Anda untuk mulai menggunakan InventoryPro</p>
                </div>

                <div class="form-wrapper">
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

                    <form method="POST" action="{{ route('register') }}" id="registerForm">
                        @csrf

                        <!-- Name -->
                        <div class="form-group">
                            <label for="name" class="form-label">Nama Lengkap</label>
                            <div class="input-with-icon">
                                <i class="fas fa-user"></i>
                                <input 
                                    id="name" 
                                    type="text" 
                                    name="name"
                                    value="{{ old('name') }}" 
                                    required 
                                    autofocus
                                    class="form-input {{ $errors->has('name') ? 'error' : '' }}"
                                    placeholder="Nama lengkap Anda"
                                >
                            </div>
                        </div>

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
                                    autocomplete="new-password"
                                    class="form-input {{ $errors->has('password') ? 'error' : '' }}"
                                    placeholder="••••••••"
                                >
                            </div>
                            
                            <div class="password-strength">
                                <span id="strength-text">Kekuatan password</span>
                                <div class="strength-bar">
                                    <div class="strength-fill" id="strength-fill"></div>
                                </div>
                            </div>
                            
                            <div class="password-requirements">
                                <h4>Persyaratan password:</h4>
                                <div class="requirement-item" id="req-length">
                                    <i class="fas fa-circle" id="req-length-icon"></i>
                                    <span>Minimal 8 karakter</span>
                                </div>
                                <div class="requirement-item" id="req-uppercase">
                                    <i class="fas fa-circle" id="req-uppercase-icon"></i>
                                    <span>Minimal 1 huruf besar</span>
                                </div>
                                <div class="requirement-item" id="req-lowercase">
                                    <i class="fas fa-circle" id="req-lowercase-icon"></i>
                                    <span>Minimal 1 huruf kecil</span>
                                </div>
                                <div class="requirement-item" id="req-number">
                                    <i class="fas fa-circle" id="req-number-icon"></i>
                                    <span>Minimal 1 angka</span>
                                </div>
                            </div>
                        </div>

                        <!-- Confirm Password -->
                        <div class="form-group">
                            <label for="password_confirmation" class="form-label">Konfirmasi Password</label>
                            <div class="input-with-icon">
                                <i class="fas fa-lock"></i>
                                <input 
                                    id="password_confirmation" 
                                    type="password" 
                                    name="password_confirmation" 
                                    required
                                    class="form-input {{ $errors->has('password_confirmation') ? 'error' : '' }}"
                                    placeholder="••••••••"
                                >
                            </div>
                            <div class="password-match" id="password-match" style="margin-top: 8px; font-size: 13px; display: none;">
                                <i class="fas fa-check-circle" style="color: var(--success); margin-right: 5px;"></i>
                                <span>Password cocok</span>
                            </div>
                        </div>

                        <!-- Register Button -->
                        <button type="submit" class="register-btn" id="registerButton">
                            <i class="fas fa-user-plus"></i>
                            Daftar Sekarang
                        </button>
                    </form>

                    <!-- Login Link -->
                    <div class="login-section">
                        <div class="login-link">
                            Sudah punya akun?
                            <a href="{{ route('login') }}">Masuk di sini</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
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
            
            // Initialize password strength checker
            initPasswordStrengthChecker();
        });

        // Password Strength Checker
        function initPasswordStrengthChecker() {
            const passwordInput = document.getElementById('password');
            const confirmInput = document.getElementById('password_confirmation');
            const strengthFill = document.getElementById('strength-fill');
            const strengthText = document.getElementById('strength-text');
            const registerButton = document.getElementById('registerButton');
            
            if (!passwordInput) return;
            
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                let strength = 0;
                
                // Check requirements
                const hasLength = password.length >= 8;
                const hasUppercase = /[A-Z]/.test(password);
                const hasLowercase = /[a-z]/.test(password);
                const hasNumber = /[0-9]/.test(password);
                
                // Update requirement indicators
                updateRequirement('req-length', hasLength);
                updateRequirement('req-uppercase', hasUppercase);
                updateRequirement('req-lowercase', hasLowercase);
                updateRequirement('req-number', hasNumber);
                
                // Calculate strength
                if (hasLength) strength += 25;
                if (hasUppercase) strength += 25;
                if (hasLowercase) strength += 25;
                if (hasNumber) strength += 25;
                
                // Update strength bar
                strengthFill.style.width = strength + '%';
                
                // Update strength text and color
                if (strength <= 25) {
                    strengthFill.className = 'strength-fill weak';
                    strengthText.textContent = 'Password lemah';
                    strengthText.style.color = 'var(--danger)';
                } else if (strength <= 50) {
                    strengthFill.className = 'strength-fill medium';
                    strengthText.textContent = 'Password cukup';
                    strengthText.style.color = 'var(--warning)';
                } else if (strength <= 75) {
                    strengthFill.className = 'strength-fill strong';
                    strengthText.textContent = 'Password kuat';
                    strengthText.style.color = 'var(--success)';
                } else {
                    strengthFill.className = 'strength-fill strong';
                    strengthText.textContent = 'Password sangat kuat';
                    strengthText.style.color = 'var(--success)';
                }
                
                // Check password match
                checkPasswordMatch();
                
                // Enable/disable register button based on requirements
                const allRequirementsMet = hasLength && hasUppercase && hasLowercase && hasNumber;
                registerButton.disabled = !allRequirementsMet;
            });
            
            // Password confirmation check
            if (confirmInput) {
                confirmInput.addEventListener('input', checkPasswordMatch);
            }
            
            function updateRequirement(id, isValid) {
                const element = document.getElementById(id);
                const icon = document.getElementById(id + '-icon');
                
                if (element && icon) {
                    if (isValid) {
                        element.classList.remove('invalid');
                        icon.className = 'fas fa-check-circle';
                        icon.style.color = 'var(--success)';
                    } else {
                        element.classList.add('invalid');
                        icon.className = 'fas fa-times-circle';
                        icon.style.color = 'var(--danger)';
                    }
                }
            }
            
            function checkPasswordMatch() {
                const password = passwordInput.value;
                const confirm = confirmInput.value;
                const matchIndicator = document.getElementById('password-match');
                
                if (!matchIndicator) return;
                
                if (confirm.length === 0) {
                    matchIndicator.style.display = 'none';
                    confirmInput.style.borderColor = 'var(--bg-secondary)';
                } else if (password === confirm) {
                    matchIndicator.style.display = 'flex';
                    matchIndicator.style.alignItems = 'center';
                    confirmInput.style.borderColor = 'var(--success)';
                } else {
                    matchIndicator.style.display = 'none';
                    confirmInput.style.borderColor = 'var(--danger)';
                }
            }
        }

        // Form handling
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('registerForm');
            const registerButton = document.getElementById('registerButton');
            
            if (form) {
                form.addEventListener('submit', function() {
                    registerButton.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Membuat akun...';
                    registerButton.disabled = true;
                });
            }
            
            // Enter key submits form
            document.addEventListener('keypress', function(e) {
                if (e.which === 13 && form && form.contains(document.activeElement)) {
                    form.submit();
                }
            });
            
            // Clear errors on input
            const inputs = document.querySelectorAll('.form-input');
            inputs.forEach(input => {
                input.addEventListener('input', function() {
                    this.classList.remove('error');
                });
            });
        });
    </script>
</x-guest-layout>