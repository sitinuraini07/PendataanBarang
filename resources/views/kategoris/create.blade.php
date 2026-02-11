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
            --shadow: rgba(0,0,0,.08);
            --shadow-strong: rgba(0,0,0,.15);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --radius: 12px;
            --radius-lg: 16px;
            --gradient-primary: linear-gradient(135deg, #2563eb, #4f46e5);
            --gradient-success: linear-gradient(135deg, #16a34a, #22c55e);
            --gradient-purple: linear-gradient(135deg, #8b5cf6, #a855f7);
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
            --shadow: rgba(0,0,0,.3);
            --shadow-strong: rgba(0,0,0,.5);
            --gradient-primary: linear-gradient(135deg, #60a5fa, #818cf8);
            --gradient-success: linear-gradient(135deg, #34d399, #22c55e);
            --gradient-purple: linear-gradient(135deg, #a78bfa, #c084fc);
        }

        .add-kategori-container {
            animation: fadeSlide 0.8s ease forwards;
            opacity: 0;
            max-width: 600px;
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
            background: var(--gradient-purple);
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 32px;
            color: white;
            box-shadow: 0 8px 20px rgba(139, 92, 246, 0.3);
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
            background: var(--gradient-purple);
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 18px;
        }

        /* Form Groups */
        .form-group {
            margin-bottom: 25px;
            position: relative;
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
            border-color: var(--purple);
            background: var(--card);
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.1);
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

        /* Input with Icon */
        .input-with-icon {
            position: relative;
        }

        .input-icon {
            position: absolute;
            left: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text);
            opacity: 0.6;
            font-size: 18px;
        }

        .input-with-icon .form-control {
            padding-left: 50px;
        }

        /* Textarea */
        textarea.form-control {
            resize: vertical;
            min-height: 120px;
            line-height: 1.6;
            font-family: 'Nunito', sans-serif;
        }

        /* Character Counter */
        .char-counter {
            text-align: right;
            font-size: 12px;
            color: var(--text);
            opacity: 0.7;
            margin-top: 5px;
        }

        /* Category Preview */
        .category-preview {
            background: var(--bg);
            border-radius: var(--radius);
            padding: 20px;
            margin-top: 25px;
            border: 2px dashed var(--bg-secondary);
            transition: var(--transition);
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
            color: var(--purple);
        }

        .preview-content {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .preview-icon {
            width: 50px;
            height: 50px;
            background: var(--gradient-purple);
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: white;
            flex-shrink: 0;
        }

        .preview-text h4 {
            font-size: 18px;
            font-weight: 700;
            color: var(--title);
            margin-bottom: 5px;
        }

        .preview-text p {
            font-size: 14px;
            color: var(--text);
            opacity: 0.8;
            margin: 0;
            line-height: 1.5;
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

        .btn-success {
            background: var(--gradient-success);
            color: white;
            box-shadow: 0 8px 20px rgba(22, 163, 74, 0.2);
        }

        .btn-success:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(22, 163, 74, 0.3);
        }

        .btn-secondary {
            background: var(--bg-secondary);
            color: var(--text);
        }

        .btn-secondary:hover {
            background: var(--bg);
            transform: translateY(-2px);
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
            border-top-color: var(--success);
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            transform: translate(-50%, -50%);
        }

        @keyframes spin {
            to { transform: translate(-50%, -50%) rotate(360deg); }
        }

        /* Error Messages */
        .error-message {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(220, 38, 38, 0.1));
            border-left: 4px solid var(--danger);
            padding: 16px 20px;
            border-radius: var(--radius);
            margin-bottom: 30px;
            animation: slideDown 0.3s ease;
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

        .error-list {
            margin: 8px 0 0 20px;
            padding: 0;
            color: var(--text);
        }

        .error-list li {
            margin-bottom: 5px;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .form-container {
                padding: 25px;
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
            
            .preview-content {
                flex-direction: column;
                text-align: center;
            }
        }
    </style>

    <div class="add-kategori-container">

        <!-- Header Section -->
        <div class="form-header">
            <div class="header-content">
                <div class="header-icon">
                    <i class="fas fa-folder-plus"></i>
                </div>
                <div class="header-text">
                    <h1>Tambah Kategori Baru</h1>
                    <p>Buat kategori baru untuk mengorganisir barang Anda</p>
                </div>
            </div>
        </div>

        <!-- Form Container -->
        <div class="form-container">
            
            <!-- Error Messages -->
            @if ($errors->any())
                <div class="error-message">
                    <strong style="color: var(--danger);">
                        <i class="fas fa-exclamation-circle"></i>
                        Terjadi Kesalahan
                    </strong>
                    <ul class="error-list">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('kategoris.store') }}" method="POST" id="kategori-form">
                @csrf

                <!-- Basic Information Section -->
                <div class="form-section">
                    <h3 class="section-title">
                        <i class="fas fa-info-circle"></i>
                        Informasi Kategori
                    </h3>
                    
                    <!-- Nama Kategori -->
                    <div class="form-group">
                        <label for="NamaKategori" class="form-label">
                            Nama Kategori <span class="required">*</span>
                        </label>
                        <div class="input-with-icon">
                            <i class="fas fa-tag input-icon"></i>
                            <input type="text" 
                                   name="NamaKategori" 
                                   id="NamaKategori" 
                                   class="form-control {{ $errors->has('NamaKategori') ? 'error' : '' }}" 
                                   value="{{ old('NamaKategori') }}"
                                   placeholder="Contoh: Elektronik, Pakaian, Makanan"
                                   required
                                   maxlength="100">
                        </div>
                        <div class="char-counter" id="name-counter">0/100 karakter</div>
                        @if($errors->has('NamaKategori'))
                            <span class="form-help" style="color: var(--danger);">
                                {{ $errors->first('NamaKategori') }}
                            </span>
                        @else
                            <span class="form-help">
                                Gunakan nama yang singkat dan deskriptif
                            </span>
                        @endif
                    </div>

                    <!-- Deskripsi -->
                    <div class="form-group">
                        <label for="Deskripsi" class="form-label">
                            Deskripsi <span class="required">*</span>
                        </label>
                        <div class="input-with-icon">
                            <i class="fas fa-align-left input-icon"></i>
                            <textarea name="Deskripsi" 
                                      id="Deskripsi" 
                                      class="form-control {{ $errors->has('Deskripsi') ? 'error' : '' }}" 
                                      rows="4"
                                      placeholder="Jelaskan tentang kategori ini..."
                                      required
                                      maxlength="500">{{ old('Deskripsi') }}</textarea>
                        </div>
                        <div class="char-counter" id="desc-counter">0/500 karakter</div>
                        @if($errors->has('Deskripsi'))
                            <span class="form-help" style="color: var(--danger);">
                                {{ $errors->first('Deskripsi') }}
                            </span>
                        @else
                            <span class="form-help">
                                Jelaskan jenis barang yang termasuk dalam kategori ini
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Preview Section -->
                <div class="category-preview" id="category-preview">
                    <div class="preview-title">
                        <i class="fas fa-eye"></i>
                        Pratinjau Kategori
                    </div>
                    <div class="preview-content">
                        <div class="preview-icon">
                            <i class="fas fa-folder"></i>
                        </div>
                        <div class="preview-text">
                            <h4 id="preview-name">Nama Kategori</h4>
                            <p id="preview-desc">Deskripsi kategori akan muncul di sini</p>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <a href="{{ route('kategoris.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i>
                        Kembali
                    </a>
                    <button type="submit" class="btn btn-success" id="submit-btn">
                        <i class="fas fa-save"></i>
                        Simpan Kategori
                    </button>
                </div>
            </form>
        </div>

    </div>

</div>

<!-- JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('kategori-form');
        const submitBtn = document.getElementById('submit-btn');
        const nameInput = document.getElementById('NamaKategori');
        const descInput = document.getElementById('Deskripsi');
        const nameCounter = document.getElementById('name-counter');
        const descCounter = document.getElementById('desc-counter');
        const previewName = document.getElementById('preview-name');
        const previewDesc = document.getElementById('preview-desc');
        const categoryPreview = document.getElementById('category-preview');
        
        // Update preview in real-time
        nameInput.addEventListener('input', function() {
            const value = this.value || 'Nama Kategori';
            previewName.textContent = value;
            
            // Update character counter
            const length = this.value.length;
            nameCounter.textContent = `${length}/100 karakter`;
            
            // Update counter color
            if (length > 90) {
                nameCounter.style.color = 'var(--danger)';
            } else if (length > 70) {
                nameCounter.style.color = 'var(--warning)';
            } else {
                nameCounter.style.color = 'var(--text)';
            }
            
            // Show/hide preview based on input
            if (this.value.trim()) {
                categoryPreview.style.opacity = '1';
                categoryPreview.style.borderColor = 'var(--purple)';
            } else {
                categoryPreview.style.opacity = '0.8';
                categoryPreview.style.borderColor = 'var(--bg-secondary)';
            }
        });
        
        descInput.addEventListener('input', function() {
            const value = this.value || 'Deskripsi kategori akan muncul di sini';
            previewDesc.textContent = value;
            
            // Update character counter
            const length = this.value.length;
            descCounter.textContent = `${length}/500 karakter`;
            
            // Update counter color
            if (length > 450) {
                descCounter.style.color = 'var(--danger)';
            } else if (length > 350) {
                descCounter.style.color = 'var(--warning)';
            } else {
                descCounter.style.color = 'var(--text)';
            }
        });
        
        // Initialize counters
        nameInput.dispatchEvent(new Event('input'));
        descInput.dispatchEvent(new Event('input'));
        
        // Form validation
        form.addEventListener('submit', function(e) {
            let isValid = true;
            
            // Clear previous errors
            nameInput.classList.remove('error');
            descInput.classList.remove('error');
            
            // Validate name
            if (!nameInput.value.trim()) {
                nameInput.classList.add('error');
                isValid = false;
                
                // Add error message if not exists
                if (!nameInput.nextElementSibling || !nameInput.nextElementSibling.classList.contains('form-help')) {
                    const errorSpan = document.createElement('span');
                    errorSpan.className = 'form-help';
                    errorSpan.style.color = 'var(--danger)';
                    errorSpan.textContent = 'Nama kategori tidak boleh kosong';
                    nameInput.parentNode.appendChild(errorSpan);
                }
            }
            
            // Validate description
            if (!descInput.value.trim()) {
                descInput.classList.add('error');
                isValid = false;
                
                // Add error message if not exists
                if (!descInput.nextElementSibling || !descInput.nextElementSibling.classList.contains('form-help')) {
                    const errorSpan = document.createElement('span');
                    errorSpan.className = 'form-help';
                    errorSpan.style.color = 'var(--danger)';
                    errorSpan.textContent = 'Deskripsi tidak boleh kosong';
                    descInput.parentNode.appendChild(errorSpan);
                }
            }
            
            if (!isValid) {
                e.preventDefault();
                
                // Add shake animation to form
                form.style.animation = 'none';
                setTimeout(() => {
                    form.style.animation = 'shake 0.5s ease-in-out';
                }, 10);
                
                // Scroll to first error
                const firstError = form.querySelector('.error');
                if (firstError) {
                    firstError.scrollIntoView({ behavior: 'smooth', block: 'center' });
                }
            } else {
                // Show loading state
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Menyimpan...';
                submitBtn.classList.add('loading');
            }
        });
        
        // Real-time validation
        [nameInput, descInput].forEach(input => {
            input.addEventListener('input', function() {
                this.classList.remove('error');
                
                // Remove error message
                const errorSpan = this.nextElementSibling;
                if (errorSpan && errorSpan.classList.contains('form-help') && errorSpan.style.color === 'var(--danger)') {
                    errorSpan.remove();
                }
            });
        });
        
        // Add shake animation CSS
        const style = document.createElement('style');
        style.textContent = `
            @keyframes shake {
                0%, 100% { transform: translateX(0); }
                25% { transform: translateX(-5px); }
                75% { transform: translateX(5px); }
            }
        `;
        document.head.appendChild(style);
        
        // Back button confirmation
        const backButton = document.querySelector('.btn-secondary');
        if (backButton) {
            backButton.addEventListener('click', function(e) {
                if (nameInput.value.trim() || descInput.value.trim()) {
                    e.preventDefault();
                    
                    Swal.fire({
                        title: 'Perubahan belum disimpan',
                        text: 'Anda memiliki data yang belum disimpan. Yakin ingin kembali?',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#6b7280',
                        cancelButtonColor: '#8b5cf6',
                        confirmButtonText: 'Ya, Kembali',
                        cancelButtonText: 'Lanjutkan'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = backButton.href;
                        }
                    });
                }
            });
        }
        
        // Auto-focus on name input
        setTimeout(() => {
            nameInput.focus();
        }, 300);
        
        // Add hover effect to preview
        categoryPreview.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
            this.style.boxShadow = '0 8px 25px var(--shadow)';
        });
        
        categoryPreview.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            this.style.boxShadow = 'none';
        });
    });
</script>

<!-- SweetAlert2 for confirmation dialogs -->
@push('css')
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
@endpush

@push('js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
@endpush

@endsection