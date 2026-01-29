<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <title>{{ $title ?? 'Laporan Data Kontrak' }}</title>
    <style>
        body { font-family: DejaVu Sans, Arial, Helvetica, sans-serif; font-size: 12px; color: #222; }
        .header { text-align: center; margin-bottom: 10px; }
        .header h1 { margin: 0; font-size: 18px; }
        .meta { margin-bottom: 12px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 12px; }
        table thead th { background: #f2f2f2; padding: 6px 8px; border: 1px solid #ddd; font-size: 12px; }
        table tbody td { padding: 6px 8px; border: 1px solid #ddd; vertical-align: top; font-size: 11px; }
        .small { font-size: 11px; color: #555; }
        .summary { margin-top: 8px; }
        .right { text-align: right; }
    </style>
</head>
<body>
    <div class="header">
        <h1>{{ $title ?? 'LAPORAN DATA KONTRAK' }}</h1>
        <div class="small">Tanggal Ekspor: {{ $export_date ?? now()->format('d F Y H:i:s') }}</div>
        <div class="small">Jumlah Data: {{ $total_records ?? ($contracts->count() ?? 0) }} kontrak</div>
    </div>

    @if(!empty($filters))
        <div class="meta small">
            <strong>Filter:</strong>
            <ul>
                @foreach($filters as $k => $v)
                    <li>{{ $k }}: {{ $v }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <table>
        <thead>
            <tr>
                <th style="width:40px">No</th>
                <th>Nomor Kontrak</th>
                <th>Nama Kontrak</th>
                <th>Klien</th>
                <th>Tanggal</th>
                <th>Status</th>
                <th>Dibuat Oleh</th>
            </tr>
        </thead>
        <tbody>
            @foreach($contracts as $i => $contract)
                <tr>
                    <td class="right">{{ $i + 1 }}</td>
                    <td>{{ $contract->contract_number }}</td>
                    <td>
                        {{ $contract->contract_name }}
                        @if(!empty($contract->description))
                            <div class="small">{{ Str::limit(strip_tags($contract->description), 150) }}</div>
                        @endif
                    </td>
                    <td>
                        {{ $contract->client->name ?? '-' }}
                        @if(!empty($contract->client->email))
                            <div class="small">{{ $contract->client->email }}</div>
                        @endif
                    </td>
                    <td>
                        <div class="small">Mulai: {{ optional($contract->start_date)->format('d/m/Y') ?? '-' }}</div>
                        <div class="small">Berakhir: {{ optional($contract->end_date)->format('d/m/Y') ?? '-' }}</div>
                    </td>
                    <td>{{ \App\Http\Controllers\ContractController::getStatusLabel($contract->status) ?? ucfirst($contract->status) }}</td>
                    <td>{{ $contract->creator->name ?? 'System' }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="summary small">
        <strong>Ringkasan:</strong>
        <div>Distribusi status:
            <ul>
                <li>Aktif: {{ $status_counts->get('active', 0) ?? 0 }}</li>
                <li>Masa Tenggang: {{ $status_counts->get('grace_period', 0) ?? 0 }}</li>
                <li>Kadaluarsa: {{ $status_counts->get('expired', 0) ?? 0 }}</li>
                <li>Dihentikan: {{ $status_counts->get('terminated', 0) ?? 0 }}</li>
            </ul>
        </div>
        <div>Catatan: Dokumen ini dihasilkan otomatis oleh sistem manajemen kontrak.</div>
    </div>
</body>
</html>