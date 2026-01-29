<!-- resources/views/contracts/edit.blade.php -->
@extends('layouts.dashboard')

@section('title', 'Edit Kontrak')
@section('subtitle', 'Edit data kontrak')

@push('styles')
<style>
/* Loading spinner animation */
.fa-spinner {
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}

/* Card styling */
.card-header.bg-warning {
    background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
}

/* Form validation styling */
.is-invalid {
    border-color: #dc3545;
    padding-right: calc(1.5em + 0.75rem);
    background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 12 12' width='12' height='12' fill='none' stroke='%23dc3545'%3e%3ccircle cx='6' cy='6' r='4.5'/%3e%3cpath stroke-linejoin='round' d='M5.8 3.6h.4L6 6.5z'/%3e%3ccircle cx='6' cy='8.2' r='.6' fill='%23dc3545' stroke='none'/%3e%3c/svg%3e");
    background-repeat: no-repeat;
    background-position: right calc(0.375em + 0.1875rem) center;
    background-size: calc(0.75em + 0.375rem) calc(0.75em + 0.375rem);
}

/* Responsive adjustments */
@media (max-width: 768px) {
    .card-body {
        padding: 1rem;
    }
    
    .d-flex.justify-content-between {
        flex-direction: column;
        gap: 1rem;
    }
    
    .d-flex.justify-content-between > div {
        width: 100%;
        text-align: center;
    }
}
</style>
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-warning text-white">
                <h5 class="mb-0"><i class="fas fa-edit me-2"></i> Edit Kontrak: {{ $contract->contract_number }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('contracts.update', $contract) }}" method="POST" id="contractForm">
                    @csrf
                    @method('PUT')
                    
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
                                       value="{{ old('contract_number', $contract->contract_number) }}" 
                                       placeholder="CTR-001-2024" required>
                                @error('contract_number')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="contract_name" class="form-label">
                                    <i class="fas fa-file-signature text-primary me-1"></i> Nama Kontrak <span class="text-danger">*</span>
                                </label>
                                <input type="text" class="form-control @error('contract_name') is-invalid @enderror" 
                                       id="contract_name" name="contract_name" 
                                       value="{{ old('contract_name', $contract->contract_name) }}" 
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
                                      rows="3" placeholder="Deskripsi singkat tentang kontrak...">{{ old('description', $contract->description) }}</textarea>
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
                                        <option value="{{ $client->id }}" {{ (old('client_id', $contract->client_id) == $client->id) ? 'selected' : '' }}>
                                            {{ $client->name }} - {{ $client->email }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('client_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <div class="card bg-light">
                                    <div class="card-body p-3">
                                        <small class="text-muted d-block">Info Klien Terpilih:</small>
                                        <div id="clientInfo" class="text-muted">
                                            @if($contract->client)
                                                <div class="mb-1"><strong>{{ $contract->client->name }}</strong></div>
                                                <div class="mb-1"><i class="fas fa-envelope fa-sm me-1"></i> {{ $contract->client->email }}</div>
                                                @if($contract->client->phone)
                                                    <div class="mb-1"><i class="fas fa-phone fa-sm me-1"></i> {{ $contract->client->phone }}</div>
                                                @endif
                                            @else
                                                Pilih klien untuk melihat detail
                                            @endif
                                        </div>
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
                                       value="{{ old('start_date', $contract->start_date->format('Y-m-d')) }}" required>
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
                                       value="{{ old('end_date', $contract->end_date->format('Y-m-d')) }}" required>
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
                                       value="{{ old('grace_period_days', $contract->grace_period_days) }}" min="1" max="90">
                                @error('grace_period_days')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="form-label">
                                    <i class="fas fa-calculator text-info me-1"></i> Durasi Kontrak
                                </label>
                                <div class="form-control bg-light" id="durationDisplay">
                                    @php
                                        $start = \Carbon\Carbon::parse($contract->start_date);
                                        $end = \Carbon\Carbon::parse($contract->end_date);
                                        $diffDays = $start->diffInDays($end);
                                        $months = floor($diffDays / 30);
                                        $days = $diffDays % 30;
                                        
                                        $durationText = "{$diffDays} hari";
                                        if ($months > 0) {
                                            $durationText = "{$months} bulan {$days} hari ({$diffDays} hari)";
                                        }
                                    @endphp
                                    <strong>{{ $durationText }}</strong>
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
                                <option value="active" {{ old('status', $contract->status) == 'active' ? 'selected' : '' }}>Aktif</option>
                                <option value="grace_period" {{ old('status', $contract->status) == 'grace_period' ? 'selected' : '' }}>Masa Tenggang</option>
                                <option value="expired" {{ old('status', $contract->status) == 'expired' ? 'selected' : '' }}>Kadaluarsa</option>
                                <option value="terminated" {{ old('status', $contract->status) == 'terminated' ? 'selected' : '' }}>Dihentikan</option>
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
                                       value="{{ old('actual_end_date', optional($contract->actual_end_date)->format('Y-m-d')) }}">
                                @error('actual_end_date')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6 mb-3">
                                <label for="termination_reason" class="form-label">
                                    <i class="fas fa-comment-dots text-warning me-1"></i> Alasan Penghentian
                                </label>
                                <input type="text" class="form-control @error('termination_reason') is-invalid @enderror" 
                                       id="termination_reason" name="termination_reason" 
                                       value="{{ old('termination_reason', $contract->termination_reason) }}" 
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
                            <a href="{{ route('contracts.show', $contract) }}" class="btn btn-outline-secondary me-2">
                                <i class="fas fa-eye me-2"></i> Lihat
                            </a>
                            <a href="{{ route('contracts.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i> Kembali
                            </a>
                        </div>
                        <div>
                            <button type="button" class="btn btn-danger me-2" onclick="showDeleteModal()">
                                <i class="fas fa-trash me-2"></i> Hapus
                            </button>
                            <button type="submit" class="btn btn-warning" id="submitBtn">
                                <i class="fas fa-save me-2"></i> Update Kontrak
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title"><i class="fas fa-exclamation-triangle me-2"></i> Konfirmasi Hapus</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus kontrak ini?</p>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <strong>Perhatian:</strong> Data yang dihapus tidak dapat dikembalikan!
                </div>
                <p><strong>Kontrak:</strong> {{ $contract->contract_number }} - {{ $contract->contract_name }}</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <form action="{{ route('contracts.destroy', $contract) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">Hapus Kontrak</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
     document.addEventListener('DOMContentLoaded', function() {
    // Client Info Display
    const clientSelect = document.getElementById('client_id');
    const clientInfo = document.getElementById('clientInfo');

    // Pembaruan: Gunakan format yang benar untuk javascript object
    const clientsData = @json($clients);
    
    function updateClientInfo() {
        const selectedClientId = parseInt(clientSelect.value);
        const client = clientsData.find(c => c.id === selectedClientId);
        
        if (client) {
            clientInfo.innerHTML = `
                <div class="card border-primary">
                    <div class="card-body p-3">
                        <h6 class="card-title mb-2">Informasi Klien</h6>
                        <div class="row">
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Nama:</strong> ${client.name}</p>
                                <p class="mb-1"><strong>Email:</strong> ${client.email}</p>
                                <p class="mb-1"><strong>Telepon:</strong> ${client.phone || '-'}</p>
                            </div>
                            <div class="col-md-6">
                                <p class="mb-1"><strong>Alamat:</strong> ${client.address || '-'}</p>
                            </div>
                        </div>
                    </div>
                </div>
            `;
        } else {
            clientInfo.innerHTML = `
                <div class="alert alert-light">
                    <small class="text-muted">Pilih klien untuk melihat detail</small>
                </div>
            `;
        }
    }
    
    // Initialize on load
    updateClientInfo();
    
    // Update when client selection changes
    clientSelect.addEventListener('change', updateClientInfo);
    
    // Date validation
    const startDateInput = document.getElementById('start_date');
    const endDateInput = document.getElementById('end_date');
    
    function validateDates() {
        if (!startDateInput.value || !endDateInput.value) return true;
        
        const startDate = new Date(startDateInput.value);
        const endDate = new Date(endDateInput.value);
        
        if (startDate >= endDate) {
            alert('❌ Tanggal berakhir harus setelah tanggal mulai');
            endDateInput.focus();
            return false;
        }
        return true;
    }
    
    startDateInput.addEventListener('change', function() {
        validateDates();
        calculateDuration();
    });
    
    endDateInput.addEventListener('change', function() {
        validateDates();
        calculateDuration();
    });
    
    // Calculate contract duration
    function calculateDuration() {
        const durationDisplay = document.getElementById('durationDisplay');
        
        if (!startDateInput.value || !endDateInput.value) {
            durationDisplay.innerHTML = '<span class="text-muted">Masukkan tanggal mulai dan berakhir</span>';
            return;
        }
        
        const startDate = new Date(startDateInput.value);
        const endDate = new Date(endDateInput.value);
        
        if (startDate >= endDate) {
            durationDisplay.innerHTML = '<span class="text-danger">Tanggal tidak valid</span>';
            return;
        }
        
        // Calculate difference in days
        const diffTime = Math.abs(endDate - startDate);
        const diffDays = Math.ceil(diffTime / (1000 * 60 * 60 * 24));
        
        // Format display
        const months = Math.floor(diffDays / 30);
        const days = diffDays % 30;
        
        let durationText = `${diffDays} hari`;
        if (months > 0) {
            durationText = `${months} bulan ${days} hari (${diffDays} hari)`;
        }
        
        durationDisplay.innerHTML = `<strong>${durationText}</strong>`;
    }
    
    // Initialize duration calculation
    calculateDuration();
    
    // Calculate grace period end date
    const gracePeriodDaysInput = document.getElementById('grace_period_days');
    
    function calculateGracePeriodEnd() {
        if (!endDateInput.value || !gracePeriodDaysInput.value) return;
        
        const endDate = new Date(endDateInput.value);
        const graceDays = parseInt(gracePeriodDaysInput.value) || 0;
        
        if (graceDays > 0) {
            const graceEndDate = new Date(endDate);
            graceEndDate.setDate(endDate.getDate() + graceDays);
            
            // Create or update grace period info display
            let graceInfo = document.getElementById('gracePeriodInfo');
            if (!graceInfo) {
                graceInfo = document.createElement('div');
                graceInfo.id = 'gracePeriodInfo';
                graceInfo.className = 'alert alert-info mt-2';
                gracePeriodDaysInput.parentNode.appendChild(graceInfo);
            }
            
            const options = { year: 'numeric', month: 'long', day: 'numeric' };
            graceInfo.innerHTML = `
                <i class="fas fa-clock me-1"></i>
                <strong>Masa Tenggang:</strong> 
                ${graceEndDate.toLocaleDateString('id-ID', options)} 
                (${graceDays} hari setelah kontrak berakhir)
            `;
        } else {
            // Remove grace period info if exists
            const graceInfo = document.getElementById('gracePeriodInfo');
            if (graceInfo) graceInfo.remove();
        }
    }
    
    gracePeriodDaysInput.addEventListener('input', calculateGracePeriodEnd);
    endDateInput.addEventListener('change', calculateGracePeriodEnd);
    
    // Status change handling for termination
    const statusSelect = document.getElementById('status');
    const terminationReasonInput = document.getElementById('termination_reason');
    const actualEndDateInput = document.getElementById('actual_end_date');
    
    function handleStatusChange() {
        if (statusSelect.value === 'terminated') {
            terminationReasonInput.required = true;
            actualEndDateInput.required = true;
            
            // Add visual indicator
            terminationReasonInput.parentElement.classList.add('border-start', 'border-3', 'border-danger');
            actualEndDateInput.parentElement.classList.add('border-start', 'border-3', 'border-danger');
        } else {
            terminationReasonInput.required = false;
            actualEndDateInput.required = false;
            
            // Remove visual indicator
            terminationReasonInput.parentElement.classList.remove('border-start', 'border-3', 'border-danger');
            actualEndDateInput.parentElement.classList.remove('border-start', 'border-3', 'border-danger');
        }
    }
    
    statusSelect.addEventListener('change', handleStatusChange);
    handleStatusChange(); // Initialize
    
    // Form submission
    const contractForm = document.getElementById('contractForm');
    const submitBtn = document.getElementById('submitBtn');
    
    contractForm.addEventListener('submit', function(e) {
        // Validate dates first
        if (!validateDates()) {
            e.preventDefault();
            return false;
        }
        
        // Validate required fields
        const requiredFields = ['contract_number', 'contract_name', 'client_id', 'start_date', 'end_date'];
        let isValid = true;
        
        requiredFields.forEach(fieldId => {
            const field = document.getElementById(fieldId);
            if (!field.value.trim()) {
                isValid = false;
                field.classList.add('is-invalid');
                
                // Add error message if not exists
                if (!field.nextElementSibling?.classList.contains('invalid-feedback')) {
                    const errorDiv = document.createElement('div');
                    errorDiv.className = 'invalid-feedback';
                    errorDiv.textContent = 'Field ini wajib diisi';
                    field.parentNode.appendChild(errorDiv);
                }
            }
        });
        
        if (!isValid) {
            e.preventDefault();
            alert('⚠️ Harap isi semua field yang wajib diisi');
            return false;
        }
        
        // Show loading state
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Menyimpan...';
        submitBtn.disabled = true;
        
        // Allow form to submit normally
        return true;
    });
    
    // Delete modal function
    window.showDeleteModal = function() {
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        deleteModal.show();
    };
    
    // Real-time validation for inputs
    const inputs = contractForm.querySelectorAll('input, select, textarea');
    inputs.forEach(input => {
        input.addEventListener('input', function() {
            this.classList.remove('is-invalid');
            const errorMsg = this.parentNode.querySelector('.invalid-feedback');
            if (errorMsg) errorMsg.remove();
        });
        
        input.addEventListener('change', function() {
            this.classList.remove('is-invalid');
            const errorMsg = this.parentNode.querySelector('.invalid-feedback');
            if (errorMsg) errorMsg.remove();
        });
    });
    
    // Set minimum date for start_date to today
    const today = new Date().toISOString().split('T')[0];
    startDateInput.min = today;
    
    // Set minimum date for end_date to start_date + 1 day
    startDateInput.addEventListener('change', function() {
        if (this.value) {
            const minEndDate = new Date(this.value);
            minEndDate.setDate(minEndDate.getDate() + 1);
            endDateInput.min = minEndDate.toISOString().split('T')[0];
        }
    });
    
    // Calculate grace period on page load if values exist
    if (endDateInput.value && gracePeriodDaysInput.value) {
        calculateGracePeriodEnd();
    }
});
</script>
@endsection {{-- Ini penutup @section('scripts') --}}