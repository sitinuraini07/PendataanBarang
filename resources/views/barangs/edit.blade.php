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
            --gradient-warning: linear-gradient(135deg, #f59e0b, #f97316);
            --gradient-danger: linear-gradient(135deg, #ef4444, #dc2626);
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
            --gradient-warning: linear-gradient(135deg, #fbbf24, #f97316);
            --gradient-danger: linear-gradient(135deg, #f87171, #dc2626);
        }

        .edit-barang-container {
            animation: fadeSlide 0.8s ease forwards;
            opacity: 0;
            max-width: 800px;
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
        .form-header {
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
            background: var(--gradient-warning);
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            color: white;
            box-shadow: 0 8px 20px rgba(245, 158, 11, 0.3);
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

        /* Current Info Badge */
        .current-info {
            background: var(--bg-secondary);
            border-radius: var(--radius);
            padding: 15px;
            margin-top: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .current-info i {
            color: var(--primary);
        }

        .current-info span {
            font-weight: 600;
            color: var(--title);
        }

        /* Form Container */
        .form-container {
            background: var(--card);
            border-radius: var(--radius-lg);
            padding: 40px;
            box-shadow: 0 10px 30px var(--shadow);
            border: 1px solid var(--bg-secondary);
        }

        /* Form Sections */
        .form-section {
            margin-bottom: 35px;
        }

        .section-title {
            font-size: 18px;
            font-weight: 700;
            color: var(--title);
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--bg-secondary);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-title i {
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

        /* Form Grid */
        .form-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 25px;
        }

        /* Form Groups */
        .form-group {
            margin-bottom: 25px;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: var(--title);
            margin-bottom: 8px;
            font-family: 'Nunito', sans-serif;
        }

        .form-label .required {
            color: var(--danger);
            margin-left: 3px;
        }

        .form-control {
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

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            background: var(--card);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .form-control.error {
            border-color: var(--danger);
        }

        .form-help {
            font-size: 13px;
            color: var(--text);
            opacity: 0.7;
            margin-top: 6px;
            display: block;
        }

        /* Select Styling */
        .select-wrapper {
            position: relative;
        }

        .select-wrapper::after {
            content: '⌄';
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text);
            pointer-events: none;
            font-size: 18px;
        }

        /* Current Photo Section */
        .current-photo-section {
            text-align: center;
            margin-bottom: 25px;
        }

        .current-photo-container {
            position: relative;
            display: inline-block;
        }

        .current-photo {
            width: 200px;
            height: 200px;
            border-radius: var(--radius);
            object-fit: cover;
            border: 5px solid var(--bg-secondary);
            box-shadow: 0 10px 25px var(--shadow);
            transition: var(--transition);
        }

        .current-photo:hover {
            transform: scale(1.05);
            box-shadow: 0 15px 35px var(--shadow-strong);
        }

        .photo-placeholder {
            width: 200px;
            height: 200px;
            background: var(--gradient-primary);
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 48px;
            font-weight: 700;
            margin: 0 auto;
            border: 5px solid var(--bg-secondary);
        }

        .remove-photo {
            position: absolute;
            top: -10px;
            right: -10px;
            width: 35px;
            height: 35px;
            background: var(--gradient-danger);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            cursor: pointer;
            border: 2px solid var(--card);
            box-shadow: 0 4px 8px var(--shadow);
            transition: var(--transition);
            opacity: 0;
            transform: scale(0.8);
        }

        .current-photo-container:hover .remove-photo {
            opacity: 1;
            transform: scale(1);
        }

        .remove-photo:hover {
            transform: scale(1.1) !important;
        }

        .remove-photo-input {
            display: none;
        }

        .remove-photo-label {
            display: flex;
            align-items: center;
            gap: 8px;
            color: var(--danger);
            font-size: 14px;
            cursor: pointer;
            margin-top: 10px;
        }

        /* File Upload */
        .file-upload-container {
            border: 2px dashed var(--bg-secondary);
            border-radius: var(--radius);
            padding: 30px;
            text-align: center;
            transition: var(--transition);
            cursor: pointer;
            background: var(--bg);
            margin-top: 20px;
        }

        .file-upload-container:hover {
            border-color: var(--primary);
            background: var(--bg-secondary);
        }

        .file-upload-container.dragover {
            border-color: var(--primary);
            background: linear-gradient(135deg, rgba(37, 99, 235, 0.05), rgba(79, 70, 229, 0.05));
        }

        .upload-icon {
            font-size: 36px;
            color: var(--primary);
            margin-bottom: 15px;
            opacity: 0.8;
        }

        .upload-text h4 {
            font-size: 16px;
            font-weight: 700;
            color: var(--title);
            margin-bottom: 5px;
        }

        .upload-text p {
            font-size: 13px;
            color: var(--text);
            opacity: 0.7;
            margin-bottom: 15px;
        }

        .browse-btn {
            display: inline-block;
            background: var(--gradient-primary);
            color: white;
            padding: 10px 24px;
            border-radius: var(--radius);
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
        }

        .browse-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(37, 99, 235, 0.2);
        }

        .file-input {
            display: none;
        }

        .file-preview {
            margin-top: 20px;
        }

        .file-info {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 12px;
            background: var(--bg-secondary);
            border-radius: var(--radius);
            margin-bottom: 10px;
        }

        .file-icon {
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

        .file-details {
            flex: 1;
        }

        .file-name {
            font-weight: 600;
            color: var(--title);
            margin-bottom: 3px;
        }

        .file-size {
            font-size: 12px;
            color: var(--text);
            opacity: 0.7;
        }

        .remove-file {
            background: none;
            border: none;
            color: var(--danger);
            cursor: pointer;
            font-size: 18px;
            transition: var(--transition);
        }

        .remove-file:hover {
            transform: scale(1.2);
        }

        .preview-image {
            width: 100%;
            max-width: 300px;
            border-radius: var(--radius);
            margin-top: 15px;
            box-shadow: 0 5px 15px var(--shadow);
            border: 2px solid var(--bg-secondary);
        }

        /* Textarea */
        textarea.form-control {
            resize: vertical;
            min-height: 120px;
            line-height: 1.6;
        }

        /* Character Counter */
        .char-counter {
            text-align: right;
            font-size: 12px;
            color: var(--text);
            opacity: 0.7;
            margin-top: 5px;
        }

        /* Form Actions */
        .form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 15px;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 1px solid var(--bg-secondary);
        }

        .btn {
            padding: 14px 32px;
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

        .btn-secondary {
            background: var(--bg-secondary);
            color: var(--text);
        }

        .btn-secondary:hover {
            background: var(--bg);
            transform: translateY(-2px);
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

        .btn:disabled {
            opacity: 0.6;
            cursor: not-allowed;
            transform: none !important;
        }

        /* Loading State */
        .loading {
            position: relative;
            pointer-events: none;
            opacity: 0.8;
        }

        .loading::after {
            content: '';
            position: absolute;
            top: 50%;
            left: 50%;
            width: 20px;
            height: 20px;
            border: 2px solid var(--bg-secondary);
            border-top-color: var(--warning);
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            transform: translate(-50%, -50%);
        }

        @keyframes spin {
            to { transform: translate(-50%, -50%) rotate(360deg); }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .form-container {
                padding: 25px;
            }
            
            .form-grid {
                grid-template-columns: 1fr;
            }
            
            .header-content {
                flex-direction: column;
                text-align: center;
            }
            
            .form-actions {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .form-container {
                padding: 20px;
            }
            
            .header-text h1 {
                font-size: 24px;
            }
            
            .section-title {
                font-size: 16px;
            }
            
            .current-photo {
                width: 150px;
                height: 150px;
            }
            
            .photo-placeholder {
                width: 150px;
                height: 150px;
            }
        }
    </style>

    <div class="edit-barang-container">

        <!-- Header Section -->
        <div class="form-header">
            <div class="header-content">
                <div class="header-icon">
                    <i class="fas fa-edit"></i>
                </div>
                <div class="header-text">
                    <h1>Edit Barang</h1>
                    <p>Perbarui informasi barang {{ $barang->NamaBarang }}</p>
                    
                    <div class="current-info">
                        <i class="fas fa-info-circle"></i>
                        <div>
                            Terakhir diubah: <span>{{ $barang->updated_at->format('d M Y H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Container -->
        <div class="form-container">
            <form action="{{ route('barangs.update', $barang->id) }}" 
                  method="POST" 
                  enctype="multipart/form-data" 
                  id="edit-barang-form">
                @csrf
                @method('PUT')

                <!-- Basic Information Section -->
                <div class="form-section">
                    <h3 class="section-title">
                        <i class="fas fa-info-circle"></i>
                        Informasi Dasar
                    </h3>
                    
                    <div class="form-grid">
                        <!-- Kategori -->
                        <div class="form-group">
                            <label for="KategoriID" class="form-label">
                                Kategori <span class="required">*</span>
                            </label>
                            <div class="select-wrapper">
                                <select name="KategoriID" 
                                        id="KategoriID" 
                                        class="form-control" 
                                        required>
                                    @foreach ($kategoris as $kategori)
                                        <option value="{{ $kategori->KategoriID }}"
                                            {{ $barang->KategoriID == $kategori->KategoriID ? 'selected' : '' }}>
                                            {{ $kategori->NamaKategori }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- Nama Barang -->
                        <div class="form-group">
                            <label for="NamaBarang" class="form-label">
                                Nama Barang <span class="required">*</span>
                            </label>
                            <input type="text" 
                                   name="NamaBarang" 
                                   id="NamaBarang" 
                                   class="form-control" 
                                   value="{{ $barang->NamaBarang }}"
                                   placeholder="Masukkan nama barang"
                                   required>
                        </div>
                    </div>

                    <div class="form-grid">
                        <!-- Harga -->
                        <div class="form-group">
                            <label for="Harga" class="form-label">
                                Harga (Rp) <span class="required">*</span>
                            </label>
                            <input type="text" 
                                   name="Harga" 
                                   id="Harga" 
                                   class="form-control" 
                                   value="{{ number_format($barang->Harga, 0, ',', '.') }}"
                                   placeholder="0"
                                   required>
                        </div>

                        <!-- Stok -->
                        <div class="form-group">
                            <label for="Stok" class="form-label">
                                Stok <span class="required">*</span>
                            </label>
                            <input type="number" 
                                   name="Stok" 
                                   id="Stok" 
                                   class="form-control" 
                                   value="{{ $barang->Stok }}"
                                   placeholder="0"
                                   min="0"
                                   required>
                            <span class="form-help">
                                @if($barang->Stok <= 10)
                                    <i class="fas fa-exclamation-circle" style="color: var(--danger);"></i>
                                    Stok rendah, pertimbangkan untuk menambah stok
                                @elseif($barang->Stok <= 30)
                                    <i class="fas fa-info-circle" style="color: var(--warning);"></i>
                                    Stok sedang
                                @else
                                    <i class="fas fa-check-circle" style="color: var(--success);"></i>
                                    Stok aman
                                @endif
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Photo Section -->
                <div class="form-section">
                    <h3 class="section-title">
                        <i class="fas fa-camera"></i>
                        Foto Barang
                    </h3>
                    
                    <!-- Current Photo -->
                    @if($barang->Foto)
                        <div class="current-photo-section">
                            <div class="current-photo-container">
                                <img src="{{ asset('storage/'.$barang->Foto) }}" 
                                     alt="{{ $barang->NamaBarang }}"
                                     class="current-photo"
                                     id="current-photo">
                                <div class="remove-photo" 
                                     id="remove-photo-btn"
                                     title="Hapus foto">
                                    <i class="fas fa-trash"></i>
                                </div>
                            </div>
                            <label for="remove_photo" class="remove-photo-label">
                                <input type="checkbox" 
                                       name="remove_photo" 
                                       id="remove_photo" 
                                       class="remove-photo-input"
                                       value="1">
                                <i class="fas fa-trash"></i>
                                Hapus foto saat ini
                            </label>
                        </div>
                    @else
                        <div class="current-photo-section">
                            <div class="photo-placeholder">
                                <i class="fas fa-image"></i>
                            </div>
                            <div class="form-help" style="text-align: center; margin-top: 10px;">
                                Belum ada foto untuk barang ini
                            </div>
                        </div>
                    @endif

                    <!-- New Photo Upload -->
                    <div class="file-upload-container" id="file-upload-container">
                        <div class="upload-icon">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <div class="upload-text">
                            <h4>Unggah Foto Baru</h4>
                            <p>Seret dan lepas file di sini atau klik untuk memilih</p>
                        </div>
                        <div class="browse-btn" id="browse-btn">
                            <i class="fas fa-folder-open"></i>
                            Pilih File Baru
                        </div>
                        <input type="file" 
                               name="Foto" 
                               id="Foto" 
                               class="file-input" 
                               accept="image/*">
                        
                        <!-- File Preview -->
                        <div class="file-preview" id="file-preview"></div>
                    </div>
                    
                    <div class="form-help">
                        <i class="fas fa-info-circle"></i>
                        Format: JPG, PNG, GIF (maks. 2MB). Kosongkan jika tidak ingin mengubah foto.
                    </div>
                </div>

                <!-- Description Section -->
                <div class="form-section">
                    <h3 class="section-title">
                        <i class="fas fa-align-left"></i>
                        Deskripsi Barang
                    </h3>
                    
                    <div class="form-group">
                        <label for="Deskripsi" class="form-label">
                            Deskripsi <span class="required">*</span>
                        </label>
                        <textarea name="Deskripsi" 
                                  id="Deskripsi" 
                                  class="form-control" 
                                  rows="4"
                                  placeholder="Masukkan deskripsi barang..."
                                  required>{{ $barang->Deskripsi }}</textarea>
                        <div class="char-counter" id="char-counter">{{ strlen($barang->Deskripsi) }}/500 karakter</div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <a href="{{ route('barangs.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i>
                        Kembali
                    </a>
                    
                    <!-- Delete Button (Optional) -->
                    <button type="button" 
                            class="btn btn-danger"
                            id="delete-btn"
                            onclick="confirmDelete()">
                        <i class="fas fa-trash"></i>
                        Hapus
                    </button>
                    
                    <button type="submit" class="btn btn-warning" id="submit-btn">
                        <i class="fas fa-save"></i>
                        Perbarui Barang
                    </button>
                </div>
            </form>
        </div>

    </div>

</div>

<!-- JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('edit-barang-form');
        const submitBtn = document.getElementById('submit-btn');
        const fileInput = document.getElementById('Foto');
        const browseBtn = document.getElementById('browse-btn');
        const fileUploadContainer = document.getElementById('file-upload-container');
        const filePreview = document.getElementById('file-preview');
        const deskripsiTextarea = document.getElementById('Deskripsi');
        const charCounter = document.getElementById('char-counter');
        const removePhotoBtn = document.getElementById('remove-photo-btn');
        const removePhotoCheckbox = document.getElementById('remove_photo');
        const currentPhoto = document.getElementById('current-photo');
        const hargaInput = document.getElementById('Harga');
        
        // Remove photo functionality
        if (removePhotoBtn && currentPhoto) {
            removePhotoBtn.addEventListener('click', function() {
                if (removePhotoCheckbox) {
                    removePhotoCheckbox.checked = !removePhotoCheckbox.checked;
                    
                    if (removePhotoCheckbox.checked) {
                        // Show confirmation and fade out current photo
                        Swal.fire({
                            title: 'Hapus Foto?',
                            text: 'Foto saat ini akan dihapus saat Anda menyimpan perubahan.',
                            icon: 'warning',
                            showCancelButton: true,
                            confirmButtonColor: '#ef4444',
                            cancelButtonColor: '#6b7280',
                            confirmButtonText: 'Ya, Hapus',
                            cancelButtonText: 'Batal'
                        }).then((result) => {
                            if (result.isConfirmed) {
                                currentPhoto.style.opacity = '0.5';
                                currentPhoto.style.filter = 'grayscale(100%)';
                                this.style.background = 'var(--gradient-danger)';
                                this.innerHTML = '<i class="fas fa-check"></i>';
                            } else {
                                removePhotoCheckbox.checked = false;
                            }
                        });
                    } else {
                        // Restore current photo
                        currentPhoto.style.opacity = '1';
                        currentPhoto.style.filter = 'grayscale(0%)';
                        this.style.background = 'var(--gradient-danger)';
                        this.innerHTML = '<i class="fas fa-trash"></i>';
                    }
                }
            });
        }
        
        // File upload handling
        browseBtn.addEventListener('click', function() {
            fileInput.click();
        });
        
        fileUploadContainer.addEventListener('click', function(e) {
            if (e.target !== browseBtn) {
                fileInput.click();
            }
        });
        
        // Drag and drop functionality
        ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
            fileUploadContainer.addEventListener(eventName, preventDefaults, false);
        });
        
        function preventDefaults(e) {
            e.preventDefault();
            e.stopPropagation();
        }
        
        ['dragenter', 'dragover'].forEach(eventName => {
            fileUploadContainer.addEventListener(eventName, highlight, false);
        });
        
        ['dragleave', 'drop'].forEach(eventName => {
            fileUploadContainer.addEventListener(eventName, unhighlight, false);
        });
        
        function highlight() {
            fileUploadContainer.classList.add('dragover');
        }
        
        function unhighlight() {
            fileUploadContainer.classList.remove('dragover');
        }
        
        fileUploadContainer.addEventListener('drop', handleDrop, false);
        
        function handleDrop(e) {
            const dt = e.dataTransfer;
            const files = dt.files;
            fileInput.files = files;
            handleFiles(files);
        }
        
        fileInput.addEventListener('change', function() {
            handleFiles(this.files);
        });
        
        function handleFiles(files) {
            const file = files[0];
            
            if (!file) return;
            
            // Validate file
            if (!file.type.match('image.*')) {
                Swal.fire({
                    icon: 'error',
                    title: 'Format tidak valid',
                    text: 'Hanya file gambar yang diperbolehkan.'
                });
                return;
            }
            
            if (file.size > 2 * 1024 * 1024) {
                Swal.fire({
                    icon: 'error',
                    title: 'Ukuran terlalu besar',
                    text: 'Ukuran file maksimal 2MB.'
                });
                return;
            }
            
            // Clear previous preview
            filePreview.innerHTML = '';
            
            // Uncheck remove photo if uploading new photo
            if (removePhotoCheckbox) {
                removePhotoCheckbox.checked = false;
                if (currentPhoto) {
                    currentPhoto.style.opacity = '1';
                    currentPhoto.style.filter = 'grayscale(0%)';
                }
                if (removePhotoBtn) {
                    removePhotoBtn.style.background = 'var(--gradient-danger)';
                    removePhotoBtn.innerHTML = '<i class="fas fa-trash"></i>';
                }
            }
            
            // Create file info
            const fileInfo = document.createElement('div');
            fileInfo.className = 'file-info';
            
            const fileIcon = document.createElement('div');
            fileIcon.className = 'file-icon';
            fileIcon.innerHTML = '<i class="fas fa-file-image"></i>';
            
            const fileDetails = document.createElement('div');
            fileDetails.className = 'file-details';
            
            const fileName = document.createElement('div');
            fileName.className = 'file-name';
            fileName.textContent = file.name;
            
            const fileSize = document.createElement('div');
            fileSize.className = 'file-size';
            fileSize.textContent = formatFileSize(file.size);
            
            const removeBtn = document.createElement('button');
            removeBtn.className = 'remove-file';
            removeBtn.innerHTML = '<i class="fas fa-times"></i>';
            removeBtn.addEventListener('click', function() {
                fileInput.value = '';
                filePreview.innerHTML = '';
            });
            
            fileDetails.appendChild(fileName);
            fileDetails.appendChild(fileSize);
            fileInfo.appendChild(fileIcon);
            fileInfo.appendChild(fileDetails);
            fileInfo.appendChild(removeBtn);
            
            // Create image preview
            const reader = new FileReader();
            reader.onload = function(e) {
                const img = document.createElement('img');
                img.src = e.target.result;
                img.className = 'preview-image';
                img.alt = 'Preview gambar baru';
                
                filePreview.appendChild(fileInfo);
                filePreview.appendChild(img);
            };
            reader.readAsDataURL(file);
        }
        
        function formatFileSize(bytes) {
            if (bytes === 0) return '0 Bytes';
            const k = 1024;
            const sizes = ['Bytes', 'KB', 'MB'];
            const i = Math.floor(Math.log(bytes) / Math.log(k));
            return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
        }
        
        // Character counter for description
        deskripsiTextarea.addEventListener('input', function() {
            const length = this.value.length;
            charCounter.textContent = `${length}/500 karakter`;
            
            if (length > 500) {
                charCounter.style.color = 'var(--danger)';
            } else if (length > 400) {
                charCounter.style.color = 'var(--warning)';
            } else {
                charCounter.style.color = 'var(--text)';
            }
        });
        
        // Price input formatting
        hargaInput.addEventListener('input', function() {
            let value = this.value.replace(/\D/g, '');
            if (value) {
                value = parseInt(value).toLocaleString('id-ID');
                this.value = value;
            }
        });
        
        // Convert formatted price back to number on form submit
        form.addEventListener('submit', function(e) {
            // Convert harga back to number
            if (hargaInput) {
                const hargaValue = hargaInput.value.replace(/\./g, '');
                hargaInput.value = hargaValue;
            }
            
            // Show loading state
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memperbarui...';
            submitBtn.classList.add('loading');
        });
        
        // Delete confirmation
        window.confirmDelete = function() {
            Swal.fire({
                title: 'Hapus Barang?',
                html: `Apakah Anda yakin ingin menghapus <strong>${document.getElementById('NamaBarang').value}</strong>?<br><br>
                      <small style="color: var(--danger);">Tindakan ini tidak dapat dibatalkan!</small>`,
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
        };
        
        // Back button confirmation if there are changes
        const backButton = document.querySelector('.btn-secondary');
        let formChanged = false;
        
        form.querySelectorAll('input, select, textarea').forEach(element => {
            const initialValue = element.value;
            element.addEventListener('input', function() {
                formChanged = true;
            });
            
            element.addEventListener('change', function() {
                formChanged = true;
            });
        });
        
        backButton.addEventListener('click', function(e) {
            if (formChanged) {
                e.preventDefault();
                Swal.fire({
                    title: 'Perubahan belum disimpan',
                    text: 'Anda memiliki perubahan yang belum disimpan. Yakin ingin kembali?',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#6b7280',
                    cancelButtonColor: '#2563eb',
                    confirmButtonText: 'Ya, Kembali',
                    cancelButtonText: 'Lanjut Edit'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = backButton.href;
                    }
                });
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
@endpush

@endsection