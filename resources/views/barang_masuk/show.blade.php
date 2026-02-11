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
            --gradient-danger: linear-gradient(135deg, #f87171, #dc2626);
            --gradient-orange: linear-gradient(135deg, #3b53e0, #321fd8);
        }

        .detail-container {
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
            background: var(--gradient-orange);
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: white;
            box-shadow: 0 8px 20px rgba(249, 115, 22, 0.3);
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

        .transaction-info {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 8px;
            font-size: 14px;
            flex-wrap: wrap;
        }

        .transaction-id {
            background: var(--primary);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 12px;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 10px;
        }

        .back-btn {
            background: var(--bg-secondary);
            color: var(--text);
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
            box-shadow: 0 8px 20px var(--shadow);
        }

        .back-btn:hover {
            background: var(--bg);
            transform: translateY(-3px);
            box-shadow: 0 15px 30px var(--shadow-strong);
        }

        .edit-btn {
            background: var(--gradient-warning);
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
            box-shadow: 0 8px 20px rgba(245, 158, 11, 0.2);
        }

        .edit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(245, 158, 11, 0.3);
        }

        .print-btn {
            background: var(--gradient-primary);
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
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.2);
        }

        .print-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(37, 99, 235, 0.3);
        }

        /* Detail Card */
        .detail-card {
            background: var(--card);
            border-radius: var(--radius-lg);
            padding: 30px;
            box-shadow: 0 10px 30px var(--shadow);
            border: 1px solid var(--bg-secondary);
            margin-bottom: 30px;
        }

        .detail-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--title);
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .detail-title i {
            color: var(--primary);
        }

        /* Detail Grid */
        .detail-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .detail-item {
            padding: 20px;
            background: var(--bg-secondary);
            border-radius: var(--radius);
            border: 1px solid var(--bg);
        }

        .detail-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text);
            opacity: 0.8;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .detail-label i {
            font-size: 14px;
        }

        .detail-value {
            font-size: 16px;
            font-weight: 600;
            color: var(--title);
            word-break: break-word;
        }

        .detail-value.barang {
            color: var(--primary);
        }

        .detail-value.supplier {
            color: var(--success);
        }

        .detail-value.jumlah {
            color: var(--orange);
        }

        .detail-value.tanggal {
            color: var(--warning);
        }

        /* Styling for specific items */
        .barang-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .barang-icon {
            width: 50px;
            height: 50px;
            background: var(--gradient-primary);
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: white;
            flex-shrink: 0;
        }

        .barang-details {
            flex: 1;
        }

        .barang-name {
            font-size: 18px;
            font-weight: 700;
            color: var(--title);
            margin-bottom: 5px;
        }

        .barang-stok {
            font-size: 14px;
            color: var(--text);
            opacity: 0.8;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .barang-stok i {
            color: var(--success);
        }

        /* Supplier Info */
        .supplier-info {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .supplier-icon {
            width: 50px;
            height: 50px;
            background: var(--gradient-success);
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: white;
            flex-shrink: 0;
        }

        .supplier-details {
            flex: 1;
        }

        .supplier-name {
            font-size: 18px;
            font-weight: 700;
            color: var(--title);
            margin-bottom: 5px;
        }

        .supplier-contact {
            font-size: 14px;
            color: var(--text);
            opacity: 0.8;
            display: flex;
            align-items: center;
            gap: 10px;
            flex-wrap: wrap;
        }

        .supplier-phone {
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .supplier-email {
            display: flex;
            align-items: center;
            gap: 5px;
            color: var(--primary);
            text-decoration: none;
        }

        .supplier-email:hover {
            text-decoration: underline;
        }

        /* Quantity Badge */
        .quantity-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: var(--gradient-orange);
            color: white;
            padding: 12px 20px;
            border-radius: var(--radius);
            font-size: 20px;
            font-weight: 700;
            margin-top: 10px;
        }

        /* Date Card */
        .date-card {
            text-align: center;
            padding: 25px;
            background: var(--gradient-warning);
            color: white;
            border-radius: var(--radius);
        }

        .date-icon {
            font-size: 40px;
            margin-bottom: 10px;
            opacity: 0.9;
        }

        .date-label {
            font-size: 12px;
            font-weight: 600;
            opacity: 0.9;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .date-value {
            font-size: 24px;
            font-weight: 800;
            margin-bottom: 5px;
        }

        .date-days {
            font-size: 14px;
            opacity: 0.9;
            font-weight: 600;
        }

        /* Timeline Section */
        .timeline-section {
            background: var(--card);
            border-radius: var(--radius-lg);
            padding: 30px;
            box-shadow: 0 10px 30px var(--shadow);
            border: 1px solid var(--bg-secondary);
            margin-bottom: 30px;
        }

        .timeline-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--title);
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .timeline-title i {
            color: var(--info);
        }

        .timeline {
            position: relative;
            padding-left: 30px;
        }

        .timeline:before {
            content: '';
            position: absolute;
            left: 15px;
            top: 0;
            bottom: 0;
            width: 2px;
            background: var(--bg-secondary);
        }

        .timeline-item {
            position: relative;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--bg-secondary);
        }

        .timeline-item:last-child {
            margin-bottom: 0;
            border-bottom: none;
        }

        .timeline-item:before {
            content: '';
            position: absolute;
            left: -31px;
            top: 5px;
            width: 12px;
            height: 12px;
            border-radius: 50%;
            background: var(--primary);
            border: 3px solid var(--card);
        }

        .timeline-date {
            font-size: 12px;
            font-weight: 600;
            color: var(--text);
            opacity: 0.8;
            margin-bottom: 5px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .timeline-content {
            font-size: 14px;
            color: var(--title);
            font-weight: 600;
        }

        /* Action Cards */
        .action-cards {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }

        .action-card {
            background: var(--bg-secondary);
            border-radius: var(--radius);
            padding: 20px;
            text-align: center;
            transition: var(--transition);
            cursor: pointer;
            border: 1px solid var(--bg);
            text-decoration: none;
            color: inherit;
        }

        .action-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px var(--shadow);
            background: var(--card);
        }

        .action-icon {
            width: 50px;
            height: 50px;
            background: var(--gradient-primary);
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: white;
            margin: 0 auto 15px;
        }

        .action-card:nth-child(2) .action-icon {
            background: var(--gradient-warning);
        }

        .action-card:nth-child(3) .action-icon {
            background: var(--gradient-danger);
        }

        .action-label {
            font-size: 14px;
            font-weight: 700;
            color: var(--title);
            margin-bottom: 5px;
        }

        .action-desc {
            font-size: 12px;
            color: var(--text);
            opacity: 0.8;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .action-buttons {
                width: 100%;
                flex-direction: column;
            }
            
            .back-btn,
            .edit-btn,
            .print-btn {
                width: 100%;
                justify-content: center;
            }
            
            .detail-grid {
                grid-template-columns: 1fr;
            }
            
            .action-cards {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .header-section,
            .detail-card,
            .timeline-section {
                padding: 20px;
            }
            
            .page-title h1 {
                font-size: 24px;
            }
            
            .transaction-info {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .barang-info,
            .supplier-info {
                flex-direction: column;
                text-align: center;
            }
            
            .barang-details,
            .supplier-details {
                text-align: center;
            }
            
            .supplier-contact {
                justify-content: center;
            }
        }

        /* Print Styles */
        @media print {
            .action-buttons,
            .timeline-section,
            .action-cards {
                display: none !important;
            }
            
            .detail-card {
                box-shadow: none !important;
                border: 1px solid #ddd !important;
            }
            
            .page-icon {
                background: #333 !important;
            }
            
            .quantity-badge {
                background: #333 !important;
                color: white !important;
            }
            
            .date-card {
                background: #333 !important;
                color: white !important;
            }
            
            body {
                background: white !important;
                color: black !important;
            }
        }
    </style>

    <div class="detail-container">

        <!-- Header Section -->
        <div class="header-section">
            <div class="header-content">
                <div class="page-header">
                    <div class="page-icon">
                        <i class="fas fa-eye"></i>
                    </div>
                    <div class="page-title">
                        <h1>Detail Barang Masuk</h1>
                        <p>Informasi lengkap transaksi barang masuk</p>
                        <div class="transaction-info">
                            <span class="transaction-id">ID: #{{ $barangMasuk->id }}</span>
                            <span>Tanggal: {{ date('d M Y', strtotime($barangMasuk->tanggal_masuk)) }}</span>
                            <span>Status: <span style="color: var(--success); font-weight: 600;">Selesai</span></span>
                        </div>
                    </div>
                </div>
                <div class="action-buttons">
                    <a href="{{ route('barang_masuk.index') }}" class="back-btn">
                        <i class="fas fa-arrow-left"></i>
                        Kembali
                    </a>
                    <a href="{{ route('barang_masuk.edit', $barangMasuk->id) }}" class="edit-btn">
                        <i class="fas fa-edit"></i>
                        Edit
                    </a>
                    <button onclick="window.print()" class="print-btn">
                        <i class="fas fa-print"></i>
                        Cetak
                    </button>
                </div>
            </div>
        </div>

        <!-- Detail Card -->
        <div class="detail-card">
            <div class="detail-title">
                <i class="fas fa-info-circle"></i>
                Informasi Transaksi
            </div>

            <div class="detail-grid">
                <!-- Barang Information -->
                <div class="detail-item">
                    <div class="detail-label">
                        <i class="fas fa-box"></i>
                        Barang
                    </div>
                    <div class="detail-value barang">
                        <div class="barang-info">
                            <div class="barang-icon">
                                <i class="fas fa-cube"></i>
                            </div>
                            <div class="barang-details">
                                <div class="barang-name">
                                    {{ $barangMasuk->barang->NamaBarang }}
                                </div>
                                <div class="barang-stok">
                                    <i class="fas fa-boxes"></i>
                                    Stok saat ini: {{ $barangMasuk->barang->Stok }} unit
                                </div>
                                <div class="barang-stok">
                                    <i class="fas fa-history"></i>
                                    Stok sebelum: {{ $barangMasuk->barang->Stok - $barangMasuk->jumlah }} unit
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Supplier Information -->
                <div class="detail-item">
                    <div class="detail-label">
                        <i class="fas fa-truck"></i>
                        Supplier
                    </div>
                    <div class="detail-value supplier">
                        <div class="supplier-info">
                            <div class="supplier-icon">
                                <i class="fas fa-user-tie"></i>
                            </div>
                            <div class="supplier-details">
                                <div class="supplier-name">
                                    {{ $barangMasuk->supplier->NamaSupplier ?? '-' }}
                                </div>
                                @if($barangMasuk->supplier)
                                <div class="supplier-contact">
                                    @if($barangMasuk->supplier->Telepon)
                                    <div class="supplier-phone">
                                        <i class="fas fa-phone"></i>
                                        {{ $barangMasuk->supplier->Telepon }}
                                    </div>
                                    @endif
                                    @if($barangMasuk->supplier->Email)
                                    <a href="mailto:{{ $barangMasuk->supplier->Email }}" class="supplier-email">
                                        <i class="fas fa-envelope"></i>
                                        {{ $barangMasuk->supplier->Email }}
                                    </a>
                                    @endif
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quantity Information -->
                <div class="detail-item">
                    <div class="detail-label">
                        <i class="fas fa-calculator"></i>
                        Jumlah Barang
                    </div>
                    <div class="detail-value jumlah">
                        <div class="quantity-badge">
                            <i class="fas fa-boxes"></i>
                            {{ $barangMasuk->jumlah }} unit
                        </div>
                        <div style="margin-top: 15px; font-size: 14px; color: var(--text);">
                            <i class="fas fa-info-circle" style="color: var(--info);"></i>
                            Penambahan stok: <strong>{{ $barangMasuk->jumlah }}</strong> unit
                        </div>
                    </div>
                </div>

                <!-- Date Information -->
                <div class="detail-item">
                    <div class="detail-label">
                        <i class="fas fa-calendar-alt"></i>
                        Tanggal Masuk
                    </div>
                    <div class="detail-value tanggal">
                        <div class="date-card">
                            <div class="date-icon">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <div class="date-label">
                                Tanggal Masuk
                            </div>
                            <div class="date-value">
                                {{ date('d M Y', strtotime($barangMasuk->tanggal_masuk)) }}
                            </div>
                            <div class="date-days">
                                @php
                                    $daysAgo = \Carbon\Carbon::parse($barangMasuk->tanggal_masuk)->diffInDays(now());
                                    if ($daysAgo == 0) {
                                        echo 'Hari ini';
                                    } elseif ($daysAgo == 1) {
                                        echo '1 hari yang lalu';
                                    } else {
                                        echo $daysAgo . ' hari yang lalu';
                                    }
                                @endphp
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Timeline Section -->
        <div class="timeline-section">
            <div class="timeline-title">
                <i class="fas fa-history"></i>
                Timeline Transaksi
            </div>
            
            <div class="timeline">
                <div class="timeline-item">
                    <div class="timeline-date">
                        {{ date('d M Y, H:i', strtotime($barangMasuk->created_at)) }}
                    </div>
                    <div class="timeline-content">
                        Transaksi dibuat di sistem
                    </div>
                </div>
                
                <div class="timeline-item">
                    <div class="timeline-date">
                        {{ date('d M Y, H:i', strtotime($barangMasuk->tanggal_masuk)) }}
                    </div>
                    <div class="timeline-content">
                        Barang diterima di gudang
                    </div>
                </div>
                
                @if($barangMasuk->created_at != $barangMasuk->updated_at)
                <div class="timeline-item">
                    <div class="timeline-date">
                        {{ date('d M Y, H:i', strtotime($barangMasuk->updated_at)) }}
                    </div>
                    <div class="timeline-content">
                        Terakhir diperbarui
                    </div>
                </div>
                @endif
                
                <div class="timeline-item">
                    <div class="timeline-date">
                        Sekarang
                    </div>
                    <div class="timeline-content">
                        Status: <span style="color: var(--success); font-weight: 700;">Selesai</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Action Cards -->
        <div class="action-cards">
            <a href="{{ route('barang_masuk.edit', $barangMasuk->id) }}" class="action-card">
                <div class="action-icon">
                    <i class="fas fa-edit"></i>
                </div>
                <div class="action-label">
                    Edit Transaksi
                </div>
                <div class="action-desc">
                    Ubah data transaksi ini
                </div>
            </a>
            
            <button onclick="duplicateTransaction()" class="action-card">
                <div class="action-icon">
                    <i class="fas fa-copy"></i>
                </div>
                <div class="action-label">
                    Duplikat
                </div>
                <div class="action-desc">
                    Buat transaksi serupa
                </div>
            </button>
            
            <button onclick="confirmDelete()" class="action-card">
                <div class="action-icon">
                    <i class="fas fa-trash"></i>
                </div>
                <div class="action-label">
                    Hapus
                </div>
                <div class="action-desc">
                    Hapus transaksi ini
                </div>
            </button>
        </div>

    </div>

</div>

<!-- JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Print functionality
        const printBtn = document.querySelector('.print-btn');
        if (printBtn) {
            printBtn.addEventListener('click', function() {
                // Custom print styling
                const printContent = document.querySelector('.detail-container').innerHTML;
                const printWindow = window.open('', '_blank');
                printWindow.document.write(`
                    <html>
                    <head>
                        <title>Detail Barang Masuk - #{{ $barangMasuk->id }}</title>
                        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
                        <style>
                            body { 
                                font-family: Arial, sans-serif; 
                                margin: 40px; 
                                color: #333; 
                            }
                            .header { 
                                display: flex; 
                                align-items: center; 
                                margin-bottom: 30px; 
                                border-bottom: 2px solid #ddd; 
                                padding-bottom: 20px; 
                            }
                            .header-icon { 
                                width: 60px; 
                                height: 60px; 
                                background: linear-gradient(135deg, #2563eb, #4f46e5); 
                                border-radius: 12px; 
                                display: flex; 
                                align-items: center; 
                                justify-content: center; 
                                font-size: 28px; 
                                color: white; 
                                margin-right: 20px; 
                            }
                            .header-title h1 { 
                                margin: 0; 
                                font-size: 24px; 
                                color: #1e293b; 
                            }
                            .header-title p { 
                                margin: 5px 0 0 0; 
                                color: #64748b; 
                            }
                            .grid { 
                                display: grid; 
                                grid-template-columns: repeat(2, 1fr); 
                                gap: 20px; 
                                margin-bottom: 30px; 
                            }
                            .card { 
                                border: 1px solid #ddd; 
                                border-radius: 12px; 
                                padding: 20px; 
                                background: #f8fafc; 
                            }
                            .card-title { 
                                font-size: 12px; 
                                font-weight: bold; 
                                color: #64748b; 
                                text-transform: uppercase; 
                                letter-spacing: 1px; 
                                margin-bottom: 10px; 
                                display: flex; 
                                align-items: center; 
                                gap: 8px; 
                            }
                            .card-value { 
                                font-size: 16px; 
                                font-weight: 600; 
                                color: #0f172a; 
                            }
                            .badge { 
                                background: #f97316; 
                                color: white; 
                                padding: 10px 15px; 
                                border-radius: 8px; 
                                font-weight: bold; 
                                display: inline-flex; 
                                align-items: center; 
                                gap: 8px; 
                                margin-top: 10px; 
                            }
                            .date-card { 
                                background: linear-gradient(135deg, #f59e0b, #f97316); 
                                color: white; 
                                padding: 20px; 
                                border-radius: 12px; 
                                text-align: center; 
                            }
                            .date-value { 
                                font-size: 24px; 
                                font-weight: bold; 
                                margin: 10px 0; 
                            }
                            .info-row { 
                                display: flex; 
                                margin-bottom: 8px; 
                            }
                            .info-label { 
                                flex: 1; 
                                font-weight: bold; 
                                color: #475569; 
                            }
                            .info-value { 
                                flex: 2; 
                                color: #0f172a; 
                            }
                            @media print {
                                body { margin: 20px; }
                                .no-print { display: none !important; }
                            }
                        </style>
                    </head>
                    <body>
                        <div class="header">
                            <div class="header-icon">
                                <i class="fas fa-eye"></i>
                            </div>
                            <div class="header-title">
                                <h1>Detail Barang Masuk</h1>
                                <p>ID: #{{ $barangMasuk->id }} | Tanggal: {{ date('d M Y', strtotime($barangMasuk->tanggal_masuk)) }}</p>
                            </div>
                        </div>
                        
                        <div class="grid">
                            <div class="card">
                                <div class="card-title">
                                    <i class="fas fa-box"></i> Barang
                                </div>
                                <div class="card-value">
                                    <strong>{{ $barangMasuk->barang->NamaBarang }}</strong><br>
                                    <small>Stok: {{ $barangMasuk->barang->Stok }} unit</small>
                                </div>
                            </div>
                            
                            <div class="card">
                                <div class="card-title">
                                    <i class="fas fa-truck"></i> Supplier
                                </div>
                                <div class="card-value">
                                    <strong>{{ $barangMasuk->supplier->NamaSupplier ?? '-' }}</strong>
                                </div>
                            </div>
                            
                            <div class="card">
                                <div class="card-title">
                                    <i class="fas fa-calculator"></i> Jumlah
                                </div>
                                <div class="card-value">
                                    <div class="badge">
                                        <i class="fas fa-boxes"></i> {{ $barangMasuk->jumlah }} unit
                                    </div>
                                </div>
                            </div>
                            
                            <div class="card">
                                <div class="card-title">
                                    <i class="fas fa-calendar-alt"></i> Tanggal Masuk
                                </div>
                                <div class="card-value">
                                    <div class="date-card">
                                        {{ date('d M Y', strtotime($barangMasuk->tanggal_masuk)) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="card">
                            <div class="card-title">
                                <i class="fas fa-info-circle"></i> Informasi Tambahan
                            </div>
                            <div style="margin-top: 15px;">
                                <div class="info-row">
                                    <div class="info-label">Dibuat:</div>
                                    <div class="info-value">{{ date('d M Y, H:i', strtotime($barangMasuk->created_at)) }}</div>
                                </div>
                                <div class="info-row">
                                    <div class="info-label">Terakhir Update:</div>
                                    <div class="info-value">{{ date('d M Y, H:i', strtotime($barangMasuk->updated_at)) }}</div>
                                </div>
                                <div class="info-row">
                                    <div class="info-label">Penambahan Stok:</div>
                                    <div class="info-value">{{ $barangMasuk->jumlah }} unit (dari {{ $barangMasuk->barang->Stok - $barangMasuk->jumlah }} menjadi {{ $barangMasuk->barang->Stok }})</div>
                                </div>
                            </div>
                        </div>
                        
                        <div style="text-align: center; margin-top: 40px; font-size: 12px; color: #64748b;">
                            <p>Dicetak pada: ${new Date().toLocaleDateString('id-ID', { 
                                day: '2-digit', 
                                month: 'long', 
                                year: 'numeric',
                                hour: '2-digit',
                                minute: '2-digit'
                            })}</p>
                        </div>
                    </body>
                    </html>
                `);
                printWindow.document.close();
                printWindow.print();
            });
        }
        
        // Duplicate transaction function
        window.duplicateTransaction = function() {
            Swal.fire({
                title: 'Duplikat Transaksi',
                text: 'Buat transaksi baru dengan data yang sama?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#2563eb',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Duplikat',
                cancelButtonText: 'Batal',
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    // Redirect to create page with prefilled data
                    const params = new URLSearchParams({
                        barang_id: '{{ $barangMasuk->barang_id }}',
                        supplier_id: '{{ $barangMasuk->supplier_id }}',
                        jumlah: '{{ $barangMasuk->jumlah }}',
                        tanggal_masuk: '{{ $barangMasuk->tanggal_masuk }}'
                    });
                    
                    window.location.href = '{{ route('barang_masuk.create') }}?' + params.toString();
                }
            });
        };
        
        // Delete confirmation
        window.confirmDelete = function() {
            Swal.fire({
                title: 'Hapus Transaksi?',
                html: `Apakah Anda yakin ingin menghapus transaksi ini?<br><br>
                       <div style="text-align: left; background: rgba(239, 68, 68, 0.1); padding: 15px; border-radius: 8px; margin: 10px 0;">
                           <div><strong>Barang:</strong> {{ $barangMasuk->barang->NamaBarang }}</div>
                           <div><strong>Jumlah:</strong> {{ $barangMasuk->jumlah }} unit</div>
                           <div><strong>Tanggal:</strong> {{ date('d M Y', strtotime($barangMasuk->tanggal_masuk)) }}</div>
                       </div>
                       <small class="text-danger"><i class="fas fa-exclamation-triangle"></i> Tindakan ini akan mengurangi stok barang!</small>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    return fetch(`{{ route('barang_masuk.destroy', $barangMasuk->id) }}`, {
                        method: 'DELETE',
                        headers: {
                            'X-CSRF-TOKEN': '{{ csrf_token() }}',
                            'Content-Type': 'application/json',
                            'Accept': 'application/json'
                        }
                    })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error(response.statusText);
                        }
                        return response.json();
                    })
                    .catch(error => {
                        Swal.showValidationMessage(
                            `Request failed: ${error}`
                        );
                    });
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire({
                        title: 'Terhapus!',
                        text: 'Transaksi berhasil dihapus.',
                        icon: 'success',
                        confirmButtonColor: '#2563eb',
                        confirmButtonText: 'OK'
                    }).then(() => {
                        window.location.href = '{{ route('barang_masuk.index') }}';
                    });
                }
            });
        };
        
        // Add hover effects to action cards
        const actionCards = document.querySelectorAll('.action-card');
        actionCards.forEach(card => {
            card.addEventListener('mouseenter', function() {
                const icon = this.querySelector('.action-icon');
                if (icon) {
                    icon.style.transform = 'scale(1.1) rotate(5deg)';
                    icon.style.transition = 'transform 0.3s ease';
                }
            });
            
            card.addEventListener('mouseleave', function() {
                const icon = this.querySelector('.action-icon');
                if (icon) {
                    icon.style.transform = 'scale(1) rotate(0)';
                }
            });
        });
        
        // Add animation to timeline items
        const timelineItems = document.querySelectorAll('.timeline-item');
        timelineItems.forEach((item, index) => {
            item.style.animationDelay = `${index * 0.2}s`;
            item.style.opacity = '0';
            item.style.transform = 'translateX(-20px)';
            item.style.animation = 'fadeInRight 0.5s ease forwards';
        });
        
        // Add keyframes for animation
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeInRight {
                from {
                    opacity: 0;
                    transform: translateX(-20px);
                }
                to {
                    opacity: 1;
                    transform: translateX(0);
                }
            }
        `;
        document.head.appendChild(style);
    });
</script>

<!-- SweetAlert2 -->
@push('css')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
@endpush

@push('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

@if(session('success'))
<script>
    Swal.fire({
        title: 'Berhasil!',
        text: '{{ session('success') }}',
        icon: 'success',
        confirmButtonColor: '#2563eb',
        confirmButtonText: 'OK',
        timer: 3000
    });
</script>
@endif
@endpush

@endsection