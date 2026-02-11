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
            color: var(--primary);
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
            color: var(--primary);
            font-size: 16px;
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
            box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
            background: var(--card);
        }

        .form-control.error {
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

        textarea.form-control {
            min-height: 120px;
            resize: vertical;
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
            background: var(--gradient-success);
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
            box-shadow: 0 8px 20px rgba(22, 163, 74, 0.2);
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 30px rgba(22, 163, 74, 0.3);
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

        /* Form Steps */
        .form-steps {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 40px;
        }

        .step {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .step-number {
            width: 36px;
            height: 36px;
            background: var(--bg-secondary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            color: var(--text);
            transition: var(--transition);
        }

        .step.active .step-number {
            background: var(--gradient-primary);
            color: white;
            transform: scale(1.1);
        }

        .step-label {
            font-size: 14px;
            font-weight: 700;
            color: var(--text);
            opacity: 0.7;
            transition: var(--transition);
        }

        .step.active .step-label {
            color: var(--primary);
            opacity: 1;
        }

        .step-line {
            flex: 1;
            height: 2px;
            background: var(--bg-secondary);
            margin: 0 10px;
        }

        /* Form Tips */
        .form-tips {
            background: var(--bg-secondary);
            border-radius: var(--radius);
            padding: 20px;
            margin-top: 30px;
        }

        .tips-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--title);
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .tips-title i {
            color: var(--info);
        }

        .tips-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .tips-list li {
            padding: 8px 0;
            color: var(--text);
            font-size: 14px;
            display: flex;
            align-items: flex-start;
            gap: 10px;
        }

        .tips-list li:before {
            content: '•';
            color: var(--primary);
            font-weight: bold;
            font-size: 16px;
            margin-top: -2px;
        }

        /* Required Indicator */
        .required:after {
            content: ' *';
            color: var(--danger);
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
            
            .form-steps {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }
            
            .step-line {
                display: none;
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
    </style>

    <div class="create-container">

        <!-- Header Section -->
        <div class="header-section">
            <div class="header-content">
                <div class="page-header">
                    <div class="page-icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <div class="page-title">
                        <h1>Tambah Supplier Baru</h1>
                        <p>Tambahkan informasi supplier baru ke dalam sistem</p>
                    </div>
                </div>
                <a href="{{ route('supplier.index') }}" class="back-btn">
                    <i class="fas fa-arrow-left"></i>
                    Kembali ke Daftar
                </a>
            </div>
        </div>

        <!-- Form Steps -->
        <div class="form-steps">
            <div class="step active">
                <div class="step-number">1</div>
                <div class="step-label">Data Supplier</div>
            </div>
            <div class="step-line"></div>
            <div class="step">
                <div class="step-number">2</div>
                <div class="step-label">Verifikasi</div>
            </div>
        </div>

        <!-- Form Section -->
        <div class="form-section">
            <div class="form-title">
                <i class="fas fa-edit"></i>
                Form Tambah Supplier
            </div>

            <form action="{{ route('supplier.store') }}" method="POST" class="create-form" id="supplierForm">
                @csrf

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label required">
                            <i class="fas fa-user-tie"></i>
                            Nama Supplier
                        </label>
                        <input type="text" 
                               name="NamaSupplier" 
                               class="form-control @error('NamaSupplier') error @enderror" 
                               value="{{ old('NamaSupplier') }}"
                               placeholder="Masukkan nama lengkap supplier"
                               required>
                        @error('NamaSupplier')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="form-note">
                            <i class="fas fa-info-circle"></i>
                            Contoh: PT. Sumber Makmur Jaya
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-phone"></i>
                            Telepon
                        </label>
                        <input type="text" 
                               name="Telepon" 
                               class="form-control @error('Telepon') error @enderror" 
                               value="{{ old('Telepon') }}"
                               placeholder="Masukkan nomor telepon supplier">
                        @error('Telepon')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="form-note">
                            <i class="fas fa-info-circle"></i>
                            Format: +62 atau 08xx
                        </div>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label class="form-label required">
                            <i class="fas fa-envelope"></i>
                            Email
                        </label>
                        <input type="email" 
                               name="Email" 
                               class="form-control @error('Email') error @enderror" 
                               value="{{ old('Email') }}"
                               placeholder="Masukkan alamat email supplier"
                               required>
                        @error('Email')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="form-note">
                            <i class="fas fa-info-circle"></i>
                            Pastikan email aktif untuk notifikasi
                        </div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">
                            <i class="fas fa-map-marked-alt"></i>
                            Alamat Lengkap
                        </label>
                        <textarea name="Alamat" 
                                  class="form-control @error('Alamat') error @enderror" 
                                  rows="4"
                                  placeholder="Masukkan alamat lengkap supplier">{{ old('Alamat') }}</textarea>
                        @error('Alamat')
                            <div class="error-message">
                                <i class="fas fa-exclamation-circle"></i>
                                {{ $message }}
                            </div>
                        @enderror
                        <div class="form-note">
                            <i class="fas fa-info-circle"></i>
                            Cantumkan jalan, kota, dan kode pos jika ada
                        </div>
                    </div>
                </div>

                <!-- Form Tips -->
                <div class="form-tips">
                    <div class="tips-title">
                        <i class="fas fa-lightbulb"></i>
                        Tips Mengisi Form
                    </div>
                    <ul class="tips-list">
                        <li>Pastikan data yang dimasukkan akurat dan valid</li>
                        <li>Periksa kembali email dan nomor telepon sebelum disimpan</li>
                        <li>Supplier akan aktif setelah data disimpan</li>
                        <li>Data supplier dapat diedit kapan saja</li>
                    </ul>
                </div>

                <!-- Form Buttons -->
                <div class="form-buttons">
                    <button type="submit" class="submit-btn" id="submitBtn">
                        <i class="fas fa-save"></i>
                        Simpan Supplier
                    </button>
                    <a href="{{ route('supplier.index') }}" class="cancel-btn">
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
        // Form validation and submission
        const form = document.getElementById('supplierForm');
        const submitBtn = document.getElementById('submitBtn');
        
        if (form) {
            form.addEventListener('submit', function(e) {
                // Add loading state
                submitBtn.classList.add('loading');
                submitBtn.innerHTML = 'Menyimpan...';
                submitBtn.disabled = true;
                
                // You can add additional validation here if needed
            });
        }

        // Real-time input validation
        const inputs = form.querySelectorAll('input, textarea');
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
            
            if (fieldName === 'Email' && value) {
                const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailRegex.test(value)) {
                    showFieldError(field, 'Format email tidak valid');
                    return false;
                }
            }
            
            if (fieldName === 'Telepon' && value) {
                const phoneRegex = /^[\d\s\-\+\(\)]+$/;
                if (!phoneRegex.test(value)) {
                    showFieldError(field, 'Format telepon tidak valid');
                    return false;
                }
            }
            
            clearFieldError(field);
            return true;
        }

        function showFieldError(field, message) {
            // Remove existing error message
            clearFieldError(field);
            
            // Add error class to field
            field.classList.add('error');
            
            // Create error message element
            const errorDiv = document.createElement('div');
            errorDiv.className = 'error-message';
            errorDiv.innerHTML = `<i class="fas fa-exclamation-circle"></i> ${message}`;
            
            // Insert after field
            field.parentNode.insertBefore(errorDiv, field.nextSibling);
        }

        function clearFieldError(field) {
            field.classList.remove('error');
            
            const errorDiv = field.parentNode.querySelector('.error-message');
            if (errorDiv) {
                errorDiv.remove();
            }
        }

        // Character counter for textarea
        const textarea = form.querySelector('textarea[name="Alamat"]');
        if (textarea) {
            const counter = document.createElement('div');
            counter.className = 'form-note';
            counter.innerHTML = '<i class="fas fa-keyboard"></i> Karakter: <span class="char-count">0</span>';
            
            textarea.parentNode.appendChild(counter);
            const charCount = counter.querySelector('.char-count');
            
            textarea.addEventListener('input', function() {
                charCount.textContent = this.value.length;
                if (this.value.length > 500) {
                    charCount.style.color = 'var(--danger)';
                } else if (this.value.length > 250) {
                    charCount.style.color = 'var(--warning)';
                } else {
                    charCount.style.color = 'inherit';
                }
            });
            
            // Trigger initial count
            textarea.dispatchEvent(new Event('input'));
        }

        // Form step indicator animation
        const steps = document.querySelectorAll('.step');
        steps.forEach((step, index) => {
            step.style.animationDelay = `${index * 0.2}s`;
        });

        // Focus on first input
        const firstInput = form.querySelector('input:not([type="hidden"])');
        if (firstInput) {
            firstInput.focus();
        }

        // Prevent accidental navigation
        window.addEventListener('beforeunload', function(e) {
            if (form.querySelectorAll('input[value!=""], textarea[value!=""]').length > 0) {
                e.preventDefault();
                e.returnValue = 'Anda memiliki perubahan yang belum disimpan. Apakah Anda yakin ingin meninggalkan halaman ini?';
            }
        });
    });
</script>

<!-- SweetAlert2 for success/error messages -->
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

@if($errors->any())
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            title: 'Perhatian!',
            html: `@foreach($errors->all() as $error)
                     <div>• {{ $error }}</div>
                   @endforeach`,
            icon: 'error',
            confirmButtonColor: '#dc2626',
            confirmButtonText: 'OK'
        });
    });
</script>
@endif
@endpush

@endsection