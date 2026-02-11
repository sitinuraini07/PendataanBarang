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

        .edit-container {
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

        .transaction-info {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 8px;
            font-size: 14px;
            flex-wrap: wrap;
        }

        .transaction-id {
            background: var(--danger);
            color: white;
            padding: 4px 12px;
            border-radius: 20px;
            font-weight: 700;
            font-size: 12px;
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
        .edit-form {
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

        .update-btn {
            background: var(--gradient-warning);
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
            box-shadow: 0 8px 20px rgba(245, 158, 11, 0.2);
        }

        .update-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(245, 158, 11, 0.3);
        }

        .update-btn i {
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

        .delete-btn {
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

        .delete-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(239, 68, 68, 0.3);
        }

        /* Current Data Preview */
        .current-data {
            background: var(--bg-secondary);
            border-radius: var(--radius);
            padding: 25px;
            margin-bottom: 30px;
        }

        .current-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--title);
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .current-title i {
            color: var(--info);
        }

        .current-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
        }

        .current-item {
            padding: 15px;
            background: var(--card);
            border-radius: var(--radius);
            border: 1px solid var(--bg);
        }

        .current-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text);
            opacity: 0.8;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .current-value {
            font-size: 14px;
            font-weight: 600;
            color: var(--title);
            word-break: break-word;
        }

        .current-value.barang {
            color: var(--danger);
        }

        .current-value.jumlah {
            color: var(--danger);
        }

        .current-value.tanggal {
            color: var(--warning);
        }

        /* Stock Impact Preview */
        .stock-impact {
            background: var(--bg-secondary);
            border-radius: var(--radius);
            padding: 20px;
            margin-top: 30px;
        }

        .impact-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--title);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .impact-title i {
            color: var(--warning);
        }

        .impact-content {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 15px;
        }

        .impact-item {
            padding: 12px;
            background: var(--card);
            border-radius: var(--radius);
            border: 1px solid var(--bg);
            text-align: center;
        }

        .impact-label {
            font-size: 12px;
            font-weight: 600;
            color: var(--text);
            opacity: 0.8;
            margin-bottom: 5px;
        }

        .impact-value {
            font-size: 20px;
            font-weight: 800;
            color: var(--title);
        }

        .impact-change {
            font-size: 12px;
            font-weight: 600;
            margin-top: 5px;
            padding: 3px 8px;
            border-radius: 10px;
            display: inline-block;
        }

        .impact-change.positive {
            background: rgba(22, 163, 74, 0.1);
            color: var(--success);
        }

        .impact-change.negative {
            background: rgba(239, 68, 68, 0.1);
            color: var(--danger);
        }

        /* Change Log */
        .change-log {
            background: var(--bg-secondary);
            border-radius: var(--radius);
            padding: 20px;
            margin-top: 30px;
        }

        .log-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--title);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .log-title i {
            color: var(--info);
        }

        .log-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .log-list li {
            padding: 8px 0;
            color: var(--text);
            font-size: 14px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
            border-bottom: 1px solid var(--bg);
        }

        .log-list li:last-child {
            border-bottom: none;
        }

        .log-list li:before {
            content: '↻';
            color: var(--warning);
            font-weight: bold;
            font-size: 14px;
        }

        /* Required Indicator */
        .required:after {
            content: ' *';
            color: var(--danger);
        }

        /* Loading State */
        .update-btn.loading {
            position: relative;
            pointer-events: none;
            opacity: 0.8;
        }

        .update-btn.loading:after {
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

        /* Field Highlight */
        .form-control.changed, .form-select.changed {
            border-color: var(--warning);
            background: rgba(245, 158, 11, 0.05);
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
            
            .update-btn,
            .cancel-btn,
            .delete-btn {
                width: 100%;
                justify-content: center;
            }
            
            .current-grid,
            .impact-content {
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
            
            .transaction-info {
                flex-direction: column;
                align-items: flex-start;
            }
        }
    </style>

    <div class="edit-container">

        <!-- Header Section -->
        <div class="header-section">
            <div class="header-content">
                <div class="page-header">
                    <div class="page-icon">
                        <i class="fas fa-edit"></i>
                    </div>
                    <div class="page-title">
                        <h1>Edit Barang Keluar</h1>
                        <p>Perbarui transaksi barang keluar</p>
                        <div class="transaction-info">
                            <span class="transaction-id">ID: #{{ $barangKeluar->id }}</span>
                            <span>Tanggal dibuat: {{ date('d M Y, H:i', strtotime($barangKeluar->created_at)) }}</span>
                            <span>Terakhir update: {{ date('d M Y, H:i', strtotime($barangKeluar->updated_at)) }}</span>
                        </div>
                    </div>
                </div>
                <a href="{{ route('barang_keluar.index') }}" class="back-btn">
                    <i class="fas fa-arrow-left"></i>
                    Kembali ke Daftar
                </a>
            </div>
        </div>

        <!-- Current Data Preview -->
        <div class="current-data">
            <div class="current-title">
                <i class="fas fa-eye"></i>
                Data Saat Ini
            </div>
            <div class="current-grid">
                <div class="current-item">
                    <div class="current-label">Barang</div>
                    <div class="current-value barang">{{ $barangKeluar->barang->NamaBarang }}</div>
                </div>
                <div class="current-item">
                    <div class="current-label">Jumlah</div>
                    <div class="current-value jumlah">{{ $barangKeluar->jumlah }} unit</div>
                </div>
                <div class="current-item">
                    <div class="current-label">Tanggal Keluar</div>
                    <div class="current-value tanggal">{{ date('d M Y', strtotime($barangKeluar->tanggal_keluar)) }}</div>
                </div>
                <div class="current-item">
                    <div class="current-label">Stok Barang</div>
                    <div class="current-value">
                        @if($barangKeluar->barang->Stok <= 0)
                            <span style="color: var(--danger); font-weight: 700;">
                                <i class="fas fa-exclamation-circle"></i> Habis ({{ $barangKeluar->barang->Stok }})
                            </span>
                        @elseif($barangKeluar->barang->Stok < 10)
                            <span style="color: var(--danger);">
                                <i class="fas fa-exclamation-triangle"></i> Rendah ({{ $barangKeluar->barang->Stok }})
                            </span>
                        @else
                            <span style="color: var(--success);">
                                <i class="fas fa-check-circle"></i> {{ $barangKeluar->barang->Stok }}
                            </span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Stock Impact Preview -->
        <div class="stock-impact" id="stockImpact">
            <div class="impact-title">
                <i class="fas fa-chart-line"></i>
                Dampak Perubahan Stok
            </div>
            <div class="impact-content">
                <div class="impact-item">
                    <div class="impact-label">Stok Saat Ini</div>
                    <div class="impact-value" id="currentStock">{{ $barangKeluar->barang->Stok }}</div>
                </div>
                <div class="impact-item">
                    <div class="impact-label">Jumlah Baru</div>
                    <div class="impact-value" id="newQuantity">{{ $barangKeluar->jumlah }}</div>
                    <div class="impact-change positive" id="quantityChange">Tidak berubah</div>
                </div>
                <div class="impact-item">
                    <div class="impact-label">Stok Setelah Update</div>
                    <div class="impact-value" id="futureStock">{{ $barangKeluar->barang->Stok + $barangKeluar->jumlah }}</div>
                    <div class="impact-change positive" id="stockChange">Tidak berubah</div>
                </div>
            </div>
        </div>

        <!-- Form Section -->
        <div class="form-section">
            <div class="form-title">
                <i class="fas fa-edit"></i>
                Form Edit Barang Keluar
            </div>

            @if ($errors->any())
                <div class="error-message" style="margin-bottom: 25px; padding: 15px; background: rgba(239, 68, 68, 0.1); border-radius: var(--radius);">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>Perhatian!</strong> Terdapat kesalahan dalam pengisian form.
                    <ul style="margin: 10px 0 0 20px; padding: 0;">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('barang_keluar.update', $barangKeluar->id) }}" method="POST" class="edit-form" id="editBarangKeluarForm">
                @csrf
                @method('PUT')

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label required">
                            <i class="fas fa-box"></i>
                            Barang
                        </label>
                        <select name="barang_id" 
                                class="form-select @error('barang_id') error @enderror" 
                                id="barangSelect"
                                required
                                data-original="{{ $barangKeluar->barang_id }}">
                            @foreach ($barangs as $barang)
                                <option value="{{ $barang->id }}"
                                        data-stok="{{ $barang->Stok }}"
                                        data-nama="{{ $barang->NamaBarang }}"
                                        {{ old('barang_id', $barangKeluar->barang_id) == $barang->id ? 'selected' : '' }}>
                                    {{ $barang->NamaBarang }} (Stok: {{ $barang->Stok }})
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
                            Jumlah
                        </label>
                        <input type="number" 
                               name="jumlah" 
                               class="form-control @error('jumlah') error @enderror" 
                               min="1" 
                               id="jumlahInput"
                               value="{{ old('jumlah', $barangKeluar->jumlah) }}"
                               placeholder="Masukkan jumlah barang"
                               required
                               data-original="{{ $barangKeluar->jumlah }}">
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
                            <span id="stokMessage"></span>
                        </div>
                    </div>
                </div>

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
                                   id="tanggalInput"
                                   value="{{ old('tanggal_keluar', $barangKeluar->tanggal_keluar) }}"
                                   required
                                   data-original="{{ $barangKeluar->tanggal_keluar }}">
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
                        <div class="form-note" id="dateWarning" style="color: var(--warning); display: none;">
                            <i class="fas fa-clock"></i>
                            <span id="dateWarningText"></span>
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-info-circle"></i>
                            Keterangan
                        </label>
                        <textarea name="keterangan" 
                                  class="form-control @error('keterangan') error @enderror" 
                                  rows="2"
                                  placeholder="Opsional: Tambahkan keterangan tentang barang keluar">{{ old('keterangan') }}</textarea>
                        <div class="form-note">
                            <i class="fas fa-info-circle"></i>
                            Contoh: Untuk penjualan, rusak, hadiah, dll
                        </div>
                    </div>
                </div>

                <!-- Change Log -->
                <div class="change-log">
                    <div class="log-title">
                        <i class="fas fa-history"></i>
                        Perubahan yang akan dilakukan
                    </div>
                    <ul class="log-list" id="changeList">
                        <li>Klik field untuk melihat perubahan...</li>
                    </ul>
                </div>

                <!-- Form Buttons -->
                <div class="form-buttons">
                    <button type="submit" class="update-btn" id="updateBtn">
                        <i class="fas fa-save"></i>
                        Update Transaksi
                    </button>
                    <a href="{{ route('barang_keluar.index') }}" class="cancel-btn">
                        <i class="fas fa-times"></i>
                        Batal
                    </a>
                    <button type="button" class="delete-btn" id="deleteBtn">
                        <i class="fas fa-trash"></i>
                        Hapus Transaksi
                    </button>
                </div>
            </form>
        </div>

    </div>

</div>

<!-- JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('editBarangKeluarForm');
        const updateBtn = document.getElementById('updateBtn');
        const deleteBtn = document.getElementById('deleteBtn');
        const changeList = document.getElementById('changeList');
        const barangSelect = document.getElementById('barangSelect');
        const jumlahInput = document.getElementById('jumlahInput');
        const tanggalInput = document.getElementById('tanggalInput');
        const currentStockElem = document.getElementById('currentStock');
        const newQuantityElem = document.getElementById('newQuantity');
        const futureStockElem = document.getElementById('futureStock');
        const quantityChangeElem = document.getElementById('quantityChange');
        const stockChangeElem = document.getElementById('stockChange');
        const stokWarning = document.getElementById('stokWarning');
        const stokInfo = document.getElementById('stokInfo');
        const dateWarning = document.getElementById('dateWarning');

        // Track original values
        const originalValues = {
            barang_id: barangSelect.getAttribute('data-original'),
            jumlah: jumlahInput.getAttribute('data-original'),
            tanggal_keluar: tanggalInput.getAttribute('data-original')
        };

        // Store original values
        const originalJumlah = parseInt(originalValues.jumlah);
        const originalBarangId = originalValues.barang_id;

        // Update change log and highlight changes
        function updateChangeLog() {
            const changes = [];
            
            // Check barang changes
            if (barangSelect.value !== originalBarangId) {
                const oldBarangName = getBarangName(originalBarangId);
                const newBarangName = getBarangName(barangSelect.value);
                changes.push(`<strong>Barang:</strong> ${oldBarangName} → ${newBarangName}`);
                barangSelect.classList.add('changed');
            } else {
                barangSelect.classList.remove('changed');
            }
            
            // Check jumlah changes
            const currentJumlah = parseInt(jumlahInput.value) || 0;
            if (currentJumlah !== originalJumlah) {
                changes.push(`<strong>Jumlah:</strong> ${originalJumlah} → ${currentJumlah}`);
                jumlahInput.classList.add('changed');
            } else {
                jumlahInput.classList.remove('changed');
            }
            
            // Check tanggal changes
            if (tanggalInput.value !== originalValues.tanggal_keluar) {
                changes.push(`<strong>Tanggal:</strong> ${formatDate(originalValues.tanggal_keluar)} → ${formatDate(tanggalInput.value)}`);
                tanggalInput.classList.add('changed');
            } else {
                tanggalInput.classList.remove('changed');
            }
            
            // Update change list
            if (changes.length > 0) {
                changeList.innerHTML = '';
                changes.forEach(change => {
                    const li = document.createElement('li');
                    li.innerHTML = change;
                    changeList.appendChild(li);
                });
            } else {
                changeList.innerHTML = '<li>Tidak ada perubahan yang terdeteksi</li>';
            }
            
            // Update stock impact
            updateStockImpact();
        }
        
        function getBarangName(barangId) {
            const option = Array.from(barangSelect.options).find(opt => opt.value == barangId);
            return option ? option.text.split('(')[0].trim() : '-';
        }
        
        function formatDate(dateString) {
            if (!dateString) return '-';
            const date = new Date(dateString);
            return date.toLocaleDateString('id-ID', { day: '2-digit', month: 'short', year: 'numeric' });
        }
        
        function updateStockImpact() {
            const selectedOption = barangSelect.options[barangSelect.selectedIndex];
            const currentJumlah = parseInt(jumlahInput.value) || 0;
            const barangStok = parseInt(selectedOption.getAttribute('data-stok')) || 0;
            
            // Calculate future stock
            // Note: For outgoing items, we subtract from stock
            const newFutureStok = barangStok - currentJumlah;
            
            // Update display
            currentStockElem.textContent = barangStok;
            newQuantityElem.textContent = currentJumlah;
            futureStockElem.textContent = newFutureStok;
            
            // Update quantity change
            const quantityDiff = currentJumlah - originalJumlah;
            if (quantityDiff > 0) {
                quantityChangeElem.textContent = `+${quantityDiff}`;
                quantityChangeElem.className = 'impact-change negative';
            } else if (quantityDiff < 0) {
                quantityChangeElem.textContent = `${quantityDiff}`;
                quantityChangeElem.className = 'impact-change positive';
            } else {
                quantityChangeElem.textContent = 'Tidak berubah';
                quantityChangeElem.className = 'impact-change positive';
            }
            
            // Update stock change
            const stockDiff = newFutureStok - barangStok;
            stockChangeElem.textContent = stockDiff > 0 ? `+${stockDiff}` : `${stockDiff}`;
            stockChangeElem.className = stockDiff >= 0 ? 'impact-change positive' : 'impact-change negative';
            
            // Show warnings
            if (currentJumlah > barangStok) {
                stokWarning.style.display = 'block';
                stokWarning.querySelector('#warningText').textContent = 
                    `Jumlah melebihi stok! Stok tersedia: ${barangStok}`;
            } else if (currentJumlah <= 0) {
                stokWarning.style.display = 'block';
                stokWarning.querySelector('#warningText').textContent = 'Jumlah harus lebih dari 0';
            } else if (newFutureStok < 0) {
                stokWarning.style.display = 'block';
                stokWarning.querySelector('#warningText').textContent = 'Stok akan menjadi negatif!';
            } else {
                stokWarning.style.display = 'none';
            }
            
            // Show info
            if (currentJumlah > 0 && currentJumlah <= barangStok) {
                stokInfo.style.display = 'block';
                stokInfo.querySelector('#stokMessage').textContent = 
                    `Stok akan menjadi ${newFutureStok} setelah update`;
                
                if (newFutureStok <= 0) {
                    stokInfo.style.color = 'var(--danger)';
                } else if (newFutureStok < 10) {
                    stokInfo.style.color = 'var(--warning)';
                } else {
                    stokInfo.style.color = 'var(--success)';
                }
            } else {
                stokInfo.style.display = 'none';
            }
        }
        
        // Initialize date restrictions
        const today = new Date().toISOString().split('T')[0];
        tanggalInput.max = today;
        
        const oneYearAgo = new Date();
        oneYearAgo.setFullYear(oneYearAgo.getFullYear() - 1);
        tanggalInput.min = oneYearAgo.toISOString().split('T')[0];
        
        // Date validation
        tanggalInput.addEventListener('change', function() {
            const selectedDate = new Date(this.value);
            const today = new Date();
            today.setHours(0, 0, 0, 0);
            
            if (selectedDate > today) {
                dateWarning.style.display = 'block';
                dateWarning.querySelector('#dateWarningText').textContent = 
                    'Tanggal di masa depan, pastikan sudah benar';
            } else {
                dateWarning.style.display = 'none';
            }
            updateChangeLog();
        });
        
        // Event listeners for change detection
        barangSelect.addEventListener('change', updateChangeLog);
        jumlahInput.addEventListener('input', updateChangeLog);
        
        // Initial update
        updateChangeLog();
        
        // Form submission
        form.addEventListener('submit', function(e) {
            const selectedOption = barangSelect.options[barangSelect.selectedIndex];
            const barangStok = parseInt(selectedOption.getAttribute('data-stok')) || 0;
            const currentJumlah = parseInt(jumlahInput.value) || 0;
            
            // Add loading state
            updateBtn.classList.add('loading');
            updateBtn.innerHTML = 'Mengupdate...';
            updateBtn.disabled = true;
            
            // Validation
            if (currentJumlah <= 0) {
                e.preventDefault();
                showError('Jumlah harus lebih dari 0');
                resetButton();
                return;
            }
            
            if (currentJumlah > barangStok) {
                e.preventDefault();
                showError(`Jumlah melebihi stok yang tersedia! Stok: ${barangStok}`);
                resetButton();
                return;
            }
            
            if (currentJumlah > 10000) {
                e.preventDefault();
                showError('Jumlah terlalu besar, maksimal 10.000 unit');
                resetButton();
                return;
            }
            
            // Check if date is in the future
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
                    confirmButtonText: 'Ya, Update',
                    cancelButtonText: 'Ubah Tanggal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        updateBtn.classList.add('loading');
                        updateBtn.innerHTML = 'Mengupdate...';
                        updateBtn.disabled = true;
                        form.submit();
                    } else {
                        resetButton();
                    }
                });
            }
        });
        
        // Delete button handler
        deleteBtn.addEventListener('click', function() {
            Swal.fire({
                title: 'Hapus Transaksi?',
                html: `Apakah Anda yakin ingin menghapus transaksi barang keluar ini?<br><br>
                       <div style="text-align: left; background: rgba(239, 68, 68, 0.1); padding: 15px; border-radius: 8px; margin: 10px 0;">
                           <div><strong>Barang:</strong> {{ $barangKeluar->barang->NamaBarang }}</div>
                           <div><strong>Jumlah:</strong> {{ $barangKeluar->jumlah }} unit</div>
                           <div><strong>Tanggal:</strong> {{ date('d M Y', strtotime($barangKeluar->tanggal_keluar)) }}</div>
                       </div>
                       <small class="text-danger"><i class="fas fa-exclamation-triangle"></i> Tindakan ini akan menambah stok barang kembali!</small>`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#ef4444',
                cancelButtonColor: '#6b7280',
                confirmButtonText: 'Ya, Hapus!',
                cancelButtonText: 'Batal',
                reverseButtons: true,
                showLoaderOnConfirm: true,
                preConfirm: () => {
                    return fetch(`{{ route('barang_keluar.destroy', $barangKeluar->id) }}`, {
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
                        window.location.href = '{{ route('barang_keluar.index') }}';
                    });
                }
            });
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
            updateBtn.classList.remove('loading');
            updateBtn.innerHTML = '<i class="fas fa-save"></i> Update Transaksi';
            updateBtn.disabled = false;
        }
        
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
                if (isNaN(jumlah) || jumlah <= 0) {
                    showFieldError(field, 'Jumlah harus lebih dari 0');
                    return false;
                }
                if (jumlah > 10000) {
                    showFieldError(field, 'Maksimal 10.000 unit');
                    return false;
                }
                
                // Check stock availability
                const selectedOption = barangSelect.options[barangSelect.selectedIndex];
                const barangStok = parseInt(selectedOption.getAttribute('data-stok')) || 0;
                if (jumlah > barangStok) {
                    showFieldError(field, `Melebihi stok (${barangStok})`);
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
        
        // Cancel button with confirmation
        const cancelBtn = form.querySelector('.cancel-btn');
        cancelBtn.addEventListener('click', function(e) {
            if (hasChanges()) {
                e.preventDefault();
                Swal.fire({
                    title: 'Batal Edit?',
                    text: 'Anda memiliki perubahan yang belum disimpan.',
                    icon: 'question',
                    showCancelButton: true,
                    confirmButtonColor: '#2563eb',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya, Batalkan',
                    cancelButtonText: 'Lanjutkan Edit'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = this.href;
                    }
                });
            }
        });
        
        function hasChanges() {
            const fields = form.querySelectorAll('[data-original]');
            let hasChange = false;
            fields.forEach(field => {
                const original = field.getAttribute('data-original');
                const current = field.value;
                if (original !== current) {
                    hasChange = true;
                }
            });
            return hasChange;
        }
        
        // Before unload warning
        window.addEventListener('beforeunload', function(e) {
            if (hasChanges()) {
                e.preventDefault();
                e.returnValue = 'Anda memiliki perubahan yang belum disimpan. Apakah Anda yakin ingin meninggalkan halaman ini?';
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