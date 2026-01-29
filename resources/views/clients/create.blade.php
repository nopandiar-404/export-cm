<!-- resources/views/clients/create.blade.php -->
@extends('layouts.dashboard')

@section('title', 'Tambah Klien Baru')
@section('subtitle', 'Tambahkan data klien baru')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-user-plus me-2"></i> Form Tambah Klien Baru
                </h5>
            </div>
            <div class="card-body">
                <form action="{{ route('clients.store') }}" method="POST" id="clientForm">
                    @csrf
                    
                    <!-- Informasi Perusahaan -->
                    <div class="mb-4">
                        <h6 class="border-bottom pb-2 mb-3">
                            <i class="fas fa-building text-primary me-2"></i> Informasi Perusahaan
                        </h6>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="name" class="form-label">
                                    <i class="fas fa-building me-1"></i> Nama Perusahaan <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                       id="name" name="name" 
                                       value="{{ old('name') }}" 
                                       placeholder="PT. Contoh Perusahaan" required>
                                @error('name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="email" class="form-label">
                                    <i class="fas fa-envelope me-1"></i> Email Perusahaan <span class="text-danger">*</span>
                                </label>
                                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                       id="email" name="email" 
                                       value="{{ old('email') }}" 
                                       placeholder="company@example.com" required>
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="phone" class="form-label">
                                    <i class="fas fa-phone me-1"></i> Telepon Perusahaan
                                </label>
                                <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                       id="phone" name="phone" 
                                       value="{{ old('phone') }}" 
                                       placeholder="021-12345678">
                                @error('phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="status" class="form-label">
                                    <i class="fas fa-tag me-1"></i> Status <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('status') is-invalid @enderror" 
                                        id="status" name="status" required>
                                    <option value="">-- Pilih Status --</option>
                                    <option value="active" {{ old('status') == 'active' ? 'selected' : '' }}>Aktif</option>
                                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>Non-Aktif</option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="address" class="form-label">
                                <i class="fas fa-map-marker-alt me-1"></i> Alamat Perusahaan
                            </label>
                            <textarea class="form-control @error('address') is-invalid @enderror" 
                                      id="address" name="address" 
                                      rows="2" placeholder="Jl. Contoh No. 123, Jakarta...">{{ old('address') }}</textarea>
                            @error('address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Person In Charge (PIC) -->
                    <div class="mb-4">
                        <h6 class="border-bottom pb-2 mb-3">
                            <i class="fas fa-user-tie text-success me-2"></i> Person In Charge (PIC)
                        </h6>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="pic_name" class="form-label">
                                    <i class="fas fa-user me-1"></i> Nama PIC
                                </label>
                                <input type="text" class="form-control @error('pic_name') is-invalid @enderror" 
                                       id="pic_name" name="pic_name" 
                                       value="{{ old('pic_name') }}" 
                                       placeholder="John Doe">
                                @error('pic_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="pic_phone" class="form-label">
                                    <i class="fas fa-mobile-alt me-1"></i> Telepon PIC
                                </label>
                                <input type="text" class="form-control @error('pic_phone') is-invalid @enderror" 
                                       id="pic_phone" name="pic_phone" 
                                       value="{{ old('pic_phone') }}" 
                                       placeholder="0812-3456-7890">
                                @error('pic_phone')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="pic_email" class="form-label">
                                <i class="fas fa-envelope me-1"></i> Email PIC
                            </label>
                            <input type="email" class="form-control @error('pic_email') is-invalid @enderror" 
                                   id="pic_email" name="pic_email" 
                                   value="{{ old('pic_email') }}" 
                                   placeholder="pic@example.com">
                            @error('pic_email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Catatan Tambahan -->
                    <div class="mb-4">
                        <h6 class="border-bottom pb-2 mb-3">
                            <i class="fas fa-sticky-note text-warning me-2"></i> Catatan Tambahan
                        </h6>
                        
                        <div class="mb-3">
                            <label for="notes" class="form-label">
                                <i class="fas fa-edit me-1"></i> Catatan
                            </label>
                            <textarea class="form-control @error('notes') is-invalid @enderror" 
                                      id="notes" name="notes" 
                                      rows="3" placeholder="Catatan penting tentang klien...">{{ old('notes') }}</textarea>
                            @error('notes')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <small class="form-text text-muted">Opsional: informasi tambahan tentang klien</small>
                        </div>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="d-flex justify-content-between align-items-center border-top pt-4">
                        <div>
                            <a href="{{ route('clients.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i> Kembali
                            </a>
                        </div>
                        <div>
                            <button type="button" class="btn btn-warning me-2" onclick="resetForm()">
                                <i class="fas fa-redo me-2"></i> Reset
                            </button>
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="fas fa-save me-2"></i> Simpan Klien
                            </button>
                        </div>
                    </div>
                </form>
            </div>
            
            <!-- Card Footer -->
            <div class="card-footer bg-light">
                <div class="row">
                    <div class="col-md-6">
                        <h6><i class="fas fa-lightbulb text-warning me-2"></i> Tips:</h6>
                        <ul class="mb-0 text-muted" style="font-size: 0.9rem;">
                            <li>Isi data dengan lengkap untuk memudahkan komunikasi</li>
                            <li>Pastikan email valid dan aktif</li>
                            <li>Isi data PIC jika ada kontak person khusus</li>
                            <li>Simpan data kontrak terkait di menu kontrak</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6><i class="fas fa-exclamation-circle text-danger me-2"></i> Validasi:</h6>
                        <ul class="mb-0 text-muted" style="font-size: 0.9rem;">
                            <li><span id="nameValid" class="text-muted">○</span> Nama perusahaan</li>
                            <li><span id="emailValid" class="text-muted">○</span> Email valid</li>
                            <li><span id="statusValid" class="text-muted">○</span> Status</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('clientForm');
    const submitBtn = document.getElementById('submitBtn');
    const nameInput = document.getElementById('name');
    const emailInput = document.getElementById('email');
    const statusSelect = document.getElementById('status');
    
    // Real-time validation
    nameInput.addEventListener('blur', function() {
        if (this.value.trim()) {
            document.getElementById('nameValid').className = 'text-success';
            document.getElementById('nameValid').textContent = '✓';
        } else {
            document.getElementById('nameValid').className = 'text-danger';
            document.getElementById('nameValid').textContent = '✗';
        }
    });
    
    emailInput.addEventListener('blur', function() {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (emailRegex.test(this.value)) {
            document.getElementById('emailValid').className = 'text-success';
            document.getElementById('emailValid').textContent = '✓';
        } else {
            document.getElementById('emailValid').className = 'text-danger';
            document.getElementById('emailValid').textContent = '✗';
        }
    });
    
    statusSelect.addEventListener('change', function() {
        if (this.value) {
            document.getElementById('statusValid').className = 'text-success';
            document.getElementById('statusValid').textContent = '✓';
        } else {
            document.getElementById('statusValid').className = 'text-danger';
            document.getElementById('statusValid').textContent = '✗';
        }
    });
    
    // Reset Form
    window.resetForm = function() {
        if (confirm('Reset semua data form?')) {
            form.reset();
            document.getElementById('nameValid').className = 'text-muted';
            document.getElementById('nameValid').textContent = '○';
            document.getElementById('emailValid').className = 'text-muted';
            document.getElementById('emailValid').textContent = '○';
            document.getElementById('statusValid').className = 'text-muted';
            document.getElementById('statusValid').textContent = '○';
        }
    };
    
    // Form submission
    form.addEventListener('submit', function(e) {
        // Client-side validation
        if (!nameInput.value.trim()) {
            e.preventDefault();
            showToast('Nama perusahaan harus diisi', 'error');
            nameInput.focus();
            return;
        }
        
        if (!emailInput.value.trim()) {
            e.preventDefault();
            showToast('Email perusahaan harus diisi', 'error');
            emailInput.focus();
            return;
        }
        
        if (!statusSelect.value) {
            e.preventDefault();
            showToast('Status harus dipilih', 'error');
            statusSelect.focus();
            return;
        }
        
        // Show loading
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Menyimpan...';
        submitBtn.disabled = true;
    });
});

// Toast Notification
function showToast(message, type = 'info') {
    const toast = document.createElement('div');
    toast.className = 'position-fixed top-0 end-0 p-3';
    toast.style.zIndex = '9999';
    
    const bgColor = type === 'success' ? 'bg-success' : 
                   type === 'error' ? 'bg-danger' : 
                   type === 'warning' ? 'bg-warning' : 'bg-info';
    
    toast.innerHTML = `
        <div class="toast show" role="alert">
            <div class="toast-header ${bgColor} text-white">
                <i class="fas fa-${type === 'success' ? 'check-circle' : 
                                type === 'error' ? 'exclamation-circle' : 
                                type === 'warning' ? 'exclamation-triangle' : 'info-circle'} me-2"></i>
                <strong class="me-auto">${type === 'success' ? 'Sukses' : 
                                       type === 'error' ? 'Error' : 
                                       type === 'warning' ? 'Peringatan' : 'Info'}</strong>
                <button type="button" class="btn-close btn-close-white" onclick="this.parentElement.parentElement.parentElement.remove()"></button>
            </div>
            <div class="toast-body">${message}</div>
        </div>
    `;
    
    document.body.appendChild(toast);
    
    setTimeout(() => {
        if (toast.parentNode) {
            toast.remove();
        }
    }, 3000);
}
</script>
@endsection
@endsection