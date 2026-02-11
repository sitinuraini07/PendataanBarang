@extends('dashboard')

@section('content')
<div class="fade-slide">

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
            --orange: #f97316;
            --shadow: rgba(0,0,0,.08);
            --shadow-strong: rgba(0,0,0,.15);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --radius: 12px;
            --radius-lg: 16px;
            --gradient-primary: linear-gradient(135deg, #2563eb, #4f46e5);
            --gradient-success: linear-gradient(135deg, #16a34a, #22c55e);
            --gradient-warning: linear-gradient(135deg, #f59e0b, #f97316);
            --gradient-danger: linear-gradient(135deg, #ef4444, #dc2626);
            --gradient-orange: linear-gradient(135deg, #1316ce, #1a3fe2);
            --gradient-red: linear-gradient(135deg, #ef4444, #dc2626);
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
            --orange: #383bf0;
            --shadow: rgba(0,0,0,.3);
            --shadow-strong: rgba(0,0,0,.5);
            --gradient-primary: linear-gradient(135deg, #60a5fa, #818cf8);
            --gradient-success: linear-gradient(135deg, #34d399, #22c55e);
            --gradient-warning: linear-gradient(135deg, #fbbf24, #f97316);
            --gradient-danger: linear-gradient(135deg, #e73131, #dc2626);
            --gradient-orange: linear-gradient(135deg, #3b53e0, #321fd8);
            --gradient-red: linear-gradient(135deg, #0d18b1, #2638dc);
        }

        .barang-keluar-container {
            animation: fadeSlide 0.8s ease forwards;
            opacity: 0;
        }

        @keyframes fadeSlide {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Header Section */
        .header-section {
            background: var(--card);
            border-radius: var(--radius-lg);
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px var(--shadow);
            border: 1px solid var(--bg-secondary);
        }

        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
        }

        .page-header {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .page-icon {
            width: 60px;
            height: 60px;
            background: var(--gradient-red);
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: white;
            box-shadow: 0 8px 20px rgba(239, 68, 68, 0.3);
        }

        .page-title h1 {
            font-size: 28px;
            font-weight: 800;
            color: var(--title);
            margin-bottom: 5px;
        }

        .page-title p {
            color: var(--text);
            opacity: 0.8;
            margin: 0;
            font-size: 14px;
        }

        /* Add Button */
        .add-btn {
            background: var(--gradient-danger);
            color: white;
            border: none;
            padding: 14px 28px;
            border-radius: var(--radius);
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            box-shadow: 0 8px 20px rgba(239, 68, 68, 0.2);
        }

        .add-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(239, 68, 68, 0.3);
        }

        /* Stats Cards */
        .stats-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: var(--card);
            padding: 25px;
            border-radius: var(--radius);
            box-shadow: 0 5px 20px var(--shadow);
            border: 1px solid var(--bg-secondary);
            transition: var(--transition);
            text-align: center;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px var(--shadow-strong);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
            margin: 0 auto 15px;
        }

        .stat-card:nth-child(1) .stat-icon {
            background: var(--gradient-red);
        }
        .stat-card:nth-child(2) .stat-icon {
            background: var(--gradient-danger);
        }
        .stat-card:nth-child(3) .stat-icon {
            background: var(--gradient-warning);
        }
        .stat-card:nth-child(4) .stat-icon {
            background: var(--gradient-orange);
        }

        .stat-number {
            font-size: 32px;
            font-weight: 800;
            color: var(--title);
            margin-bottom: 5px;
        }

        .stat-label {
            font-size: 14px;
            color: var(--text);
            opacity: 0.8;
        }

        /* Filter Section */
        .filter-section {
            background: var(--card);
            border-radius: var(--radius-lg);
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px var(--shadow);
            border: 1px solid var(--bg-secondary);
        }

        .filter-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--title);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .filter-title i {
            color: var(--danger);
        }

        .filter-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
            align-items: end;
        }

        .form-group {
            margin-bottom: 0;
        }

        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--title);
            margin-bottom: 8px;
        }

        .form-control, .form-select {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid var(--bg-secondary);
            border-radius: var(--radius);
            font-size: 14px;
            font-family: 'Nunito', sans-serif;
            transition: var(--transition);
            background: var(--bg);
            color: var(--text);
        }

        .form-control:focus, .form-select:focus {
            outline: none;
            border-color: var(--danger);
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
            background: var(--card);
        }

        .filter-buttons {
            display: flex;
            gap: 10px;
            align-items: center;
            height: 46px;
        }

        .search-btn {
            background: var(--gradient-danger);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: var(--radius);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
            height: 46px;
        }

        .search-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(239, 68, 68, 0.2);
        }

        .reset-btn {
            background: var(--bg-secondary);
            color: var(--text);
            border: none;
            padding: 12px 24px;
            border-radius: var(--radius);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 8px;
            height: 46px;
            text-decoration: none;
        }

        .reset-btn:hover {
            background: var(--bg);
            transform: translateY(-2px);
        }

        /* Export Section */
        .export-section {
            background: var(--card);
            border-radius: var(--radius-lg);
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px var(--shadow);
            border: 1px solid var(--bg-secondary);
        }

        .export-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--title);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .export-title i {
            color: var(--info);
        }

        .export-buttons {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        .export-btn {
            padding: 12px 24px;
            border-radius: var(--radius);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 8px;
            border: none;
        }

        .export-btn.pdf {
            background: var(--gradient-danger);
            color: white;
        }

        .export-btn.excel {
            background: var(--gradient-success);
            color: white;
        }

        .export-btn.print {
            background: var(--gradient-primary);
            color: white;
        }

        .export-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px var(--shadow);
        }

        /* Table Section */
        .table-section {
            background: var(--card);
            border-radius: var(--radius-lg);
            padding: 0;
            box-shadow: 0 10px 30px var(--shadow);
            border: 1px solid var(--bg-secondary);
            overflow: hidden;
        }

        .table-header {
            padding: 25px 30px;
            border-bottom: 1px solid var(--bg-secondary);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .table-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--title);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .table-title i {
            color: var(--danger);
        }

        .total-items {
            font-size: 14px;
            color: var(--text);
            opacity: 0.8;
        }

        /* Table Styling */
        .table-responsive {
            overflow-x: auto;
        }

        .barang-keluar-table {
            width: 100%;
            border-collapse: collapse;
        }

        .barang-keluar-table thead {
            background: var(--gradient-red);
        }

        .barang-keluar-table th {
            padding: 18px 20px;
            text-align: left;
            font-weight: 700;
            color: white;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            border: none;
            white-space: nowrap;
        }

        .barang-keluar-table th:first-child {
            border-radius: var(--radius-lg) 0 0 0;
        }

        .barang-keluar-table th:last-child {
            border-radius: 0 var(--radius-lg) 0 0;
        }

        .barang-keluar-table tbody tr {
            border-bottom: 1px solid var(--bg-secondary);
            transition: var(--transition);
        }

        .barang-keluar-table tbody tr:hover {
            background: var(--bg-secondary);
        }

        .barang-keluar-table tbody tr:last-child {
            border-bottom: none;
        }

        .barang-keluar-table td {
            padding: 20px;
            color: var(--text);
            font-size: 14px;
            vertical-align: middle;
        }

        /* Column Specific Styling */
        .barang-info {
            font-weight: 700;
            color: var(--title);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .barang-icon {
            width: 40px;
            height: 40px;
            background: var(--gradient-danger);
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: white;
            flex-shrink: 0;
        }

        .barang-stok {
            font-size: 12px;
            color: var(--text);
            opacity: 0.8;
            margin-top: 4px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .barang-stok.low {
            color: var(--danger);
            font-weight: 600;
        }

        .barang-stok.critical {
            color: var(--danger);
            font-weight: 700;
            background: rgba(239, 68, 68, 0.1);
            padding: 2px 8px;
            border-radius: 10px;
        }

        .jumlah-badge {
            background: var(--gradient-danger);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .jumlah-badge i {
            font-size: 12px;
        }

        .tanggal-cell {
            font-weight: 600;
            color: var(--title);
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .tanggal-cell i {
            color: var(--warning);
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 8px;
        }

        .action-btn {
            padding: 8px 16px;
            border-radius: var(--radius);
            font-size: 13px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 6px;
            border: none;
            white-space: nowrap;
        }

        .action-btn.detail {
            background: var(--gradient-primary);
            color: white;
        }

        .action-btn.edit {
            background: var(--gradient-warning);
            color: white;
        }

        .action-btn.delete {
            background: var(--gradient-danger);
            color: white;
        }

        .action-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px var(--shadow);
        }

        /* Success Message */
        .success-alert {
            background: rgba(22, 163, 74, 0.1);
            border: 1px solid rgba(22, 163, 74, 0.2);
            color: var(--success);
            padding: 15px 20px;
            border-radius: var(--radius);
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
        }

        .success-alert i {
            font-size: 20px;
        }

        /* Empty State */
        .empty-state {
            padding: 80px 20px;
            text-align: center;
            color: var(--text);
        }

        .empty-icon {
            font-size: 64px;
            color: var(--bg-secondary);
            margin-bottom: 20px;
            opacity: 0.5;
        }

        .empty-state h3 {
            font-size: 20px;
            font-weight: 700;
            color: var(--title);
            margin-bottom: 10px;
        }

        .empty-state p {
            margin-bottom: 30px;
            opacity: 0.8;
            max-width: 400px;
            margin-left: auto;
            margin-right: auto;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .filter-form {
                grid-template-columns: 1fr;
            }
            
            .barang-keluar-table {
                min-width: 800px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .action-btn {
                width: 100%;
                justify-content: center;
            }
            
            .stats-cards {
                grid-template-columns: 1fr;
            }
            
            .export-buttons {
                flex-direction: column;
            }
            
            .export-btn {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 480px) {
            .header-section,
            .filter-section,
            .export-section,
            .table-section {
                padding: 20px;
            }
            
            .page-title h1 {
                font-size: 24px;
            }
            
            .add-btn {
                width: 100%;
                justify-content: center;
            }
            
            .search-btn,
            .reset-btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>

    <div class="barang-keluar-container">

        <!-- Success Message -->
        @if(session('success'))
            <div class="success-alert">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        <!-- Header Section -->
        <div class="header-section">
            <div class="header-content">
                <div class="page-header">
                    <div class="page-icon">
                        <i class="fas fa-sign-out-alt"></i>
                    </div>
                    <div class="page-title">
                        <h1>Data Barang Keluar</h1>
                        <p>Kelola pencatatan barang keluar dari gudang</p>
                    </div>
                </div>
                <a href="{{ route('barang_keluar.create') }}" class="add-btn">
                    <i class="fas fa-plus-circle"></i>
                    Tambah Barang Keluar
                </a>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="stats-cards">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-box"></i>
                </div>
                <div class="stat-number">{{ $data->count() }}</div>
                <div class="stat-label">Total Transaksi</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-arrow-down"></i>
                </div>
                <div class="stat-number">{{ $totalBarang ?? 0 }}</div>
                <div class="stat-label">Total Barang Keluar</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-calendar"></i>
                </div>
                <div class="stat-number">{{ date('M Y') }}</div>
                <div class="stat-label">Bulan Ini</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-exclamation-triangle"></i>
                </div>
                <div class="stat-number">{{ $lowStockItems ?? 0 }}</div>
                <div class="stat-label">Stok Rendah</div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <div class="filter-title">
                <i class="fas fa-filter"></i>
                Filter & Pencarian
            </div>
            <form method="GET" class="filter-form">
                <div class="form-group">
                    <label class="form-label">Pencarian</label>
                    <input type="text" 
                           name="search" 
                           class="form-control"
                           placeholder="Cari nama barang..."
                           value="{{ request('search') }}">
                </div>

                <div class="form-group">
                    <label class="form-label">Bulan</label>
                    <select name="bulan" class="form-select">
                        <option value="">-- Semua Bulan --</option>
                        @for ($i = 1; $i <= 12; $i++)
                            <option value="{{ $i }}" {{ request('bulan') == $i ? 'selected' : '' }}>
                                {{ date('F', mktime(0, 0, 0, $i, 1)) }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Tahun</label>
                    <select name="tahun" class="form-select">
                        <option value="">-- Semua Tahun --</option>
                        @for ($y = date('Y'); $y >= 2020; $y--)
                            <option value="{{ $y }}" {{ request('tahun') == $y ? 'selected' : '' }}>
                                {{ $y }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div class="filter-buttons">
                    <button type="submit" class="search-btn">
                        <i class="fas fa-search"></i>
                        Terapkan Filter
                    </button>
                    <a href="{{ route('barang_keluar.index') }}" class="reset-btn">
                        <i class="fas fa-redo"></i>
                        Reset
                    </a>
                </div>
            </form>
        </div>


        <!-- Table Section -->
        <div class="table-section">
            <div class="table-header">
                <div class="table-title">
                    <i class="fas fa-list"></i>
                    Daftar Barang Keluar
                </div>
                <div class="total-items">
                    Menampilkan {{ $data->count() }} transaksi
                </div>
            </div>

            @if($data->count() > 0)
                <div class="table-responsive">
                    <table class="barang-keluar-table">
                        <thead>
                            <tr>
                                <th width="5%">No</th>
                                <th>Nama Barang</th>
                                <th>Jumlah</th>
                                <th>Tanggal Keluar</th>
                                <th width="150">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($data as $item)
                            @php
                                $stokClass = 'normal';
                                if ($item->barang->Stok <= 0) {
                                    $stokClass = 'critical';
                                } elseif ($item->barang->Stok < 10) {
                                    $stokClass = 'low';
                                }
                            @endphp
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    <div class="barang-info">
                                        <div class="barang-icon">
                                            <i class="fas fa-box"></i>
                                        </div>
                                        <div>
                                            {{ $item->barang->NamaBarang }}
                                            <div class="barang-stok {{ $stokClass }}">
                                                @if($stokClass == 'critical')
                                                    <i class="fas fa-exclamation-circle"></i>
                                                    Stok habis ({{ $item->barang->Stok }})
                                                @elseif($stokClass == 'low')
                                                    <i class="fas fa-exclamation-triangle"></i>
                                                    Stok rendah ({{ $item->barang->Stok }})
                                                @else
                                                    <i class="fas fa-check-circle"></i>
                                                    Stok: {{ $item->barang->Stok }}
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <span class="jumlah-badge">
                                        <i class="fas fa-boxes"></i>
                                        {{ $item->jumlah }}
                                    </span>
                                </td>
                                <td>
                                    <div class="tanggal-cell">
                                        <i class="fas fa-calendar-alt"></i>
                                        {{ date('d M Y', strtotime($item->tanggal_keluar)) }}
                                    </div>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('barang_keluar.show', $item->id) }}" 
                                           class="action-btn detail">
                                            <i class="fas fa-eye"></i>
                                            Detail
                                        </a>
                                        <a href="{{ route('barang_keluar.edit', $item->id) }}" 
                                           class="action-btn edit">
                                            <i class="fas fa-edit"></i>
                                            Edit
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($data->hasPages())
                    <div style="padding: 25px 30px; border-top: 1px solid var(--bg-secondary);">
                        {{ $data->links('vendor.pagination.custom') }}
                    </div>
                @endif
            @else
                <!-- Empty State -->
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-box-open"></i>
                    </div>
                    <h3>Belum ada data barang keluar</h3>
                    <p>Mulai dengan menambahkan transaksi barang keluar pertama.</p>
                    <a href="{{ route('barang_keluar.create') }}" class="add-btn" style="display: inline-flex;">
                        <i class="fas fa-plus-circle"></i>
                        Tambah Transaksi Pertama
                    </a>
                </div>
            @endif
        </div>

    </div>

</div>

<!-- JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Real-time search
        const searchInput = document.querySelector('input[name="search"]');
        if (searchInput) {
            let searchTimeout;
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    this.closest('form').submit();
                }, 800);
            });
        }

        // Add loading state to search button
        const searchBtn = document.querySelector('.search-btn');
        if (searchBtn) {
            searchBtn.addEventListener('click', function() {
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mencari...';
                this.disabled = true;
            });
        }

        // Export buttons loading
        const exportButtons = document.querySelectorAll('.export-btn[href]');
        exportButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyiapkan...';
                this.disabled = true;
                
                // Remove loading after 10 seconds (in case of error)
                setTimeout(() => {
                    this.innerHTML = this.classList.contains('pdf') 
                        ? '<i class="fas fa-file-pdf"></i> Export PDF'
                        : '<i class="fas fa-file-excel"></i> Export Excel';
                    this.disabled = false;
                }, 10000);
            });
        });

        // Hover effects for table rows
        const tableRows = document.querySelectorAll('.barang-keluar-table tbody tr');
        tableRows.forEach(row => {
            row.addEventListener('mouseenter', function() {
                const icon = this.querySelector('.barang-icon');
                if (icon) {
                    icon.style.transform = 'scale(1.1) rotate(-5deg)';
                    icon.style.transition = 'transform 0.3s ease';
                }
            });
            
            row.addEventListener('mouseleave', function() {
                const icon = this.querySelector('.barang-icon');
                if (icon) {
                    icon.style.transform = 'scale(1) rotate(0)';
                }
            });
        });

        // Auto-hide success message after 5 seconds
        const successAlert = document.querySelector('.success-alert');
        if (successAlert) {
            setTimeout(() => {
                successAlert.style.opacity = '0';
                successAlert.style.transform = 'translateY(-10px)';
                successAlert.style.transition = 'all 0.3s ease';
                setTimeout(() => {
                    successAlert.remove();
                }, 300);
            }, 5000);
        }

        // Add animation to stats cards
        const statCards = document.querySelectorAll('.stat-card');
        statCards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.1}s`;
        });

        // Date formatting for filter display
        const bulanSelect = document.querySelector('select[name="bulan"]');
        const tahunSelect = document.querySelector('select[name="tahun"]');
        
        if (bulanSelect.value && tahunSelect.value) {
            const filterTitle = document.querySelector('.filter-title');
            if (filterTitle) {
                const bulanNama = bulanSelect.options[bulanSelect.selectedIndex].text;
                const tahun = tahunSelect.value;
                const filterInfo = document.createElement('span');
                filterInfo.style.fontSize = '12px';
                filterInfo.style.marginLeft = '10px';
                filterInfo.style.color = 'var(--danger)';
                filterInfo.style.fontWeight = '600';
                filterInfo.innerHTML = `(Filter: ${bulanNama} ${tahun})`;
                filterTitle.appendChild(filterInfo);
            }
        }

        // Print functionality
        window.print = function() {
            const printWindow = window.open('', '_blank');
            printWindow.document.write(`
                <html>
                <head>
                    <title>Data Barang Keluar - {{ date('d M Y') }}</title>
                    <style>
                        body { font-family: Arial, sans-serif; margin: 20px; }
                        h1 { color: #333; margin-bottom: 20px; }
                        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
                        th { background: #f8f9fa; padding: 10px; text-align: left; border-bottom: 2px solid #dee2e6; }
                        td { padding: 10px; border-bottom: 1px solid #dee2e6; }
                        .badge { background: #dc3545; color: white; padding: 4px 8px; border-radius: 4px; font-size: 12px; }
                        .header { display: flex; justify-content: space-between; margin-bottom: 30px; }
                        .date { color: #666; }
                        .warning { color: #dc3545; font-weight: bold; }
                    </style>
                </head>
                <body>
                    <div class="header">
                        <h1>Data Barang Keluar</h1>
                        <div class="date">Dicetak: {{ date('d M Y H:i') }}</div>
                    </div>
                    <table>
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Barang</th>
                                <th>Jumlah</th>
                                <th>Tanggal Keluar</th>
                                <th>Stok Saat Ini</th>
                            </tr>
                        </thead>
                        <tbody>
                            ${Array.from(document.querySelectorAll('.barang-keluar-table tbody tr')).map((row, index) => {
                                const barangName = row.querySelector('.barang-info div:nth-child(2)').innerText.split('\n')[0];
                                const stokInfo = row.querySelector('.barang-stok').innerText;
                                const isLowStock = stokInfo.includes('habis') || stokInfo.includes('rendah');
                                
                                return `
                                    <tr>
                                        <td>${index + 1}</td>
                                        <td>${barangName}</td>
                                        <td><span class="badge">${row.querySelector('.jumlah-badge').innerText}</span></td>
                                        <td>${row.querySelector('.tanggal-cell').innerText}</td>
                                        <td ${isLowStock ? 'class="warning"' : ''}>${stokInfo}</td>
                                    </tr>
                                `;
                            }).join('')}
                        </tbody>
                    </table>
                </body>
                </html>
            `);
            printWindow.document.close();
            printWindow.print();
        };

        // Highlight low stock items
        const lowStockItems = document.querySelectorAll('.barang-stok.low, .barang-stok.critical');
        lowStockItems.forEach(item => {
            const row = item.closest('tr');
            if (row) {
                row.style.borderLeft = '4px solid var(--danger)';
                row.style.backgroundColor = 'rgba(239, 68, 68, 0.05)';
            }
        });
    });
</script>

<!-- Custom Pagination Styles -->
<style>
    .pagination {
        display: flex;
        justify-content: center;
        gap: 8px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .page-item .page-link {
        padding: 8px 16px;
        border-radius: var(--radius);
        background: var(--bg-secondary);
        color: var(--text);
        text-decoration: none;
        font-weight: 600;
        transition: var(--transition);
        border: none;
    }

    .page-item .page-link:hover {
        background: var(--danger);
        color: white;
        transform: translateY(-2px);
    }

    .page-item.active .page-link {
        background: var(--gradient-danger);
        color: white;
    }

    .page-item.disabled .page-link {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none;
    }
</style>

@push('css')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
@endpush

@push('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush

@endsection