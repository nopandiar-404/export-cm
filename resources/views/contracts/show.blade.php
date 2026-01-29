<!-- resources/views/contracts/show.blade.php -->
@extends('layouts.dashboard')

@section('title', 'Detail Kontrak: ' . $contract->contract_number)
@section('subtitle', 'Detail lengkap kontrak')

@section('content')
<div class="row">
    <!-- Main Content -->
    <div class="col-lg-8">
        <!-- Header Card -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h4 class="mb-1">{{ $contract->contract_name }}</h4>
                        <h5 class="text-primary mb-3">#{{ $contract->contract_number }}</h5>
                        <div class="d-flex align-items-center gap-2">
                            {!! $contract->getStatusBadgeAttribute() !!}
                            @if($contract->status === 'grace_period')
                                <span class="badge bg-warning">
                                    <i class="fas fa-clock me-1"></i> {{ $contract->remaining_grace_period_days }} hari tersisa
                                </span>
                            @elseif($contract->status === 'active')
                                <span class="badge bg-info">
                                    <i class="fas fa-calendar me-1"></i> {{ $contract->days_remaining }} hari tersisa
                                </span>
                            @endif
                        </div>
                    </div>
                    <div class="text-end">
                        <div class="btn-group">
                            <a href="{{ route('contracts.edit', $contract) }}" class="btn btn-warning">
                                <i class="fas fa-edit me-2"></i> Edit
                            </a>
                            <a href="{{ route('contracts.index') }}" class="btn btn-secondary">
                                <i class="fas fa-list me-2"></i> Daftar
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Detail Cards -->
        <div class="row">
            <!-- Informasi Kontrak -->
            <div class="col-md-6 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-primary text-white">
                        <h6 class="mb-0"><i class="fas fa-file-contract me-2"></i> Informasi Kontrak</h6>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless mb-0">
                            <tr>
                                <td width="40%"><strong>Nomor Kontrak</strong></td>
                                <td>#{{ $contract->contract_number }}</td>
                            </tr>
                            <tr>
                                <td><strong>Nama Kontrak</strong></td>
                                <td>{{ $contract->contract_name }}</td>
                            </tr>
                            <tr>
                                <td><strong>Deskripsi</strong></td>
                                <td>{{ $contract->description ?? '-' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Status</strong></td>
                                <td>{!! $contract->getStatusBadgeAttribute() !!}</td>
                            </tr>
                            <tr>
                                <td><strong>Dibuat Oleh</strong></td>
                                <td>{{ $contract->creator->name ?? 'System' }}</td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal Dibuat</strong></td>
                                <td>{{ $contract->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Periode Kontrak -->
            <div class="col-md-6 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-warning text-white">
                        <h6 class="mb-0"><i class="fas fa-calendar-alt me-2"></i> Periode Kontrak</h6>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless mb-0">
                            <tr>
                                <td width="40%"><strong>Tanggal Mulai</strong></td>
                                <td>{{ $contract->start_date->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Tanggal Berakhir</strong></td>
                                <td>{{ $contract->end_date->format('d/m/Y') }}</td>
                            </tr>
                            <tr>
                                <td><strong>Durasi</strong></td>
                                <td>
                                    @php
                                        $diffDays = $contract->start_date->diffInDays($contract->end_date);
                                        $years = floor($diffDays / 365);
                                        $months = floor(($diffDays % 365) / 30);
                                        $days = $diffDays % 30;
                                    @endphp
                                    {{ $diffDays }} hari 
                                    @if($years > 0)
                                        ({{ $years }} tahun {{ $months }} bulan {{ $days }} hari)
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Sisa Waktu</strong></td>
                                <td>
                                    @if($contract->status === 'active')
                                        <span class="badge bg-{{ $contract->days_remaining < 7 ? 'danger' : 'info' }}">
                                            {{ $contract->days_remaining }} hari
                                        </span>
                                    @elseif($contract->status === 'grace_period')
                                        <span class="badge bg-{{ $contract->remaining_grace_period_days < 7 ? 'danger' : 'warning' }}">
                                            {{ $contract->remaining_grace_period_days }} hari masa tenggang
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">-</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td><strong>Masa Tenggang</strong></td>
                                <td>{{ $contract->grace_period_days }} hari</td>
                            </tr>
                            @if($contract->grace_period_end_date)
                                <tr>
                                    <td><strong>Masa Tenggang Hingga</strong></td>
                                    <td>{{ $contract->grace_period_end_date->format('d/m/Y') }}</td>
                                </tr>
                            @endif
                        </table>
                    </div>
                </div>
            </div>

            <!-- Informasi Klien -->
            <div class="col-md-6 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-success text-white">
                        <h6 class="mb-0"><i class="fas fa-users me-2"></i> Informasi Klien</h6>
                    </div>
                    <div class="card-body">
                        @if($contract->client)
                            <div class="d-flex align-items-center mb-3">
                                <div class="client-avatar bg-success text-white rounded-circle d-flex align-items-center justify-content-center me-3" 
                                     style="width: 60px; height: 60px; font-size: 24px;">
                                    {{ substr($contract->client->name, 0, 1) }}
                                </div>
                                <div>
                                    <h5 class="mb-1">{{ $contract->client->name }}</h5>
                                    <p class="text-muted mb-0">{{ $contract->client->email }}</p>
                                </div>
                            </div>
                            
                            <table class="table table-borderless mb-0">
                                <tr>
                                    <td width="40%"><strong>Email</strong></td>
                                    <td>{{ $contract->client->email }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Telepon</strong></td>
                                    <td>{{ $contract->client->phone ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Alamat</strong></td>
                                    <td>{{ $contract->client->address ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>PIC</strong></td>
                                    <td>{{ $contract->client->pic_name ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Telp PIC</strong></td>
                                    <td>{{ $contract->client->pic_phone ?? '-' }}</td>
                                </tr>
                            </table>
                        @else
                            <div class="text-center py-4">
                                <i class="fas fa-user-slash fa-3x text-muted mb-3"></i>
                                <p class="text-muted">Klien tidak ditemukan</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Informasi Tambahan -->
            <div class="col-md-6 mb-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-header bg-info text-white">
                        <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i> Informasi Tambahan</h6>
                    </div>
                    <div class="card-body">
                        <table class="table table-borderless mb-0">
                            @if($contract->actual_end_date)
                                <tr>
                                    <td width="40%"><strong>Tanggal Berakhir Aktual</strong></td>
                                    <td>{{ $contract->actual_end_date->format('d/m/Y') }}</td>
                                </tr>
                            @endif
                            
                            @if($contract->termination_reason)
                                <tr>
                                    <td><strong>Alasan Penghentian</strong></td>
                                    <td>{{ $contract->termination_reason }}</td>
                                </tr>
                            @endif
                            
                            <tr>
                                <td><strong>Prioritas</strong></td>
                                <td>
                                    @php
                                        $priority = $contract->priority;
                                        $priorityClass = $priority === 'high' ? 'danger' : ($priority === 'medium' ? 'warning' : 'info');
                                        $priorityText = $priority === 'high' ? 'Tinggi' : ($priority === 'medium' ? 'Sedang' : 'Rendah');
                                    @endphp
                                    <span class="badge bg-{{ $priorityClass }}">{{ $priorityText }}</span>
                                </td>
                            </tr>
                            
                            <tr>
                                <td><strong>Diperbarui Terakhir</strong></td>
                                <td>{{ $contract->updated_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            
                            @if($contract->deleted_at)
                                <tr class="table-danger">
                                    <td><strong>Dihapus Pada</strong></td>
                                    <td>{{ $contract->deleted_at->format('d/m/Y H:i') }}</td>
                                </tr>
                            @endif
                        </table>
                        
                        @if($contract->status === 'grace_period')
                            <div class="mt-3">
                                <div class="progress" style="height: 10px;">
                                    @php
                                        $percentage = (($contract->grace_period_days - $contract->remaining_grace_period_days) / $contract->grace_period_days) * 100;
                                    @endphp
                                    <div class="progress-bar bg-warning" style="width: {{ $percentage }}%"></div>
                                </div>
                                <small class="text-muted">Progress masa tenggang: {{ round($percentage) }}%</small>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar Actions -->
    <div class="col-lg-4">
        <!-- Quick Actions -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-secondary text-white">
                <h6 class="mb-0"><i class="fas fa-bolt me-2"></i> Aksi Cepat</h6>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="{{ route('contracts.edit', $contract) }}" class="btn btn-warning">
                        <i class="fas fa-edit me-2"></i> Edit Kontrak
                    </a>
                    
                    @if($contract->status === 'active' || $contract->status === 'grace_period')
                        <button class="btn btn-primary" onclick="sendReminder()">
                            <i class="fas fa-bell me-2"></i> Kirim Reminder
                        </button>
                    @endif
                    
                    @if($contract->status === 'active')
                        <button class="btn btn-success" onclick="extendContract()">
                            <i class="fas fa-calendar-plus me-2"></i> Perpanjang Kontrak
                        </button>
                    @endif
                    
                    @if($contract->status !== 'terminated')
                        <button class="btn btn-danger" onclick="terminateContract()">
                            <i class="fas fa-ban me-2"></i> Hentikan Kontrak
                        </button>
                    @endif
                    
                    <a href="{{ route('contracts.create') }}" class="btn btn-outline-primary">
                        <i class="fas fa-plus me-2"></i> Kontrak Baru
                    </a>
                </div>
            </div>
        </div>

        <!-- Status Timeline -->
        <div class="card border-0 shadow-sm mb-4">
            <div class="card-header bg-info text-white">
                <h6 class="mb-0"><i class="fas fa-history me-2"></i> Timeline Status</h6>
            </div>
            <div class="card-body">
                <div class="timeline">
                    <div class="timeline-item {{ $contract->status === 'active' ? 'active' : '' }}">
                        <div class="timeline-marker bg-success"></div>
                        <div class="timeline-content">
                            <h6>Aktif</h6>
                            <small class="text-muted">{{ $contract->start_date->format('d M Y') }}</small>
                        </div>
                    </div>
                    
                    @if($contract->status === 'grace_period' || $contract->status === 'expired')
                        <div class="timeline-item {{ $contract->status === 'grace_period' ? 'active' : '' }}">
                            <div class="timeline-marker bg-warning"></div>
                            <div class="timeline-content">
                                <h6>Masa Tenggang</h6>
                                <small class="text-muted">{{ $contract->end_date->format('d M Y') }}</small>
                            </div>
                        </div>
                    @endif
                    
                    @if($contract->status === 'expired' || $contract->status === 'terminated')
                        <div class="timeline-item {{ $contract->status === 'expired' ? 'active' : '' }}">
                            <div class="timeline-marker bg-danger"></div>
                            <div class="timeline-content">
                                <h6>{{ $contract->status === 'expired' ? 'Kadaluarsa' : 'Dihentikan' }}</h6>
                                <small class="text-muted">
                                    @if($contract->actual_end_date)
                                        {{ $contract->actual_end_date->format('d M Y') }}
                                    @elseif($contract->status === 'expired')
                                        {{ $contract->grace_period_end_date->format('d M Y') }}
                                    @endif
                                </small>
                            </div>
                        </div>
                    @endif
                </div>
                
                <style>
                    .timeline {
                        position: relative;
                        padding-left: 20px;
                    }
                    .timeline::before {
                        content: '';
                        position: absolute;
                        left: 9px;
                        top: 0;
                        bottom: 0;
                        width: 2px;
                        background: #e9ecef;
                    }
                    .timeline-item {
                        position: relative;
                        margin-bottom: 20px;
                    }
                    .timeline-item:last-child {
                        margin-bottom: 0;
                    }
                    .timeline-marker {
                        position: absolute;
                        left: -23px;
                        top: 0;
                        width: 16px;
                        height: 16px;
                        border-radius: 50%;
                        border: 3px solid #fff;
                    }
                    .timeline-item.active .timeline-marker {
                        box-shadow: 0 0 0 3px rgba(var(--bs-primary-rgb), 0.2);
                    }
                    .timeline-content {
                        padding-left: 10px;
                    }
                </style>
            </div>
        </div>

        <!-- Notifications -->
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-primary text-white">
                <h6 class="mb-0"><i class="fas fa-bell me-2"></i> Notifikasi Terbaru</h6>
            </div>
            <div class="card-body">
                @if($contract->notifications->count() > 0)
                    <div class="list-group list-group-flush">
                        @foreach($contract->notifications->take(5) as $notification)
                            <div class="list-group-item px-0">
                                <div class="d-flex w-100 justify-content-between">
                                    <small>{{ $notification->message }}</small>
                                    <small class="text-muted">{{ $notification->created_at->format('d/m') }}</small>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    @if($contract->notifications->count() > 5)
                        <a href="{{ route('notifications.index') }}?contract_id={{ $contract->id }}" 
                           class="btn btn-sm btn-outline-primary w-100 mt-2">
                            Lihat Semua Notifikasi
                        </a>
                    @endif
                @else
                    <p class="text-muted text-center mb-0">Belum ada notifikasi</p>
                @endif
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
    function sendReminder() {
        if (confirm('Kirim reminder untuk kontrak ini?')) {
            showLoading('Mengirim reminder...');
            
            // Simulate API call
            setTimeout(() => {
                hideLoading();
                showToast('Reminder berhasil dikirim', 'success');
            }, 1000);
        }
    }
    
    function extendContract() {
        showToast('Fitur perpanjangan kontrak akan segera tersedia', 'info');
    }
    
    function terminateContract() {
        if (confirm('Hentikan kontrak ini?')) {
            showLoading('Menghentikan kontrak...');
            
            // Simulate API call
            setTimeout(() => {
                hideLoading();
                showToast('Kontrak berhasil dihentikan', 'success');
                window.location.reload();
            }, 1000);
        }
    }
    
    function showLoading(message) {
        let loading = document.getElementById('loadingOverlay');
        if (!loading) {
            loading = document.createElement('div');
            loading.id = 'loadingOverlay';
            loading.className = 'position-fixed top-0 start-0 w-100 h-100 d-flex align-items-center justify-content-center';
            loading.style.backgroundColor = 'rgba(0,0,0,0.7)';
            loading.style.zIndex = '9999';
            loading.innerHTML = `
                <div class="text-center text-white">
                    <div class="spinner-border mb-3" role="status"></div>
                    <p class="mb-0">${message}</p>
                </div>
            `;
            document.body.appendChild(loading);
        }
    }
    
    function hideLoading() {
        const loading = document.getElementById('loadingOverlay');
        if (loading) {
            loading.remove();
        }
    }
    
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
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                </div>
                <div class="toast-body">${message}</div>
            </div>
        `;
        
        document.body.appendChild(toast);
        
        setTimeout(() => {
            toast.remove();
        }, 3000);
    }
    
    // Print functionality
    document.addEventListener('DOMContentLoaded', function() {
        const printBtn = document.createElement('button');
        printBtn.className = 'btn btn-outline-secondary btn-sm mt-3';
        printBtn.innerHTML = '<i class="fas fa-print me-2"></i> Print Detail';
        printBtn.onclick = function() {
            window.print();
        };
        
        document.querySelector('.card-header.bg-primary').parentNode.appendChild(printBtn);
    });
</script>
@endsection
@endsection