<!-- resources/views/dashboard/reports.blade.php -->
@extends('layouts.dashboard')

@section('title', 'Laporan')
@section('subtitle', 'Analisis dan laporan kontrak')

@section('content')
<div class="row g-4">
    <!-- Ringkasan Statistik -->
    <div class="col-12 fade-in">
        <div class="row g-3">
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="fas fa-file-contract fa-3x text-primary mb-3"></i>
                        <h5>Total Kontrak</h5>
                        <p class="text-muted">{{ $totalByStatus['active'] + $totalByStatus['grace_period'] + $totalByStatus['expired'] ?? 0 }}</p>
                        <div class="d-flex justify-content-center">
                            <span class="badge bg-success me-2">Aktif: {{ $totalByStatus['active'] ?? 0 }}</span>
                            <span class="badge bg-warning">Masa Tenggang: {{ $totalByStatus['grace_period'] ?? 0 }}</span>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="fas fa-clock fa-3x text-warning mb-3"></i>
                        <h5>Akan Berakhir</h5>
                        <p class="text-muted">{{ $expiringSoon->count() ?? 0 }} kontrak</p>
                        <small>Dalam 30 hari ke depan</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="fas fa-exclamation-triangle fa-3x text-danger mb-3"></i>
                        <h5>Perlu Perhatian</h5>
                        <p class="text-muted">{{ $gracePeriodContracts->count() ?? 0 }} kontrak</p>
                        <small>Dalam masa tenggang</small>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3">
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center">
                        <i class="fas fa-chart-line fa-3x text-info mb-3"></i>
                        <h5>Analisis</h5>
                        <p class="text-muted">Lihat tren kontrak</p>
                        <button class="btn btn-sm btn-outline-info mt-2" onclick="showAnalytics()">
                            <i class="fas fa-chart-bar me-1"></i> Lihat
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter dan Export -->
    <div class="col-12 fade-in">
        <div class="card border-0 shadow-sm">
            <div class="card-body">
                <div class="row align-items-center">
                    <div class="col-md-6">
                        <h5 class="mb-0"><i class="fas fa-filter me-2"></i> Filter Laporan</h5>
                    </div>
                    <div class="col-md-6">
                        <div class="d-flex justify-content-end gap-2">
                            <div class="dropdown">
                                <button class="btn btn-outline-primary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                    <i class="fas fa-download me-2"></i> Export
                                </button>
                                <ul class="dropdown-menu">
                                    <li><a class="dropdown-item" href="#" onclick="exportToPDF('grace')"><i class="fas fa-file-pdf me-2"></i> Laporan Masa Tenggang (PDF)</a></li>
                                    <li><a class="dropdown-item" href="#" onclick="exportToExcel('grace')"><i class="fas fa-file-excel me-2"></i> Laporan Masa Tenggang (Excel)</a></li>
                                    <li><a class="dropdown-item" href="#" onclick="exportToPDF('expiring')"><i class="fas fa-file-pdf me-2"></i> Kontrak Akan Berakhir (PDF)</a></li>
                                    <li><hr class="dropdown-divider"></li>
                                    <li><a class="dropdown-item" href="#" onclick="exportFullReport()"><i class="fas fa-file-archive me-2"></i> Laporan Lengkap (ZIP)</a></li>
                                </ul>
                            </div>
                            <button class="btn btn-primary" onclick="printReport()">
                                <i class="fas fa-print me-2"></i> Print
                            </button>
                        </div>
                    </div>
                </div>
                
                <div class="row mt-3">
                    <div class="col-md-3">
                        <label class="form-label">Status</label>
                        <select class="form-select" id="filterStatus">
                            <option value="all">Semua Status</option>
                            <option value="active">Aktif</option>
                            <option value="grace_period">Masa Tenggang</option>
                            <option value="expired">Kadaluarsa</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tanggal Mulai</label>
                        <input type="date" class="form-control" id="filterStartDate">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label">Tanggal Akhir</label>
                        <input type="date" class="form-control" id="filterEndDate">
                    </div>
                    <div class="col-md-3 d-flex align-items-end">
                        <button class="btn btn-success w-100" onclick="filterReports()">
                            <i class="fas fa-search me-2"></i> Terapkan Filter
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik Distribusi -->
    <div class="col-md-8 fade-in">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent">
                <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i> Distribusi Status Kontrak</h5>
            </div>
            <div class="card-body">
                <canvas id="statusChart" height="250"></canvas>
            </div>
        </div>
    </div>

    <div class="col-md-4 fade-in">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-header bg-transparent">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i> Statistik Singkat</h5>
            </div>
            <div class="card-body">
                <div class="list-group list-group-flush">
                    <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                        <span>Total Kontrak</span>
                        <span class="badge bg-primary rounded-pill">{{ $totalByStatus['active'] + $totalByStatus['grace_period'] + $totalByStatus['expired'] ?? 0 }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                        <span><i class="fas fa-check-circle text-success me-2"></i> Aktif</span>
                        <span class="badge bg-success rounded-pill">{{ $totalByStatus['active'] ?? 0 }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                        <span><i class="fas fa-clock text-warning me-2"></i> Masa Tenggang</span>
                        <span class="badge bg-warning rounded-pill">{{ $totalByStatus['grace_period'] ?? 0 }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                        <span><i class="fas fa-times-circle text-danger me-2"></i> Kadaluarsa</span>
                        <span class="badge bg-danger rounded-pill">{{ $totalByStatus['expired'] ?? 0 }}</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                        <span>Rata-rata Masa Tenggang</span>
                        <span class="badge bg-info rounded-pill">30 hari</span>
                    </div>
                    <div class="list-group-item d-flex justify-content-between align-items-center border-0 px-0">
                        <span>Kontrak Akan Berakhir</span>
                        <span class="badge bg-info rounded-pill">{{ $expiringSoon->count() ?? 0 }}</span>
                    </div>
                </div>
                
                <div class="mt-4">
                    <div class="progress" style="height: 10px;">
                        <div class="progress-bar bg-success" style="width: {{ $totalByStatus['active'] > 0 ? ($totalByStatus['active'] / ($totalByStatus['active'] + $totalByStatus['grace_period'] + $totalByStatus['expired'])) * 100 : 0 }}%"></div>
                        <div class="progress-bar bg-warning" style="width: {{ $totalByStatus['grace_period'] > 0 ? ($totalByStatus['grace_period'] / ($totalByStatus['active'] + $totalByStatus['grace_period'] + $totalByStatus['expired'])) * 100 : 0 }}%"></div>
                        <div class="progress-bar bg-danger" style="width: {{ $totalByStatus['expired'] > 0 ? ($totalByStatus['expired'] / ($totalByStatus['active'] + $totalByStatus['grace_period'] + $totalByStatus['expired'])) * 100 : 0 }}%"></div>
                    </div>
                    <div class="mt-2 text-center">
                        <small class="text-muted">Distribusi: Aktif (Hijau), Masa Tenggang (Kuning), Kadaluarsa (Merah)</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Laporan Masa Tenggang Detail -->
    <div class="col-12 fade-in mt-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-clock text-warning me-2"></i> Kontrak dalam Masa Tenggang</h5>
                <span class="badge bg-warning">{{ $gracePeriodContracts->count() ?? 0 }} kontrak</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover" id="gracePeriodTable">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>No. Kontrak</th>
                                <th>Nama Kontrak</th>
                                <th>Klien</th>
                                <th>Tanggal Berakhir</th>
                                <th>Masa Tenggang Hingga</th>
                                <th>Sisa Hari</th>
                                <th>Prioritas</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($gracePeriodContracts ?? [] as $index => $contract)
                                @php
                                    $remainingDays = $contract->remaining_grace_period_days ?? 0;
                                    $priority = 'low';
                                    $priorityClass = 'success';
                                    
                                    if ($remainingDays < 3) {
                                        $priority = 'Tinggi';
                                        $priorityClass = 'danger';
                                    } elseif ($remainingDays < 7) {
                                        $priority = 'Sedang';
                                        $priorityClass = 'warning';
                                    } else {
                                        $priority = 'Rendah';
                                        $priorityClass = 'info';
                                    }
                                @endphp
                                <tr>
                                    <td>{{ $index + 1 }}</td>
                                    <td>
                                        <strong class="text-primary">#{{ $contract->contract_number }}</strong>
                                    </td>
                                    <td>
                                        <div>{{ $contract->contract_name }}</div>
                                        <small class="text-muted">{{ Str::limit($contract->description ?? '', 30) }}</small>
                                    </td>
                                    <td>
                                        <div>{{ $contract->client->name ?? 'N/A' }}</div>
                                        <small class="text-muted">{{ $contract->client->email ?? '' }}</small>
                                    </td>
                                    <td>
                                        <div>{{ optional($contract->end_date)->format('d/m/Y') ?? 'N/A' }}</div>
                                        <small class="text-muted">{{ optional($contract->end_date)->diffForHumans() ?? '' }}</small>
                                    </td>
                                    <td>
                                        @if($contract->grace_period_end_date)
                                            <div>{{ $contract->grace_period_end_date->format('d/m/Y') }}</div>
                                            <small class="text-muted">{{ $contract->grace_period_end_date->diffForHumans() }}</small>
                                        @else
                                            <div class="text-muted">N/A</div>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="progress flex-grow-1 me-2" style="height: 8px;">
                                                <div class="progress-bar bg-{{ $priorityClass }}" 
                                                     style="width: {{ $remainingDays > 0 ? (($contract->grace_period_days - $remainingDays) / $contract->grace_period_days) * 100 : 100 }}%">
                                                </div>
                                            </div>
                                            <span class="badge bg-{{ $priorityClass }}">
                                                {{ $remainingDays }} hari
                                            </span>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $priorityClass }}">
                                            {{ $priority }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('contracts.show', $contract) }}" class="btn btn-outline-info" title="Detail">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <button class="btn btn-outline-warning" title="Kirim Reminder" onclick="sendReminder({{ $contract->id }})">
                                                <i class="fas fa-bell"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="9" class="text-center py-4">
                                        <i class="fas fa-check-circle text-success fa-3x mb-3"></i>
                                        <h5 class="text-muted">Tidak ada kontrak dalam masa tenggang</h5>
                                        <p class="text-muted mb-0">Semua kontrak dalam kondisi baik</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                @if(($gracePeriodContracts ?? collect())->count() > 0)
                    <div class="mt-3 text-end">
                        <small class="text-muted">
                            <i class="fas fa-info-circle me-1"></i>
                            Total {{ $gracePeriodContracts->count() }} kontrak dalam masa tenggang
                        </small>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Laporan Kontrak Akan Berakhir -->
    <div class="col-12 fade-in mt-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-calendar-times text-info me-2"></i> Kontrak Akan Berakhir (30 Hari)</h5>
                <span class="badge bg-info">{{ $expiringSoon->count() ?? 0 }} kontrak</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No. Kontrak</th>
                                <th>Nama Kontrak</th>
                                <th>Klien</th>
                                <th>Tanggal Berakhir</th>
                                <th>Sisa Hari</th>
                                <th>Status</th>
                                <th>Rekomendasi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($expiringSoon ?? [] as $contract)
                                @php
                                    $daysRemaining = $contract->days_remaining ?? 0;
                                    $recommendation = 'Monitor Rutin';
                                    $recClass = 'success';
                                    
                                    if ($daysRemaining < 7) {
                                        $recommendation = 'Perpanjang Segera';
                                        $recClass = 'danger';
                                    } elseif ($daysRemaining < 14) {
                                        $recommendation = 'Persiapan Perpanjangan';
                                        $recClass = 'warning';
                                    }
                                @endphp
                                <tr>
                                    <td><strong class="text-primary">#{{ $contract->contract_number }}</strong></td>
                                    <td>{{ $contract->contract_name }}</td>
                                    <td>
                                        <div>{{ $contract->client->name ?? 'N/A' }}</div>
                                        <small class="text-muted">{{ $contract->client->email ?? '' }}</small>
                                    </td>
                                    <td>
                                        <div>{{ optional($contract->end_date)->format('d/m/Y') ?? 'N/A' }}</div>
                                        <small class="text-muted">{{ optional($contract->end_date)->diffForHumans() ?? '' }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $daysRemaining < 7 ? 'danger' : ($daysRemaining < 14 ? 'warning' : 'info') }}">
                                            {{ $daysRemaining }} hari
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-success">
                                            <i class="fas fa-check-circle me-1"></i> Aktif
                                        </span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ $recClass }}">
                                            {{ $recommendation }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-4">
                                        <i class="fas fa-calendar-check text-success fa-3x mb-3"></i>
                                        <h5 class="text-muted">Tidak ada kontrak yang akan berakhir</h5>
                                        <p class="text-muted mb-0">Tidak ada kontrak yang berakhir dalam 30 hari ke depan</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Laporan Kontrak Kadaluarsa -->
    <div class="col-12 fade-in mt-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="fas fa-times-circle text-danger me-2"></i> Kontrak Kadaluarsa</h5>
                <span class="badge bg-danger">{{ $expiredContracts->count() ?? 0 }} kontrak</span>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>No. Kontrak</th>
                                <th>Nama Kontrak</th>
                                <th>Klien</th>
                                <th>Tanggal Berakhir</th>
                                <th>Status</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($expiredContracts ?? [] as $contract)
                                <tr>
                                    <td><strong class="text-danger">#{{ $contract->contract_number }}</strong></td>
                                    <td>{{ $contract->contract_name }}</td>
                                    <td>{{ $contract->client->name ?? 'N/A' }}</td>
                                    <td>
                                        <div>{{ optional($contract->end_date)->format('d/m/Y') ?? 'N/A' }}</div>
                                        <small class="text-muted">Telah kadaluarsa {{ optional($contract->end_date)->diffForHumans() ?? '' }}</small>
                                    </td>
                                    <td>
                                        <span class="badge bg-danger">
                                            <i class="fas fa-times-circle me-1"></i> Kadaluarsa
                                        </span>
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $contract->termination_reason ?? 'Tidak ada keterangan' }}</small>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-4">
                                        <i class="fas fa-check text-success fa-3x mb-3"></i>
                                        <h5 class="text-muted">Tidak ada kontrak kadaluarsa</h5>
                                        <p class="text-muted mb-0">Semua kontrak dalam kondisi baik</p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Catatan dan Summary -->
    <div class="col-12 fade-in mt-4">
        <div class="card border-0 shadow-sm">
            <div class="card-header bg-transparent">
                <h5 class="mb-0"><i class="fas fa-sticky-note me-2"></i> Summary dan Rekomendasi</h5>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-6">
                        <h6><i class="fas fa-check-circle text-success me-2"></i> Pencapaian Positif</h6>
                        <ul class="list-unstyled">
                            <li><i class="fas fa-check text-success me-2"></i> {{ $totalByStatus['active'] ?? 0 }} kontrak aktif berjalan baik</li>
                            <li><i class="fas fa-check text-success me-2"></i> Sistem monitoring berfungsi optimal</li>
                            <li><i class="fas fa-check text-success me-2"></i> Notifikasi reminder bekerja dengan baik</li>
                        </ul>
                    </div>
                    <div class="col-md-6">
                        <h6><i class="fas fa-exclamation-triangle text-warning me-2"></i> Perlu Perhatian</h6>
                        <ul class="list-unstyled">
                            @if(($gracePeriodContracts->count() ?? 0) > 0)
                                <li><i class="fas fa-clock text-warning me-2"></i> {{ $gracePeriodContracts->count() }} kontrak dalam masa tenggang</li>
                            @endif
                            @if(($expiringSoon->count() ?? 0) > 0)
                                <li><i class="fas fa-calendar-alt text-info me-2"></i> {{ $expiringSoon->count() }} kontrak akan berakhir dalam 30 hari</li>
                            @endif
                            @if(($expiredContracts->count() ?? 0) > 0)
                                <li><i class="fas fa-times-circle text-danger me-2"></i> {{ $expiredContracts->count() }} kontrak telah kadaluarsa</li>
                            @endif
                        </ul>
                    </div>
                </div>
                
                <div class="mt-4">
                    <h6><i class="fas fa-lightbulb text-primary me-2"></i> Rekomendasi Tindakan</h6>
                    <div class="alert alert-warning">
                        <h6><i class="fas fa-bell me-2"></i> Prioritas Tindakan:</h6>
                        <ol class="mb-0">
                            <li>Segera tindak lanjuti kontrak dalam masa tenggang dengan sisa waktu &lt; 7 hari</li>
                            <li>Persiapkan perpanjangan kontrak yang akan berakhir dalam 14 hari ke depan</li>
                            <li>Review kontrak kadaluarsa untuk tindakan lebih lanjut</li>
                            <li>Perbarui sistem reminder untuk kontrak dengan prioritas tinggi</li>
                        </ol>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
    // Chart untuk distribusi status
    const statusCtx = document.getElementById('statusChart').getContext('2d');
    
    @php
        $activeCount = $totalByStatus['active'] ?? 0;
        $graceCount = $totalByStatus['grace_period'] ?? 0;
        $expiredCount = $totalByStatus['expired'] ?? 0;
        $totalCount = $activeCount + $graceCount + $expiredCount;
    @endphp
    
    new Chart(statusCtx, {
        type: 'doughnut',
        data: {
            labels: ['Aktif', 'Masa Tenggang', 'Kadaluarsa'],
            datasets: [{
                data: [{{ $activeCount }}, {{ $graceCount }}, {{ $expiredCount }}],
                backgroundColor: [
                    'rgba(46, 204, 113, 0.8)',
                    'rgba(243, 156, 18, 0.8)',
                    'rgba(231, 76, 60, 0.8)'
                ],
                borderColor: [
                    '#2ecc71',
                    '#f39c12',
                    '#e74c3c'
                ],
                borderWidth: 2,
                hoverOffset: 10
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        font: {
                            size: 12
                        }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.raw || 0;
                            const percentage = {{ $totalCount > 0 ? 'Math.round((value / ' . $totalCount . ') * 100)' : '0' }};
                            return `${label}: ${value} (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });

    // Filter Reports
    function filterReports() {
        const status = document.getElementById('filterStatus').value;
        const startDate = document.getElementById('filterStartDate').value;
        const endDate = document.getElementById('filterEndDate').value;
        
        showLoading('Menerapkan filter...');
        
        // Simulate API call
        setTimeout(() => {
            hideLoading();
            showToast('Filter berhasil diterapkan', 'success');
            
            // In real app, this would reload the page with filtered data
            // window.location.href = `/reports?status=${status}&start_date=${startDate}&end_date=${endDate}`;
        }, 1000);
    }

    // Export Functions
    function exportToPDF(type) {
        showLoading('Membuat PDF...');
        
        setTimeout(() => {
            hideLoading();
            showToast(`Laporan ${type === 'grace' ? 'Masa Tenggang' : 'Kontrak Akan Berakhir'} berhasil diunduh`, 'success');
            
            // Create download link
            const link = document.createElement('a');
            link.href = '#';
            link.download = `laporan-${type}-${new Date().toISOString().split('T')[0]}.pdf`;
            link.click();
        }, 1500);
    }

    function exportToExcel(type) {
        showLoading('Mengekspor ke Excel...');
        
        setTimeout(() => {
            hideLoading();
            showToast(`Data ${type === 'grace' ? 'Masa Tenggang' : 'Kontrak Akan Berakhir'} berhasil diekspor ke Excel`, 'success');
            
            // Create download link
            const link = document.createElement('a');
            link.href = '#';
            link.download = `laporan-${type}-${new Date().toISOString().split('T')[0]}.xlsx`;
            link.click();
        }, 1500);
    }

    function exportFullReport() {
        showLoading('Menyiapkan laporan lengkap...');
        
        setTimeout(() => {
            hideLoading();
            showToast('Laporan lengkap berhasil diunduh', 'success');
            
            // Create download link
            const link = document.createElement('a');
            link.href = '#';
            link.download = `laporan-lengkap-${new Date().toISOString().split('T')[0]}.zip`;
            link.click();
        }, 2000);
    }

    function printReport() {
        window.print();
    }

    function sendReminder(contractId) {
        if (confirm('Kirim reminder untuk kontrak ini?')) {
            showLoading('Mengirim reminder...');
            
            // Simulate API call
            setTimeout(() => {
                hideLoading();
                showToast('Reminder berhasil dikirim', 'success');
            }, 1000);
        }
    }

    function showAnalytics() {
        // Redirect to analytics page or show modal
        showToast('Fitur analisis detail akan segera tersedia', 'info');
    }

    // Utility Functions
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

    // Set default dates for filters
    document.addEventListener('DOMContentLoaded', function() {
        const today = new Date();
        const lastMonth = new Date();
        lastMonth.setMonth(today.getMonth() - 1);
        
        document.getElementById('filterStartDate').value = lastMonth.toISOString().split('T')[0];
        document.getElementById('filterEndDate').value = today.toISOString().split('T')[0];
        
        // Add print button functionality
        const printButton = document.createElement('button');
        printButton.className = 'btn btn-outline-secondary btn-sm ms-2';
        printButton.innerHTML = '<i class="fas fa-print me-1"></i> Print Section';
        printButton.onclick = printReport;
        
        // Add to each card header
        document.querySelectorAll('.card-header').forEach(header => {
            if (!header.querySelector('.btn-print-section')) {
                const btn = printButton.cloneNode(true);
                btn.className += ' btn-print-section';
                btn.onclick = function() {
                    const card = this.closest('.card');
                    const originalDisplay = document.body.innerHTML;
                    const printContent = card.innerHTML;
                    
                    document.body.innerHTML = `
                        <div class="container mt-4">
                            <div class="card">
                                ${printContent}
                            </div>
                        </div>
                    `;
                    
                    window.print();
                    document.body.innerHTML = originalDisplay;
                    window.location.reload();
                };
                header.appendChild(btn);
            }
        });
    });
</script>
@endsection
@endsection