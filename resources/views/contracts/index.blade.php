<!-- resources/views/contracts/index.blade.php -->
@extends('layouts.dashboard')

@section('title', 'Data Kontrak')
@section('subtitle', 'Manajemen kontrak dengan klien')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <!-- Modern Header -->
            <div class="card-header bg-gradient-primary text-white d-flex justify-content-between align-items-center py-3">
                <div class="d-flex align-items-center">
                    <div class="bg-white bg-opacity-25 rounded-circle d-flex align-items-center justify-content-center me-3" 
                         style="width: 40px; height: 40px;">
                        <i class="fas fa-file-contract text-white"></i>
                    </div>
                    <div>
                        <h5 class="mb-0 fw-bold">Data Kontrak</h5>
                        <small class="opacity-75">Manajemen kontrak dengan klien</small>
                    </div>
                </div>
                
                <div class="d-flex align-items-center">
                    <!-- Advanced Search -->
                    <div class="dropdown me-2">
                        <button class="btn btn-outline-light btn-sm dropdown-toggle d-flex align-items-center" 
                                type="button" 
                                id="searchDropdown" 
                                data-bs-toggle="dropdown" 
                                aria-expanded="false">
                            <i class="fas fa-search me-2"></i>
                            <span class="d-none d-md-inline">Pencarian</span>
                        </button>
                        <div class="dropdown-menu dropdown-menu-end p-3" style="min-width: 300px;" aria-labelledby="searchDropdown">
                            <div class="mb-3">
                                <label class="form-label small text-muted mb-1">
                                    <i class="fas fa-hashtag me-1"></i> Nomor Kontrak
                                </label>
                                <input type="text" 
                                       class="form-control form-control-sm" 
                                       id="searchContractNumber" 
                                       placeholder="CTR-001-2024"
                                       value="{{ request('contract_number', '') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small text-muted mb-1">
                                    <i class="fas fa-file-signature me-1"></i> Nama Kontrak
                                </label>
                                <input type="text" 
                                       class="form-control form-control-sm" 
                                       id="searchContractName" 
                                       placeholder="Nama kontrak..."
                                       value="{{ request('search', '') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small text-muted mb-1">
                                    <i class="fas fa-building me-1"></i> Klien
                                </label>
                                <select class="form-select form-select-sm" id="searchClient" name="client_id">
                                    <option value="">Semua Klien</option>
                                    @foreach($clients as $client)
                                        <option value="{{ $client->id }}" {{ request('client_id') == $client->id ? 'selected' : '' }}>
                                            {{ $client->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="d-flex justify-content-between">
                                <button type="button" class="btn btn-sm btn-outline-secondary" id="clearContractSearch">
                                    <i class="fas fa-eraser me-1"></i> Bersihkan
                                </button>
                                <button type="button" class="btn btn-sm btn-primary" id="applyContractSearch">
                                    <i class="fas fa-search me-1"></i> Terapkan
                                </button>
                            </div>
                        </div>
                    </div>
                    
                    
                    
                    <!-- Status Filter -->
                    <div class="dropdown me-2">
                        <button class="btn btn-outline-light btn-sm dropdown-toggle d-flex align-items-center" 
                                type="button" 
                                id="statusFilter" 
                                data-bs-toggle="dropdown" 
                                aria-expanded="false">
                            <i class="fas fa-filter me-2"></i>
                            <span class="d-none d-md-inline">
                                @if(request('status'))
                                    @php
                                        $statusLabels = [
                                            'active' => 'Aktif',
                                            'grace_period' => 'Masa Tenggang',
                                            'expired' => 'Kadaluarsa',
                                            'terminated' => 'Dihentikan'
                                        ];
                                    @endphp
                                    <span class="badge {{ getStatusBadgeClass(request('status')) }} me-1">
                                        {{ $statusLabels[request('status')] ?? ucfirst(request('status')) }}
                                    </span>
                                @else
                                    Status
                                @endif
                            </span>
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="statusFilter">
                            <li>
                                <a class="dropdown-item d-flex align-items-center justify-content-between {{ !request('status') ? 'active' : '' }}" 
                                   href="{{ request()->fullUrlWithQuery(['status' => '']) }}">
                                    <div>
                                        <i class="fas fa-layer-group text-muted me-2"></i>
                                        Semua Status
                                    </div>
                                    @if(!request('status'))
                                        <i class="fas fa-check text-primary"></i>
                                    @endif
                                </a>
                            </li>
                            <li><hr class="dropdown-divider my-2"></li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center justify-content-between {{ request('status') == 'active' ? 'active' : '' }}" 
                                   href="{{ request()->fullUrlWithQuery(['status' => 'active']) }}">
                                    <div>
                                        <span class="badge bg-success bg-opacity-25 text-success border border-success border-opacity-25 me-2">A</span>
                                        <span>Kontrak Aktif</span>
                                        <small class="text-muted d-block ms-4">Kontrak yang sedang berjalan</small>
                                    </div>
                                    @if(request('status') == 'active')
                                        <i class="fas fa-check text-success"></i>
                                    @endif
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center justify-content-between {{ request('status') == 'grace_period' ? 'active' : '' }}" 
                                   href="{{ request()->fullUrlWithQuery(['status' => 'grace_period']) }}">
                                    <div>
                                        <span class="badge bg-warning bg-opacity-25 text-warning border border-warning border-opacity-25 me-2">M</span>
                                        <span>Masa Tenggang</span>
                                        <small class="text-muted d-block ms-4">Dalam periode tenggang</small>
                                    </div>
                                    @if(request('status') == 'grace_period')
                                        <i class="fas fa-check text-warning"></i>
                                    @endif
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center justify-content-between {{ request('status') == 'expired' ? 'active' : '' }}" 
                                   href="{{ request()->fullUrlWithQuery(['status' => 'expired']) }}">
                                    <div>
                                        <span class="badge bg-danger bg-opacity-25 text-danger border border-danger border-opacity-25 me-2">K</span>
                                        <span>Kadaluarsa</span>
                                        <small class="text-muted d-block ms-4">Kontrak telah berakhir</small>
                                    </div>
                                    @if(request('status') == 'expired')
                                        <i class="fas fa-check text-danger"></i>
                                    @endif
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item d-flex align-items-center justify-content-between {{ request('status') == 'terminated' ? 'active' : '' }}" 
                                   href="{{ request()->fullUrlWithQuery(['status' => 'terminated']) }}">
                                    <div>
                                        <span class="badge bg-secondary bg-opacity-25 text-secondary border border-secondary border-opacity-25 me-2">T</span>
                                        <span>Dihentikan</span>
                                        <small class="text-muted d-block ms-4">Kontrak dihentikan lebih awal</small>
                                    </div>
                                    @if(request('status') == 'terminated')
                                        <i class="fas fa-check text-secondary"></i>
                                    @endif
                                </a>
                            </li>
                        </ul>
                    </div>
                    
                    <!-- Modern Add Button -->
                    <a href="{{ route('contracts.create') }}" 
                       class="btn btn-success btn-sm d-flex align-items-center shadow-sm"
                       id="addContractBtn">
                        <i class="fas fa-plus-circle me-2"></i>
                        <span class="d-none d-md-inline">Kontrak Baru</span>
                    </a>
                </div>
            </div>
            
            <!-- Filter Chips -->
            @php
                function getStatusBadgeClass($status) {
                    $classes = [
                        'active' => 'bg-success',
                        'grace_period' => 'bg-warning',
                        'expired' => 'bg-danger',
                        'terminated' => 'bg-secondary'
                    ];
                    return $classes[$status] ?? 'bg-secondary';
                }
            @endphp
            
            <div class="card-body py-2 border-bottom bg-light">
                <div class="d-flex align-items-center flex-wrap gap-2">
                    <small class="text-muted me-2">
                        <i class="fas fa-sliders-h me-1"></i> Filter:
                    </small>
                    
                    @if(request()->has('status') && request('status') != '')
                    <div class="filter-chip {{ getStatusBadgeClass(request('status')) }}-subtle border border-{{ str_replace('bg-', '', getStatusBadgeClass(request('status'))) }} border-opacity-25 rounded-pill px-3 py-1 d-flex align-items-center">
                        <span class="me-2">
                            <i class="fas fa-filter text-{{ str_replace('bg-', '', getStatusBadgeClass(request('status'))) }}"></i>
                            Status: {{ ucfirst(str_replace('_', ' ', request('status'))) }}
                        </span>
                        <a href="{{ request()->fullUrlWithQuery(['status' => '']) }}" 
                           class="text-{{ str_replace('bg-', '', getStatusBadgeClass(request('status'))) }} text-decoration-none">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                    @endif
                    
                    @if(request()->has('client_id') && request('client_id') != '')
                    @php
                        $selectedClient = $clients->firstWhere('id', request('client_id'));
                    @endphp
                    <div class="filter-chip bg-info-subtle border border-info border-opacity-25 rounded-pill px-3 py-1 d-flex align-items-center">
                        <span class="me-2">
                            <i class="fas fa-building text-info"></i>
                            Klien: {{ $selectedClient->name ?? 'Unknown' }}
                        </span>
                        <a href="{{ request()->fullUrlWithQuery(['client_id' => '']) }}" 
                           class="text-info text-decoration-none">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                    @endif
                    
                    @if(request()->has('search') && request('search') != '')
                    <div class="filter-chip bg-primary-subtle border border-primary border-opacity-25 rounded-pill px-3 py-1 d-flex align-items-center">
                        <span class="me-2">
                            <i class="fas fa-search text-primary"></i>
                            Pencarian: "{{ request('search') }}"
                        </span>
                        <a href="{{ request()->fullUrlWithQuery(['search' => '']) }}" 
                           class="text-primary text-decoration-none">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                    @endif
                    
                    @if(request()->has('contract_number') && request('contract_number') != '')
                    <div class="filter-chip bg-dark-subtle border border-dark border-opacity-25 rounded-pill px-3 py-1 d-flex align-items-center">
                        <span class="me-2">
                            <i class="fas fa-hashtag text-dark"></i>
                            No. Kontrak: {{ request('contract_number') }}
                        </span>
                        <a href="{{ request()->fullUrlWithQuery(['contract_number' => '']) }}" 
                           class="text-dark text-decoration-none">
                            <i class="fas fa-times"></i>
                        </a>
                    </div>
                    @endif
                    
                    @if(request()->has('status') || request()->has('client_id') || request()->has('search') || request()->has('contract_number'))
                    <a href="{{ route('contracts.index') }}" 
                       class="btn btn-sm btn-outline-danger rounded-pill d-flex align-items-center">
                        <i class="fas fa-times me-1"></i> Hapus Semua
                    </a>
                    @endif
                    
                    <!-- Quick Stats -->
                    <div class="ms-auto d-flex gap-3">
                        <div class="text-center">
                            <small class="text-muted d-block">Total</small>
                            <span class="badge bg-primary rounded-pill">{{ $contracts->total() }}</span>
                        </div>
                        <div class="text-center">
                            <small class="text-muted d-block">Aktif</small>
                            <span class="badge bg-success rounded-pill">{{ $activeCount ?? 0 }}</span>
                        </div>
                        <div class="text-center">
                            <small class="text-muted d-block">Tenggang</small>
                            <span class="badge bg-warning rounded-pill">{{ $gracePeriodCount ?? 0 }}</span>
                        </div>
                        <div class="text-center">
                            <small class="text-muted d-block">Kadaluarsa</small>
                            <span class="badge bg-danger rounded-pill">{{ $expiredCount ?? 0 }}</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card-body">
                <!-- Success Message -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i> {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                <!-- Error Message -->
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i> {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                <!-- Table -->
                <div class="table-responsive">
                    <table class="table table-hover align-middle" id="contractsTable">
                        <thead class="table-light">
                            <tr>
                                <th width="50" class="text-center">
                                    <input type="checkbox" class="form-check-input" id="selectAllContracts">
                                </th>
                                <th>
                                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'contract_number', 'order' => request('order') == 'asc' ? 'desc' : 'asc']) }}" 
                                       class="text-decoration-none text-dark d-flex align-items-center">
                                        <span>No. Kontrak</span>
                                        @if(request('sort') == 'contract_number')
                                            <i class="fas fa-sort-{{ request('order') == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                        @else
                                            <i class="fas fa-sort ms-1 text-muted opacity-50"></i>
                                        @endif
                                    </a>
                                </th>
                                <th>Nama Kontrak</th>
                                <th>Klien</th>
                                <th>Tanggal</th>
                                <th>
                                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'status', 'order' => request('order') == 'asc' ? 'desc' : 'asc']) }}" 
                                       class="text-decoration-none text-dark d-flex align-items-center">
                                        <span>Status</span>
                                        @if(request('sort') == 'status')
                                            <i class="fas fa-sort-{{ request('order') == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                        @else
                                            <i class="fas fa-sort ms-1 text-muted opacity-50"></i>
                                        @endif
                                    </a>
                                </th>
                                <th width="120" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($contracts as $contract)
                                <tr class="contract-row" data-contract-id="{{ $contract->id }}">
                                    <td class="text-center">
                                        <input type="checkbox" class="form-check-input contract-checkbox" 
                                               value="{{ $contract->id }}">
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="me-2">
                                                <div class="contract-icon bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center rounded-2" 
                                                     style="width: 36px; height: 36px;">
                                                    <i class="fas fa-file-contract"></i>
                                                </div>
                                            </div>
                                            <div>
                                                <strong class="d-block">{{ $contract->contract_number }}</strong>
                                                <small class="text-muted">
                                                    @if($contract->created_by && $contract->creator)
                                                        <i class="fas fa-user-circle fa-xs me-1"></i>
                                                        {{ $contract->creator->name }}
                                                    @else
                                                        <i class="fas fa-user-circle fa-xs me-1"></i>
                                                        System
                                                    @endif
                                                </small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="{{ route('contracts.show', $contract) }}" 
                                           class="text-decoration-none text-dark fw-semibold">
                                            {{ $contract->contract_name }}
                                        </a>
                                        @if($contract->description)
                                            <br>
                                            <small class="text-muted">
                                                {{ Str::limit($contract->description, 50) }}
                                            </small>
                                        @endif
                                    </td>
                                    <td>
                                        @if($contract->client)
                                        <div class="d-flex align-items-center">
                                            <div class="me-2">
                                                <div class="avatar-circle-sm bg-info text-white d-flex align-items-center justify-content-center rounded-circle" 
                                                     style="width: 28px; height: 28px; font-size: 12px;">
                                                    {{ strtoupper(substr($contract->client->name, 0, 2)) }}
                                                </div>
                                            </div>
                                            <div>
                                                <a href="{{ route('clients.show', $contract->client) }}" 
                                                   class="text-decoration-none text-dark">
                                                    {{ $contract->client->name }}
                                                </a>
                                                @if($contract->client->email)
                                                    <br>
                                                    <small class="text-muted">
                                                        <i class="fas fa-envelope fa-xs me-1"></i>
                                                        {{ $contract->client->email }}
                                                    </small>
                                                @endif
                                            </div>
                                        </div>
                                        @else
                                        <span class="text-muted">Klien tidak ditemukan</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <div class="mb-1">
                                                <small class="text-muted d-block">Mulai</small>
                                                <span class="badge bg-light text-dark border">
                                                    <i class="fas fa-play text-success me-1"></i>
                                                    {{ $contract->start_date->format('d/m/Y') }}
                                                </span>
                                            </div>
                                            <div>
                                                <small class="text-muted d-block">Berakhir</small>
                                                <span class="badge bg-light text-dark border">
                                                    <i class="fas fa-stop text-danger me-1"></i>
                                                    {{ $contract->end_date->format('d/m/Y') }}
                                                </span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column gap-1">
                                            <span class="badge {{ $contract->status === 'active' ? 'bg-success' : ($contract->status === 'grace_period' ? 'bg-warning' : ($contract->status === 'expired' ? 'bg-danger' : 'bg-secondary')) }}">
                                                @if($contract->status === 'active')
                                                    <i class="fas fa-check-circle me-1"></i> Aktif
                                                @elseif($contract->status === 'grace_period')
                                                    <i class="fas fa-clock me-1"></i> Masa Tenggang
                                                @elseif($contract->status === 'expired')
                                                    <i class="fas fa-times-circle me-1"></i> Kadaluarsa
                                                @else
                                                    <i class="fas fa-ban me-1"></i> Dihentikan
                                                @endif
                                            </span>
                                            
                                            @if($contract->days_remaining !== null && $contract->status === 'active' && $contract->days_remaining <= 30)
                                                <div class="progress mt-1" style="height: 4px;">
                                                    @php
                                                        $percentage = min(100, max(0, (30 - $contract->days_remaining) / 30 * 100));
                                                        $color = $contract->days_remaining <= 7 ? 'bg-danger' : ($contract->days_remaining <= 14 ? 'bg-warning' : 'bg-info');
                                                    @endphp
                                                    <div class="progress-bar {{ $color }}" 
                                                         role="progressbar" 
                                                         style="width: {{ $percentage }}%"
                                                         aria-valuenow="{{ $percentage }}" 
                                                         aria-valuemin="0" 
                                                         aria-valuemax="100"
                                                         title="Sisa {{ $contract->days_remaining }} hari">
                                                    </div>
                                                </div>
                                                <small class="text-muted">
                                                    Sisa <strong class="text-{{ $contract->days_remaining <= 7 ? 'danger' : ($contract->days_remaining <= 14 ? 'warning' : 'info') }}">
                                                        {{ $contract->days_remaining }} hari
                                                    </strong>
                                                </small>
                                            @endif
                                            
                                            @if($contract->status === 'grace_period' && $contract->remaining_grace_period_days !== null)
                                                <span class="badge bg-warning bg-opacity-25 text-warning border border-warning border-opacity-25">
                                                    <i class="fas fa-hourglass-half me-1"></i>
                                                    {{ $contract->remaining_grace_period_days }} hari tersisa
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('contracts.show', $contract) }}" 
                                               class="btn btn-outline-info" 
                                               title="Detail" data-bs-toggle="tooltip">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('contracts.edit', $contract) }}" 
                                               class="btn btn-outline-warning" 
                                               title="Edit" data-bs-toggle="tooltip">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-outline-danger delete-contract-btn" 
                                                    data-contract-id="{{ $contract->id }}"
                                                    data-contract-name="{{ $contract->contract_name }}"
                                                    title="Hapus" data-bs-toggle="tooltip">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="fas fa-file-contract fa-3x mb-3"></i>
                                            <h4 class="h5">Tidak ada data kontrak</h4>
                                            <p class="mb-3">Mulai dengan membuat kontrak baru</p>
                                            <a href="{{ route('contracts.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus-circle me-2"></i> Buat Kontrak Pertama
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                @if($contracts->total() > $contracts->perPage())
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <div>
                            <small class="text-muted">
                                Menampilkan {{ $contracts->firstItem() ?? 0 }}-{{ $contracts->lastItem() ?? 0 }} dari {{ $contracts->total() }} kontrak
                            </small>
                        </div>
                        <nav aria-label="Page navigation">
                            {{ $contracts->links() }}
                        </nav>
                    </div>
                @endif
            </div>
            
            <!-- resources/views/contracts/index.blade.php - Bagian footer yang diperbarui -->
<div class="card-footer bg-light">
    <div class="row align-items-center">
        <div class="col-md-6">
            <small class="text-muted">
                <i class="fas fa-info-circle me-1"></i>
                Terakhir diperbarui: {{ now()->format('d M Y H:i') }}
                <span class="mx-2">|</span>
                <i class="fas fa-layer-group me-1"></i>
                Total: <strong>{{ $contracts->total() }}</strong> kontrak
            </small>
        </div>
        <div class="col-md-6 text-end">
            <!-- Export Button dengan Badge -->
            <div class="btn-group" role="group">
                <button type="button" 
                        class="btn btn-success btn-sm d-flex align-items-center position-relative"
                        id="exportDataBtn"
                        data-bs-toggle="dropdown" 
                        aria-expanded="false"
                        {{ $contracts->isEmpty() ? 'disabled' : '' }}>
                    <i class="fas fa-download me-2"></i>
                    <span class="d-none d-md-inline">Ekspor Data</span>
                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" 
                          id="selectedExportBadge" 
                          style="display: none; font-size: 0.6rem; padding: 0.2rem 0.4rem;">
                        0
                    </span>
                </button>
                
                <!-- Kontrak Baru Button -->
                <a href="{{ route('contracts.create') }}" 
                   class="btn btn-primary btn-sm d-flex align-items-center ms-2"
                   id="newContractBtn">
                    <i class="fas fa-plus-circle me-2"></i>
                    <span class="d-none d-md-inline">Kontrak Baru</span>
                </a>
            </div>
        </div>
    </div>
</div>

<!-- Export Options Modal -->
<div class="modal fade" id="exportModal" tabindex="-1" aria-labelledby="exportModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-gradient-primary text-white">
                <h5 class="modal-title" id="exportModalLabel">
                    <i class="fas fa-file-export me-2"></i>Ekspor Data Kontrak
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info mb-3">
                    <i class="fas fa-info-circle me-2"></i>
                    Pilih format dan opsi ekspor untuk data kontrak.
                </div>
                
                <!-- Format Selection -->
                <div class="mb-4">
                    <h6 class="mb-3">
                        <i class="fas fa-file-alt me-2"></i>Format Ekspor
                    </h6>
                    <div class="row g-3">
                        <div class="col-md-4">
                            <div class="form-check card-format-option" data-format="excel">
                                <input class="form-check-input" type="radio" name="exportFormat" id="formatExcel" value="excel" checked>
                                <label class="form-check-label w-100 h-100 p-3 border rounded" for="formatExcel">
                                    <div class="text-center">
                                        <i class="fas fa-file-excel fa-3x text-success mb-2"></i>
                                        <div class="fw-bold">Excel</div>
                                        <small class="text-muted">.xlsx</small>
                                    </div>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-check card-format-option" data-format="csv">
                                <input class="form-check-input" type="radio" name="exportFormat" id="formatCSV" value="csv">
                                <label class="form-check-label w-100 h-100 p-3 border rounded" for="formatCSV">
                                    <div class="text-center">
                                        <i class="fas fa-file-csv fa-3x text-primary mb-2"></i>
                                        <div class="fw-bold">CSV</div>
                                        <small class="text-muted">.csv</small>
                                    </div>
                                </label>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="form-check card-format-option" data-format="pdf">
                                <input class="form-check-input" type="radio" name="exportFormat" id="formatPDF" value="pdf">
                                <label class="form-check-label w-100 h-100 p-3 border rounded" for="formatPDF">
                                    <div class="text-center">
                                        <i class="fas fa-file-pdf fa-3x text-danger mb-2"></i>
                                        <div class="fw-bold">PDF</div>
                                        <small class="text-muted">.pdf</small>
                                    </div>
                                </label>
                            </div>
                        </div>
                    </div>
                </div>
                
                <!-- Export Options -->
                <div class="mb-4">
                    <h6 class="mb-3">
                        <i class="fas fa-sliders-h me-2"></i>Opsi Ekspor
                    </h6>
                    
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="exportWithFilters" checked>
                        <label class="form-check-label" for="exportWithFilters">
                            <i class="fas fa-filter me-2"></i>Sertakan filter aktif
                            <small class="text-muted d-block ms-4">Gunakan filter yang sedang diterapkan</small>
                        </label>
                    </div>
                    
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" id="exportAllPages">
                        <label class="form-check-label" for="exportAllPages">
                            <i class="fas fa-layer-group me-2"></i>Ekspor semua halaman
                            <small class="text-muted d-block ms-4">
                                <span id="totalPagesCount">{{ ceil($contracts->total() / $contracts->perPage()) }}</span> halaman
                                (<span id="totalRecordsCount">{{ $contracts->total() }}</span> data)
                            </small>
                        </label>
                    </div>
                    
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="exportSelectedOnly">
                        <label class="form-check-label" for="exportSelectedOnly">
                            <i class="fas fa-check-square me-2"></i>Hanya data yang dipilih
                            <small class="text-muted d-block ms-4">
                                <span id="selectedCount">0</span> dari <span id="totalCount">{{ $contracts->total() }}</span> data
                            </small>
                        </label>
                    </div>
                </div>
                
                <!-- Export Summary -->
                <div class="alert alert-light border">
                    <h6 class="mb-2">
                        <i class="fas fa-chart-bar me-2"></i>Ringkasan Ekspor
                    </h6>
                    <div class="row small">
                        <div class="col-6">
                            <div class="mb-1">
                                <span class="text-muted">Format:</span>
                                <span id="exportFormatPreview" class="fw-bold ms-2">Excel (.xlsx)</span>
                            </div>
                            <div class="mb-1">
                                <span class="text-muted">Jumlah Data:</span>
                                <span id="exportCountPreview" class="fw-bold ms-2">{{ $contracts->total() }}</span>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="mb-1">
                                <span class="text-muted">Estimasi Waktu:</span>
                                <span id="exportTimePreview" class="fw-bold ms-2">3-5 detik</span>
                            </div>
                            <div class="mb-1">
                                <span class="text-muted">Ukuran File:</span>
                                <span id="exportSizePreview" class="fw-bold ms-2">~150 KB</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-2"></i>Batal
                </button>
                <button type="button" class="btn btn-success" id="startExportBtn">
                    <i class="fas fa-download me-2"></i>Mulai Ekspor
                </button>
            </div>
        </div>
    </div>
</div>

<!-- Export Progress Modal -->
<div class="modal fade" id="exportProgressModal" tabindex="-1" aria-labelledby="exportProgressModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="exportProgressModalLabel">
                    <i class="fas fa-file-export me-2"></i>Mengekspor Data...
                </h5>
            </div>
            <div class="modal-body">
                <div class="text-center mb-4">
                    <div class="spinner-border text-primary mb-3" style="width: 4rem; height: 4rem;" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <h5 class="mb-2">Silakan tunggu sebentar</h5>
                    <p class="text-muted">Data kontrak sedang diproses untuk diekspor</p>
                </div>
                
                <div class="mb-3">
                    <div class="d-flex justify-content-between mb-1">
                        <small>Progress</small>
                        <small id="exportProgressPercent">0%</small>
                    </div>
                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated" 
                             id="exportProgressBar" 
                             role="progressbar" 
                             style="width: 0%">
                        </div>
                    </div>
                </div>
                
                <div class="alert alert-info mb-0">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <small>Jangan tutup halaman ini selama proses ekspor berlangsung</small>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteContractModal" tabindex="-1" aria-labelledby="deleteContractModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteContractModalLabel">
                    <i class="fas fa-exclamation-triangle me-2"></i> Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus kontrak <strong id="contractNameToDelete"></strong>?</p>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <strong>Peringatan:</strong> Data yang sudah dihapus tidak dapat dikembalikan.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Batal
                </button>
                <form id="deleteContractForm" method="POST" style="display: inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-trash me-1"></i> Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Element references
    const exportDataBtn = document.getElementById('exportDataBtn');
    const exportModal = new bootstrap.Modal(document.getElementById('exportModal'));
    const exportProgressModal = new bootstrap.Modal(document.getElementById('exportProgressModal'));
    const selectedExportBadge = document.getElementById('selectedExportBadge');
    const selectedCountEl = document.getElementById('selectedCount');
    const startExportBtn = document.getElementById('startExportBtn');
    
    // Variabel global
    let selectedContracts = [];
    let isExporting = false;
    
    // Update selected contracts count
    function updateSelectedContracts() {
        selectedContracts = [];
        document.querySelectorAll('.contract-checkbox:checked').forEach(checkbox => {
            selectedContracts.push(checkbox.value);
        });
        
        const selectedCount = selectedContracts.length;
        const totalCount = {{ $contracts->total() }};
        
        // Update badge
        if (selectedExportBadge) {
            if (selectedCount > 0) {
                selectedExportBadge.textContent = selectedCount;
                selectedExportBadge.style.display = 'block';
            } else {
                selectedExportBadge.style.display = 'none';
            }
        }
        
        // Update modal count
        if (selectedCountEl) {
            selectedCountEl.textContent = selectedCount;
        }
        
        // Update export count preview
        updateExportPreview();
    }
    
    // Update export preview
    function updateExportPreview() {
        const exportSelectedOnly = document.getElementById('exportSelectedOnly');
        const exportAllPages = document.getElementById('exportAllPages');
        const exportCountPreview = document.getElementById('exportCountPreview');
        const exportTimePreview = document.getElementById('exportTimePreview');
        const exportSizePreview = document.getElementById('exportSizePreview');
        
        if (!exportCountPreview) return;
        
        let count = {{ $contracts->total() }};
        let time = '3-5 detik';
        let size = '~150 KB';
        
        if (exportSelectedOnly && exportSelectedOnly.checked) {
            count = selectedContracts.length;
        }
        
        if (exportAllPages && !exportAllPages.checked) {
            count = Math.min(count, {{ $contracts->perPage() }});
        }
        
        // Calculate estimated time and size
        if (count > 1000) {
            time = '10-15 detik';
            size = '~1 MB';
        } else if (count > 100) {
            time = '5-8 detik';
            size = '~500 KB';
        } else if (count > 0) {
            time = '2-4 detik';
            size = '~100 KB';
        } else {
            time = '-';
            size = '-';
        }
        
        exportCountPreview.textContent = count;
        exportTimePreview.textContent = time;
        exportSizePreview.textContent = size;
    }
    
    // Format selection cards
    document.querySelectorAll('.card-format-option').forEach(card => {
        card.addEventListener('click', function() {
            const format = this.getAttribute('data-format');
            const radio = this.querySelector('input[type="radio"]');
            if (radio) {
                radio.checked = true;
            }
            
            // Update format preview
            const formatPreview = document.getElementById('exportFormatPreview');
            if (formatPreview) {
                const formatNames = {
                    'excel': 'Excel (.xlsx)',
                    'csv': 'CSV (.csv)',
                    'pdf': 'PDF (.pdf)'
                };
                formatPreview.textContent = formatNames[format] || format;
            }
            
            // Update card styling
            document.querySelectorAll('.card-format-option').forEach(c => {
                c.classList.remove('border-primary', 'bg-primary-subtle');
            });
            this.classList.add('border-primary', 'bg-primary-subtle');
        });
    });
    
    // Initialize card selection
    const defaultFormatCard = document.querySelector('.card-format-option[data-format="excel"]');
    if (defaultFormatCard) {
        defaultFormatCard.click();
    }
    
    // Event listeners for export options
    document.querySelectorAll('#exportWithFilters, #exportAllPages, #exportSelectedOnly').forEach(checkbox => {
        checkbox.addEventListener('change', updateExportPreview);
    });
    
    // Event listener for export data button
    if (exportDataBtn) {
        exportDataBtn.addEventListener('click', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            if (isExporting) {
                showToast('info', 'Sedang mengekspor data...', 'Harap tunggu');
                return;
            }
            
            updateSelectedContracts();
            exportModal.show();
        });
    }
    
    // Event listener for start export button
    if (startExportBtn) {
        startExportBtn.addEventListener('click', async function() {
            const exportFormat = document.querySelector('input[name="exportFormat"]:checked')?.value || 'excel';
            const exportWithFilters = document.getElementById('exportWithFilters')?.checked || false;
            const exportAllPages = document.getElementById('exportAllPages')?.checked || false;
            const exportSelectedOnly = document.getElementById('exportSelectedOnly')?.checked || false;
            
            // Validation
            if (exportSelectedOnly && selectedContracts.length === 0) {
                showToast('error', 'Pilih setidaknya satu kontrak untuk diekspor.', 'Data Kosong');
                return;
            }
            
            // Start export process
            isExporting = true;
            exportModal.hide();
            exportProgressModal.show();
            
            // Update progress
            let progress = 0;
            const progressInterval = setInterval(() => {
                if (progress < 90) {
                    progress += 10;
                    updateExportProgress(progress);
                }
            }, 300);
            
            try {
                // Build export URL
                const url = new URL("{{ route('contracts.export') }}", window.location.origin);
                url.searchParams.append('type', exportFormat);
                
                if (exportWithFilters) {
                    const currentParams = new URLSearchParams(window.location.search);
                    currentParams.forEach((value, key) => {
                        if (key !== 'page') {
                            url.searchParams.append(key, value);
                        }
                    });
                }
                
                if (exportAllPages) {
                    url.searchParams.append('all_pages', 'true');
                }
                
                if (exportSelectedOnly && selectedContracts.length > 0) {
                    url.searchParams.append('selected', selectedContracts.join(','));
                }
                
                // Add timestamp for cache busting
                url.searchParams.append('_', Date.now());
                
                console.log('Export URL:', url.toString());
                
                // Create iframe for download
                const iframe = document.createElement('iframe');
                iframe.style.display = 'none';
                iframe.src = url.toString();
                
                iframe.onload = function() {
                    clearInterval(progressInterval);
                    updateExportProgress(100);
                    
                    setTimeout(() => {
                        exportProgressModal.hide();
                        isExporting = false;
                        updateExportProgress(0);
                        
                        showToast('success', 
                            'Data berhasil diekspor. File akan diunduh otomatis.', 
                            'Ekspor Berhasil'
                        );
                        
                        document.body.removeChild(iframe);
                    }, 1000);
                };
                
                iframe.onerror = function() {
                    clearInterval(progressInterval);
                    exportProgressModal.hide();
                    isExporting = false;
                    
                    showToast('error', 
                        'Gagal mengekspor data. Silakan coba lagi.', 
                        'Ekspor Gagal'
                    );
                    
                    document.body.removeChild(iframe);
                };
                
                document.body.appendChild(iframe);
                
            } catch (error) {
                clearInterval(progressInterval);
                exportProgressModal.hide();
                isExporting = false;
                
                console.error('Export error:', error);
                showToast('error', 
                    'Terjadi kesalahan: ' + error.message, 
                    'Ekspor Gagal'
                );
            }
        });
    }
    
    // Update export progress
    function updateExportProgress(percent) {
        const progressBar = document.getElementById('exportProgressBar');
        const progressPercent = document.getElementById('exportProgressPercent');
        
        if (progressBar) {
            progressBar.style.width = percent + '%';
        }
        
        if (progressPercent) {
            progressPercent.textContent = percent + '%';
        }
    }
    
    // Toast notification function
    function showToast(type, message, title = '') {
        // Create toast container if not exists
        let toastContainer = document.getElementById('toastContainer');
        if (!toastContainer) {
            toastContainer = document.createElement('div');
            toastContainer.id = 'toastContainer';
            toastContainer.className = 'toast-container position-fixed top-0 end-0 p-3';
            toastContainer.style.zIndex = '9999';
            document.body.appendChild(toastContainer);
        }
        
        // Create toast
        const toastId = 'toast-' + Date.now();
        const toastClass = type === 'success' ? 'bg-success' : 
                          type === 'error' ? 'bg-danger' : 
                          type === 'warning' ? 'bg-warning' : 'bg-info';
        
        const toastHtml = `
            <div id="${toastId}" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="toast-header ${toastClass} text-white">
                    <i class="fas ${type === 'success' ? 'fa-check-circle' : 
                                 type === 'error' ? 'fa-exclamation-circle' : 
                                 type === 'warning' ? 'fa-exclamation-triangle' : 'fa-info-circle'} me-2"></i>
                    <strong class="me-auto">${title}</strong>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
                </div>
                <div class="toast-body">
                    ${message}
                </div>
            </div>
        `;
        
        toastContainer.insertAdjacentHTML('beforeend', toastHtml);
        
        // Show toast
        const toastElement = document.getElementById(toastId);
        const toast = new bootstrap.Toast(toastElement, { delay: 5000 });
        toast.show();
        
        // Remove toast after hidden
        toastElement.addEventListener('hidden.bs.toast', function() {
            toastElement.remove();
        });
    }
    
    // Initialize selected contracts count
    updateSelectedContracts();
    
    // Listen for checkbox changes
    document.addEventListener('change', function(e) {
        if (e.target.classList.contains('contract-checkbox') || 
            e.target.id === 'selectAllContracts') {
            updateSelectedContracts();
        }
    });
    
    // Keyboard shortcut for export (Ctrl+E)
    document.addEventListener('keydown', function(e) {
        if ((e.ctrlKey || e.metaKey) && e.key === 'e') {
            e.preventDefault();
            if (exportDataBtn && !exportDataBtn.disabled) {
                exportDataBtn.click();
            }
        }
    });
    
    // Add tooltips
    if (exportDataBtn) {
        new bootstrap.Tooltip(exportDataBtn, {
            title: 'Ekspor data kontrak (Ctrl+E)',
            placement: 'top'
        });
    }
    
    const newContractBtn = document.getElementById('newContractBtn');
    if (newContractBtn) {
        new bootstrap.Tooltip(newContractBtn, {
            title: 'Buat kontrak baru (Ctrl+N)',
            placement: 'top'
        });
    }
});
</script>
@endsection