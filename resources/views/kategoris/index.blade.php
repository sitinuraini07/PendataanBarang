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
            --purple: #8b5cf6;
            --pink: #ec4899;
            --shadow: rgba(0,0,0,.08);
            --shadow-strong: rgba(0,0,0,.15);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --radius: 12px;
            --radius-lg: 16px;
            --gradient-primary: linear-gradient(135deg, #2563eb, #4f46e5);
            --gradient-success: linear-gradient(135deg, #16a34a, #22c55e);
            --gradient-warning: linear-gradient(135deg, #f59e0b, #f97316);
            --gradient-danger: linear-gradient(135deg, #ef4444, #dc2626);
            --gradient-purple: linear-gradient(135deg, #8b5cf6, #a855f7);
            --gradient-pink: linear-gradient(135deg, #ec4899, #d946ef);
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
            --purple: #a78bfa;
            --pink: #f472b6;
            --shadow: rgba(0,0,0,.3);
            --shadow-strong: rgba(0,0,0,.5);
            --gradient-primary: linear-gradient(135deg, #60a5fa, #818cf8);
            --gradient-success: linear-gradient(135deg, #34d399, #22c55e);
            --gradient-warning: linear-gradient(135deg, #fbbf24, #f97316);
            --gradient-danger: linear-gradient(135deg, #f87171, #dc2626);
            --gradient-purple: linear-gradient(135deg, #a78bfa, #c084fc);
            --gradient-pink: linear-gradient(135deg, #f472b6, #e879f9);
        }

        .kategori-container {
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
            background: var(--gradient-purple);
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            color: white;
            box-shadow: 0 8px 20px rgba(139, 92, 246, 0.3);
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

        /* Success Message */
        .alert-success {
            background: linear-gradient(135deg, rgba(22, 163, 74, 0.1), rgba(34, 197, 94, 0.1));
            border-left: 4px solid var(--success);
            padding: 16px 20px;
            border-radius: var(--radius);
            margin-bottom: 25px;
            font-size: 14px;
            animation: slideDown 0.3s ease;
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
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 15px;
            align-items: end;
        }

        .search-input {
            width: 100%;
            padding: 12px 16px 12px 45px;
            border: 2px solid var(--bg-secondary);
            border-radius: var(--radius);
            font-size: 14px;
            font-family: 'Nunito', sans-serif;
            transition: var(--transition);
            background: var(--bg);
            color: var(--text);
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' fill='%236b7280' viewBox='0 0 16 16'%3E%3Cpath d='M11.742 10.344a6.5 6.5 0 1 0-1.397 1.398h-.001c.03.04.062.078.098.115l3.85 3.85a1 1 0 0 0 1.415-1.414l-3.85-3.85a1.007 1.007 0 0 0-.115-.1zM12 6.5a5.5 5.5 0 1 1-11 0 5.5 5.5 0 0 1 11 0z'/%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: 16px center;
            background-size: 16px;
        }

        .search-input:focus {
            outline: none;
            border-color: var(--primary);
            background-color: var(--card);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .filter-buttons {
            display: flex;
            gap: 10px;
            align-items: center;
            height: 46px;
        }

        .search-btn {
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

        .search-btn:hover {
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

        .kategori-table {
            width: 100%;
            border-collapse: collapse;
        }

        .kategori-table thead {
            background: var(--gradient-purple);
        }

        .kategori-table th {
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

        .kategori-table th:first-child {
            border-radius: var(--radius-lg) 0 0 0;
        }

        .kategori-table th:last-child {
            border-radius: 0 var(--radius-lg) 0 0;
        }

        .kategori-table tbody tr {
            border-bottom: 1px solid var(--bg-secondary);
            transition: var(--transition);
        }

        .kategori-table tbody tr:hover {
            background: var(--bg-secondary);
        }

        .kategori-table tbody tr:last-child {
            border-bottom: none;
        }

        .kategori-table td {
            padding: 20px;
            color: var(--text);
            font-size: 14px;
            vertical-align: middle;
        }

        /* Column Specific Styling */
        .kategori-name {
            font-weight: 700;
            color: var(--title);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .kategori-icon {
            width: 40px;
            height: 40px;
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 18px;
            color: white;
            flex-shrink: 0;
        }

        /* Rotate colors for kategori icons */
        .kategori-table tbody tr:nth-child(4n+1) .kategori-icon {
            background: var(--gradient-primary);
        }
        .kategori-table tbody tr:nth-child(4n+2) .kategori-icon {
            background: var(--gradient-success);
        }
        .kategori-table tbody tr:nth-child(4n+3) .kategori-icon {
            background: var(--gradient-warning);
        }
        .kategori-table tbody tr:nth-child(4n+4) .kategori-icon {
            background: var(--gradient-danger);
        }

        .kategori-description {
            color: var(--text);
            line-height: 1.6;
            max-width: 400px;
        }

        .badge-count {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            background: var(--bg-secondary);
            color: var(--text);
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-left: 10px;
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
            background: var(--gradient-purple);
        }
        .stat-card:nth-child(2) .stat-icon {
            background: var(--gradient-primary);
        }
        .stat-card:nth-child(3) .stat-icon {
            background: var(--gradient-success);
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

        /* Responsive Design */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                align-items: flex-start;
            }
            
            .filter-form {
                grid-template-columns: 1fr;
            }
            
            .kategori-table {
                min-width: 600px;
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
        }

        @media (max-width: 480px) {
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
            
            .search-btn,
            .reset-btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>

    <div class="kategori-container">

        <!-- Header Section -->
        <div class="header-section">
            <div class="header-content">
                <div class="page-header">
                    <div class="page-icon">
                        <i class="fas fa-folder-tree"></i>
                    </div>
                    <div class="page-title">
                        <h1>Data Kategori</h1>
                        <p>Kelola kategori untuk mengorganisir barang Anda</p>
                    </div>
                </div>
                <a href="{{ route('kategoris.create') }}" class="add-btn">
                    <i class="fas fa-plus-circle"></i>
                    Tambah Kategori
                </a>
            </div>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="alert-success">
                <i class="fas fa-check-circle"></i>
                {{ session('success') }}
            </div>
        @endif

        <!-- Stats Cards (Optional) -->
        <div class="stats-cards">
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-layer-group"></i>
                </div>
                <div class="stat-number">{{ $kategoris->total() }}</div>
                <div class="stat-label">Total Kategori</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-boxes"></i>
                </div>
                <div class="stat-number">{{ $totalBarang ?? 0 }}</div>
                <div class="stat-label">Total Barang</div>
            </div>
            
            <div class="stat-card">
                <div class="stat-icon">
                    <i class="fas fa-star"></i>
                </div>
                <div class="stat-number">{{ $kategorisTerpopuler ?? 0 }}</div>
                <div class="stat-label">Kategori Terpopuler</div>
            </div>
        </div>

        <!-- Filter Section -->
        <div class="filter-section">
            <div class="filter-title">
                <i class="fas fa-filter"></i>
                Filter & Pencarian
            </div>
            <form action="{{ route('kategoris.index') }}" method="GET" class="filter-form">
                <div>
                    <input type="text"
                           name="search"
                           class="search-input"
                           placeholder="Cari nama kategori atau deskripsi..."
                           value="{{ request('search') }}">
                </div>

                <div class="filter-buttons">
                    <button type="submit" class="search-btn">
                        <i class="fas fa-search"></i>
                        Cari Kategori
                    </button>
                    <a href="{{ route('kategoris.index') }}" class="reset-btn">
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
                    Daftar Kategori
                </div>
                <div class="total-items">
                    Menampilkan {{ $kategoris->count() }} dari {{ $kategoris->total() }} kategori
                </div>
            </div>

            @if($kategoris->count() > 0)
                <div class="table-responsive">
                    <table class="kategori-table">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama Kategori</th>
                                <th>Deskripsi</th>
                                <th width="180">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($kategoris as $kategori)
                            <tr>
                                <td>{{ ($kategoris->currentPage() - 1) * $kategoris->perPage() + $loop->iteration }}</td>
                                <td>
                                    <div class="kategori-name">
                                        <div class="kategori-icon">
                                            <i class="fas fa-tag"></i>
                                        </div>
                                        <div>
                                            {{ $kategori->NamaKategori }}
                                            @if($kategori->barangs_count ?? 0)
                                                <span class="badge-count">
                                                    <i class="fas fa-box"></i>
                                                    {{ $kategori->barangs_count ?? 0 }} barang
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div class="kategori-description">
                                        {{ $kategori->Deskripsi ?: 'Tidak ada deskripsi' }}
                                    </div>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="{{ route('kategoris.edit', $kategori->KategoriID) }}" 
                                           class="action-btn edit">
                                            <i class="fas fa-edit"></i>
                                            Edit
                                        </a>
                                        <button type="button" 
                                                class="action-btn delete delete-btn"
                                                data-id="{{ $kategori->KategoriID }}"
                                                data-name="{{ $kategori->NamaKategori }}">
                                            <i class="fas fa-trash"></i>
                                            Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($kategoris->hasPages())
                    <div style="padding: 25px 30px; border-top: 1px solid var(--bg-secondary);">
                        {{ $kategoris->links('vendor.pagination.custom') }}
                    </div>
                @endif
            @else
                <!-- Empty State -->
                <div class="empty-state">
                    <div class="empty-icon">
                        <i class="fas fa-folder-open"></i>
                    </div>
                    <h3>Belum ada kategori</h3>
                    <p>Mulai dengan membuat kategori pertama untuk mengorganisir barang Anda.</p>
                    <a href="{{ route('kategoris.create') }}" class="add-btn" style="display: inline-flex;">
                        <i class="fas fa-plus-circle"></i>
                        Tambah Kategori Pertama
                    </a>
                </div>
            @endif
        </div>

    </div>

</div>

<!-- JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Delete confirmation
        const deleteButtons = document.querySelectorAll('.delete-btn');
        deleteButtons.forEach(button => {
            button.addEventListener('click', function() {
                const kategoriId = this.getAttribute('data-id');
                const kategoriName = this.getAttribute('data-name');
                
                Swal.fire({
                    title: 'Hapus Kategori?',
                    html: `Apakah Anda yakin ingin menghapus kategori <strong>"${kategoriName}"</strong>?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Create delete form
                        const form = document.createElement('form');
                        form.method = 'POST';
                        form.action = `{{ url('kategoris') }}/${kategoriId}`;
                        form.style.display = 'none';
                        
                        const csrfInput = document.createElement('input');
                        csrfInput.type = 'hidden';
                        csrfInput.name = '_token';
                        csrfInput.value = '{{ csrf_token() }}';
                        
                        const methodInput = document.createElement('input');
                        methodInput.type = 'hidden';
                        methodInput.name = '_method';
                        methodInput.value = 'DELETE';
                        
                        form.appendChild(csrfInput);
                        form.appendChild(methodInput);
                        document.body.appendChild(form);
                        form.submit();
                    }
                });
            });
        });

        // Real-time search
        const searchInput = document.querySelector('.search-input');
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

        // Hover effects for category rows
        const categoryRows = document.querySelectorAll('.kategori-table tbody tr');
        categoryRows.forEach(row => {
            row.addEventListener('mouseenter', function() {
                const icon = this.querySelector('.kategori-icon');
                if (icon) {
                    icon.style.transform = 'scale(1.1)';
                    icon.style.transition = 'transform 0.3s ease';
                }
            });
            
            row.addEventListener('mouseleave', function() {
                const icon = this.querySelector('.kategori-icon');
                if (icon) {
                    icon.style.transform = 'scale(1)';
                }
            });
        });

        // Add animation to stats cards
        const statCards = document.querySelectorAll('.stat-card');
        statCards.forEach((card, index) => {
            card.style.animationDelay = `${index * 0.1}s`;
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
        background: var(--primary);
        color: white;
        transform: translateY(-2px);
    }

    .page-item.active .page-link {
        background: var(--gradient-primary);
        color: white;
    }

    .page-item.disabled .page-link {
        opacity: 0.5;
        cursor: not-allowed;
        transform: none;
    }
</style>

<!-- SweetAlert2 -->
@push('css')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
@endpush

@push('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush

@endsection