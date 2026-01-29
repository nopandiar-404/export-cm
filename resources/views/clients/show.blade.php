<!-- resources/views/clients/show.blade.php -->
@extends('layouts.dashboard')

@section('title', 'Detail Klien')
@section('subtitle', 'Informasi lengkap klien')

@push('styles')
<style>
    .badge-status {
        padding: 0.5rem 0.75rem;
        font-size: 0.85rem;
    }
    
    .info-card {
        border-left: 4px solid #007bff;
        padding: 1rem;
        margin-bottom: 1rem;
        background-color: #f8f9fa;
    }
    
    .info-card.pic {
        border-left-color: #28a745;
    }
    
    .info-card.contracts {
        border-left-color: #ffc107;
    }
    
    .contract-item {
        border-left: 3px solid #007bff;
        padding-left: 1rem;
        margin-bottom: 1rem;
    }
    
    .contract-item.active {
        border-left-color: #28a745;
    }
    
    .contract-item.expired {
        border-left-color: #dc3545;
    }
    
    .contract-item.terminated {
        border-left-color: #6c757d;
    }
</style>
@endpush

@section('content')
<div class="row justify-content-center">
    <div class="col-lg-10">
        <!-- Header Card -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-primary text-white">
                <div class="d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-user me-2"></i> {{ $client->name }}
                    </h5>
                    <span class="badge badge-status bg-{{ $client->status == 'active' ? 'success' : 'danger' }}">
                        {{ $client->status == 'active' ? 'Aktif' : 'Non-Aktif' }}
                    </span>
                </div>
            </div>
            
            <div class="card-body">
                <!-- Informasi Umum Klien -->
                <div class="mb-4">
                    <h6 class="border-bottom pb-2 mb-3">
                        <i class="fas fa-info-circle text-primary me-2"></i> Informasi Umum
                    </h6>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Email</label>
                            <p class="mb-0">
                                <i class="fas fa-envelope me-2 text-info"></i>
                                <a href="mailto:{{ $client->email }}">{{ $client->email }}</a>
                            </p>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Nomor Telepon</label>
                            <p class="mb-0">
                                <i class="fas fa-phone me-2 text-info"></i>
                                {{ $client->phone ?? '-' }}
                            </p>
                        </div>
                    </div>
                    
                    <div class="mb-3">
                        <label class="text-muted small">Alamat</label>
                        <p class="mb-0">
                            <i class="fas fa-map-marker-alt me-2 text-info"></i>
                            {{ $client->address ?? '-' }}
                        </p>
                    </div>
                    
                    @if($client->notes)
                    <div class="mb-3">
                        <label class="text-muted small">Catatan</label>
                        <p class="mb-0">
                            <i class="fas fa-sticky-note me-2 text-info"></i>
                            {{ $client->notes }}
                        </p>
                    </div>
                    @endif
                </div>
                
                <!-- Informasi PIC -->
                <div class="info-card pic mb-4">
                    <h6 class="mb-3">
                        <i class="fas fa-user-tie text-success me-2"></i> Informasi Person In Charge (PIC)
                    </h6>
                    
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Nama PIC</label>
                            <p class="mb-0">{{ $client->pic_name ?? '-' }}</p>
                        </div>
                        
                        <div class="col-md-6 mb-3">
                            <label class="text-muted small">Email PIC</label>
                            <p class="mb-0">
                                @if($client->pic_email)
                                    <a href="mailto:{{ $client->pic_email }}">{{ $client->pic_email }}</a>
                                @else
                                    -
                                @endif
                            </p>
                        </div>
                    </div>
                    
                    <div>
                        <label class="text-muted small">Nomor Telepon PIC</label>
                        <p class="mb-0">{{ $client->pic_phone ?? '-' }}</p>
                    </div>
                </div>
                
                <!-- Daftar Kontrak -->
                <div class="info-card contracts">
                    <h6 class="mb-3">
                        <i class="fas fa-file-contract text-warning me-2"></i> 
                        Kontrak Terkait <span class="badge bg-warning text-dark">{{ $client->contracts->count() }}</span>
                    </h6>
                    
                    @if($client->contracts->count() > 0)
                        @foreach($client->contracts as $contract)
                            <div class="contract-item {{ strtolower($contract->status) }}">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <div>
                                        <h6 class="mb-1">
                                            <i class="fas fa-file me-2"></i> {{ $contract->contract_name }}
                                        </h6>
                                        <small class="text-muted">{{ $contract->contract_number }}</small>
                                    </div>
                                    <span class="badge bg-{{ 
                                        $contract->status == 'active' ? 'success' : 
                                        ($contract->status == 'expired' ? 'danger' : 
                                        ($contract->status == 'terminated' ? 'secondary' : 'warning'))
                                    }}">
                                        {{ ucfirst(str_replace('_', ' ', $contract->status)) }}
                                    </span>
                                </div>
                                
                                @if($contract->description)
                                    <p class="text-muted small mb-2">{{ $contract->description }}</p>
                                @endif
                                
                                <div class="row small mb-2">
                                    <div class="col-md-6">
                                        <label class="text-muted">Tanggal Mulai</label>
                                        <p class="mb-0">
                                            <i class="fas fa-calendar-check text-success me-1"></i>
                                            {{ $contract->start_date->format('d M Y') }}
                                        </p>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="text-muted">Tanggal Berakhir</label>
                                        <p class="mb-0">
                                            <i class="fas fa-calendar-times text-danger me-1"></i>
                                            {{ $contract->end_date->format('d M Y') }}
                                        </p>
                                    </div>
                                </div>
                                
                                @if($contract->grace_period_days)
                                    <div class="alert alert-info py-2 px-3 small mb-2">
                                        <i class="fas fa-clock me-1"></i>
                                        <strong>Masa Tenggang:</strong> {{ $contract->grace_period_days }} hari
                                    </div>
                                @endif
                                
                                @if($contract->status == 'terminated' && $contract->termination_reason)
                                    <div class="alert alert-warning py-2 px-3 small mb-0">
                                        <i class="fas fa-comment me-1"></i>
                                        <strong>Alasan Penghentian:</strong> {{ $contract->termination_reason }}
                                    </div>
                                @endif
                                
                                <div class="mt-2 pt-2 border-top">
                                    <a href="{{ route('contracts.show', $contract) }}" class="btn btn-sm btn-outline-primary me-2">
                                        <i class="fas fa-eye me-1"></i> Lihat Detail
                                    </a>
                                    <a href="{{ route('contracts.edit', $contract) }}" class="btn btn-sm btn-outline-warning">
                                        <i class="fas fa-edit me-1"></i> Edit
                                    </a>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="alert alert-light mb-0">
                            <i class="fas fa-inbox text-muted me-2"></i>
                            <span class="text-muted">Tidak ada kontrak untuk klien ini</span>
                        </div>
                    @endif
                </div>
                
                <!-- Metadata -->
                <div class="border-top pt-3 mt-4">
                    <div class="row small text-muted">
                        <div class="col-md-6 mb-2">
                            <i class="fas fa-calendar me-1"></i> Dibuat: {{ $client->created_at->format('d M Y H:i') }}
                        </div>
                        <div class="col-md-6 mb-2">
                            <i class="fas fa-sync me-1"></i> Diperbarui: {{ $client->updated_at->format('d M Y H:i') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <!-- Action Buttons -->
        <div class="d-flex gap-2 justify-content-between mb-4">
            <div>
                <a href="{{ route('clients.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i> Kembali
                </a>
            </div>
            <div>
                <a href="{{ route('clients.edit', $client) }}" class="btn btn-warning me-2">
                    <i class="fas fa-edit me-2"></i> Edit Klien
                </a>
                <button type="button" class="btn btn-danger" onclick="showDeleteModal()">
                    <i class="fas fa-trash me-2"></i> Hapus Klien
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Delete Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title">
                    <i class="fas fa-exclamation-triangle me-2"></i> Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus klien ini?</p>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <strong>Perhatian:</strong>
                    @if($client->contracts->count() > 0)
                        Klien ini memiliki {{ $client->contracts->count() }} kontrak dan tidak dapat dihapus!
                    @else
                        Data yang dihapus tidak dapat dikembalikan!
                    @endif
                </div>
                <p><strong>Klien:</strong> {{ $client->name }} ({{ $client->email }})</p>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                @if($client->contracts->count() == 0)
                    <form action="{{ route('clients.destroy', $client) }}" method="POST" class="d-inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Hapus Klien</button>
                    </form>
                @else
                    <button type="button" class="btn btn-danger" disabled>
                        Tidak Dapat Dihapus (Memiliki Kontrak)
                    </button>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection

@section('scripts')
<script>
    window.showDeleteModal = function() {
        const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
        deleteModal.show();
    };
</script>
@endsection
