<!-- resources/views/clients/index.blade.php -->
@extends('layouts.dashboard')

@section('title', 'Daftar Klien')
@section('subtitle', 'Manajemen data klien')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-users me-2"></i> Daftar Klien
                </h5>
                <div class="d-flex align-items-center">
                                        
                    <!-- Filter Status -->
                    <div class="dropdown me-2">
                        <button class="btn btn-light btn-sm dropdown-toggle" type="button" 
                                id="statusFilter" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-filter me-1"></i> 
                            @if(request('status') == 'active')
                                Aktif
                            @elseif(request('status') == 'inactive')
                                Non-Aktif
                            @else
                                Status
                            @endif
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="statusFilter">
                            <li><a class="dropdown-item {{ !request('status') ? 'active' : '' }}" 
                                   href="{{ request()->fullUrlWithQuery(['status' => '']) }}">
                                <i class="fas fa-list me-2"></i> Semua
                            </a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item {{ request('status') == 'active' ? 'active' : '' }}" 
                                   href="{{ request()->fullUrlWithQuery(['status' => 'active']) }}">
                                <i class="fas fa-check-circle text-success me-2"></i> Aktif
                            </a></li>
                            <li><a class="dropdown-item {{ request('status') == 'inactive' ? 'active' : '' }}" 
                                   href="{{ request()->fullUrlWithQuery(['status' => 'inactive']) }}">
                                <i class="fas fa-times-circle text-danger me-2"></i> Non-Aktif
                            </a></li>
                        </ul>
                    </div>
                    
                    <!-- Add Client Button -->
                    <a href="{{ route('clients.create') }}" class="btn btn-primary float-end">
                        <i class="fas fa-plus-circle"></i> Tambah Klien
                    </a>
                </div>
            </div>
            
            <!-- Status Badges -->
            @if(request()->has('status') || request()->has('search'))
            <div class="card-body py-2 border-bottom">
                <div class="d-flex align-items-center flex-wrap gap-2">
                    <small class="text-muted me-2">Filter Aktif:</small>
                    @if(request()->has('status') && request('status') != '')
                    <span class="badge bg-info d-flex align-items-center">
                        Status: {{ request('status') == 'active' ? 'Aktif' : 'Non-Aktif' }}
                        <a href="{{ request()->fullUrlWithQuery(['status' => '']) }}" class="text-white ms-1 text-decoration-none">
                            <i class="fas fa-times"></i>
                        </a>
                    </span>
                    @endif
                    @if(request()->has('search') && request('search') != '')
                    <span class="badge bg-info d-flex align-items-center">
                        Pencarian: "{{ request('search') }}"
                        <a href="{{ request()->fullUrlWithQuery(['search' => '']) }}" class="text-white ms-1 text-decoration-none">
                            <i class="fas fa-times"></i>
                        </a>
                    </span>
                    @endif
                    @if(request()->has('sort') && request('sort') != '')
                    <span class="badge bg-info d-flex align-items-center">
                        Urutkan: {{ request('sort') }} ({{ request('order', 'asc') == 'asc' ? 'A-Z' : 'Z-A' }})
                        <a href="{{ request()->fullUrlWithQuery(['sort' => '', 'order' => '']) }}" class="text-white ms-1 text-decoration-none">
                            <i class="fas fa-times"></i>
                        </a>
                    </span>
                    @endif
                    @if(request()->has('status') || request()->has('search') || request()->has('sort'))
                    <a href="{{ route('clients.index') }}" class="btn btn-sm btn-outline-secondary">
                        <i class="fas fa-times me-1"></i> Hapus Filter
                    </a>
                    @endif
                </div>
            </div>
            @endif
            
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
                
                <!-- Loading State -->
                <div id="loadingSpinner" class="text-center d-none">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="text-muted mt-2">Memuat data...</p>
                </div>
                
                <!-- Bulk Actions -->
                @if($clients->count() > 0)
                <div class="mb-3">
                    <div class="d-flex align-items-center">
                        <div class="form-check me-3">
                            <input class="form-check-input" type="checkbox" id="selectAll">
                            <label class="form-check-label" for="selectAll">
                                <small>Pilih Semua</small>
                            </label>
                        </div>
                        <div class="btn-group me-2" id="bulkActions" style="display: none;">
                            <button type="button" class="btn btn-sm btn-outline-secondary dropdown-toggle" 
                                    data-bs-toggle="dropdown" aria-expanded="false">
                                Aksi Massal
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item bulk-action-btn" href="#" data-action="activate">
                                    <i class="fas fa-check-circle text-success me-2"></i>Aktifkan
                                </a></li>
                                <li><a class="dropdown-item bulk-action-btn" href="#" data-action="deactivate">
                                    <i class="fas fa-times-circle text-danger me-2"></i>Nonaktifkan
                                </a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item text-danger bulk-action-btn" href="#" data-action="delete">
                                    <i class="fas fa-trash me-2"></i>Hapus
                                </a></li>
                            </ul>
                        </div>
                        <small class="text-muted" id="selectedCount">0 klien terpilih</small>
                    </div>
                </div>
                @endif
                
                <!-- Table -->
                <div class="table-responsive" id="clientsTableContainer">
                    <table class="table table-hover" id="clientsTable">
                        <thead>
                            <tr>
                                <th width="50">
                                    @if($clients->count() > 0)
                                    <input type="checkbox" class="form-check-input" id="selectAllHeader">
                                    @endif
                                </th>
                                <th>
                                    <a href="{{ request()->fullUrlWithQuery(['sort' => 'name', 'order' => request('order') == 'asc' ? 'desc' : 'asc']) }}" 
                                       class="text-decoration-none text-dark d-flex align-items-center">
                                        <span>Nama Perusahaan</span>
                                        @if(request('sort') == 'name')
                                            <i class="fas fa-sort-{{ request('order') == 'asc' ? 'up' : 'down' }} ms-1"></i>
                                        @else
                                            <i class="fas fa-sort ms-1 text-muted opacity-50"></i>
                                        @endif
                                    </a>
                                </th>
                                <th>Email</th>
                                <th>Telepon</th>
                                <th>PIC</th>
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
                                <th>Kontrak</th>
                                <th width="150" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($clients as $client)
                                <tr class="client-row" data-client-id="{{ $client->id }}">
                                    <td>
                                        @if($clients->count() > 0)
                                        <input type="checkbox" class="form-check-input client-checkbox" 
                                               value="{{ $client->id }}" 
                                               data-client-name="{{ $client->name }}"
                                               data-client-email="{{ $client->email }}">
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-start">
                                            <div class="me-2">
                                                <div class="avatar-circle bg-primary text-white d-flex align-items-center justify-content-center" 
                                                     style="width: 36px; height: 36px; border-radius: 50%; font-size: 14px;">
                                                    {{ strtoupper(substr($client->name, 0, 2)) }}
                                                </div>
                                            </div>
                                            <div>
                                                <a href="{{ route('clients.show', $client->id) }}" 
                                                   class="text-decoration-none text-dark">
                                                    <strong>{{ $client->name }}</strong>
                                                </a>
                                                @if($client->address)
                                                    <br>
                                                    <small class="text-muted">
                                                        <i class="fas fa-map-marker-alt fa-xs me-1"></i>
                                                        {{ Str::limit($client->address, 40) }}
                                                    </small>
                                                @endif
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <a href="mailto:{{ $client->email }}" class="text-decoration-none">
                                            <i class="fas fa-envelope fa-sm me-1 text-muted"></i>
                                            <span class="text-dark">{{ $client->email }}</span>
                                        </a>
                                    </td>
                                    <td>
                                        @if($client->phone)
                                            <a href="tel:{{ $client->phone }}" class="text-decoration-none">
                                                <i class="fas fa-phone fa-sm me-1 text-muted"></i>
                                                <span class="text-dark">{{ $client->phone }}</span>
                                            </a>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($client->pic_name)
                                            <div class="d-flex align-items-center">
                                                <i class="fas fa-user-tie text-info me-1"></i>
                                                <span>{{ $client->pic_name }}</span>
                                            </div>
                                            @if($client->pic_phone || $client->pic_email)
                                                <small class="text-muted d-block mt-1">
                                                    @if($client->pic_phone)
                                                        <i class="fas fa-mobile-alt fa-xs me-1"></i>{{ $client->pic_phone }}
                                                    @endif
                                                    @if($client->pic_email)
                                                        <br><i class="fas fa-envelope fa-xs me-1"></i>{{ $client->pic_email }}
                                                    @endif
                                                </small>
                                            @endif
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($client->status == 'active')
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-circle me-1"></i> Aktif
                                            </span>
                                        @else
                                            <span class="badge bg-danger">
                                                <i class="fas fa-times-circle me-1"></i> Non-Aktif
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $contractCount = $client->contracts_count ?? $client->contracts->count();
                                        @endphp
                                        @if($contractCount > 0)
                                            <a href="{{ route('contracts.index', ['client_id' => $client->id]) }}" 
                                               class="badge bg-primary text-decoration-none" 
                                               title="Lihat kontrak" data-bs-toggle="tooltip">
                                                <i class="fas fa-file-contract me-1"></i> {{ $contractCount }}
                                            </a>
                                        @else
                                            <span class="badge bg-secondary">0</span>
                                        @endif
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group btn-group-sm" role="group">
                                            <a href="{{ route('clients.show', $client->id) }}" 
                                               class="btn btn-info" 
                                               title="Detail" data-bs-toggle="tooltip">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('clients.edit', $client->id) }}" 
                                               class="btn btn-warning" 
                                               title="Edit" data-bs-toggle="tooltip">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-danger delete-client-btn" 
                                                    data-client-id="{{ $client->id }}"
                                                    data-client-name="{{ $client->name }}"
                                                    data-contracts-count="{{ $contractCount }}"
                                                    title="Hapus" data-bs-toggle="tooltip">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="text-center py-5">
                                        <div class="text-muted">
                                            <i class="fas fa-users fa-3x mb-3"></i>
                                            <h4 class="h5">Tidak ada data klien</h4>
                                            <p class="mb-3">Mulai dengan menambahkan klien baru</p>
                                            <a href="{{ route('clients.create') }}" class="btn btn-primary">
                                                <i class="fas fa-plus-circle me-2"></i> Tambah Klien Pertama
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                @if($clients->total() > $clients->perPage())
                    <div class="d-flex justify-content-between align-items-center mt-4">
                        <div>
                            <small class="text-muted">
                                Menampilkan {{ $clients->firstItem() ?? 0 }}-{{ $clients->lastItem() ?? 0 }} dari {{ $clients->total() }} klien
                            </small>
                        </div>
                        <nav aria-label="Page navigation">
                            <ul class="pagination pagination-sm mb-0">
                                {{-- First Page --}}
                                @if($clients->currentPage() > 2)
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $clients->url(1) }}" aria-label="First">
                                            <i class="fas fa-angle-double-left"></i>
                                        </a>
                                    </li>
                                @endif
                                
                                {{-- Previous Page --}}
                                @if($clients->onFirstPage())
                                    <li class="page-item disabled">
                                        <span class="page-link">
                                            <i class="fas fa-chevron-left"></i>
                                        </span>
                                    </li>
                                @else
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $clients->previousPageUrl() }}" aria-label="Previous">
                                            <i class="fas fa-chevron-left"></i>
                                        </a>
                                    </li>
                                @endif
                                
                                {{-- Page Numbers --}}
                                @foreach($clients->getUrlRange(max(1, $clients->currentPage() - 2), min($clients->lastPage(), $clients->currentPage() + 2)) as $page => $url)
                                    @if($page == $clients->currentPage())
                                        <li class="page-item active">
                                            <span class="page-link">{{ $page }}</span>
                                        </li>
                                    @else
                                        <li class="page-item">
                                            <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                        </li>
                                    @endif
                                @endforeach
                                
                                {{-- Next Page --}}
                                @if($clients->hasMorePages())
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $clients->nextPageUrl() }}" aria-label="Next">
                                            <i class="fas fa-chevron-right"></i>
                                        </a>
                                    </li>
                                @else
                                    <li class="page-item disabled">
                                        <span class="page-link">
                                            <i class="fas fa-chevron-right"></i>
                                        </span>
                                    </li>
                                @endif
                                
                                {{-- Last Page --}}
                                @if($clients->currentPage() < $clients->lastPage() - 1)
                                    <li class="page-item">
                                        <a class="page-link" href="{{ $clients->url($clients->lastPage()) }}" aria-label="Last">
                                            <i class="fas fa-angle-double-right"></i>
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </nav>
                    </div>
                @endif
            </div>
            
            <!-- Card Footer -->
            <div class="card-footer bg-light">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            Total: {{ $clients->total() }} klien
                            @if($clients->total() > 0)
                                • Aktif: {{ $activeCount ?? 0 }} • Non-Aktif: {{ $inactiveCount ?? 0 }}
                            @endif
                        </small>
                    </div>
                    <div class="col-md-6 text-end">
                        <div class="dropdown d-inline-block me-2">
                            <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" 
                                    id="exportDropdown" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-download me-1"></i> Ekspor
                            </button>
                            <ul class="dropdown-menu" aria-labelledby="exportDropdown">
                                <li><a class="dropdown-item" href="#" id="exportClientsCSV">
                                    <i class="fas fa-file-csv me-2"></i> CSV
                                </a></li>
                                <li><a class="dropdown-item" href="#" id="exportClientsPDF">
                                    <i class="fas fa-file-pdf me-2"></i> PDF
                                </a></li>
                                <li><a class="dropdown-item" href="#" id="exportClientsExcel">
                                    <i class="fas fa-file-excel me-2"></i> Excel
                                </a></li>
                            </ul>
                        </div>
                        <a href="{{ route('clients.create') }}" class="btn btn-sm btn-primary">
                            <i class="fas fa-plus-circle me-1"></i> Klien Baru
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteClientModal" tabindex="-1" aria-labelledby="deleteClientModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-danger text-white">
                <h5 class="modal-title" id="deleteClientModalLabel">
                    <i class="fas fa-exclamation-triangle me-2"></i> Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin menghapus klien <strong id="clientNameToDelete"></strong>?</p>
                <div class="alert alert-warning" id="contractWarning">
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <strong>Peringatan:</strong> Data yang sudah dihapus tidak dapat dikembalikan.
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Batal
                </button>
                <form id="deleteClientForm" method="POST" style="display: inline;">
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

<!-- Bulk Actions Modal -->
<div class="modal fade" id="bulkActionModal" tabindex="-1" aria-labelledby="bulkActionModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="bulkActionModalLabel">
                    <i class="fas fa-tasks me-2"></i> Aksi Massal
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <p>Apakah Anda yakin ingin <span id="bulkActionText"></span> <strong id="bulkActionCount"></strong> klien terpilih?</p>
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    Aksi ini akan diterapkan pada semua klien yang dipilih.
                    <div id="bulkActionList" class="mt-2 small"></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Batal
                </button>
                // Di dalam modal bulk action
                    <form id="bulkActionForm" method="POST" action="{{ route('clients.bulk-actions') }}" style="display: inline;">
                        @csrf
                        <input type="hidden" name="action" id="bulkActionType">
                        <input type="hidden" name="client_ids" id="bulkActionClientIds">
                        <button type="submit" class="btn btn-primary" id="bulkActionConfirmBtn">
                            <i class="fas fa-check me-1"></i> Konfirmasi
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
    // Initialize tooltips
    const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
    const tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl);
    });
    
    // Search functionality
    const searchInput = document.getElementById('searchInput');
    const tableRows = document.querySelectorAll('#clientsTable tbody tr.client-row');
    
    searchInput.addEventListener('keyup', function() {
        const filter = this.value.toLowerCase().trim();
        let visibleCount = 0;
        
        tableRows.forEach(row => {
            const text = row.textContent.toLowerCase();
            if (filter === '' || text.includes(filter)) {
                row.style.display = '';
                visibleCount++;
            } else {
                row.style.display = 'none';
            }
        });
        
        // Show/hide no data row
        const noDataRow = document.querySelector('#clientsTable tbody tr:not(.client-row)');
        if (noDataRow) {
            noDataRow.style.display = visibleCount === 0 ? '' : 'none';
        }
        
        // Update URL without reloading
        const url = new URL(window.location);
        if (filter) {
            url.searchParams.set('search', filter);
        } else {
            url.searchParams.delete('search');
        }
        window.history.replaceState({}, '', url);
    });
    
    // Delete client modal
    const deleteClientModal = new bootstrap.Modal(document.getElementById('deleteClientModal'));
    const deleteClientForm = document.getElementById('deleteClientForm');
    const clientNameToDelete = document.getElementById('clientNameToDelete');
    const contractWarning = document.getElementById('contractWarning');
    
    document.querySelectorAll('.delete-client-btn').forEach(button => {
        button.addEventListener('click', function() {
            const clientId = this.getAttribute('data-client-id');
            const clientName = this.getAttribute('data-client-name');
            const contractsCount = this.getAttribute('data-contracts-count');
            
            clientNameToDelete.textContent = clientName;
            deleteClientForm.action = `/clients/${clientId}`;
            
            // Update warning if client has contracts
            if (contractsCount > 0) {
                contractWarning.innerHTML = `
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <strong>Peringatan:</strong> Klien ini memiliki ${contractsCount} kontrak yang terkait.
                    <br><small>Menghapus klien akan mempengaruhi data kontrak terkait.</small>
                `;
            } else {
                contractWarning.innerHTML = `
                    <i class="fas fa-exclamation-circle me-2"></i>
                    <strong>Peringatan:</strong> Data yang sudah dihapus tidak dapat dikembalikan.
                `;
            }
            
            deleteClientModal.show();
        });
    });
    
    // Bulk selection functionality
    const selectAllHeader = document.getElementById('selectAllHeader');
    const selectAll = document.getElementById('selectAll');
    const clientCheckboxes = document.querySelectorAll('.client-checkbox');
    const bulkActions = document.getElementById('bulkActions');
    const selectedCount = document.getElementById('selectedCount');
    const bulkActionModal = new bootstrap.Modal(document.getElementById('bulkActionModal'));
    
    function updateSelection() {
        const checkedBoxes = document.querySelectorAll('.client-checkbox:checked');
        const count = checkedBoxes.length;
        
        selectedCount.textContent = `${count} klien terpilih`;
        
        // Show/hide bulk actions
        if (count > 0) {
            bulkActions.style.display = 'block';
        } else {
            bulkActions.style.display = 'none';
        }
        
        // Update select all checkboxes
        const allChecked = count === clientCheckboxes.length && clientCheckboxes.length > 0;
        if (selectAllHeader) selectAllHeader.checked = allChecked;
        if (selectAll) selectAll.checked = allChecked;
        
        // Set indeterminate state
        if (selectAllHeader) {
            selectAllHeader.indeterminate = count > 0 && count < clientCheckboxes.length;
        }
    }
    
    if (selectAllHeader) {
        selectAllHeader.addEventListener('change', function() {
            const isChecked = this.checked;
            clientCheckboxes.forEach(checkbox => {
                checkbox.checked = isChecked;
            });
            updateSelection();
        });
    }
    
    if (selectAll) {
        selectAll.addEventListener('change', function() {
            const isChecked = this.checked;
            clientCheckboxes.forEach(checkbox => {
                checkbox.checked = isChecked;
            });
            updateSelection();
        });
    }
    
    clientCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', updateSelection);
    });
    
    // Bulk actions
    document.querySelectorAll('.bulk-action-btn').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const action = this.getAttribute('data-action');
            const checkedBoxes = document.querySelectorAll('.client-checkbox:checked');
            
            if (checkedBoxes.length === 0) {
                alert('Pilih setidaknya satu klien');
                return;
            }
            
            const clientIds = [];
            const clientNames = [];
            const clientEmails = [];
            
            checkedBoxes.forEach(checkbox => {
                clientIds.push(checkbox.value);
                clientNames.push(checkbox.getAttribute('data-client-name'));
                clientEmails.push(checkbox.getAttribute('data-client-email'));
            });
            
            // Set modal content based on action
            let actionText = '';
            let actionBtnText = '';
            let modalColor = 'primary';
            
            switch(action) {
                case 'activate':
                    actionText = 'mengaktifkan';
                    actionBtnText = 'Aktifkan';
                    break;
                case 'deactivate':
                    actionText = 'menonaktifkan';
                    actionBtnText = 'Nonaktifkan';
                    modalColor = 'warning';
                    break;
                case 'delete':
                    actionText = 'menghapus';
                    actionBtnText = 'Hapus';
                    modalColor = 'danger';
                    break;
            }
            
            // Update modal
            document.getElementById('bulkActionText').textContent = actionText;
            document.getElementById('bulkActionCount').textContent = clientIds.length;
            document.getElementById('bulkActionType').value = action;
            document.getElementById('bulkActionClientIds').value = JSON.stringify(clientIds);
            
            // Update modal header color
            const modalHeader = document.querySelector('#bulkActionModal .modal-header');
            modalHeader.className = `modal-header bg-${modalColor} text-white`;
            
            // Update confirm button
            const confirmBtn = document.getElementById('bulkActionConfirmBtn');
            confirmBtn.className = `btn btn-${modalColor}`;
            confirmBtn.innerHTML = `<i class="fas fa-check me-1"></i> ${actionBtnText}`;
            
            // Update list
            const actionList = document.getElementById('bulkActionList');
            actionList.innerHTML = '';
            clientNames.slice(0, 3).forEach((name, index) => {
                actionList.innerHTML += `<div>• ${name} <small class="text-muted">(${clientEmails[index]})</small></div>`;
            });
            if (clientNames.length > 3) {
                actionList.innerHTML += `<div class="text-muted">... dan ${clientNames.length - 3} lainnya</div>`;
            }
            
            bulkActionModal.show();
        });
    });
    
    // Auto-focus search input on page load
    if (searchInput) {
        searchInput.focus();
    }
    
    // Handle form submission for bulk actions
    document.getElementById('bulkActionForm').addEventListener('submit', function(e) {
        // Show loading state
        const submitBtn = this.querySelector('button[type="submit"]');
        const originalHtml = submitBtn.innerHTML;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Memproses...';
        submitBtn.disabled = true;
        
        // The form will submit normally
    });

    // Tambahkan di akhir script
function showToast(message, type = 'success') {
    const toast = document.createElement('div');
    toast.className = 'position-fixed top-0 end-0 p-3';
    toast.style.zIndex = '1060';
    
    const bgColor = type === 'success' ? 'bg-success' : 
                   type === 'error' ? 'bg-danger' : 
                   type === 'warning' ? 'bg-warning' : 'bg-info';
    
    toast.innerHTML = `
        <div class="toast show" role="alert" aria-live="assertive" aria-atomic="true">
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

// Handle bulk action form success
document.getElementById('bulkActionForm').addEventListener('submit', function(e) {
    const submitBtn = this.querySelector('button[type="submit"]');
    const originalHtml = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-1"></i> Memproses...';
    submitBtn.disabled = true;
    
    // You might want to use AJAX instead of form submission
    // to show success/error messages without page reload
    // This is left as an exercise for the user

    // Export functionality for clients
    function exportClientsData(type) {
        try {
            let url = "{{ route('clients.export') }}?type=" + type;
            
            // Add current filters to export URL
            const currentParams = new URLSearchParams(window.location.search);
            currentParams.forEach((value, key) => {
                if (key !== 'page') { // Skip pagination
                    url += '&' + key + '=' + encodeURIComponent(value);
                }
            });
            
            console.log('Exporting clients to:', url);
            
            // Create a temporary link and trigger download
            const link = document.createElement('a');
            link.href = url;
            link.setAttribute('download', '');
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        } catch (error) {
            console.error('Export error:', error);
            alert('Terjadi kesalahan saat export data: ' + error.message);
        }
    }
    
    // Attach event listeners for export buttons
    const exportClientsCSV = document.getElementById('exportClientsCSV');
    const exportClientsPDF = document.getElementById('exportClientsPDF');
    const exportClientsExcel = document.getElementById('exportClientsExcel');
    
    if (exportClientsCSV) {
        exportClientsCSV.addEventListener('click', function(e) {
            e.preventDefault();
            exportClientsData('csv');
        });
    }
    
    if (exportClientsPDF) {
        exportClientsPDF.addEventListener('click', function(e) {
            e.preventDefault();
            exportClientsData('pdf');
        });
    }
    
    if (exportClientsExcel) {
        exportClientsExcel.addEventListener('click', function(e) {
            e.preventDefault();
            exportClientsData('excel');
        });
    }
});

</script>

<style>
.avatar-circle {
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    background: linear-gradient(135deg, #6f42c1, #0d6efd);
    color: white;
}

.client-row:hover {
    background-color: rgba(0, 123, 255, 0.05);
    transition: background-color 0.2s ease;
}

.btn-group .btn {
    border-radius: 0.25rem;
    margin-right: 2px;
}

.btn-group .btn:last-child {
    margin-right: 0;
}

.pagination .page-link {
    border-radius: 0.25rem;
    margin: 0 2px;
}

.dropdown-item.active {
    background-color: #0d6efd;
    color: white;
}

.table th a:hover {
    text-decoration: underline;
}

@media (max-width: 768px) {
    .card-header .d-flex {
        flex-direction: column;
        align-items: flex-start !important;
    }
    
    .card-header .d-flex > * {
        margin-bottom: 0.5rem;
        width: 100%;
    }
    
    .card-header .input-group {
        max-width: 100% !important;
    }
    
    .btn-group {
        flex-wrap: wrap;
    }
    
    .table-responsive {
        font-size: 0.875rem;
    }
    
    .avatar-circle {
        width: 30px !important;
        height: 30px !important;
        font-size: 12px !important;
    }
    
    .table td, .table th {
        padding: 0.5rem;
    }
}
/* Tambahkan di akhir style section */
@media (max-width: 576px) {
    .table-responsive {
        font-size: 0.8rem;
    }
    
    .btn-group-sm > .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
    }
    
    .card-header h5 {
        font-size: 1rem;
    }
    
    .modal-dialog {
        margin: 0.5rem;
    }
}

/* Loading animation */
@keyframes pulse {
    0% { opacity: 1; }
    50% { opacity: 0.5; }
    100% { opacity: 1; }
}

.loading-row {
    animation: pulse 1.5s infinite;
}

/* Checkbox styling */
.form-check-input:checked {
    background-color: #0d6efd;
    border-color: #0d6efd;
}
</style>
@endsection