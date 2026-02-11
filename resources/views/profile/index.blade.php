<form action="{{ route('profile') }}" method="POST" enctype="multipart/form-data">

    @csrf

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
            --warning: #f59e0b;
            --danger: #ef4444;
            --info: #06b6d4;
            --shadow: rgba(0,0,0,.12);
            --shadow-strong: rgba(0,0,0,.2);
            --transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            --radius: 12px;
            --radius-lg: 20px;
            --gradient-primary: linear-gradient(135deg, #2563eb, #4f46e5);
            --gradient-success: linear-gradient(135deg, #16a34a, #22c55e);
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
        }

        .profile-form {
            max-width: 800px;
            margin: 0 auto;
            padding: 40px;
            animation: fadeSlide 0.6s ease-out;
        }

        @keyframes fadeSlide {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-header {
            text-align: center;
            margin-bottom: 40px;
            padding-bottom: 25px;
            border-bottom: 1px solid var(--bg-secondary);
        }

        .form-header h1 {
            font-size: 32px;
            font-weight: 800;
            color: var(--title);
            margin-bottom: 10px;
            background: var(--gradient-primary);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .form-header p {
            color: var(--text);
            font-size: 16px;
            opacity: 0.8;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 30px;
            margin-bottom: 40px;
        }

        @media (max-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr;
            }
        }

        .form-section {
            background: var(--card);
            border-radius: var(--radius-lg);
            padding: 30px;
            box-shadow: 0 10px 30px var(--shadow);
            border: 1px solid var(--bg-secondary);
        }

        .section-title {
            font-size: 20px;
            font-weight: 700;
            color: var(--title);
            margin-bottom: 25px;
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

        .form-input {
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

        .form-input:focus {
            outline: none;
            border-color: var(--primary);
            background: var(--card);
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
        }

        .form-input:disabled {
            background: var(--bg-secondary);
            color: var(--text);
            opacity: 0.7;
            cursor: not-allowed;
        }

        .form-input.error {
            border-color: var(--danger);
        }

        .form-help {
            font-size: 13px;
            color: var(--text);
            opacity: 0.7;
            margin-top: 6px;
            display: block;
        }

        /* Photo Upload Section */
        .photo-upload-container {
            text-align: center;
        }

        .current-photo {
            width: 150px;
            height: 150px;
            border-radius: 50%;
            margin: 0 auto 25px;
            position: relative;
            border: 5px solid var(--bg-secondary);
            box-shadow: 0 10px 25px var(--shadow);
            overflow: hidden;
            transition: var(--transition);
        }

        .current-photo:hover {
            transform: scale(1.05);
            box-shadow: 0 15px 35px var(--shadow-strong);
        }

        .current-photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .photo-placeholder {
            width: 100%;
            height: 100%;
            background: var(--gradient-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 48px;
            font-weight: 700;
        }

        .photo-upload-wrapper {
            position: relative;
            margin-bottom: 20px;
        }

        .file-upload {
            display: none;
        }

        .upload-button {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            background: var(--bg-secondary);
            color: var(--text);
            padding: 12px 24px;
            border-radius: var(--radius);
            font-weight: 600;
            cursor: pointer;
            transition: var(--transition);
            border: 2px dashed var(--bg-secondary);
        }

        .upload-button:hover {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
        }

        .file-name {
            margin-top: 10px;
            font-size: 14px;
            color: var(--text);
            opacity: 0.8;
        }

        .photo-requirements {
            background: var(--bg);
            border-radius: var(--radius);
            padding: 15px;
            margin-top: 20px;
            font-size: 13px;
            color: var(--text);
            opacity: 0.8;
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
        }

        .btn-primary {
            background: var(--gradient-primary);
            color: white;
            box-shadow: 0 8px 20px rgba(37, 99, 235, 0.2);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(37, 99, 235, 0.3);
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

        /* Success Message */
        .success-message {
            background: linear-gradient(135deg, rgba(22, 163, 74, 0.1), rgba(34, 197, 94, 0.1));
            border-left: 4px solid var(--success);
            padding: 16px 20px;
            border-radius: var(--radius);
            margin-bottom: 30px;
            display: flex;
            align-items: center;
            gap: 12px;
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

        .success-message i {
            color: var(--success);
            font-size: 20px;
        }

        /* Error Message */
        .error-message {
            background: linear-gradient(135deg, rgba(239, 68, 68, 0.1), rgba(220, 38, 38, 0.1));
            border-left: 4px solid var(--danger);
            padding: 16px 20px;
            border-radius: var(--radius);
            margin-bottom: 30px;
            animation: shake 0.5s ease-in-out;
        }

        @keyframes shake {
            0%, 100% { transform: translateX(0); }
            25% { transform: translateX(-5px); }
            75% { transform: translateX(5px); }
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
            border-top-color: var(--primary);
            border-radius: 50%;
            animation: spin 0.8s linear infinite;
            transform: translate(-50%, -50%);
        }

        @keyframes spin {
            to { transform: translate(-50%, -50%) rotate(360deg); }
        }

        /* Responsive */
        @media (max-width: 576px) {
            .profile-form {
                padding: 20px;
            }
            
            .form-header h1 {
                font-size: 24px;
            }
            
            .form-section {
                padding: 20px;
            }
            
            .form-actions {
                flex-direction: column;
            }
            
            .btn {
                width: 100%;
            }
        }
    </style>

    <!-- Form Header -->
    <div class="form-header">
        <h1>Edit Profil</h1>
        <p>Kelola informasi profil dan foto Anda</p>
    </div>

    <!-- Success/Error Messages -->
    @if(session('success'))
        <div class="success-message">
            <i class="fas fa-check-circle"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if($errors->any())
        <div class="error-message">
            <strong>Terjadi kesalahan:</strong>
            <ul style="margin: 8px 0 0 20px; padding: 0;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Form Content -->
    <div class="form-grid">
        <!-- Left Column - Photo Upload -->
        <div class="form-section photo-upload-container">
            <h2 class="section-title">
                <i class="fas fa-camera"></i>
                Foto Profil
            </h2>

            <!-- Current Photo -->
            <div class="current-photo" id="current-photo">
                @if(auth()->user()->photo)
                    <img src="{{ asset('storage/'.auth()->user()->photo) }}" 
                         alt="{{ auth()->user()->name }}"
                         id="photo-preview">
                @else
                    <div class="photo-placeholder" id="photo-placeholder">
                        {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                    </div>
                @endif
            </div>

            <!-- File Upload -->
            <div class="photo-upload-wrapper">
                <input type="file" 
                       name="photo" 
                       id="photo-input" 
                       class="file-upload" 
                       accept="image/*">
                <label for="photo-input" class="upload-button">
                    <i class="fas fa-cloud-upload-alt"></i>
                    Unggah Foto Baru
                </label>
                <div class="file-name" id="file-name">
                    Tidak ada file dipilih
                </div>
            </div>

            <!-- Requirements -->
            <div class="photo-requirements">
                <i class="fas fa-info-circle" style="margin-right: 5px;"></i>
                Format: JPG, PNG, GIF (max 2MB)
            </div>
        </div>

        <!-- Right Column - Personal Info -->
        <div class="form-section">
            <h2 class="section-title">
                <i class="fas fa-user"></i>
                Informasi Pribadi
            </h2>

            <!-- Name -->
<div class="form-group">
    <label for="name" class="form-label">
        Nama Lengkap <span class="required">*</span>
    </label>

    <input
        type="text"
        id="name"
        name="name"
        value="{{ auth()->user()->name }}"
        class="form-input {{ $errors->has('name') ? 'error' : '' }}"
        placeholder="Masukkan nama lengkap"
        required
    >

    @if($errors->has('name'))
        <span class="form-help" style="color: var(--danger);">
            {{ $errors->first('name') }}
        </span>
    @endif
</div>


            <!-- Email (Read-only) -->
            <div class="form-group">
                <label for="email" class="form-label">Email</label>
                <input type="email" 
                       id="email" 
                       value="{{ auth()->user()->email }}"
                       class="form-input"
                       disabled>
                <span class="form-help">Email tidak dapat diubah</span>
            </div>

            <!-- Join Date (Read-only) -->
            <div class="form-group">
                <label for="joined" class="form-label">Bergabung Sejak</label>
                <input type="text" 
                       id="joined" 
                       value="{{ auth()->user()->created_at->format('d F Y') }}"
                       class="form-input"
                       disabled>
            </div>
        </div>
    </div>

    <!-- Form Actions -->
    <div class="form-actions">
        <a href="{{ url()->previous() }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i>
            Kembali
        </a>
        <button type="submit" class="btn btn-primary" id="submit-btn">
            <i class="fas fa-save"></i>
            Simpan Perubahan
        </button>
    </div>
</form>

<!-- JavaScript -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const photoInput = document.getElementById('photo-input');
        const photoPreview = document.getElementById('photo-preview');
        const photoPlaceholder = document.getElementById('photo-placeholder');
        const currentPhoto = document.getElementById('current-photo');
        const fileName = document.getElementById('file-name');
        const form = document.getElementById('profile-form');
        const submitBtn = document.getElementById('submit-btn');
        const nameInput = document.getElementById('name');

        // Handle photo upload preview
        photoInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            
            if (file) {
                // Update file name
                fileName.textContent = file.name;
                
                // Check file size (max 2MB)
                if (file.size > 2 * 1024 * 1024) {
                    alert('Ukuran file terlalu besar. Maksimal 2MB.');
                    this.value = '';
                    fileName.textContent = 'Tidak ada file dipilih';
                    return;
                }
                
                // Check file type
                if (!file.type.match('image.*')) {
                    alert('Hanya file gambar yang diperbolehkan.');
                    this.value = '';
                    fileName.textContent = 'Tidak ada file dipilih';
                    return;
                }
                
                // Preview image
                const reader = new FileReader();
                reader.onload = function(e) {
                    // Create new image preview
                    if (!photoPreview) {
                        const img = document.createElement('img');
                        img.id = 'photo-preview';
                        img.alt = 'Preview foto';
                        img.style.width = '100%';
                        img.style.height = '100%';
                        img.style.objectFit = 'cover';
                        
                        // Remove placeholder if exists
                        if (photoPlaceholder) {
                            photoPlaceholder.remove();
                        }
                        
                        currentPhoto.appendChild(img);
                        img.src = e.target.result;
                    } else {
                        photoPreview.src = e.target.result;
                    }
                    
                    // Add zoom animation
                    currentPhoto.style.transform = 'scale(1.05)';
                    setTimeout(() => {
                        currentPhoto.style.transform = 'scale(1)';
                    }, 300);
                };
                reader.readAsDataURL(file);
            } else {
                fileName.textContent = 'Tidak ada file dipilih';
            }
        });

        // Form validation
        form.addEventListener('submit', function(e) {
            let isValid = true;
            
            // Clear previous errors
            nameInput.classList.remove('error');
            
            // Validate name
            if (!nameInput.value.trim()) {
                nameInput.classList.add('error');
                isValid = false;
                
                // Add error message if not exists
                if (!nameInput.nextElementSibling || !nameInput.nextElementSibling.classList.contains('form-help')) {
                    const errorSpan = document.createElement('span');
                    errorSpan.className = 'form-help';
                    errorSpan.style.color = 'var(--danger)';
                    errorSpan.textContent = 'Nama tidak boleh kosong';
                    nameInput.parentNode.appendChild(errorSpan);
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
        nameInput.addEventListener('input', function() {
            this.classList.remove('error');
            
            // Remove error message
            const errorSpan = this.nextElementSibling;
            if (errorSpan && errorSpan.classList.contains('form-help') && errorSpan.style.color === 'var(--danger)') {
                errorSpan.remove();
            }
        });

        // Character counter for name
        nameInput.addEventListener('input', function() {
            const charCount = this.value.length;
            const counter = document.getElementById('char-count') || document.createElement('span');
            
            if (!document.getElementById('char-count')) {
                counter.id = 'char-count';
                counter.className = 'form-help';
                this.parentNode.appendChild(counter);
            }
            
            counter.textContent = `${charCount} karakter`;
            
            if (charCount > 50) {
                counter.style.color = 'var(--danger)';
            } else if (charCount > 30) {
                counter.style.color = 'var(--warning)';
            } else {
                counter.style.color = 'var(--text)';
            }
        });

        // Trigger character counter on load
        setTimeout(() => {
            nameInput.dispatchEvent(new Event('input'));
        }, 100);

        // Add hover effect to photo upload
        const uploadButton = document.querySelector('.upload-button');
        if (uploadButton) {
            uploadButton.addEventListener('mouseenter', function() {
                currentPhoto.style.transform = 'scale(1.05)';
            });
            
            uploadButton.addEventListener('mouseleave', function() {
                currentPhoto.style.transform = 'scale(1)';
            });
        }

        // Handle form reset
        const backButton = document.querySelector('.btn-secondary');
        if (backButton) {
            backButton.addEventListener('click', function(e) {
                if (!confirm('Perubahan yang belum disimpan akan hilang. Lanjutkan?')) {
                    e.preventDefault();
                }
            });
        }
    });
</script>