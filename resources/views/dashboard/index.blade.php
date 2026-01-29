<!-- resources/views/dashboard/index.blade.php -->
@extends('layouts.dashboard')

@section('title', 'Dashboard')
@section('subtitle', 'Overview sistem monitoring kontrak')

@section('content')
<div class="row g-4">
    <!-- Statistik Cards -->
    <div class="col-xl-3 col-lg-6 col-md-6 fade-in" style="animation-delay: 0.1s">
        <div class="stat-card active">
            <div class="stat-icon">
                <i class="fas fa-check-circle"></i>
            </div>
            <div class="stat-value" data-stat="activeContracts">{{ $activeContracts ?? 0 }}</div>
            <div class="stat-label">Kontrak Aktif</div>
            <div class="stat-trend">
                <i class="fas fa-arrow-up trend-up"></i>
                <span class="text-muted">+12% dari bulan lalu</span>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-lg-6 col-md-6 fade-in" style="animation-delay: 0.2s">
        <div class="stat-card grace">
            <div class="stat-icon">
                <i class="fas fa-clock"></i>
            </div>
            <div class="stat-value" data-stat="gracePeriodContracts">{{ $gracePeriodContracts ?? 0 }}</div>
            <div class="stat-label">Dalam Masa Tenggang</div>
            <div class="stat-trend">
                <i class="fas fa-exclamation-triangle text-warning"></i>
                <span class="text-warning">{{ ($gracePeriodContracts ?? 0) > 0 ? 'Perlu perhatian' : 'Aman' }}</span>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-lg-6 col-md-6 fade-in" style="animation-delay: 0.3s">
        <div class="stat-card expiring">
            <div class="stat-icon">
                <i class="fas fa-calendar-alt"></i>
            </div>
            <div class="stat-value" data-stat="expiringThisMonth">{{ $expiringThisMonth ?? 0 }}</div>
            <div class="stat-label">Berakhir Bulan Ini</div>
            <div class="stat-trend">
                <i class="fas fa-bell text-info"></i>
                <span class="text-info">{{ ($expiringThisMonth ?? 0) > 0 ? 'Perlu ditindak' : 'Tidak ada' }}</span>
            </div>
        </div>
    </div>
    
    <div class="col-xl-3 col-lg-6 col-md-6 fade-in" style="animation-delay: 0.4s">
        <div class="stat-card expired">
            <div class="stat-icon">
                <i class="fas fa-times-circle"></i>
            </div>
            <div class="stat-value" data-stat="expiredContracts">{{ $expiredContracts ?? 0 }}</div>
            <div class="stat-label">Kontrak Kadaluarsa</div>
            <div class="stat-trend">
                <i class="fas fa-arrow-down trend-down"></i>
                <span class="text-muted">-5% dari bulan lalu</span>
            </div>
        </div>
    </div>

    <!-- Charts and Main Content -->
    <div class="col-xl-8 col-lg-7 fade-in" style="animation-delay: 0.5s">
        <!-- Chart Container -->
        <div class="data-table mb-4">
            <div class="table-header">
                <h5><i class="fas fa-chart-line me-2"></i> Tren Kontrak 6 Bulan ke Depan</h5>
                <div class="dropdown">
                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-bs-toggle="dropdown">
                        <i class="fas fa-filter"></i> Filter
                    </button>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="#" onclick="updateChart('monthly')">Per Bulan</a></li>
                        <li><a class="dropdown-item" href="#" onclick="updateChart('quarterly')">Per Kuartal</a></li>
                    </ul>
                </div>
            </div>
            <div class="p-3">
                <canvas id="contractsChart" height="250"></canvas>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row g-3 mb-4">
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-plus-circle fa-3x text-primary mb-3"></i>
                        <h5>Tambah Kontrak Baru</h5>
                        <p class="text-muted">Buat kontrak baru dengan klien</p>
                        <a href="{{ route('contracts.create') }}" class="btn btn-primary w-100">
                            <i class="fas fa-plus me-2"></i> Tambah
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-file-export fa-3x text-success mb-3"></i>
                        <h5>Generate Laporan</h5>
                        <p class="text-muted">Ekspor laporan masa tenggang</p>
                        <button class="btn btn-success w-100" onclick="generateReport()">
                            <i class="fas fa-download me-2"></i> Download
                        </button>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card border-0 shadow-sm h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-bell fa-3x text-warning mb-3"></i>
                        <h5>Atur Notifikasi</h5>
                        <p class="text-muted">Pengaturan reminder kontrak</p>
                        <a href="{{ route('notifications.index') }}" class="btn btn-warning w-100">
                            <i class="fas fa-cog me-2"></i> Atur
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar Widgets -->
    <div class="col-xl-4 col-lg-5 fade-in" style="animation-delay: 0.6s">
        <!-- Kontrak Akan Berakhir -->
        <div class="data-table mb-4">
            <div class="table-header">
                <h5><i class="fas fa-hourglass-end me-2"></i> Akan Berakhir</h5>
                <a href="{{ route('contracts.index') }}" class="btn btn-sm btn-link">Lihat Semua</a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>Kontrak</th>
                            <th>Klien</th>
                            <th>Sisa</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            // Pastikan $expiringSoon ada, jika tidak gunakan koleksi kosong
                            $expiringSoonData = $expiringSoon ?? collect();
                        @endphp
                        
                        @forelse($expiringSoonData as $contract)
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="contract-avatar bg-primary text-white rounded-circle d-flex align-items-center justify-content-center me-2" style="width: 32px; height: 32px;">
                                            {{ substr($contract->contract_number, -3) }}
                                        </div>
                                        <div>
                                            <small class="d-block text-muted">#{{ $contract->contract_number }}</small>
                                            <strong style="font-size: 12px;">{{ Str::limit($contract->contract_name, 15) }}</strong>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <small>{{ Str::limit($contract->client->name ?? 'N/A', 12) }}</small>
                                </td>
                                <td>
                                    @php
                                        $daysRemaining = $contract->days_remaining ?? 0;
                                    @endphp
                                    <span class="badge bg-{{ $daysRemaining < 7 ? 'danger' : 'warning' }}">
                                        {{ $daysRemaining }}h
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-3">
                                    <i class="fas fa-check-circle text-success fa-2x mb-2"></i>
                                    <p class="text-muted mb-0">Tidak ada kontrak yang akan berakhir</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Notifikasi Terbaru -->
        <div class="data-table">
            <div class="table-header">
                <h5><i class="fas fa-bell me-2"></i> Notifikasi Terbaru</h5>
                <span class="badge bg-warning">{{ ($notifications ?? collect())->count() }} baru</span>
            </div>
            <div class="p-3">
                @forelse(($notifications ?? collect())->take(3) as $notification)
                    <div class="notification-item mb-3 pb-3 border-bottom">
                        <div class="d-flex">
                            <div class="notification-icon me-3">
                                @if(($notification->type ?? '') == 'reminder')
                                    <i class="fas fa-clock text-warning fa-lg"></i>
                                @elseif(($notification->type ?? '') == 'grace_period_start')
                                    <i class="fas fa-exclamation-triangle text-danger fa-lg"></i>
                                @else
                                    <i class="fas fa-info-circle text-info fa-lg"></i>
                                @endif
                            </div>
                            <div class="flex-grow-1">
                                <p class="mb-1" style="font-size: 14px;">{{ $notification->message ?? '' }}</p>
                                <small class="text-muted">{{ optional($notification->created_at)->diffForHumans() ?? '' }}</small>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="text-center py-3">
                        <i class="fas fa-bell-slash text-muted fa-2x mb-2"></i>
                        <p class="text-muted mb-0">Tidak ada notifikasi</p>
                    </div>
                @endforelse
                
                @if(($notifications ?? collect())->count() > 0)
                    <a href="{{ route('notifications.index') }}" class="btn btn-outline-primary w-100 mt-2">
                        <i class="fas fa-list me-2"></i> Lihat Semua Notifikasi
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Kontrak dalam Masa Tenggang (Full Width) -->
    <div class="col-12 fade-in" style="animation-delay: 0.7s">
        <div class="data-table">
            <div class="table-header">
                <h5><i class="fas fa-exclamation-triangle me-2 text-warning"></i> Kontrak dalam Masa Tenggang</h5>
                <a href="{{ route('dashboard.grace-period') }}" class="btn btn-sm btn-warning">
                    <i class="fas fa-external-link-alt me-1"></i> Lihat Detail
                </a>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th>No. Kontrak</th>
                            <th>Nama Kontrak</th>
                            <th>Klien</th>
                            <th>Tanggal Berakhir</th>
                            <th>Masa Tenggang Hingga</th>
                            <th>Sisa Hari</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $inGracePeriodData = $inGracePeriod ?? collect();
                        @endphp
                        
                        @forelse($inGracePeriodData as $contract)
                            @php
                                $remainingGraceDays = $contract->remaining_grace_period_days ?? 0;
                            @endphp
                            <tr class="{{ $remainingGraceDays < 3 ? 'table-danger' : '' }}">
                                <td>
                                    <strong>#{{ $contract->contract_number }}</strong>
                                </td>
                                <td>
                                    <div>{{ $contract->contract_name }}</div>
                                    <small class="text-muted">{{ Str::limit($contract->description ?? '', 30) }}</small>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-user-circle text-primary me-2"></i>
                                        <span>{{ $contract->client->name ?? 'N/A' }}</span>
                                    </div>
                                </td>
                                <td>
                                    <div>{{ optional($contract->end_date)->format('d/m/Y') ?? 'N/A' }}</div>
                                    <small class="text-muted">{{ optional($contract->end_date)->diffForHumans() ?? '' }}</small>
                                </td>
                                <td>
                                    <div>{{ optional($contract->grace_period_end_date)->format('d/m/Y') ?? 'N/A' }}</div>
                                    <small class="text-muted">{{ optional($contract->grace_period_end_date)->diffForHumans() ?? '' }}</small>
                                </td>
                                <td>
                                    @php
                                        $gracePeriodDays = $contract->grace_period_days ?? 30;
                                        $percentage = $gracePeriodDays > 0 ? (($gracePeriodDays - $remainingGraceDays) / $gracePeriodDays) * 100 : 0;
                                    @endphp
                                    <div class="progress" style="height: 6px; width: 100px;">
                                        <div class="progress-bar bg-{{ $remainingGraceDays < 7 ? 'danger' : 'warning' }}" 
                                             style="width: {{ $percentage }}%">
                                        </div>
                                    </div>
                                    <span class="badge bg-{{ $remainingGraceDays < 7 ? 'danger' : 'warning' }} mt-1">
                                        {{ $remainingGraceDays }} hari tersisa
                                    </span>
                                </td>
                                <td>
                                    <span class="badge badge-grace">
                                        <i class="fas fa-clock me-1"></i> Masa Tenggang
                                    </span>
                                </td>
                                <td>
                                    <div class="btn-group btn-group-sm">
                                        <a href="{{ route('contracts.show', $contract) }}" class="btn btn-outline-info" title="Detail">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <a href="{{ route('contracts.edit', $contract) }}" class="btn btn-outline-warning" title="Edit">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button class="btn btn-outline-danger" onclick="sendReminder({{ $contract->id ?? 0 }})" title="Kirim Reminder">
                                            <i class="fas fa-bell"></i>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-4">
                                    <i class="fas fa-check-circle text-success fa-3x mb-3"></i>
                                    <h5 class="text-muted">Tidak ada kontrak dalam masa tenggang</h5>
                                    <p class="text-muted">Semua kontrak dalam kondisi baik</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

@section('scripts')
<script>
    // Chart Configuration
    const ctx = document.getElementById('contractsChart').getContext('2d');
    
    @php
        $months = isset($monthlyExpiring) && is_array($monthlyExpiring) ? 
            array_column($monthlyExpiring, 'month') : 
            ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'];
        
        $counts = isset($monthlyExpiring) && is_array($monthlyExpiring) ? 
            array_column($monthlyExpiring, 'count') : 
            [0, 0, 0, 0, 0, 0];
    @endphp
    
    const months = @json($months);
    const counts = @json($counts);

    const contractsChart = new Chart(ctx, {
        type: 'line',
        data: {
            labels: months,
            datasets: [{
                label: 'Kontrak Berakhir',
                data: counts,
                borderColor: '#4361ee',
                backgroundColor: 'rgba(67, 97, 238, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#4361ee',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 6,
                pointHoverRadius: 8
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });

    // Rest of JavaScript code...
</script>
@endsection
@endsection