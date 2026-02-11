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

        .data-barang-container {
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
            background: var(--gradient-primary);
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: white;
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.3);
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
            background: var(--gradient-success);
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
            box-shadow: 0 8px 20px rgba(22, 163, 74, 0.2);
        }

        .add-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(22, 163, 74, 0.3);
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
            color: var(--primary);
        }

        .filter-form {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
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

        .form-control {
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

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .filter-buttons {
            display: flex;
            gap: 10px;
            align-items: center;
            height: 46px;
        }

        .filter-btn {
            background: var(--gradient-primary);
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

        .filter-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.2);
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

        /* Alert Messages */
        .alert-message {
            padding: 16px 20px;
            border-radius: var(--radius);
            margin-bottom: 25px;
            font-size: 14px;
            animation: slideDown 0.3s ease;
            border-left: 4px solid transparent;
            display: flex;
            align-items: center;
            gap: 12px;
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

        .alert-danger {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(220, 38, 38, 0.1));
            border-left-color: var(--danger);
            color: var(--text);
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
            color: var(--primary);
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

        .data-table {
            width: 100%;
            border-collapse: collapse;
        }

        .data-table thead {
            background: var(--gradient-primary);
        }

        .data-table th {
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

        .data-table th:first-child {
            border-radius: var(--radius-lg) 0 0 0;
        }

        .data-table th:last-child {
            border-radius: 0 var(--radius-lg) 0 0;
        }

        .data-table tbody tr {
            border-bottom: 1px solid var(--bg-secondary);
            transition: var(--transition);
        }

        .data-table tbody tr:hover {
            background: var(--bg-secondary);
        }

        .data-table tbody tr:last-child {
            border-bottom: none;
        }

        .data-table td {
            padding: 20px;
            color: var(--text);
            font-size: 14px;
            vertical-align: middle;
        }

        /* Column Specific Styling */
        .product-name {
            font-weight: 700;
            color: var(--title);
        }

        .product-price {
            font-weight: 700;
            color: var(--success);
        }

        .product-stock {
            font-weight: 700;
        }

        .product-stock.low {
            color: var(--danger);
        }

        .product-stock.medium {
            color: var(--warning);
        }

        .product-stock.high {
            color: var(--success);
        }

        /* Image Styling */
        .product-image {
            width: 60px;
            height: 60px;
            border-radius: var(--radius);
            object-fit: cover;
            border: 2px solid var(--bg-secondary);
            box-shadow: 0 4px 8px var(--shadow);
            transition: var(--transition);
        }

        .product-image:hover {
            transform: scale(2);
            z-index: 10;
            position: relative;
        }

        .image-placeholder {
            width: 60px;
            height: 60px;
            border-radius: var(--radius);
            background: var(--bg-secondary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text);
            opacity: 0.6;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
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
        }

        .action-btn.detail {
            background: var(--gradient-info);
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

        /* Empty State */
        .empty-state {
            padding: 60px 20px;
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
        }

        /* Pagination */
        .pagination-section {
            padding: 25px 30px;
            border-top: 1px solid var(--bg-secondary);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .pagination-info {
            font-size: 14px;
            color: var(--text);
            opacity: 0.8;
        }

        .pagination-links {
            display: flex;
            gap: 8px;
        }

        .page-link {
            padding: 8px 16px;
            border-radius: var(--radius);
            background: var(--bg-secondary);
            color: var(--text);
            text-decoration: none;
            font-weight: 600;
            transition: var(--transition);
        }

        .page-link:hover {
            background: var(--primary);
            color: white;
        }

        .page-link.active {
            background: var(--gradient-primary);
            color: white;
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
            
            .data-table {
                min-width: 800px;
            }
            
            .action-buttons {
                flex-direction: column;
            }
            
            .action-btn {
                width: 100%;
                justify-content: center;
            }
        }

        @media (max-width: 576px) {
            .header-section,
            .filter-section,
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
        }
    </style>

    <div class="data-barang-container">

        <!-- Header Section -->
        <div class="header-section">
            <div class="header-content">
                <div class="page-header">
                    <div class="page-icon">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="page-title">
                        <h1>Data Barang</h1>
                        <p>Kelola informasi dan stok barang Anda</p>
                    </div>
                </div>
                <a href="{{ route('barangs.create') }}" class="add-btn">
                    <i class="fas fa-plus-circle"></i>
                    Tambah Barang
                </a>
            </div>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="alert-message alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="alert-message alert-danger">
                <i class="fas fa-exclamation-circle"></i>
                {{ session('error') }}
            </div>
        @endif

        <!-- Filter Section -->
        <div class="filter-section">
            <div class="filter-title">
                <i class="fas fa-filter"></i>
                Filter Data
            </div>
            <form method="GET" class="filter-form">
                <div class="form-group">
                    <label class="form-label">Cari Barang</label>
                    <input type="text"
                           name="search"
                           class="form-control"
                           placeholder="Masukkan nama barang..."
                           value="{{ request('search') }}">
                </div>

                <div class="form-group">
                    <label class="form-label">Kategori</label>
                    <select name="kategori" class="form-control">
                        <option value="">-- Semua Kategori --</option>
                        @foreach ($kategoris as $kat)
                            <option value="{{ $kat->id }}"
                                {{ request('kategori') == $kat->id ? 'selected' : '' }}>
                                {{ $kat->NamaKategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Status Stok</label>
                    <select name="stok_status" class="form-control">
                        <option value="">-- Semua Status --</option>
                        <option value="low" {{ request('stok_status') == 'low' ? 'selected' : '' }}>Stok Rendah</option>
                        <option value="medium" {{ request('stok_status') == 'medium' ? 'selected' : '' }}>Stok Sedang</option>
                        <option value="high" {{ request('stok_status') == 'high' ? 'selected' : '' }}>Stok Tinggi</option>
                    </select>
                </div>

                <div class="filter-buttons">
                    <button type="submit" class="filter-btn">
                        <i class="fas fa-filter"></i>
                        Terapkan Filter
                    </button>
                    <a href="{{ route('barangs.index') }}" class="reset-btn">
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
                    Daftar Barang
                </div>
                <div class="total-items">
                    Total: {{ $barangs->total() }} barang
                </div>
            </div>

            @if($barangs->count() > 0)
                <div class="table-responsive">
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Barang</th>
                                <th>Harga</th>
                                <th>Stok</th>
                                <th>Foto</th>
                                <th width="200">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($barangs as $barang)
                            <tr>
                                <td>{{ ($barangs->currentPage() - 1) * $barangs->perPage() + $loop->iteration }}</td>
                                <td class="product-name">{{ $barang->NamaBarang }}</td>
                                <td class="product-price">Rp {{ number_format($barang->Harga, 0, ',', '.') }}</td>
                                <td>
                                    @php
                                        $stockClass = '';
                                        if ($barang->Stok <= 10) {
                                            $stockClass = 'low';
                                        } elseif ($barang->Stok <= 30) {
                                            $stockClass = 'medium';
                                        } else {
                                            $stockClass = 'high';
                                        }
                                    @endphp
                                    <span class="product-stock {{ $stockClass }}">
                                        {{ $barang->Stok }} pcs
                                    </span>
                                </td>
                                <td>
                                    @if($barang->Foto)
                                        <img src="{{ asset('storage/'.$barang->Foto) }}"
                                             alt="{{ $barang->NamaBarang }}"
                                             class="product-image">
                                    @else
                                        <div class="image-placeholder">
                                            <i class="fas fa-image"></i>
                                        </div>
                                    @endif
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('barangs.show', $barang->id) }}" class="action-btn detail">
                                            <i class="fas fa-eye"></i>
                                            Detail
                                        </a>
                                        <a href="{{ route('barangs.edit', $barang->id) }}" class="action-btn edit">
                                            <i class="fas fa-edit"></i>
                                            Edit
                                        </a>
                                        <form action="{{ route('barangs.destroy', $barang->id) }}"
                                              method="POST"
                                              class="delete-form">
                                            @csrf
                                            @method('DELETE')
                                            <button type="button" class="action-btn delete delete-btn">
                                                <i class="fas fa-trash"></i>
                                                Hapus
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($barangs->hasPages())
                    <div class="pagination-section">
                        <div class="pagination-info">
                            Menampilkan {{ $barangs->firstItem() }} - {{ $barangs->lastItem() }} dari {{ $barangs->total() }} barang
                        </div>
                        <div class="pagination-links">
                            @if($barangs->onFirstPage())
                                <span class="page-link disabled">« Sebelumnya</span>
                            @else
                                <a href="{{ $barangs->previousPageUrl() }}" class="page-link">« Sebelumnya</a>
                            @endif

                            @foreach(range(1, $barangs->lastPage()) as $page)
                                @if($page == $barangs->currentPage())
                                    <span class="page-link active">{{ $page }}</span>
                                @else
                                    <a href="{{ $barangs->url($page) }}" class="page-link">{{ $page }}</a>
                                @endif
                            @endforeach

                            @if($barangs->hasMorePages())
                                <a href="{{ $barangs->nextPageUrl() }}" class="page-link">Selanjutnya »</a>
                            @else
                                <span class="page-link disabled">Selanjutnya »</span>
                            @endif
                        </div>
                    </div>
                @endif
            @else
                <!-- Empty State -->
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-box-open"></i>
                    </div>
                    <h3>Tidak ada data barang</h3>
                    <p>Belum ada barang yang ditambahkan. Mulai dengan menambahkan barang baru.</p>
                    <a href="{{ route('barangs.create') }}" class="add-btn" style="display: inline-flex;">
                        <i class="fas fa-plus-circle"></i>
                        Tambah Barang Pertama
                    </a>
                </div>
            @endif
        </div>

    </div>

</div>

<!-- JavaScript for Delete Confirmation -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Delete confirmation
        const deleteButtons = document.querySelectorAll('.delete-btn');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function(e) {
                e.preventDefault();
                
                const form = this.closest('.delete-form');
                const productName = this.closest('tr').querySelector('.product-name').textContent;
                
                Swal.fire({
                    title: 'Konfirmasi Hapus',
                    html: `Apakah Anda yakin ingin menghapus <strong>${productName}</strong>?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.submit();
                    }
                });
            });
        });

        // Image zoom on hover
        const productImages = document.querySelectorAll('.product-image');
        productImages.forEach(img => {
            img.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(2)';
                this.style.zIndex = '10';
                this.style.position = 'relative';
            });
            
            img.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1)';
                this.style.zIndex = '1';
            });
        });

        // Real-time search (optional)
        const searchInput = document.querySelector('input[name="search"]');
        if (searchInput) {
            let searchTimeout;
            searchInput.addEventListener('input', function() {
                clearTimeout(searchTimeout);
                searchTimeout = setTimeout(() => {
                    this.closest('form').submit();
                }, 500);
            });
        }

        // Add loading state to filter button
        const filterBtn = document.querySelector('.filter-btn');
        if (filterBtn) {
            filterBtn.addEventListener('click', function() {
                this.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
                this.disabled = true;
            });
        }

        // Stock status color coding
        const stockElements = document.querySelectorAll('.product-stock');
        stockElements.forEach(stock => {
            if (stock.classList.contains('low')) {
                stock.innerHTML = '<i class="fas fa-exclamation-circle"></i> ' + stock.textContent;
            } else if (stock.classList.contains('high')) {
                stock.innerHTML = '<i class="fas fa-check-circle"></i> ' + stock.textContent;
            }
        });
    });
</script>

<!-- SweetAlert2 for better alerts -->
@push('css')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
@endpush

@push('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush

@endsection