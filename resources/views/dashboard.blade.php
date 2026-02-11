@extends('layouts.app')

@section('content')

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
        --success-light: #22c55e;
        --warning: #f59e0b;
        --danger: #ef4444;
        --info: #06b6d4;
        --shadow: rgba(0,0,0,.08);
        --shadow-strong: rgba(0,0,0,.15);
        --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        --radius: 12px;
        --radius-lg: 16px;
        --gradient-primary: linear-gradient(135deg, #2563eb, #4f46e5);
        --gradient-success: linear-gradient(135deg, #16a34a, #22c55e);
        --gradient-warning: linear-gradient(135deg, #f59e0b, #f97316);
        --gradient-danger: linear-gradient(135deg, #ef4444, #dc2626);
        --gradient-info: linear-gradient(135deg, #06b6d4, #0ea5e9);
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
        --gradient-warning: linear-gradient(135deg, #fbbf24, #f97316);
        --gradient-danger: linear-gradient(135deg, #f87171, #dc2626);
        --gradient-info: linear-gradient(135deg, #22d3ee, #0ea5e9);
    }

    .dashboard-container {
        max-width: 1300px;
        margin: 0 auto;
        padding: 40px 20px;
        animation: fadeSlide 1s ease forwards;
        opacity: 0;
    }

    @keyframes fadeSlide {
        from { opacity: 0; transform: translateY(30px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Welcome Header */
    .dashboard-header {
        margin-bottom: 40px;
        padding: 30px;
        background: var(--gradient-primary);
        border-radius: var(--radius-lg);
        color: white;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 30px var(--shadow-strong);
    }

    .dashboard-header::before {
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

    .header-content {
        position: relative;
        z-index: 2;
    }

    .welcome-title {
        font-size: 36px;
        font-weight: 800;
        margin-bottom: 10px;
        color: white;
    }

    .welcome-subtitle {
        font-size: 18px;
        opacity: 0.9;
        margin-bottom: 20px;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 15px;
        margin-top: 25px;
        padding-top: 25px;
        border-top: 1px solid rgba(255,255,255,0.2);
    }

    .user-avatar {
        width: 50px;
        height: 50px;
        background: rgba(255,255,255,0.2);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }

    .user-details h4 {
        margin: 0 0 5px 0;
        font-size: 18px;
        font-weight: 700;
    }

    .user-details p {
        margin: 0;
        font-size: 14px;
        opacity: 0.8;
    }

    /* Stat Cards Grid */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 25px;
        margin-bottom: 50px;
    }

    .stat-card {
        background: var(--card);
        padding: 30px;
        border-radius: var(--radius-lg);
        box-shadow: 0 10px 30px var(--shadow);
        transition: var(--transition);
        position: relative;
        overflow: hidden;
        border: 1px solid var(--bg-secondary);
    }

    .stat-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 5px;
    }

    .stat-card.primary::before {
        background: var(--gradient-primary);
    }

    .stat-card.success::before {
        background: var(--gradient-success);
    }

    .stat-card.info::before {
        background: var(--gradient-info);
    }

    .stat-card.danger::before {
        background: var(--gradient-danger);
    }

    .stat-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px var(--shadow-strong);
    }

    .stat-card h2 {
        font-size: 48px;
        font-weight: 800;
        margin: 15px 0 10px 0;
        background: var(--gradient-primary);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .stat-card.primary h2 {
        background: var(--gradient-primary);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .stat-card.success h2 {
        background: var(--gradient-success);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .stat-card.info h2 {
        background: var(--gradient-info);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .stat-card.danger h2 {
        background: var(--gradient-danger);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .stat-card p {
        color: var(--text);
        font-size: 16px;
        font-weight: 600;
        margin: 0;
        opacity: 0.9;
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: var(--radius);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        color: white;
        margin-bottom: 20px;
    }

    .stat-card.primary .stat-icon {
        background: var(--gradient-primary);
    }

    .stat-card.success .stat-icon {
        background: var(--gradient-success);
    }

    .stat-card.info .stat-icon {
        background: var(--gradient-info);
    }

    .stat-card.danger .stat-icon {
        background: var(--gradient-danger);
    }

    /* Charts Section */
    .charts-section {
        margin-bottom: 50px;
    }

    .section-title {
        font-size: 28px;
        font-weight: 800;
        color: var(--title);
        margin-bottom: 30px;
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .section-title i {
        background: var(--gradient-primary);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }

    .charts-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(550px, 1fr));
        gap: 30px;
    }

    .chart-container {
        background: var(--card);
        padding: 30px;
        border-radius: var(--radius-lg);
        box-shadow: 0 10px 30px var(--shadow);
        border: 1px solid var(--bg-secondary);
        transition: var(--transition);
    }

    .chart-container:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 40px var(--shadow-strong);
    }

    .chart-header {
        display: flex;
        justify-content: space-between;
        align-items: center;
        margin-bottom: 25px;
    }

    .chart-title {
        font-size: 20px;
        font-weight: 700;
        color: var(--title);
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .chart-title i {
        width: 40px;
        height: 40px;
        background: var(--gradient-primary);
        border-radius: var(--radius);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 20px;
    }

    .chart-canvas {
        width: 100%;
        height: 300px;
    }

    /* Quick Actions */
    .quick-actions {
        margin-top: 50px;
    }

    .actions-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
        gap: 20px;
    }

    .action-card {
        background: var(--card);
        padding: 25px;
        border-radius: var(--radius-lg);
        box-shadow: 0 5px 20px var(--shadow);
        border: 1px solid var(--bg-secondary);
        transition: var(--transition);
        text-decoration: none;
        color: var(--text);
        display: flex;
        flex-direction: column;
        align-items: center;
        text-align: center;
    }

    .action-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px var(--shadow-strong);
        background: var(--gradient-primary);
        color: white;
    }

    .action-card:hover .action-icon {
        background: rgba(255,255,255,0.2);
        color: white;
    }

    .action-card:hover .action-title,
    .action-card:hover .action-desc {
        color: white;
    }

    .action-icon {
        width: 70px;
        height: 70px;
        border-radius: var(--radius);
        background: var(--bg-secondary);
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 28px;
        margin-bottom: 15px;
        color: var(--primary);
        transition: var(--transition);
    }

    .action-title {
        font-size: 18px;
        font-weight: 700;
        color: var(--title);
        margin-bottom: 8px;
        transition: var(--transition);
    }

    .action-desc {
        font-size: 14px;
        color: var(--text);
        opacity: 0.8;
        transition: var(--transition);
    }

    /* Responsive */
    @media (max-width: 1200px) {
        .charts-grid {
            grid-template-columns: 1fr;
        }
    }

    @media (max-width: 768px) {
        .dashboard-container {
            padding: 20px 15px;
        }
        
        .stats-grid {
            grid-template-columns: 1fr;
        }
        
        .charts-grid {
            grid-template-columns: 1fr;
        }
        
        .welcome-title {
            font-size: 28px;
        }
        
        .section-title {
            font-size: 24px;
        }
        
        .stat-card h2 {
            font-size: 40px;
        }
    }

    @media (max-width: 480px) {
        .dashboard-header {
            padding: 20px;
        }
        
        .user-info {
            flex-direction: column;
            text-align: center;
        }
        
        .actions-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<div class="dashboard-container">

    {{-- ================= WELCOME HEADER ================= --}}
    <div class="dashboard-header">
        <div class="header-content">
            <h1 class="welcome-title">Selamat Datang di Dashboard!</h1>
            <p class="welcome-subtitle">Pantau dan kelola inventori Anda dengan mudah dan efisien</p>
            
            <div class="user-info">
                <div class="user-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <div class="user-details">
                    <h4>{{ Auth::user()->name }}</h4>
                    <p>Terakhir login: {{ now()->format('d M Y H:i') }}</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= STATISTICS CARDS ================= --}}
    <div class="stats-grid">
        <div class="stat-card primary">
            <div class="stat-icon">
                <i class="fas fa-tags"></i>
            </div>
            <h2>{{ $jumlahKategori ?? 0 }}</h2>
            <p>Data Kategori</p>
        </div>

        <div class="stat-card success">
            <div class="stat-icon">
                <i class="fas fa-box"></i>
            </div>
            <h2>{{ $jumlahBarang ?? 0 }}</h2>
            <p>Data Barang</p>
        </div>

        <div class="stat-card info">
            <div class="stat-icon">
                <i class="fas fa-sign-in-alt"></i>
            </div>
            <h2>{{ $jumlahMasuk ?? 0 }}</h2>
            <p>Total Barang Masuk</p>
        </div>

        <div class="stat-card danger">
            <div class="stat-icon">
                <i class="fas fa-sign-out-alt"></i>
            </div>
            <h2>{{ $jumlahKeluar ?? 0 }}</h2>
            <p>Total Barang Keluar</p>
        </div>
    </div>

    {{-- ================= CHARTS SECTION ================= --}}
    <div class="charts-section">
        <h2 class="section-title">
            <i class="fas fa-chart-line"></i>
            Analisis & Grafik
        </h2>
        
        <div class="charts-grid">
            <div class="chart-container">
                <div class="chart-header">
                    <div class="chart-title">
                        <i class="fas fa-sign-in-alt"></i>
                        Grafik Barang Masuk
                    </div>
                </div>
                <div class="chart-canvas-container">
                    <canvas id="chartMasuk" class="chart-canvas"></canvas>
                </div>
            </div>

            <div class="chart-container">
                <div class="chart-header">
                    <div class="chart-title">
                        <i class="fas fa-sign-out-alt"></i>
                        Grafik Barang Keluar
                    </div>
                </div>
                <div class="chart-canvas-container">
                    <canvas id="chartKeluar" class="chart-canvas"></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- ================= QUICK ACTIONS ================= --}}
    <div class="quick-actions">
        <h2 class="section-title">
            <i class="fas fa-bolt"></i>
            Akses Cepat
        </h2>
        
        <div class="actions-grid">
            <a href="{{ route('barangs.index') }}" class="action-card">
                <div class="action-icon">
                    <i class="fas fa-box"></i>
                </div>
                <h3 class="action-title">Data Barang</h3>
                <p class="action-desc">Kelola stok barang</p>
            </a>
            
            <a href="{{ route('barang_masuk.index') }}" class="action-card">
                <div class="action-icon">
                    <i class="fas fa-arrow-down"></i>
                </div>
                <h3 class="action-title">Barang Masuk</h3>
                <p class="action-desc">Input barang masuk</p>
            </a>
            
            <a href="{{ route('barang_keluar.index') }}" class="action-card">
                <div class="action-icon">
                    <i class="fas fa-arrow-up"></i>
                </div>
                <h3 class="action-title">Barang Keluar</h3>
                <p class="action-desc">Kelola pengeluaran</p>
            </a>
            
            <a href="{{ route('supplier.index') }}" class="action-card">
                <div class="action-icon">
                    <i class="fas fa-truck"></i>
                </div>
                <h3 class="action-title">Supplier</h3>
                <p class="action-desc">Kelola data supplier</p>
            </a>
            

            
            <a href="{{ route('kategoris.index') }}" class="action-card">
                <div class="action-icon">
                    <i class="fas fa-tags"></i>
                </div>
                <h3 class="action-title">Kategori</h3>
                <p class="action-desc">Kelola kategori barang</p>
            </a>
        </div>
    </div>

</div>

@endsection

@push('css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endpush

@push('js')
@if(
    isset($barangMasuk) &&
    isset($barangKeluar) &&
    $barangMasuk instanceof \Illuminate\Support\Collection &&
    $barangKeluar instanceof \Illuminate\Support\Collection
)
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Load saved theme for chart colors
    const isDarkTheme = document.documentElement.dataset.theme === 'dark';
    
    const chartColors = {
        primary: isDarkTheme ? '#60a5fa' : '#2563eb',
        success: isDarkTheme ? '#34d399' : '#16a34a',
        danger: isDarkTheme ? '#f87171' : '#ef4444',
        background: isDarkTheme ? '#1e293b' : '#ffffff',
        text: isDarkTheme ? '#cbd5e1' : '#334155',
        grid: isDarkTheme ? '#334155' : '#e2e8f0'
    };

    const bulanMasuk = @json($barangMasuk->pluck('bulan'));
    const totalMasuk = @json($barangMasuk->pluck('total'));

    const bulanKeluar = @json($barangKeluar->pluck('bulan'));
    const totalKeluar = @json($barangKeluar->pluck('total'));

    // Barang Masuk Chart
    const masukCtx = document.getElementById('chartMasuk').getContext('2d');
    new Chart(masukCtx, {
        type: 'bar',
        data: {
            labels: bulanMasuk,
            datasets: [{
                label: 'Barang Masuk',
                data: totalMasuk,
                backgroundColor: chartColors.primary + '80',
                borderColor: chartColors.primary,
                borderWidth: 2,
                borderRadius: 6,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: chartColors.background,
                    titleColor: chartColors.text,
                    bodyColor: chartColors.text,
                    borderColor: chartColors.grid,
                    borderWidth: 1,
                    padding: 12,
                    boxPadding: 6
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: chartColors.grid,
                        drawBorder: false
                    },
                    ticks: {
                        color: chartColors.text,
                        font: {
                            family: "'Nunito', sans-serif"
                        }
                    }
                },
                x: {
                    grid: {
                        color: chartColors.grid,
                        drawBorder: false
                    },
                    ticks: {
                        color: chartColors.text,
                        font: {
                            family: "'Nunito', sans-serif"
                        }
                    }
                }
            }
        }
    });

    // Barang Keluar Chart
    const keluarCtx = document.getElementById('chartKeluar').getContext('2d');
    new Chart(keluarCtx, {
        type: 'line',
        data: {
            labels: bulanKeluar,
            datasets: [{
                label: 'Barang Keluar',
                data: totalKeluar,
                backgroundColor: chartColors.danger + '20',
                borderColor: chartColors.danger,
                borderWidth: 3,
                tension: 0.4,
                fill: true,
                pointBackgroundColor: chartColors.danger,
                pointBorderColor: chartColors.background,
                pointBorderWidth: 2,
                pointRadius: 6,
                pointHoverRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: chartColors.background,
                    titleColor: chartColors.text,
                    bodyColor: chartColors.text,
                    borderColor: chartColors.grid,
                    borderWidth: 1,
                    padding: 12,
                    boxPadding: 6
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: chartColors.grid,
                        drawBorder: false
                    },
                    ticks: {
                        color: chartColors.text,
                        font: {
                            family: "'Nunito', sans-serif"
                        }
                    }
                },
                x: {
                    grid: {
                        color: chartColors.grid,
                        drawBorder: false
                    },
                    ticks: {
                        color: chartColors.text,
                        font: {
                            family: "'Nunito', sans-serif"
                        }
                    }
                }
            }
        }
    });

    // Update charts when theme changes
    document.addEventListener('themeChanged', function() {
        location.reload(); // Reload to update chart colors
    });
</script>
@endif
@endpush