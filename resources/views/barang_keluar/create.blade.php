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
            --gradient-danger: linear-gradient(135deg, #f87171, #dc2626);
            --gradient-orange: linear-gradient(135deg, #3b53e0, #321fd8);
            --gradient-red: linear-gradient(135deg, #f87171, #dc2626);
        }

        .create-container {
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

        /* Back Button */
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

        /* Form Section */
        .form-section {
            background: var(--card);
            border-radius: var(--radius-lg);
            padding: 30px;
            box-shadow: 0 10px 30px var(--shadow);
            border: 1px solid var(--bg-secondary);
        }

        .form-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--title);
            margin-bottom: 25px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .form-title i {
            color: var(--danger);
        }

        /* Form Styling */
        .create-form {
            max-width: 800px;
        }

        .form-row {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
        }

        .form-group {
            margin-bottom: 0;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 700;
            color: var(--title);
            margin-bottom: 12px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .form-label i {
            color: var(--danger);
            font-size: 16px;
        }

        .form-control, .form-select {
            width: 100%;
            padding: 14px 16px;
            border: 2px solid var(--bg-secondary);
            border-radius: var(--radius);
            font-size: 15px;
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

        .form-control.error, .form-select.error {
            border-color: var(--danger);
            box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.1);
        }

        .error-message {
            color: var(--danger);
            font-size: 13px;
            margin-top: 8px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .form-note {
            font-size: 13px;
            color: var(--text);
            opacity: 0.8;
            margin-top: 8px;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        /* Form Buttons */
        .form-buttons {
            display: flex;
            gap: 15px;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid var(--bg-secondary);
        }

        .submit-btn {
            background: var(--gradient-danger);
            color: white;
            border: none;
            padding: 16px 32px;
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

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(239, 68, 68, 0.3);
        }

        .submit-btn i {
            font-size: 18px;
        }

        .cancel-btn {
            background: var(--bg-secondary);
            color: var(--text);
            border: none;
            padding: 16px 32px;
            border-radius: var(--radius);
            font-size: 16px;
            font-weight: 700;
            cursor: pointer;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
        }

        .cancel-btn:hover {
            background: var(--bg);
            transform: translateY(-3px);
            box-shadow: 0 8px 20px var(--shadow);
        }

        /* Barang Preview */
        .preview-card {
            background: var(--bg-secondary);
            border-radius: var(--radius);
            padding: 20px;
            margin-bottom: 20px;
            display: none;
        }

        .preview-card.visible {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(-10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .preview-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--title);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .preview-title i {
            color: var(--info);
        }

        .preview-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        .preview-item {
            padding: 12px;
            background: var(--card);
            border-radius: var(--radius);
            border: 1px solid var(--bg);
        }

        .preview-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text);
            opacity: 0.8;
            margin-bottom: 5px;
        }

        .preview-value {
            font-size: 14px;
            font-weight: 600;
            color: var(--title);
        }

        .stok-warning {
            color: var(--danger);
            font-weight: 700;
        }

        .stok-info {
            color: var(--success);
            font-weight: 700;
        }

        /* Error Alert */
        .error-alert {
            background: rgba(239, 68, 68, 0.1);
            border: 1px solid rgba(239, 68, 68, 0.2);
            color: var(--danger);
            padding: 15px 20px;
            border-radius: var(--radius);
            margin-bottom: 30px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .error-alert i {
            font-size: 20px;
            margin-top: 2px;
        }

        .error-list {
            margin: 0;
            padding-left: 20px;
        }

        .error-list li {
            margin-bottom: 5px;
        }

        /* Required Indicator */
        .required:after {
            content: ' *';
            color: var(--danger);
        }

        /* Loading State */
        .submit-btn.loading {
            position: relative;
            pointer-events: none;
            opacity: 0.8;
        }

        .submit-btn.loading:after {
            content: '';
            position: absolute;
            width: 20px;
            height: 20px;
            border: 2px solid white;
            border-radius: 50%;
            border-top-color: transparent;
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            to { transform: rotate(360deg); }
        }

        /* Date Picker Custom */
        .date-input-group {
            position: relative;
        }

        .date-input-group i {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text);
            opacity: 0.6;
            pointer-events: none;
        }

        /* Quick Stats */
        .quick-stats {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            gap: 15px;
            margin-bottom: 30px;
        }

        .stat-item {
            background: var(--bg-secondary);
            padding: 15px;
            border-radius: var(--radius);
            text-align: center;
        }

        .stat-number {
            font-size: 24px;
            font-weight: 800;
            color: var(--title);
            margin-bottom: 5px;
        }

        .stat-label {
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
            
            .form-row {
                grid-template-columns: 1fr;
            }
            
            .form-buttons {
                flex-direction: column;
            }
            
            .submit-btn,
            .cancel-btn {
                width: 100%;
                justify-content: center;
            }
            
            .preview-content {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width: 480px) {
            .header-section,
            .form-section {
                padding: 20px;
            }
            
            .page-title h1 {
                font-size: 24px;
            }
            
            .back-btn {
                width: 100%;
                justify-content: center;
            }
        }

        /* Select Option Styling */
        .form-select option {
            padding: 10px;
            background: var(--card);
            color: var(--text);
        }
    </style>

    <div class="create-container">

        <!-- Header Section -->
        <div class="header-section">
            <div class="header-content">
                <div class="page-header">
                    <div class="page-icon">
                        <i class="fas fa-sign-out-alt"></i>
                    </div>
                    <div class="page-title">
                        <h1>Tambah Barang Keluar</h1>
                        <p>Tambahkan transaksi barang keluar dari gudang</p>
                    </div>
                </div>
                <a href="{{ route('barang_keluar.index') }}" class="back-btn">
                    <i class="fas fa-arrow-left"></i>
                    Kembali ke Daftar
                </a>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="quick-stats">
            <div class="stat-item">
                <div class="stat-number">{{ $barangs->count() }}</div>
                <div class="stat-label">Total Barang</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ $barangs->where('Stok', '<', 10)->count() }}</div>
                <div class="stat-label">Stok Rendah</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">{{ date('d M Y') }}</div>
                <div class="stat-label">Tanggal Hari Ini</div>
            </div>
            <div class="stat-item">
                <div class="stat-number">0</div>
                <div class="stat-label">Barang Habis</div>
            </div>
        </div>

        <!-- Error Alert -->
        @if ($errors->any())
            <div class="error-alert">
                <i class="fas fa-exclamation-triangle"></i>
                <div>
                    <strong>Perhatian!</strong> Terdapat kesalahan dalam pengisian form.
                    <ul class="error-list">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <!-- Form Section -->
        <div class="form-section">
            <div class="form-title">
                <i class="fas fa-plus-circle"></i>
                Form Tambah Barang Keluar
            </div>

            <form action="{{ route('barang_keluar.store') }}" method="POST" class="create-form" id="barangKeluarForm">
                @csrf

                <!-- Barang Selection -->
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label required">
                            <i class="fas fa-box"></i>
                            Pilih Barang
                        </label>
                        <select name="barang_id" 
                                class="form-select @error('barang_id') error @enderror" 
                                id="barangSelect"
                                required>
                            <option value="">-- Pilih Barang --</option>
                            @foreach ($barangs as $barang)
                                <option value="{{ $barang->id }}" 
                                        data-stok="{{ $barang->Stok }}"
                                        data-nama="{{ $barang->NamaBarang }}"
                                        {{ old('barang_id') == $barang->id ? 'selected' : '' }}>
                                    {{ $barang->NamaBarang }} 
                                    @if($barang->Stok <= 0)
                                        (Stok: <span style="color: var(--danger);">Habis</span>)
                                    @elseif($barang->Stok < 10)
                                        (Stok: <span style="color: var(--warning);">{{ $barang->Stok }} - Rendah</span>)
                                    @else
                                        (Stok: {{ $barang->Stok }})
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        @error('barang_id')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="form-note">
                            <i class="fas fa-info-circle"></i>
                            Pilih barang yang akan dikurangi stoknya
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label required">
                            <i class="fas fa-calculator"></i>
                            Jumlah Barang
                        </label>
                        <input type="number" 
                               name="jumlah" 
                               class="form-control @error('jumlah') error @enderror" 
                               min="1" 
                               id="jumlahInput"
                               value="{{ old('jumlah') }}"
                               placeholder="Masukkan jumlah barang"
                               required>
                        @error('jumlah')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="form-note">
                            <i class="fas fa-info-circle"></i>
                            Jumlah minimal 1 unit
                        </div>
                        <div class="form-note" id="stokWarning" style="color: var(--danger); display: none;">
                            <i class="fas fa-exclamation-triangle"></i>
                            <span id="warningText"></span>
                        </div>
                        <div class="form-note" id="stokInfo" style="color: var(--success); display: none;">
                            <i class="fas fa-check-circle"></i>
                            Stok akan menjadi <span id="stokFuture"></span> setelah pengurangan
                        </div>
                    </div>
                </div>

                <!-- Barang Preview -->
                <div class="preview-card" id="barangPreview">
                    <div class="preview-title">
                        <i class="fas fa-eye"></i>
                        Informasi Barang Terpilih
                    </div>
                    <div class="preview-content">
                        <div class="preview-item">
                            <div class="preview-label">Nama Barang</div>
                            <div class="preview-value" id="previewNama">-</div>
                        </div>
                        <div class="preview-item">
                            <div class="preview-label">Stok Saat Ini</div>
                            <div class="preview-value" id="previewStok">-</div>
                        </div>
                        <div class="preview-item">
                            <div class="preview-label">Status Stok</div>
                            <div class="preview-value" id="previewStatus">-</div>
                        </div>
                    </div>
                </div>

                <!-- Tanggal dan Keterangan -->
                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label required">
                            <i class="fas fa-calendar-alt"></i>
                            Tanggal Keluar
                        </label>
                        <div class="date-input-group">
                            <input type="date" 
                                   name="tanggal_keluar" 
                                   class="form-control @error('tanggal_keluar') error @enderror" 
                                   value="{{ old('tanggal_keluar', date('Y-m-d')) }}"
                                   required>
                            <i class="fas fa-calendar"></i>
                        </div>
                        @error('tanggal_keluar')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="form-note">
                            <i class="fas fa-info-circle"></i>
                            Tanggal barang dikeluarkan dari gudang
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-info-circle"></i>
                            Keterangan (Opsional)
                        </label>
                        <textarea name="keterangan" 
                                  class="form-control @error('keterangan') error @enderror" 
                                  rows="2"
                                  placeholder="Contoh: Untuk penjualan, rusak, hadiah, pengembalian, dll.">{{ old('keterangan') }}</textarea>
                        @error('keterangan')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="form-note">
                            <i class="fas fa-info-circle"></i>
                            Tambahkan alasan barang keluar jika diperlukan
                        </div>
                    </div>
                </div>

                <!-- Form Tips -->
                <div class="form-tips" style="background: var(--bg-secondary); border-radius: var(--radius); padding: 20px; margin-top: 30px;">
                    <div style="font-size: 16px; font-weight: 700; color: var(--title); margin-bottom: 10px; display: flex; align-items: center; gap: 10px;">
                        <i class="fas fa-lightbulb" style="color: var(--warning);"></i>
                        Tips Pengisian Barang Keluar
                    </div>
                    <ul style="list-style: none; padding: 0; margin: 0;">
                        <li style="padding: 8px 0; color: var(--text); font-size: 14px; display: flex; align-items: flex-start; gap: 10px;">
                            <span style="color: var(--danger); font-weight: bold;">•</span>
                            Pastikan jumlah tidak melebihi stok yang tersedia
                        </li>
                        <li style="padding: 8px 0; color: var(--text); font-size: 14px; display: flex; align-items: flex-start; gap: 10px;">
                            <span style="color: var(--danger); font-weight: bold;">•</span>
                            Periksa stok barang sebelum mengisi jumlah
                        </li>
                        <li style="padding: 8px 0; color: var(--text); font-size: 14px; display: flex; align-items: flex-start; gap: 10px;">
                            <span style="color: var(--danger); font-weight: bold;">•</span>
                            Isi keterangan untuk memudahkan pelacakan
                        </li>
                        <li style="padding: 8px 0; color: var(--text); font-size: 14px; display: flex; align-items: flex-start; gap: 10px;">
                            <span style="color: var(--danger); font-weight: bold;">•</span>
                            Pastikan tanggal sesuai dengan tanggal fisik barang keluar
                        </li>
                    </ul>
                </div>

                <!-- Form Buttons -->
                <div class="form-buttons">
                    <button type="submit" class="submit-btn" id="submitBtn">
                        <i class="fas fa-save"></i>
                        Simpan Transaksi
                    </button>
                    <a href="{{ route('barang_keluar.index') }}" class="cancel-btn">
                        <i class="fas fa-times"></i>
                        Batal
                    </a>
                </div>
            </form>
        </div>

    </div>

</div>

<!-- JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const barangSelect = document.getElementById('barangSelect');
        const jumlahInput = document.getElementById('jumlahInput');
        const barangPreview = document.getElementById('barangPreview');
        const previewNama = document.getElementById('previewNama');
        const previewStok = document.getElementById('previewStok');
        const previewStatus = document.getElementById('previewStatus');
        const stokWarning = document.getElementById('stokWarning');
        const stokInfo = document.getElementById('stokInfo');
        const warningText = document.getElementById('warningText');
        const stokFuture = document.getElementById('stokFuture');
        const form = document.getElementById('barangKeluarForm');
        const submitBtn = document.getElementById('submitBtn');

        // Update preview when barang is selected
        barangSelect.addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            const stok = parseInt(selectedOption.getAttribute('data-stok')) || 0;
            const nama = selectedOption.getAttribute('data-nama') || '-';
            
            if (this.value) {
                previewNama.textContent = nama;
                previewStok.textContent = stok;
                
                // Determine stock status
                if (stok <= 0) {
                    previewStatus.innerHTML = '<span class="stok-warning">Stok Habis</span>';
                } else if (stok < 10) {
                    previewStatus.innerHTML = '<span class="stok-warning">Stok Rendah</span>';
                } else {
                    previewStatus.innerHTML = '<span class="stok-info">Stok Cukup</span>';
                }
                
                barangPreview.classList.add('visible');
                updateStokInfo();
            } else {
                barangPreview.classList.remove('visible');
                stokWarning.style.display = 'none';
                stokInfo.style.display = 'none';
            }
        });

        // Update stock info when jumlah changes
        jumlahInput.addEventListener('input', updateStokInfo);

        function updateStokInfo() {
            const selectedOption = barangSelect.options[barangSelect.selectedIndex];
            const stok = parseInt(selectedOption.getAttribute('data-stok')) || 0;
            const jumlah = parseInt(jumlahInput.value) || 0;
            
            if (!barangSelect.value) {
                stokWarning.style.display = 'none';
                stokInfo.style.display = 'none';
                return;
            }
            
            const sisaStok = stok - jumlah;
            
            // Show warning for insufficient stock or excessive amounts
            if (jumlah > stok) {
                stokWarning.style.display = 'block';
                warningText.textContent = `Jumlah melebihi stok tersedia! Stok: ${stok}`;
            } else if (jumlah <= 0) {
                stokWarning.style.display = 'block';
                warningText.textContent = 'Jumlah harus lebih dari 0';
            } else if (stok <= 0) {
                stokWarning.style.display = 'block';
                warningText.textContent = 'Stok barang habis, tidak bisa dikeluarkan';
            } else if (jumlah > 1000) {
                stokWarning.style.display = 'block';
                warningText.textContent = 'Jumlah terlalu besar, pastikan sudah benar';
            } else {
                stokWarning.style.display = 'none';
            }
            
            // Show future stock info
            if (jumlah > 0 && jumlah <= stok) {
                stokInfo.style.display = 'block';
                stokFuture.textContent = sisaStok;
                
                if (sisaStok <= 0) {
                    stokInfo.style.color = 'var(--danger)';
                    stokFuture.style.color = 'var(--danger)';
                } else if (sisaStok < 10) {
                    stokInfo.style.color = 'var(--warning)';
                    stokFuture.style.color = 'var(--warning)';
                } else {
                    stokInfo.style.color = 'var(--success)';
                    stokFuture.style.color = 'var(--success)';
                }
            } else {
                stokInfo.style.display = 'none';
            }
        }

        // Form validation
        form.addEventListener('submit', function(e) {
            const selectedOption = barangSelect.options[barangSelect.selectedIndex];
            const stok = parseInt(selectedOption.getAttribute('data-stok')) || 0;
            const jumlah = parseInt(jumlahInput.value) || 0;
            
            // Add loading state
            submitBtn.classList.add('loading');
            submitBtn.innerHTML = 'Menyimpan...';
            submitBtn.disabled = true;
            
            // Additional validation
            if (jumlah <= 0) {
                e.preventDefault();
                showError('Jumlah harus lebih dari 0');
                resetButton();
                return;
            }
            
            if (jumlah > stok) {
                e.preventDefault();
                showError(`Jumlah melebihi stok yang tersedia! Stok tersedia: ${stok}`);
                resetButton();
                return;
            }
            
            if (stok <= 0) {
                e.preventDefault();
                showError('Stok barang habis, tidak bisa dikeluarkan');
                resetButton();
                return;
            }
            
            if (jumlah > 10000) {
                e.preventDefault();
                showError('Jumlah terlalu besar, maksimal 10.000 unit');
                resetButton();
                return;
            }
            
            // Check if date is in the future
            const tanggalInput = document.querySelector('input[name="tanggal_keluar"]');
            const selectedDate = new Date(tanggalInput.value);
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            
            if (selectedDate > today) {
                e.preventDefault();
                Swal.fire({
                    title: 'Tanggal di Masa Depan',
                    text: 'Tanggal yang dipilih adalah masa depan. Apakah Anda yakin?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#2563eb',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, Simpan',
                    cancelButtonText: 'Ubah Tanggal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        // Continue with submission
                        submitBtn.classList.add('loading');
                        submitBtn.innerHTML = 'Menyimpan...';
                        submitBtn.disabled = true;
                        form.submit();
                    } else {
                        resetButton();
                        tanggalInput.focus();
                    }
                });
            }
        });

        function showError(message) {
            Swal.fire({
                title: 'Perhatian!',
                text: message,
                icon: 'error',
                confirmButtonColor: '#dc2626',
                confirmButtonText: 'OK'
            });
        }

        function resetButton() {
            submitBtn.classList.remove('loading');
            submitBtn.innerHTML = '<i class="fas fa-save"></i> Simpan Transaksi';
            submitBtn.disabled = false;
        }

        // Initialize date picker with max date = today
        const tanggalInput = document.querySelector('input[name="tanggal_keluar"]');
        const today = new Date().toISOString().split('T')[0];
        tanggalInput.max = today;

        // Set minimum date to 1 year ago
        const oneYearAgo = new Date();
        oneYearAgo.setFullYear(oneYearAgo.getFullYear() - 1);
        tanggalInput.min = oneYearAgo.toISOString().split('T')[0];

        // Auto-select today's date on click if empty
        tanggalInput.addEventListener('click', function() {
            if (!this.value) {
                this.value = today;
            }
        });

        // Real-time validation
        const inputs = form.querySelectorAll('input, select, textarea');
        inputs.forEach(input => {
            input.addEventListener('blur', function() {
                validateField(this);
            });
            
            input.addEventListener('input', function() {
                clearFieldError(this);
            });
        });

        function validateField(field) {
            const value = field.value.trim();
            const fieldName = field.name;
            
            if (field.hasAttribute('required') && !value) {
                showFieldError(field, 'Field ini wajib diisi');
                return false;
            }
            
            if (fieldName === 'jumlah' && value) {
                const jumlah = parseInt(value);
                const selectedOption = barangSelect.options[barangSelect.selectedIndex];
                const stok = parseInt(selectedOption.getAttribute('data-stok')) || 0;
                
                if (isNaN(jumlah) || jumlah <= 0) {
                    showFieldError(field, 'Jumlah harus lebih dari 0');
                    return false;
                }
                
                if (jumlah > stok) {
                    showFieldError(field, `Melebihi stok (${stok})`);
                    return false;
                }
                
                if (jumlah > 10000) {
                    showFieldError(field, 'Maksimal 10.000 unit');
                    return false;
                }
            }
            
            if (fieldName === 'tanggal_keluar' && value) {
                const selectedDate = new Date(value);
                const oneYearAgo = new Date();
                oneYearAgo.setFullYear(oneYearAgo.getFullYear() - 1);
                const today = new Date();
                
                if (selectedDate < oneYearAgo) {
                    showFieldError(field, 'Tanggal terlalu lama (maksimal 1 tahun lalu)');
                    return false;
                }
            }
            
            clearFieldError(field);
            return true;
        }

        function showFieldError(field, message) {
            clearFieldError(field);
            field.classList.add('error');
            
            const errorDiv = document.createElement('div');
            errorDiv.className = 'error-message';
            errorDiv.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${message}`;
            field.parentNode.insertBefore(errorDiv, field.nextSibling);
        }

        function clearFieldError(field) {
            field.classList.remove('error');
            const errorDiv = field.parentNode.querySelector('.error-message');
            if (errorDiv) {
                errorDiv.remove();
            }
        }

        // Trigger initial preview if there's already a selected barang
        if (barangSelect.value) {
            barangSelect.dispatchEvent(new Event('change'));
        }

        // Focus on first select
        barangSelect.focus();

        // Before unload warning
        window.addEventListener('beforeunload', function(e) {
            if (form.querySelectorAll('input[value!=""], select[value!=""]').length > 0) {
                e.preventDefault();
                e.returnValue = 'Anda memiliki perubahan yang belum disimpan. Apakah Anda yakin ingin meninggalkan halaman ini?';
            }
        });

        // Add stock status indicator to option text
        const options = barangSelect.querySelectorAll('option');
        options.forEach(option => {
            if (option.value) {
                const stok = parseInt(option.getAttribute('data-stok')) || 0;
                const originalText = option.textContent;
                
                // Add stock status indicator
                if (stok <= 0) {
                    option.style.color = 'var(--danger)';
                    option.innerHTML = `${originalText} <span style="color: var(--danger); font-weight: bold;">(HABIS)</span>`;
                } else if (stok < 10) {
                    option.style.color = 'var(--warning)';
                }
            }
        });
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