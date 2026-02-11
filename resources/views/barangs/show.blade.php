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
            --gradient-info: linear-gradient(135deg, #06b6d4, #0ea5e9);
            --gradient-success: linear-gradient(135deg, #16a34a, #22c55e);
            --gradient-warning: linear-gradient(135deg, #f59e0b, #f97316);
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
            --gradient-info: linear-gradient(135deg, #22d3ee, #0ea5e9);
            --gradient-success: linear-gradient(135deg, #34d399, #22c55e);
            --gradient-warning: linear-gradient(135deg, #fbbf24, #f97316);
        }

        .detail-barang-container {
            animation: fadeSlide 0.8s ease forwards;
            opacity: 0;
            max-width: 1000px;
            margin: 0 auto;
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
        .detail-header {
            background: var(--card);
            border-radius: var(--radius-lg);
            padding: 30px;
            margin-bottom: 30px;
            box-shadow: 0 10px 30px var(--shadow);
            border: 1px solid var(--bg-secondary);
        }

        .header-content {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .header-icon {
            width: 70px;
            height: 70px;
            background: var(--gradient-info);
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            color: white;
            box-shadow: 0 8px 20px rgba(6, 182, 212, 0.3);
        }

        .header-text h1 {
            font-size: 28px;
            font-weight: 800;
            color: var(--title);
            margin-bottom: 5px;
        }

        .header-text p {
            color: var(--text);
            opacity: 0.8;
            margin: 0;
            font-size: 14px;
        }

        .header-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--bg-secondary);
            padding: 8px 16px;
            border-radius: var(--radius);
            font-size: 13px;
            color: var(--text);
            margin-top: 10px;
        }

        .header-badge i {
            color: var(--primary);
        }

        /* Main Content Grid */
        .content-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 30px;
        }

        @media (max-width: 992px) {
            .content-grid {
                grid-template-columns: 1fr;
            }
        }

        /* Info Card */
        .info-card {
            background: var(--card);
            border-radius: var(--radius-lg);
            padding: 30px;
            box-shadow: 0 10px 30px var(--shadow);
            border: 1px solid var(--bg-secondary);
        }

        .card-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--title);
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--bg-secondary);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .card-title i {
            width: 40px;
            height: 40px;
            background: var(--gradient-primary);
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
        }

        /* Detail Items */
        .detail-item {
            margin-bottom: 20px;
            padding-bottom: 20px;
            border-bottom: 1px solid var(--bg-secondary);
        }

        .detail-item:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .detail-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: var(--text);
            opacity: 0.7;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .detail-value {
            font-size: 16px;
            color: var(--title);
            font-weight: 600;
            line-height: 1.5;
        }

        /* Special Styling for Values */
        .product-name {
            font-size: 22px;
            font-weight: 800;
            color: var(--title);
            line-height: 1.3;
        }

        .product-price {
            font-size: 24px;
            font-weight: 800;
            color: var(--success);
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .product-price::before {
            content: 'Rp';
            font-size: 16px;
            opacity: 0.8;
        }

        .product-stock {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 16px;
            border-radius: var(--radius);
            font-weight: 700;
            font-size: 16px;
        }

        @php
            $stockClass = '';
            $stockIcon = '';
            if ($barang->Stok <= 10) {
                $stockClass = 'danger';
                $stockIcon = 'exclamation-circle';
            } elseif ($barang->Stok <= 30) {
                $stockClass = 'warning';
                $stockIcon = 'info-circle';
            } else {
                $stockClass = 'success';
                $stockIcon = 'check-circle';
            }
        @endphp

        .product-stock.{{ $stockClass }} {
            background: linear-gradient(135deg, 
                var(--{{ $stockClass }}), 
                color-mix(in srgb, var(--{{ $stockClass }}) 80%, transparent)
            );
            color: white;
        }

        .product-description {
            line-height: 1.8;
            color: var(--text);
            background: var(--bg);
            padding: 20px;
            border-radius: var(--radius);
            border-left: 4px solid var(--primary);
            font-size: 15px;
        }

        /* Photo Card */
        .photo-card {
            background: var(--card);
            border-radius: var(--radius-lg);
            padding: 30px;
            box-shadow: 0 10px 30px var(--shadow);
            border: 1px solid var(--bg-secondary);
            text-align: center;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
        }

        .photo-container {
            position: relative;
            margin-bottom: 25px;
        }

        .product-photo {
            width: 100%;
            max-width: 400px;
            height: 300px;
            border-radius: var(--radius);
            object-fit: cover;
            border: 5px solid var(--bg-secondary);
            box-shadow: 0 15px 35px var(--shadow-strong);
            transition: var(--transition);
            cursor: zoom-in;
        }

        .product-photo:hover {
            transform: scale(1.02);
            box-shadow: 0 20px 40px var(--shadow-strong);
        }

        .photo-placeholder-large {
            width: 300px;
            height: 300px;
            background: var(--gradient-primary);
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 72px;
            font-weight: 700;
            margin-bottom: 25px;
            border: 5px solid var(--bg-secondary);
            opacity: 0.8;
        }

        .photo-actions {
            display: flex;
            gap: 10px;
            margin-top: 20px;
            flex-wrap: wrap;
            justify-content: center;
        }

        .photo-action-btn {
            padding: 10px 20px;
            border-radius: var(--radius);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
        }

        .photo-action-btn.fullscreen {
            background: var(--gradient-primary);
            color: white;
        }

        .photo-action-btn.fullscreen:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.2);
        }

        .photo-action-btn.download {
            background: var(--bg-secondary);
            color: var(--text);
        }

        .photo-action-btn.download:hover {
            background: var(--bg);
            transform: translateY(-2px);
        }

        /* Additional Info Card */
        .additional-info-card {
            background: var(--card);
            border-radius: var(--radius-lg);
            padding: 30px;
            box-shadow: 0 10px 30px var(--shadow);
            border: 1px solid var(--bg-secondary);
            margin-bottom: 30px;
        }

        .info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
        }

        .info-item {
            background: var(--bg);
            padding: 20px;
            border-radius: var(--radius);
            border-left: 4px solid var(--primary);
        }

        .info-item-label {
            font-size: 13px;
            color: var(--text);
            opacity: 0.7;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .info-item-value {
            font-size: 16px;
            font-weight: 700;
            color: var(--title);
        }

        /* Action Buttons */
        .action-buttons {
            background: var(--card);
            border-radius: var(--radius-lg);
            padding: 30px;
            box-shadow: 0 10px 30px var(--shadow);
            border: 1px solid var(--bg-secondary);
        }

        .action-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--title);
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--bg-secondary);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .action-title i {
            color: var(--primary);
        }

        .buttons-grid {
            display: flex;
            gap: 15px;
            flex-wrap: wrap;
        }

        @media (max-width: 576px) {
            .buttons-grid {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
                justify-content: center;
            }
        }

        .btn {
            padding: 14px 28px;
            border-radius: var(--radius);
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
            border: none;
            font-family: 'Nunito', sans-serif;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            text-decoration: none;
            flex: 1;
            min-width: 150px;
        }

        .btn-secondary {
            background: var(--bg-secondary);
            color: var(--text);
        }

        .btn-secondary:hover {
            background: var(--bg);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px var(--shadow);
        }

        .btn-warning {
            background: var(--gradient-warning);
            color: white;
            box-shadow: 0 8px 20px rgba(245, 158, 11, 0.2);
        }

        .btn-warning:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(245, 158, 11, 0.3);
        }

        .btn-danger {
            background: var(--gradient-danger);
            color: white;
            box-shadow: 0 8px 20px rgba(239, 68, 68, 0.2);
        }

        .btn-danger:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(239, 68, 68, 0.3);
        }

        /* Modal for Fullscreen Photo */
        .photo-modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.9);
            z-index: 10000;
            justify-content: center;
            align-items: center;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .modal-content {
            max-width: 90%;
            max-height: 90%;
            position: relative;
        }

        .modal-photo {
            max-width: 100%;
            max-height: 90vh;
            border-radius: var(--radius);
            box-shadow: 0 20px 60px rgba(0, 0, 0, 0.5);
        }

        .close-modal {
            position: absolute;
            top: -40px;
            right: 0;
            background: var(--gradient-danger);
            color: white;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            cursor: pointer;
            border: none;
            transition: var(--transition);
        }

        .close-modal:hover {
            transform: rotate(90deg);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .detail-header {
                padding: 20px;
            }
            
            .header-content {
                flex-direction: column;
                text-align: center;
            }
            
            .header-text h1 {
                font-size: 24px;
            }
            
            .info-card,
            .photo-card,
            .additional-info-card,
            .action-buttons {
                padding: 20px;
            }
        }

        @media (max-width: 480px) {
            .header-text h1 {
                font-size: 20px;
            }
            
            .product-name {
                font-size: 18px;
            }
            
            .product-price {
                font-size: 20px;
            }
            
            .btn {
                padding: 12px 20px;
                font-size: 14px;
            }
        }
    </style>

    <div class="detail-barang-container">

        <!-- Header Section -->
        <div class="detail-header">
            <div class="header-content">
                <div class="header-icon">
                    <i class="fas fa-box-open"></i>
                </div>
                <div class="header-text">
                    <h1>Detail Barang</h1>
                    <p>Informasi lengkap tentang barang "{{ $barang->NamaBarang }}"</p>
                    
                    <div class="header-badge">
                        <i class="fas fa-calendar-alt"></i>
                        <span>Ditambahkan: {{ $barang->created_at->format('d M Y') }}</span>
                    </div>
                    <div class="header-badge">
                        <i class="fas fa-history"></i>
                        <span>Terakhir diubah: {{ $barang->updated_at->format('d M Y H:i') }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main Content Grid -->
        <div class="content-grid">
            <!-- Left Column - Product Information -->
            <div class="info-card">
                <h3 class="card-title">
                    <i class="fas fa-info-circle"></i>
                    Informasi Barang
                </h3>

                <div class="detail-item">
                    <span class="detail-label">Nama Barang</span>
                    <div class="detail-value product-name">{{ $barang->NamaBarang }}</div>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Kategori</span>
                    <div class="detail-value">
                        <span class="badge" style="
                            background: var(--gradient-primary);
                            color: white;
                            padding: 6px 12px;
                            border-radius: var(--radius);
                            font-weight: 600;
                        ">
                            <i class="fas fa-tag"></i>
                            {{ $barang->kategori->NamaKategori ?? 'Tidak ada kategori' }}
                        </span>
                    </div>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Harga</span>
                    <div class="detail-value product-price">{{ number_format($barang->Harga, 0, ',', '.') }}</div>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Stok Tersedia</span>
                    <div class="detail-value">
                        <span class="product-stock {{ $stockClass }}">
                            <i class="fas fa-{{ $stockIcon }}"></i>
                            {{ $barang->Stok }} unit
                        </span>
                        <div style="margin-top: 8px; font-size: 13px; color: var(--text); opacity: 0.8;">
                            @if($barang->Stok <= 10)
                                <i class="fas fa-exclamation-triangle"></i>
                                Stok kritis - perlu segera diisi ulang
                            @elseif($barang->Stok <= 30)
                                <i class="fas fa-info-circle"></i>
                                Stok menipis - pertimbangkan untuk menambah
                            @else
                                <i class="fas fa-check-circle"></i>
                                Stok aman
                            @endif
                        </div>
                    </div>
                </div>

                <div class="detail-item">
                    <span class="detail-label">Deskripsi</span>
                    <div class="product-description">
                        {{ $barang->Deskripsi }}
                    </div>
                </div>
            </div>

            <!-- Right Column - Product Photo -->
            <div class="photo-card">
                @if($barang->Foto)
                    <div class="photo-container">
                        <img src="{{ asset('storage/'.$barang->Foto) }}" 
                             alt="{{ $barang->NamaBarang }}"
                             class="product-photo"
                             id="product-photo">
                    </div>
                    
                    <div class="photo-actions">
                        <button class="photo-action-btn fullscreen" id="fullscreen-btn">
                            <i class="fas fa-expand"></i>
                            Tampilkan Besar
                        </button>
                        <a href="{{ asset('storage/'.$barang->Foto) }}" 
                           download="{{ $barang->NamaBarang }}.jpg" 
                           class="photo-action-btn download">
                            <i class="fas fa-download"></i>
                            Unduh Foto
                        </a>
                    </div>
                @else
                    <div class="photo-placeholder-large">
                        <i class="fas fa-image"></i>
                    </div>
                    <p style="color: var(--text); opacity: 0.8; text-align: center;">
                        <i class="fas fa-info-circle"></i>
                        Barang ini belum memiliki foto
                    </p>
                @endif
            </div>
        </div>

        <!-- Additional Information -->
        <div class="additional-info-card">
            <h3 class="card-title">
                <i class="fas fa-chart-line"></i>
                Informasi Tambahan
            </h3>
            
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-item-label">
                        <i class="fas fa-hashtag"></i>
                        ID Barang
                    </div>
                    <div class="info-item-value">#{{ str_pad($barang->id, 6, '0', STR_PAD_LEFT) }}</div>
                </div>
                
                <div class="info-item">
                    <div class="info-item-label">
                        <i class="fas fa-calendar-plus"></i>
                        Tanggal Ditambahkan
                    </div>
                    <div class="info-item-value">{{ $barang->created_at->format('d F Y') }}</div>
                </div>
                
                <div class="info-item">
                    <div class="info-item-label">
                        <i class="fas fa-clock"></i>
                        Waktu Ditambahkan
                    </div>
                    <div class="info-item-value">{{ $barang->created_at->format('H:i') }} WIB</div>
                </div>
                
                <div class="info-item">
                    <div class="info-item-label">
                        <i class="fas fa-history"></i>
                        Terakhir Diperbarui
                    </div>
                    <div class="info-item-value">{{ $barang->updated_at->diffForHumans() }}</div>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="action-buttons">
            <h3 class="action-title">
                <i class="fas fa-cogs"></i>
                Aksi
            </h3>
            
            <div class="buttons-grid">
                <a href="{{ route('barangs.index') }}" class="btn btn-secondary">
                    <i class="fas fa-arrow-left"></i>
                    Kembali ke Daftar
                </a>
                
                <a href="{{ route('barangs.edit', $barang->id) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i>
                    Edit Barang
                </a>
                
                <button type="button" class="btn btn-danger" id="delete-btn">
                    <i class="fas fa-trash"></i>
                    Hapus Barang
                </button>
            </div>
        </div>

    </div>

    <!-- Photo Modal -->
    @if($barang->Foto)
        <div class="photo-modal" id="photo-modal">
            <div class="modal-content">
                <button class="close-modal" id="close-modal">
                    <i class="fas fa-times"></i>
                </button>
                <img src="{{ asset('storage/'.$barang->Foto) }}" 
                     alt="{{ $barang->NamaBarang }}"
                     class="modal-photo">
            </div>
        </div>
    @endif

</div>

<!-- JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Fullscreen photo modal
        const productPhoto = document.getElementById('product-photo');
        const fullscreenBtn = document.getElementById('fullscreen-btn');
        const photoModal = document.getElementById('photo-modal');
        const closeModal = document.getElementById('close-modal');
        
        if (productPhoto && fullscreenBtn && photoModal && closeModal) {
            // Open modal on button click
            fullscreenBtn.addEventListener('click', function() {
                photoModal.style.display = 'flex';
                document.body.style.overflow = 'hidden';
            });
            
            // Open modal on photo click
            productPhoto.addEventListener('click', function() {
                photoModal.style.display = 'flex';
                document.body.style.overflow = 'hidden';
            });
            
            // Close modal
            closeModal.addEventListener('click', function() {
                photoModal.style.display = 'none';
                document.body.style.overflow = 'auto';
            });
            
            // Close modal on ESC key
            document.addEventListener('keydown', function(e) {
                if (e.key === 'Escape' && photoModal.style.display === 'flex') {
                    photoModal.style.display = 'none';
                    document.body.style.overflow = 'auto';
                }
            });
            
            // Close modal on background click
            photoModal.addEventListener('click', function(e) {
                if (e.target === photoModal) {
                    photoModal.style.display = 'none';
                    document.body.style.overflow = 'auto';
                }
            });
        }
        
        // Delete confirmation
        const deleteBtn = document.getElementById('delete-btn');
        if (deleteBtn) {
            deleteBtn.addEventListener('click', function() {
                Swal.fire({
                    title: 'Hapus Barang?',
                    html: `Apakah Anda yakin ingin menghapus <strong>"{{ $barang->NamaBarang }}"</strong>?<br><br>
                          <div style="text-align: left; margin: 15px 0; padding: 15px; background: var(--bg-secondary); border-radius: var(--radius);">
                              <div><strong>Detail:</strong></div>
                              <div>• Harga: Rp {{ number_format($barang->Harga, 0, ',', '.') }}</div>
                              <div>• Stok: {{ $barang->Stok }} unit</div>
                          </div>
                          <small style="color: var(--danger);">Tindakan ini tidak dapat dibatalkan!</small>`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ef4444',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    width: '500px'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Create delete form
                        const deleteForm = document.createElement('form');
                        deleteForm.method = 'POST';
                        deleteForm.action = '{{ route("barangs.destroy", $barang->id) }}';
                        deleteForm.style.display = 'none';
                        
                        const csrfInput = document.createElement('input');
                        csrfInput.type = 'hidden';
                        csrfInput.name = '_token';
                        csrfInput.value = '{{ csrf_token() }}';
                        
                        const methodInput = document.createElement('input');
                        methodInput.type = 'hidden';
                        methodInput.name = '_method';
                        methodInput.value = 'DELETE';
                        
                        deleteForm.appendChild(csrfInput);
                        deleteForm.appendChild(methodInput);
                        document.body.appendChild(deleteForm);
                        deleteForm.submit();
                    }
                });
            });
        }
        
        // Stock status animation
        const stockElement = document.querySelector('.product-stock');
        if (stockElement) {
            // Add pulse animation for low stock
            if (stockElement.classList.contains('danger')) {
                setInterval(() => {
                    stockElement.style.transform = 'scale(1.05)';
                    setTimeout(() => {
                        stockElement.style.transform = 'scale(1)';
                    }, 300);
                }, 2000);
            }
        }
        
        // Hover effects for product photo
        if (productPhoto) {
            productPhoto.addEventListener('mouseenter', function() {
                this.style.transform = 'scale(1.02)';
                this.style.boxShadow = '0 20px 40px var(--shadow-strong)';
            });
            
            productPhoto.addEventListener('mouseleave', function() {
                this.style.transform = 'scale(1)';
                this.style.boxShadow = '0 15px 35px var(--shadow-strong)';
            });
        }
        
        // Format price on load
        const priceElement = document.querySelector('.product-price');
        if (priceElement) {
            const price = parseFloat('{{ $barang->Harga }}');
            const formattedPrice = price.toLocaleString('id-ID');
            priceElement.textContent = formattedPrice;
        }
    });
</script>

<!-- SweetAlert2 -->
@push('css')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
@endpush

@push('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush

@endsection