<!DOCTYPE html>
<html lang="id" data-theme="light">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Aplikasi Pendataan Barang - Sistem Manajemen Inventori</title>

<link href="https://fonts.googleapis.com/css2?family=Nunito:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<style>
:root {
    --bg: #f8fafc;
    --bg-secondary: #f1f5f9;
    --card: #ffffff;
    --text: #334155;
    --title: #0f172a;
    --primary: #2563eb;
    --primary-light: #3b82f6;
    --primary-dark: #1d4ed8;
    --success: #10b981;
    --warning: #f59e0b;
    --danger: #ef4444;
    --info: #06b6d4;
    --shadow: rgba(0,0,0,.08);
    --shadow-strong: rgba(0,0,0,.12);
    --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    --radius: 12px;
    --radius-lg: 20px;
    --gradient-primary: linear-gradient(135deg, #2563eb, #4f46e5, #7c3aed);
    --gradient-success: linear-gradient(135deg, #10b981, #22c55e);
    --gradient-dark: linear-gradient(135deg, #0f172a, #1e293b);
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
    --gradient-primary: linear-gradient(135deg, #60a5fa, #818cf8, #a78bfa);
    --gradient-success: linear-gradient(135deg, #34d399, #22c55e);
    --gradient-dark: linear-gradient(135deg, #1e293b, #334155);
}

* { 
    box-sizing: border-box;
    margin: 0;
    padding: 0;
}

body {
    font-family: 'Nunito', sans-serif;
    background: var(--bg);
    color: var(--text);
    line-height: 1.6;
    overflow-x: hidden;
    min-height: 100vh;
}

/* ===== ANIMATIONS ===== */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(30px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

@keyframes fadeIn {
    from { opacity: 0; }
    to { opacity: 1; }
}

@keyframes float {
    0%, 100% { transform: translateY(0); }
    50% { transform: translateY(-10px); }
}

@keyframes pulse {
    0%, 100% { opacity: 1; }
    50% { opacity: 0.7; }
}

.fade-in-up {
    animation: fadeInUp 0.8s ease forwards;
    opacity: 0;
}

.fade-in {
    animation: fadeIn 1s ease forwards;
}

.delay-1 { animation-delay: 0.2s; }
.delay-2 { animation-delay: 0.4s; }
.delay-3 { animation-delay: 0.6s; }
.delay-4 { animation-delay: 0.8s; }
.delay-5 { animation-delay: 1s; }
.delay-6 { animation-delay: 1.2s; }

/* ===== NAVBAR ===== */
.navbar {
    position: sticky;
    top: 0;
    z-index: 100;
    background: rgba(255, 255, 255, 0.9);
    backdrop-filter: blur(15px);
    -webkit-backdrop-filter: blur(15px);
    padding: 18px 40px;
    display: flex;
    justify-content: space-between;
    align-items: center;
    box-shadow: 0 4px 20px var(--shadow);
    border-bottom: 1px solid rgba(255, 255, 255, 0.2);
    transition: var(--transition);
}

[data-theme="dark"] .navbar {
    background: rgba(15, 23, 42, 0.9);
    border-bottom: 1px solid rgba(255, 255, 255, 0.05);
}

.navbar.scrolled {
    padding: 12px 40px;
    box-shadow: 0 8px 30px var(--shadow-strong);
}

.navbar-brand {
    display: flex;
    align-items: center;
    gap: 12px;
    font-weight: 900;
    font-size: 24px;
    color: var(--title);
    text-decoration: none;
}

.navbar-brand i {
    color: var(--primary);
    font-size: 28px;
}

.navbar-actions {
    display: flex;
    align-items: center;
    gap: 15px;
}

.theme-toggle {
    background: var(--card);
    border: 1px solid var(--shadow);
    color: var(--text);
    width: 48px;
    height: 48px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    transition: var(--transition);
    font-size: 18px;
}

.theme-toggle:hover {
    background: var(--primary);
    color: white;
    transform: rotate(30deg);
}

/* ===== CONTAINER ===== */
.container {
    max-width: 1200px;
    margin: 0 auto;
    padding: 0 20px;
}

/* ===== HERO SECTION ===== */
.hero {
    padding: 100px 0;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 60px;
    align-items: center;
}

.hero-content h1 {
    font-size: 52px;
    font-weight: 900;
    line-height: 1.1;
    color: var(--title);
    margin-bottom: 24px;
    background: var(--gradient-primary);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.hero-content p {
    font-size: 18px;
    margin-bottom: 40px;
    max-width: 90%;
}

.hero-buttons {
    display: flex;
    flex-wrap: wrap;
    gap: 16px;
    margin-top: 30px;
}

.btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
    padding: 16px 32px;
    border-radius: var(--radius);
    font-weight: 700;
    text-decoration: none;
    transition: var(--transition);
    border: none;
    cursor: pointer;
    font-size: 16px;
    box-shadow: 0 8px 20px var(--shadow);
    position: relative;
    overflow: hidden;
}

.btn::after {
    content: '';
    position: absolute;
    top: 50%;
    left: 50%;
    width: 5px;
    height: 5px;
    background: rgba(255, 255, 255, 0.5);
    opacity: 0;
    border-radius: 100%;
    transform: scale(1, 1) translate(-50%);
    transform-origin: 50% 50%;
}

.btn:focus:not(:active)::after {
    animation: ripple 1s ease-out;
}

@keyframes ripple {
    0% {
        transform: scale(0, 0);
        opacity: 0.5;
    }
    100% {
        transform: scale(40, 40);
        opacity: 0;
    }
}

.btn-primary {
    background: var(--gradient-primary);
    color: white;
}

.btn-primary:hover {
    transform: translateY(-4px);
    box-shadow: 0 15px 30px var(--shadow-strong);
}

.btn-success {
    background: var(--gradient-success);
    color: white;
}

.btn-success:hover {
    transform: translateY(-4px);
    box-shadow: 0 15px 30px var(--shadow-strong);
}

.btn-outline {
    background: transparent;
    color: var(--primary);
    border: 2px solid var(--primary);
}

.btn-outline:hover {
    background: var(--primary);
    color: white;
    transform: translateY(-4px);
}

.btn i {
    font-size: 18px;
}

.hero-illustration {
    position: relative;
}

.illustration-container {
    position: relative;
    width: 100%;
    height: 400px;
    display: flex;
    align-items: center;
    justify-content: center;
}

.floating-card {
    position: absolute;
    background: var(--card);
    border-radius: var(--radius-lg);
    box-shadow: 0 20px 40px var(--shadow-strong);
    padding: 20px;
    display: flex;
    flex-direction: column;
    align-items: center;
    transition: var(--transition);
    z-index: 2;
}

.floating-card:hover {
    transform: translateY(-10px) scale(1.05);
}

.card-1 {
    top: 0;
    left: 0;
    width: 180px;
    animation: float 4s ease-in-out infinite;
}

.card-2 {
    top: 30px;
    right: 0;
    width: 200px;
    animation: float 4s ease-in-out infinite 1s;
}

.card-3 {
    bottom: 20px;
    left: 50px;
    width: 160px;
    animation: float 4s ease-in-out infinite 2s;
}

.card-4 {
    bottom: 0;
    right: 30px;
    width: 190px;
    animation: float 4s ease-in-out infinite 3s;
}

.card-icon {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 15px;
    font-size: 24px;
    color: white;
}

.card-1 .card-icon { background: var(--gradient-primary); }
.card-2 .card-icon { background: var(--gradient-success); }
.card-3 .card-icon { background: linear-gradient(135deg, #f59e0b, #f97316); }
.card-4 .card-icon { background: linear-gradient(135deg, #8b5cf6, #a855f7); }

.card-title {
    font-weight: 700;
    color: var(--title);
    margin-bottom: 8px;
    font-size: 16px;
}

.card-desc {
    font-size: 13px;
    text-align: center;
    color: var(--text);
}

/* ===== FEATURES SECTION ===== */
.section-title {
    text-align: center;
    font-size: 36px;
    font-weight: 800;
    color: var(--title);
    margin-bottom: 16px;
}

.section-subtitle {
    text-align: center;
    font-size: 18px;
    max-width: 700px;
    margin: 0 auto 60px;
    color: var(--text);
}

.features {
    padding: 80px 0;
}

.features-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(350px, 1fr));
    gap: 30px;
}

.feature-card {
    background: var(--card);
    border-radius: var(--radius-lg);
    padding: 32px;
    box-shadow: 0 10px 30px var(--shadow);
    transition: var(--transition);
    border: 1px solid transparent;
    position: relative;
    overflow: hidden;
}

.feature-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 5px;
    background: var(--gradient-primary);
}

.feature-card:hover {
    transform: translateY(-10px);
    box-shadow: 0 25px 50px var(--shadow-strong);
    border-color: var(--primary-light);
}

.feature-icon {
    width: 70px;
    height: 70px;
    border-radius: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 24px;
    font-size: 30px;
    color: white;
    background: var(--gradient-primary);
}

.feature-card:nth-child(2) .feature-icon {
    background: var(--gradient-success);
}

.feature-card:nth-child(3) .feature-icon {
    background: linear-gradient(135deg, #f59e0b, #f97316);
}

.feature-card:nth-child(4) .feature-icon {
    background: linear-gradient(135deg, #8b5cf6, #a855f7);
}

.feature-card:nth-child(5) .feature-icon {
    background: linear-gradient(135deg, #06b6d4, #0ea5e9);
}

.feature-card:nth-child(6) .feature-icon {
    background: linear-gradient(135deg, #ec4899, #d946ef);
}

.feature-card h3 {
    font-size: 22px;
    font-weight: 700;
    color: var(--title);
    margin-bottom: 12px;
}

.feature-card p {
    color: var(--text);
    font-size: 16px;
}

/* ===== CTA SECTION ===== */
.cta {
    padding: 100px 0;
    text-align: center;
    background: var(--gradient-dark);
    border-radius: var(--radius-lg);
    margin: 80px 0;
    color: white;
    position: relative;
    overflow: hidden;
}

.cta::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: url("data:image/svg+xml,%3Csvg width='100' height='100' viewBox='0 0 100 100' xmlns='http://www.w3.org/2000/svg'%3E%3Cpath d='M11 18c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm48 25c3.866 0 7-3.134 7-7s-3.134-7-7-7-7 3.134-7 7 3.134 7 7 7zm-43-7c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm63 31c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM34 90c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zm56-76c1.657 0 3-1.343 3-3s-1.343-3-3-3-3 1.343-3 3 1.343 3 3 3zM12 86c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm28-65c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm23-11c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-6 60c2.21 0 4-1.79 4-4s-1.79-4-4-4-4 1.79-4 4 1.79 4 4 4zm29 22c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zM32 63c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm57-13c2.76 0 5-2.24 5-5s-2.24-5-5-5-5 2.24-5 5 2.24 5 5 5zm-9-21c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM60 91c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM35 41c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2zM12 60c1.105 0 2-.895 2-2s-.895-2-2-2-2 .895-2 2 .895 2 2 2z' fill='%23ffffff' fill-opacity='0.03' fill-rule='evenodd'/%3E%3C/svg%3E");
}

.cta-content {
    position: relative;
    z-index: 2;
}

.cta h2 {
    font-size: 42px;
    font-weight: 800;
    margin-bottom: 20px;
}

.cta p {
    font-size: 18px;
    max-width: 700px;
    margin: 0 auto 40px;
    opacity: 0.9;
}

.cta .btn {
    background: white;
    color: #0f172a;
    font-weight: 800;
    padding: 18px 40px;
    font-size: 18px;
}

.cta .btn:hover {
    background: var(--primary-light);
    color: white;
}

/* ===== FOOTER ===== */
.footer {
    padding: 60px 0 40px;
    text-align: center;
    border-top: 1px solid var(--shadow);
}

.footer-content {
    display: flex;
    flex-direction: column;
    align-items: center;
}

.footer-logo {
    display: flex;
    align-items: center;
    gap: 12px;
    font-weight: 900;
    font-size: 24px;
    color: var(--title);
    margin-bottom: 20px;
}

.footer-logo i {
    color: var(--primary);
    font-size: 28px;
}

.footer-description {
    max-width: 600px;
    margin-bottom: 30px;
    color: var(--text);
}

.footer-copyright {
    font-size: 14px;
    color: var(--text);
    opacity: 0.7;
    margin-top: 20px;
}

/* ===== RESPONSIVE ===== */
@media (max-width: 992px) {
    .hero {
        grid-template-columns: 1fr;
        text-align: center;
        gap: 40px;
    }
    
    .hero-content p {
        max-width: 100%;
    }
    
    .hero-buttons {
        justify-content: center;
    }
    
    .illustration-container {
        height: 350px;
    }
    
    .features-grid {
        grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    }
}

@media (max-width: 768px) {
    .navbar {
        padding: 15px 20px;
    }
    
    .hero h1 {
        font-size: 42px;
    }
    
    .section-title {
        font-size: 32px;
    }
    
    .features-grid {
        grid-template-columns: 1fr;
    }
    
    .floating-card {
        width: 140px !important;
        padding: 15px;
    }
    
    .card-title {
        font-size: 14px;
    }
    
    .card-desc {
        font-size: 11px;
    }
}

@media (max-width: 576px) {
    .hero h1 {
        font-size: 36px;
    }
    
    .hero-buttons {
        flex-direction: column;
        width: 100%;
    }
    
    .btn {
        width: 100%;
    }
    
    .cta h2 {
        font-size: 32px;
    }
    
    .navbar-brand span {
        font-size: 20px;
    }
}
</style>
</head>

<body>

<!-- NAVBAR -->
<nav class="navbar fade-in">
    <a href="#" class="navbar-brand">
        <i class="fas fa-boxes-stacked"></i>
        <span>InventoryPro</span>
    </a>
    
    <div class="navbar-actions">
        <button class="theme-toggle" onclick="toggleTheme()" title="Ubah tema">
            <i class="fas fa-moon"></i>
        </button>
    </div>
</nav>

<div class="container">
    <!-- HERO SECTION -->
    <section class="hero">
        <div class="hero-content fade-in-up">
            <h1>Kelola Inventori Anda Dengan Lebih Mudah & Efisien</h1>
            <p>
                Sistem manajemen inventori modern untuk mengelola stok barang, 
                melacak barang masuk & keluar, mengelola supplier, dan menghasilkan 
                laporan detail secara real-time. Solusi terpadu untuk bisnis Anda.
            </p>
            
            <div class="hero-buttons fade-in-up delay-1">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn btn-primary">
                        <i class="fas fa-tachometer-alt"></i>
                        Masuk Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-primary">
                        <i class="fas fa-sign-in-alt"></i>
                        Login Sekarang
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-success">
                        <i class="fas fa-user-plus"></i>
                        Daftar Gratis
                    </a>
                @endauth
            </div>
        </div>
        
        <div class="hero-illustration fade-in delay-2">
            <div class="illustration-container">
                <!-- Floating cards as illustration -->
                <div class="floating-card card-1">
                    <div class="card-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="card-title">Data Barang</div>
                    <div class="card-desc">Kelola stok dengan mudah</div>
                </div>
                
                <div class="floating-card card-2">
                    <div class="card-icon">
                        <i class="fas fa-arrow-down"></i>
                    </div>
                    <div class="card-title">Barang Masuk</div>
                    <div class="card-desc">Input otomatis</div>
                </div>
                
                <div class="floating-card card-3">
                    <div class="card-icon">
                        <i class="fas fa-chart-bar"></i>
                    </div>
                    <div class="card-title">Laporan</div>
                    <div class="card-desc">PDF & Excel siap cetak</div>
                </div>
                
                <div class="floating-card card-4">
                    <div class="card-icon">
                        <i class="fas fa-truck"></i>
                    </div>
                    <div class="card-title">Supplier</div>
                    <div class="card-desc">Data terstruktur</div>
                </div>
            </div>
        </div>
    </section>

    <!-- FEATURES SECTION -->
    <section class="features">
        <h2 class="section-title fade-in-up">Fitur Lengkap untuk Manajemen Inventori</h2>
        <p class="section-subtitle fade-in-up delay-1">
            Sistem kami dilengkapi dengan berbagai fitur yang dirancang untuk memudahkan 
            pengelolaan inventori bisnis Anda.
        </p>
        
        <div class="features-grid">
            <div class="feature-card fade-in-up delay-1">
                <div class="feature-icon">
                    <i class="fas fa-boxes"></i>
                </div>
                <h3>Manajemen Stok Real-time</h3>
                <p>Pantau stok barang secara real-time dengan update otomatis setiap ada transaksi masuk atau keluar.</p>
            </div>
            
            <div class="feature-card fade-in-up delay-2">
                <div class="feature-icon">
                    <i class="fas fa-sign-in-alt"></i>
                </div>
                <h3>Barang Masuk Otomatis</h3>
                <p>Sistem input otomatis dengan validasi data untuk memastikan keakuratan stok yang masuk.</p>
            </div>
            
            <div class="feature-card fade-in-up delay-3">
                <div class="feature-icon">
                    <i class="fas fa-sign-out-alt"></i>
                </div>
                <h3>Pengeluaran Barang Terkontrol</h3>
                <p>Kontrol ketat terhadap barang keluar dengan sistem approval dan pencatatan yang detail.</p>
            </div>
            
            <div class="feature-card fade-in-up delay-4">
                <div class="feature-icon">
                    <i class="fas fa-address-book"></i>
                </div>
                <h3>Manajemen Supplier</h3>
                <p>Kelola data supplier dengan lengkap termasuk riwayat transaksi dan kontak.</p>
            </div>
            
            <div class="feature-card fade-in-up delay-5">
                <div class="feature-icon">
                    <i class="fas fa-filter"></i>
                </div>
                <h3>Filter & Pencarian Canggih</h3>
                <p>Temukan data dengan cepat berdasarkan kategori, tanggal, atau kata kunci tertentu.</p>
            </div>
            
            <div class="feature-card fade-in-up delay-6">
                <div class="feature-icon">
                    <i class="fas fa-chart-line"></i>
                </div>
                <h3>Analitik & Laporan</h3>
                <p>Hasilkan laporan detail dalam format PDF atau Excel dengan grafik analisis yang informatif.</p>
            </div>
        </div>
    </section>

    <!-- CTA SECTION -->
    <section class="cta fade-in-up">
        <div class="cta-content">
            <h2>Siap Mengoptimalkan Manajemen Inventori Anda?</h2>
            <p>
                Bergabung dengan ratusan bisnis yang telah menggunakan sistem kami untuk 
                meningkatkan efisiensi operasional mereka. Mulai gratis hari ini.
            </p>
            
            <div class="hero-buttons">
                @auth
                    <a href="{{ url('/dashboard') }}" class="btn">
                        <i class="fas fa-rocket"></i>
                        Akses Dashboard
                    </a>
                @else
                    <a href="{{ route('register') }}" class="btn">
                        <i class="fas fa-user-plus"></i>
                        Daftar Sekarang - Gratis
                    </a>
                    <a href="{{ route('login') }}" class="btn btn-outline" style="background: transparent; color: white; border-color: white;">
                        <i class="fas fa-sign-in-alt"></i>
                        Login
                    </a>
                @endauth
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="footer-content">
            <div class="footer-logo">
                <i class="fas fa-boxes-stacked"></i>
                <span>InventoryPro</span>
            </div>
            
            <p class="footer-description">
                Sistem manajemen inventori modern yang dirancang untuk membantu bisnis 
                mengelola stok dengan lebih efisien, akurat, dan profesional.
            </p>
            
            <div class="footer-copyright">
                © {{ date('Y') }} InventoryPro — Dibangun dengan Laravel {{ Illuminate\Foundation\Application::VERSION }}
                <br>
                <small>Semua hak dilindungi undang-undang</small>
            </div>
        </div>
    </footer>
</div>

<script>
// Toggle theme function
function toggleTheme() {
    const html = document.documentElement;
    const currentTheme = html.dataset.theme;
    const newTheme = currentTheme === "dark" ? "light" : "dark";
    html.dataset.theme = newTheme;
    
    // Update icon
    const themeIcon = document.querySelector('.theme-toggle i');
    themeIcon.className = newTheme === "dark" ? "fas fa-sun" : "fas fa-moon";
    
    // Save preference to localStorage
    localStorage.setItem('theme', newTheme);
}

// Navbar scroll effect
window.addEventListener('scroll', function() {
    const navbar = document.querySelector('.navbar');
    if (window.scrollY > 50) {
        navbar.classList.add('scrolled');
    } else {
        navbar.classList.remove('scrolled');
    }
});

// Load saved theme from localStorage
document.addEventListener('DOMContentLoaded', function() {
    const savedTheme = localStorage.getItem('theme') || 'light';
    document.documentElement.dataset.theme = savedTheme;
    
    // Set correct icon based on saved theme
    const themeIcon = document.querySelector('.theme-toggle i');
    themeIcon.className = savedTheme === "dark" ? "fas fa-sun" : "fas fa-moon";
    
    // Add animation to elements on scroll
    const observerOptions = {
        threshold: 0.1,
        rootMargin: '0px 0px -50px 0px'
    };
    
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity = '1';
                entry.target.style.transform = 'translateY(0)';
            }
        });
    }, observerOptions);
    
    // Observe all elements with animation classes
    document.querySelectorAll('.fade-in-up').forEach(el => {
        observer.observe(el);
    });
});

// Add ripple effect to buttons
document.querySelectorAll('.btn').forEach(button => {
    button.addEventListener('click', function(e) {
        const x = e.clientX - e.target.getBoundingClientRect().left;
        const y = e.clientY - e.target.getBoundingClientRect().top;
        
        const ripple = document.createElement('span');
        ripple.style.left = x + 'px';
        ripple.style.top = y + 'px';
        ripple.classList.add('ripple');
        
        this.appendChild(ripple);
        
        setTimeout(() => {
            ripple.remove();
        }, 600);
    });
});
</script>

</body>
</html>