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
            --gradient-warning: linear-gradient(135deg, #f59e0b, #f97316);
            --gradient-purple: linear-gradient(135deg, #8b5cf6, #a855f7);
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
            --purple: #a78bfa;
            --shadow: rgba(0,0,0,.3);
            --shadow-strong: rgba(0,0,0,.5);
            --gradient-warning: linear-gradient(135deg, #fbbf24, #f97316);
            --gradient-purple: linear-gradient(135deg, #a78bfa, #c084fc);
            --gradient-danger: linear-gradient(135deg, #f87171, #dc2626);
        }

        .edit-kategori-container {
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

        /* Current Info Section */
        .current-info-section {
            background: var(--bg);
            border-radius: var(--radius);
            padding: 20px;
            margin-top: 15px;
            border-left: 4px solid var(--purple);
        }

        .current-info-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--title);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .current-info-title i {
            color: var(--purple);
        }

        .current-info-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 15px;
        }

        .info-item {
            font-size: 13px;
        }

        .info-label {
            color: var(--text);
            opacity: 0.7;
            margin-bottom: 3px;
        }

        .info-value {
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

        /* Preview Section */
        .preview-section {
            background: var(--bg);
            border-radius: var(--radius);
            padding: 25px;
            margin-top: 25px;
            border: 2px solid var(--bg-secondary);
            transition: var(--transition);
        }

        .preview-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--title);
            margin-bottom: 20px;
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
            width: 60px;
            height: 60px;
            background: var(--gradient-purple);
            border-radius: var(--radius);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            color: white;
            flex-shrink: 0;
        }

        .preview-text h4 {
            font-size: 18px;
            font-weight: 700;
            color: var(--title);
            margin-bottom: 8px;
            transition: var(--transition);
        }

        .preview-text p {
            font-size: 14px;
            color: var(--text);
            opacity: 0.8;
            margin: 0;
            line-height: 1.6;
            transition: var(--transition);
        }

        /* Stats Badge */
        .stats-badge {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            background: var(--gradient-primary);
            color: white;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            margin-top: 10px;
        }

        /* Form Actions */
        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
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
                gap: 15px;
                align-items: stretch;
            }
            
            .btn {
                width: 100%;
            }
            
            .current-info-grid {
                grid-template-columns: 1fr;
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
            
            .stats-badge {
                margin-top: 5px;
            }
        }
    </style>

    <div class="edit-kategori-container">

        <!-- Header Section -->
        <div class="form-header">
            <div class="header-content">
                <div class="header-icon">
                    <i class="fas fa-edit"></i>
                </div>
                <div class="header-text">
                    <h1>Edit Kategori</h1>
                    <p>Perbarui informasi kategori "{{ $kategori->NamaKategori }}"</p>
                    
                    <!-- Current Info Section -->
                    <div class="current-info-section">
                        <div class="current-info-title">
                            <i class="fas fa-info-circle"></i>
                            Informasi Saat Ini
                        </div>
                        <div class="current-info-grid">
                            <div class="info-item">
                                <div class="info-label">Dibuat Pada</div>
                                <div class="info-value">{{ $kategori->created_at->format('d F Y H:i') }}</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">Terakhir Diubah</div>
                                <div class="info-value">{{ $kategori->updated_at->format('d F Y H:i') }}</div>
                            </div>
                            <div class="info-item">
                                <div class="info-label">Jumlah Barang</div>
                                <div class="info-value">{{ $kategori->barangs_count ?? 0 }} barang</div>
                            </div>
                        </div>
                    </div>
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

            <form action="{{ route('kategoris.update', $kategori->KategoriID) }}" 
                  method="POST" 
                  id="edit-kategori-form">
                @csrf
                @method('PUT')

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
                                   value="{{ old('NamaKategori', $kategori->NamaKategori) }}"
                                   placeholder="Contoh: Elektronik, Pakaian, Makanan"
                                   required
                                   maxlength="100">
                        </div>
                        <div class="char-counter" id="name-counter">{{ strlen(old('NamaKategori', $kategori->NamaKategori)) }}/100 karakter</div>
                        @if($errors->has('NamaKategori'))
                            <span class="form-help" style="color: var(--danger);">
                                {{ $errors->first('NamaKategori') }}
                            </span>
                        @else
                            <span class="form-help">
                                Nama kategori yang singkat dan deskriptif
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
                                      maxlength="500">{{ old('Deskripsi', $kategori->Deskripsi) }}</textarea>
                        </div>
                        <div class="char-counter" id="desc-counter">{{ strlen(old('Deskripsi', $kategori->Deskripsi)) }}/500 karakter</div>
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
                <div class="preview-section" id="preview-section">
                    <div class="preview-title">
                        <i class="fas fa-eye"></i>
                        Pratinjau Perubahan
                    </div>
                    <div class="preview-content">
                        <div class="preview-icon">
                            <i class="fas fa-folder"></i>
                        </div>
                        <div class="preview-text">
                            <h4 id="preview-name">{{ $kategori->NamaKategori }}</h4>
                            <p id="preview-desc">{{ $kategori->Deskripsi }}</p>
                            @if($kategori->barangs_count ?? 0)
                                <div class="stats-badge">
                                    <i class="fas fa-box"></i>
                                    {{ $kategori->barangs_count ?? 0 }} barang
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="form-actions">
                    <div>
                        <a href="{{ route('kategoris.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i>
                            Kembali
                        </a>
                    </div>
                    
                    <div style="display: flex; gap: 10px;">
                        <button type="button" class="btn btn-danger" id="delete-btn">
                            <i class="fas fa-trash"></i>
                            Hapus
                        </button>
                        
                        <button type="submit" class="btn btn-warning" id="submit-btn">
                            <i class="fas fa-save"></i>
                            Perbarui Kategori
                        </button>
                    </div>
                </div>
            </form>
        </div>

    </div>

</div>

<!-- JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const form = document.getElementById('edit-kategori-form');
        const submitBtn = document.getElementById('submit-btn');
        const deleteBtn = document.getElementById('delete-btn');
        const nameInput = document.getElementById('NamaKategori');
        const descInput = document.getElementById('Deskripsi');
        const nameCounter = document.getElementById('name-counter');
        const descCounter = document.getElementById('desc-counter');
        const previewName = document.getElementById('preview-name');
        const previewDesc = document.getElementById('preview-desc');
        const previewSection = document.getElementById('preview-section');
        
        // Get initial values
        const initialName = nameInput.value;
        const initialDesc = descInput.value;
        let formChanged = false;
        
        // Update preview in real-time
        function updatePreview() {
            previewName.textContent = nameInput.value || 'Nama Kategori';
            previewDesc.textContent = descInput.value || 'Deskripsi kategori';
            
            // Update character counters
            const nameLength = nameInput.value.length;
            const descLength = descInput.value.length;
            
            nameCounter.textContent = `${nameLength}/100 karakter`;
            descCounter.textContent = `${descLength}/500 karakter`;
            
            // Update counter colors
            nameCounter.style.color = nameLength > 90 ? 'var(--danger)' : 
                                     nameLength > 70 ? 'var(--warning)' : 'var(--text)';
            
            descCounter.style.color = descLength > 450 ? 'var(--danger)' : 
                                     descLength > 350 ? 'var(--warning)' : 'var(--text)';
            
            // Check if form has changed
            formChanged = (nameInput.value !== initialName) || (descInput.value !== initialDesc);
            
            // Highlight preview if changes were made
            if (formChanged) {
                previewSection.style.borderColor = 'var(--warning)';
                previewSection.style.boxShadow = '0 5px 15px rgba(245, 158, 11, 0.1)';
                previewName.style.color = 'var(--warning)';
            } else {
                previewSection.style.borderColor = 'var(--bg-secondary)';
                previewSection.style.boxShadow = 'none';
                previewName.style.color = 'var(--title)';
            }
        }
        
        // Attach event listeners
        nameInput.addEventListener('input', updatePreview);
        descInput.addEventListener('input', updatePreview);
        
        // Initialize preview
        updatePreview();
        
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
                
                // Add shake animation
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
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memperbarui...';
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
        
        // Delete button functionality
        if (deleteBtn) {
            deleteBtn.addEventListener('click', function() {
                Swal.fire({
                    title: 'Hapus Kategori?',
                    html: `Apakah Anda yakin ingin menghapus kategori <strong>"${nameInput.value}"</strong>?<br><br>
                          <div style="text-align: left; margin: 15px 0; padding: 15px; background: var(--bg-secondary); border-radius: var(--radius);">
                              <div><strong>Detail:</strong></div>
                              <div>• Barang dalam kategori: {{ $kategori->barangs_count ?? 0 }} barang</div>
                              <div>• Dibuat: {{ $kategori->created_at->format('d M Y') }}</div>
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
                        deleteForm.action = '{{ route("kategoris.destroy", $kategori->KategoriID) }}';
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
        
        // Back button confirmation
        const backButton = document.querySelector('.btn-secondary');
        if (backButton) {
            backButton.addEventListener('click', function(e) {
                if (formChanged) {
                    e.preventDefault();
                    
                    Swal.fire({
                        title: 'Perubahan belum disimpan',
                        text: 'Anda memiliki perubahan yang belum disimpan. Yakin ingin kembali?',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#6b7280',
                        cancelButtonColor: '#8b5cf6',
                        confirmButtonText: 'Ya, Kembali',
                        cancelButtonText: 'Lanjut Edit'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = backButton.href;
                        }
                    });
                }
            });
        }
        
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
        
        // Hover effect for preview section
        previewSection.addEventListener('mouseenter', function() {
            this.style.transform = 'translateY(-2px)';
            this.style.boxShadow = '0 10px 25px var(--shadow)';
        });
        
        previewSection.addEventListener('mouseleave', function() {
            this.style.transform = 'translateY(0)';
            if (!formChanged) {
                this.style.boxShadow = 'none';
            }
        });
        
        // Auto-focus on name input
        setTimeout(() => {
            nameInput.focus();
            nameInput.select();
        }, 300);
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