<!-- resources/views/contracts/create.blade.php -->
@extends('layouts.dashboard')

@section('title', 'Tambah Kontrak Baru')
@section('subtitle', 'Buat kontrak baru dengan klien')

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-plus-circle me-2"></i> Form Tambah Kontrak Baru</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('contracts.store') }}" method="POST" id="contractForm">
                    @csrf
                    
                    <!-- Informasi Umum -->
                    <div class="mb-4">
                        <h6 class="border-bottom pb-2 mb-3">
                            <i class="fas fa-info-circle text-primary me-2"></i> Informasi Umum Kontrak
                        </h6>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="contract_number" class="form-label">
                                    <i class="fas fa-hashtag text-danger me-1"></i> Nomor Kontrak <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('contract_number') is-invalid @enderror" 
                                       id="contract_number" name="contract_number" 
                                       value="{{ old('contract_number') }}" 
                                       placeholder="CTR-001-2024" required>
                                @error('contract_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Format: CTR-XXX-YYYY</small>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="contract_name" class="form-label">
                                    <i class="fas fa-file-signature text-primary me-1"></i> Nama Kontrak <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('contract_name') is-invalid @enderror" 
                                       id="contract_name" name="contract_name" 
                                       value="{{ old('contract_name') }}" 
                                       placeholder="Kontrak Kerja Sama" required>
                                @error('contract_name')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">
                                <i class="fas fa-align-left text-info me-1"></i> Deskripsi Kontrak
                            </label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" name="description" 
                                      rows="3" placeholder="Deskripsi singkat tentang kontrak...">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Informasi Klien -->
                    <div class="mb-4">
                        <h6 class="border-bottom pb-2 mb-3">
                            <i class="fas fa-users text-success me-2"></i> Informasi Klien
                        </h6>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="client_id" class="form-label">
                                    <i class="fas fa-user-tie text-success me-1"></i> Pilih Klien <span class="text-danger">*</span>
                                </label>
                                <select class="form-select @error('client_id') is-invalid @enderror" 
                                        id="client_id" name="client_id" required>
                                    <option value="">-- Pilih Klien --</option>
                                    @foreach($clients as $client)
                                        <option value="{{ $client->id }}" {{ old('client_id') == $client->id ? 'selected' : '' }}>
                                            {{ $client->name }} - {{ $client->email }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('client_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">
                                    <a href="{{ route('clients.create') }}" class="text-decoration-none">
                                        <i class="fas fa-plus-circle me-1"></i> Tambah klien baru
                                    </a>
                                </small>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <div class="card bg-light">
                                    <div class="card-body p-3">
                                        <small class="text-muted d-block">Info Klien Terpilih:</small>
                                        <div id="clientInfo" class="text-muted">Pilih klien untuk melihat detail</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Periode Kontrak -->
                    <div class="mb-4">
                        <h6 class="border-bottom pb-2 mb-3">
                            <i class="fas fa-calendar-alt text-warning me-2"></i> Periode Kontrak
                        </h6>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="start_date" class="form-label">
                                    <i class="fas fa-play-circle text-success me-1"></i> Tanggal Mulai <span class="text-danger">*</span>
                                </label>
                                <input type="date" class="form-control @error('start_date') is-invalid @enderror" 
                                       id="start_date" name="start_date" 
                                       value="{{ old('start_date') }}" required>
                                @error('start_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="end_date" class="form-label">
                                    <i class="fas fa-stop-circle text-danger me-1"></i> Tanggal Berakhir <span class="text-danger">*</span>
                                </label>
                                <input type="date" class="form-control @error('end_date') is-invalid @enderror" 
                                       id="end_date" name="end_date" 
                                       value="{{ old('end_date') }}" required>
                                @error('end_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="grace_period_days" class="form-label">
                                    <i class="fas fa-clock text-warning me-1"></i> Masa Tenggang (hari)
                                </label>
                                <input type="number" class="form-control @error('grace_period_days') is-invalid @enderror" 
                                       id="grace_period_days" name="grace_period_days" 
                                       value="{{ old('grace_period_days', 30) }}" min="1" max="90">
                                @error('grace_period_days')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Default: 30 hari</small>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-calculator text-info me-1"></i> Durasi Kontrak
                                </label>
                                <div class="form-control bg-light" id="durationDisplay">
                                    <span class="text-muted">Pilih tanggal untuk menghitung durasi</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Informasi Tambahan -->
                    <div class="mb-4">
                        <h6 class="border-bottom pb-2 mb-3">
                            <i class="fas fa-cogs text-secondary me-2"></i> Informasi Tambahan
                        </h6>
                        
                        <div class="mb-3">
                            <label for="status" class="form-label">
                                <i class="fas fa-tag me-1"></i> Status Kontrak
                            </label>
                            <select class="form-select @error('status') is-invalid @enderror" 
                                    id="status" name="status">
                                <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>Aktif</option>
                                <option value="grace_period" {{ old('status') == 'grace_period' ? 'selected' : '' }}>Masa Tenggang</option>
                                <option value="expired" {{ old('status') == 'expired' ? 'selected' : '' }}>Kadaluarsa</option>
                                <option value="terminated" {{ old('status') == 'terminated' ? 'selected' : '' }}>Dihentikan</option>
                            </select>
                            @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="actual_end_date" class="form-label">
                                    <i class="fas fa-calendar-times text-danger me-1"></i> Tanggal Berakhir Aktual
                                </label>
                                <input type="date" class="form-control @error('actual_end_date') is-invalid @enderror" 
                                       id="actual_end_date" name="actual_end_date" 
                                       value="{{ old('actual_end_date') }}">
                                @error('actual_end_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                                <small class="form-text text-muted">Jika berbeda dengan tanggal berakhir rencana</small>
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="termination_reason" class="form-label">
                                    <i class="fas fa-comment-dots text-warning me-1"></i> Alasan Penghentian
                                </label>
                                <input type="text" class="form-control @error('termination_reason') is-invalid @enderror" 
                                       id="termination_reason" name="termination_reason" 
                                       value="{{ old('termination_reason') }}" 
                                       placeholder="Alasan penghentian kontrak...">
                                @error('termination_reason')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Tombol Aksi -->
                    <div class="d-flex justify-content-between align-items-center border-top pt-4">
                        <div>
                            <a href="{{ route('contracts.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i> Kembali
                            </a>
                        </div>
                        <div>
                            <button type="button" class="btn btn-warning me-2" onclick="resetForm()">
                                <i class="fas fa-redo me-2"></i> Reset
                            </button>
                            <button type="submit" class="btn btn-primary" id="submitBtn">
                                <i class="fas fa-save me-2"></i> Simpan Kontrak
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
                            <li>Pastikan nomor kontrak unik</li>
                            <li>Periksa tanggal mulai dan berakhir dengan teliti</li>
                            <li>Set masa tenggang sesuai kebijakan perusahaan</li>
                            <li>Simpan draft jika belum lengkap</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6><i class="fas fa-exclamation-circle text-danger me-2"></i> Validasi:</h6>
                        <ul class="mb-0 text-muted" style="font-size: 0.9rem;">
                            <li><span id="contractNumberValid" class="text-success">✓</span> Nomor kontrak</li>
                            <li><span id="clientValid" class="text-muted">○</span> Klien terpilih</li>
                            <li><span id="datesValid" class="text-muted">○</span> Periode kontrak</li>
                            <li><span id="durationValid" class="text-muted">○</span> Durasi valid</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
    // Fungsi untuk export dengan fitur lengkap
function exportData(type) {
    try {
        showLoading();
        
        // Ambil kontrak yang dipilih
        const selectedContracts = [];
        document.querySelectorAll('.contract-checkbox:checked').forEach(checkbox => {
            selectedContracts.push(checkbox.value);
        });
        
        // Build URL dengan parameter lengkap
        let url = "{{ route('contracts.export') }}?type=" + type;
        
        // Tambahkan parameter filter
        const urlParams = new URLSearchParams(window.location.search);
        urlParams.forEach((value, key) => {
            if (key !== 'page') {
                url += '&' + key + '=' + encodeURIComponent(value);
            }
        });
        
        // Tambahkan kontrak yang dipilih jika ada
        if (selectedContracts.length > 0) {
            url += '&selected=' + selectedContracts.join(',');
        }
        
        // Tambahkan opsi export semua halaman
        const exportAllPages = document.getElementById('exportAllPages');
        if (exportAllPages && exportAllPages.checked) {
            url += '&all_pages=true';
        }
        
        // Tambahkan timestamp untuk menghindari cache
        url += '&_=' + new Date().getTime();
        
        console.log('Export URL:', url);
        
        // Buat form untuk POST request (jika diperlukan)
        const form = document.createElement('form');
        form.method = 'GET';
        form.action = url;
        form.target = '_blank';
        document.body.appendChild(form);
        form.submit();
        document.body.removeChild(form);
        
        // Sembunyikan loading setelah beberapa detik
        setTimeout(() => {
            hideLoading();
            showToast('Data sedang diproses. File akan segera diunduh.', 'success');
        }, 1000);
        
    } catch (error) {
        console.error('Export error:', error);
        hideLoading();
        showToast('Terjadi kesalahan saat export data: ' + error.message, 'error');
    }
}
// Client Info Display
const clientSelect = document.getElementById('client_id');
const clientInfo = document.getElementById('clientinfo');

// Data passed from controller - pastikan nama variable konsisten
const clientsData = @json($clients->toArray());

// Event listener untuk menampilkan info klien
clientSelect.addEventListener('change', function() {
    const clientId = parseInt(this.value);
    const client = clientsData.find(c => c.id == clientId);
    
    if (client) {
        clientInfo.innerHTML = `
            <div class="mb-1"><strong>${client.name}</strong></div>
            <div class="mb-1"><i class="fas fa-envelope fa-sm me-1"></i> ${client.email}</div>
            ${client.phone ? `<div class="mb-1"><i class="fas fa-phone fa-sm me-1"></i> ${client.phone}</div>` : ''}
            ${client.pic_name ? `<div class="mb-0"><i class="fas fa-user fa-sm me-1"></i> PIC: ${client.pic_name}</div>` : ''}
            ${client.address ? `<div class="mb-0"><i class="fas fa-map-marker-alt fa-sm me-1"></i> ${client.address.substring(0, 50)}${client.address.length > 50 ? '...' : ''}</div>` : ''}
        `;
        document.getElementById('clientValid').className = 'text-success';
        document.getElementById('clientValid').textContent = '✓';
    } else {
        clientInfo.innerHTML = '<span class="text-muted">Pilih klien untuk melihat detail</span>';
        document.getElementById('clientValid').className = 'text-muted';
        document.getElementById('clientValid').textContent = '○';
    }
});

// Calculate Duration
const startDateInput = document.getElementById('start_date');
const endDateInput = document.getElementById('end_date');
const durationDisplay = document.getElementById('durationDisplay');

function calculateDuration() {
    const startDate = new Date(startDateInput.value);
    const endDate = new Date(endDateInput.value);
    
    if (startDateInput.value && endDateInput.value && startDate < endDate) {
        const diffTime = Math.abs(endDate - startDate);
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
        
        const years = Math.floor(diffDays / 365);
        const months = Math.floor((diffDays % 365) / 30);
        const days = diffDays % 30;
        
        let durationText = `${diffDays} hari`;
        if (years > 0) durationText = `${years} tahun, ${months} bulan, ${days} hari`;
        else if (months > 0) durationText = `${months} bulan, ${days} hari`;
        
        durationDisplay.innerHTML = `<strong>${durationText}</strong>`;
        document.getElementById('durationValid').className = 'text-success';
        document.getElementById('durationValid').textContent = '✓';
        document.getElementById('datesValid').className = 'text-success';
        document.getElementById('datesValid').textContent = '✓';
    } else if (startDateInput.value && endDateInput.value) {
        durationDisplay.innerHTML = '<span class="text-danger">Tanggal berakhir harus setelah tanggal mulai</span>';
        document.getElementById('durationValid').className = 'text-danger';
        document.getElementById('durationValid').textContent = '✗';
        document.getElementById('datesValid').className = 'text-danger';
        document.getElementById('datesValid').textContent = '✗';
    } else {
        durationDisplay.innerHTML = '<span class="text-muted">Pilih tanggal untuk menghitung durasi</span>';
        document.getElementById('durationValid').className = 'text-muted';
        document.getElementById('durationValid').textContent = '○';
        document.getElementById('datesValid').className = 'text-muted';
        document.getElementById('datesValid').textContent = '○';
    }
}

startDateInput.addEventListener('change', calculateDuration);
endDateInput.addEventListener('change', calculateDuration);

// Auto-generate contract number
const contractNumberInput = document.getElementById('contract_number');
contractNumberInput.addEventListener('blur', function() {
    if (this.value) {
        document.getElementById('contractNumberValid').className = 'text-success';
        document.getElementById('contractNumberValid').textContent = '✓';
    } else {
        document.getElementById('contractNumberValid').className = 'text-danger';
        document.getElementById('contractNumberValid').textContent = '✗';
    }
});

// Generate contract number button
const generateButton = document.createElement('button');
generateButton.type = 'button';
generateButton.className = 'btn btn-outline-secondary btn-sm mt-1';
generateButton.innerHTML = '<i class="fas fa-sync-alt me-1"></i> Generate Nomor';
generateButton.onclick = function() {
    const now = new Date();
    const year = now.getFullYear();
    const month = String(now.getMonth() + 1).padStart(2, '0');
    const random = Math.floor(Math.random() * 1000).toString().padStart(3, '0');
    contractNumberInput.value = `CTR-${year}${month}-${random}`;
    
    document.getElementById('contractNumberValid').className = 'text-success';
    document.getElementById('contractNumberValid').textContent = '✓';
};

contractNumberInput.parentNode.appendChild(generateButton);

// Set minimum date for start date to today
const today = new Date().toISOString().split('T')[0];
startDateInput.min = today;

// Set minimum date for end date based on start date
startDateInput.addEventListener('change', function() {
    if (this.value) {
        endDateInput.min = this.value;
    }
});

// Reset Form
function resetForm() {
    if (confirm('Reset semua data form?')) {
        document.getElementById('contractForm').reset();
        clientInfo.innerHTML = '<span class="text-muted">Pilih klien untuk melihat detail</span>';
        durationDisplay.innerHTML = '<span class="text-muted">Pilih tanggal untuk menghitung durasi</span>';
        
        // Reset validation indicators
        document.getElementById('contractNumberValid').className = 'text-success';
        document.getElementById('contractNumberValid').textContent = '✓';
        document.getElementById('clientValid').className = 'text-muted';
        document.getElementById('clientValid').textContent = '○';
        document.getElementById('datesValid').className = 'text-muted';
        document.getElementById('datesValid').textContent = '○';
        document.getElementById('durationValid').className = 'text-muted';
        document.getElementById('durationValid').textContent = '○';
    }
}

// Form Submission
const form = document.getElementById('contractForm');
const submitBtn = document.getElementById('submitBtn');

form.addEventListener('submit', function(e) {
    // Basic validation
    if (!contractNumberInput.value) {
        e.preventDefault();
        showToast('Nomor kontrak harus diisi', 'error');
        contractNumberInput.focus();
        return;
    }
    
    if (!clientSelect.value) {
        e.preventDefault();
        showToast('Pilih klien terlebih dahulu', 'error');
        clientSelect.focus();
        return;
    }
    
    if (!startDateInput.value || !endDateInput.value) {
        e.preventDefault();
        showToast('Tanggal mulai dan berakhir harus diisi', 'error');
        return;
    }
    
    const startDate = new Date(startDateInput.value);
    const endDate = new Date(endDateInput.value);
    if (startDate >= endDate) {
        e.preventDefault();
        showToast('Tanggal berakhir harus setelah tanggal mulai', 'error');
        endDateInput.focus();
        return;
    }
    
    // Show loading
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i> Menyimpan...';
    submitBtn.disabled = true;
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

// Initialize with today's date
window.addEventListener('DOMContentLoaded', function() {
    if (!startDateInput.value) {
        startDateInput.value = today;
    }
    
    if (!endDateInput.value) {
        const nextYear = new Date();
        nextYear.setFullYear(nextYear.getFullYear() + 1);
        endDateInput.value = nextYear.toISOString().split('T')[0];
    }
    
    calculateDuration();
    
    // Auto-generate contract number on page load
    if (!contractNumberInput.value) {
        generateButton.click();
    }
    
    // Trigger client info display if client is already selected
    if (clientSelect.value) {
        clientSelect.dispatchEvent(new Event('change'));
    }
});
</script>
@endsection
@endsection