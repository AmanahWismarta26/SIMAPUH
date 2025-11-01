<div>
    <div class="main-content">
        <div class="container">
            <h1 class="page-title">📊 Rekap Nilai Kelas</h1>

            <!-- Flash Messages -->
            @if (session()->has('message'))
                <div class="alert alert-success">
                    {{ session('message') }}
                </div>
            @endif

            @if (session()->has('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif

            <!-- Filter Section -->
            <div class="card">
                <div class="card-header">
                    <h3>🔍 Filter Data</h3>
                </div>
                <div class="card-body">
                    <div class="filter-grid">
                        <div class="form-group">
                            <label>Periode</label>
                            <select wire:model.live="periodeId" class="form-select" style="color: #000000 !important; background-color: #ffffff !important;">
                                <option value="" style="color: #000000 !important;">Pilih Periode</option>
                                @foreach($periodeList as $periode)
                                    <option value="{{ $periode->id }}" style="color: #000000 !important;">{{ $periode->nama_periode }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Kelas</label>
                            <select wire:model.live="kelasId" class="form-select" style="color: #000000 !important; background-color: #ffffff !important;">
                                <option value="" style="color: #000000 !important;">Pilih Kelas</option>
                                @foreach($kelasList as $kelas)
                                    <option value="{{ $kelas->id }}" style="color: #000000 !important;">{{ $kelas->nama_kelas }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group">
                            <label>Mata Pelajaran</label>
                            <select wire:model.live="mapelId" class="form-select" style="color: #000000 !important; background-color: #ffffff !important;">
                                <option value="" style="color: #000000 !important;">Pilih Mapel</option>
                                @foreach($mapelList as $mapel)
                                    <option value="{{ $mapel->id }}" style="color: #000000 !important;">{{ $mapel->nama_mapel }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="action-buttons">
                        <button wire:click="refresh" class="btn btn-primary">
                            🔄 Refresh Data
                        </button>
                        <button wire:click="export" class="btn btn-success" @if(empty($rekapList)) disabled @endif>
                            📥 Export Excel
                        </button>
                    </div>
                </div>
            </div>

            <!-- Rekap Table -->
            <div class="card">
                <div class="card-header">
                    <h3>📋 Data Rekap Nilai</h3>
                </div>
                <div class="card-body">
                    @if(empty($rekapList))
                        <div class="empty-state">
                            <p>📭 Belum ada data rekap nilai.</p>
                            <small>Silakan pilih periode, kelas, dan mapel terlebih dahulu.</small>
                        </div>
                    @else
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th class="col-no">No</th>
                                        <th class="col-nama">Nama Santri</th>
                                        @foreach($aspeks as $aspek)
                                            <th class="col-aspek" title="{{ $aspek->nama_aspek }}">
                                                {{ Str::limit($aspek->nama_aspek, 20) }}
                                            </th>
                                        @endforeach
                                        <th class="col-rata">Rata-rata</th>
                                        <th class="col-spk">Skor SPK</th>
                                        <th class="col-status">Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($rekapList as $index => $row)
                                        <tr class="{{ ($row['is_spk_result'] ?? false) && ($row['ranking'] ?? 0) <= 10 ? 'row-highlight' : '' }}">
                                            <td class="text-center">{{ $row['position'] ?? ($index + 1) }}</td>
                                            <td>
                                                <div class="santri-name">
                                                    {{ $row['nama'] }}
                                                    @if(($row['is_spk_result'] ?? false) && ($row['ranking'] ?? 0) <= 10)
                                                        <span class="badge badge-gold">🏆 Rank {{ $row['ranking'] }}</span>
                                                    @endif
                                                </div>
                                            </td>
                                            @foreach($aspeks as $aspek)
                                                @php
                                                    $nilai = $row['nilai'][$aspek->id] ?? null;
                                                @endphp
                                                <td class="text-center">
                                                    @if($nilai !== null && $nilai > 0)
                                                        <span class="nilai-badge">{{ $nilai }}</span>
                                                    @else
                                                        <span class="nilai-empty">-</span>
                                                    @endif
                                                </td>
                                            @endforeach
                                            <td class="text-center">
                                                @if(isset($row['rata_rata']) && $row['rata_rata'] !== null)
                                                    <span class="rata-badge">{{ number_format($row['rata_rata'], 2) }}</span>
                                                @else
                                                    <span class="nilai-empty">-</span>
                                                @endif
                                            </td>
                                            <td class="text-center">
                                                @if(isset($row['skor_spk']) && $row['skor_spk'] !== null)
                                                    <span class="skor-spk">{{ number_format($row['skor_spk'], 3) }}</span>
                                                @else
                                                    <span class="nilai-empty">-</span>
                                                @endif
                                            </td>
                                            <td>
                                                <span class="status-badge {{ $this->getStatusClass($row['status']) }}">
                                                    {{ $row['status'] }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="table-info">
                            <p>📊 Total Santri: <strong>{{ count($rekapList) }}</strong></p>
                            @if(!empty($hasilSpkList))
                                <p>🏆 Kandidat Terbaik SPK: <strong>{{ count(array_filter($hasilSpkList, fn($h) => $h['ranking'] <= 10)) }}</strong></p>
                            @else
                                <p>⚠️ Belum ada hasil SPK untuk periode, kelas, dan mapel ini.</p>
                            @endif
                        </div>
                    @endif
                </div>
            </div>

        </div>
    </div>

    <style>

         select, 
    select *,
    select option,
    .form-select,
    .form-select option {
        color: #000000 !important;
        background-color: #ffffff !important;
        -webkit-text-fill-color: #000000 !important;
        -webkit-appearance: menulist !important;
        -moz-appearance: menulist !important;
        appearance: menulist !important;
    }
    
    /* Reset Tailwind Preflight */
    select.form-select {
        background-image: none !important;
        background-color: #ffffff !important;
        border: 1px solid #d1d5db !important;
        border-radius: 0.375rem !important;
        padding: 0.5rem 0.75rem !important;
        font-size: 0.875rem !important;
        line-height: 1.5rem !important;
        color: #000000 !important;
    }
    
    /* ===== END OVERRIDE ===== */

        :root {
            --primary: #3b82f6;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --gold: #fbbf24;
            --bg-light: #f9fafb;
            --border: #e5e7eb;
        }

        .main-content {
            flex: 1;
            margin-left: 16rem;
            padding: 1.5rem;
            width: calc(100% - 16rem);
            background: var(--bg-light);
        }

        .container {
            max-width: 90rem;
            margin: 0 auto;
        }

        .page-title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1f2937;
            margin-bottom: 1.5rem;
        }

        /* Alerts */
        .alert {
            padding: 1rem;
            border-radius: 0.5rem;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }

        .alert-success {
            background: #d1fae5;
            color: #065f46;
            border: 1px solid #10b981;
        }

        .alert-error {
            background: #fee2e2;
            color: #991b1b;
            border: 1px solid #ef4444;
        }

        /* Card */
        .card {
            background: white;
            border: 1px solid var(--border);
            border-radius: 0.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .card-header {
            background: linear-gradient(to right, var(--primary), #2563eb);
            color: white;
            padding: 1rem 1.25rem;
            border-radius: 0.5rem 0.5rem 0 0;
        }

        .card-header h3 {
            font-size: 1.1rem;
            font-weight: 600;
            margin: 0;
        }

        .card-body {
            padding: 1.25rem;
        }

        /* Filter Grid */
        .filter-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .form-group label {
            display: block;
            font-size: 0.9rem;
            font-weight: 600;
            color: #374151;
            margin-bottom: 0.5rem;
        }

        /* SOLUSI PALING AGRESIF UNTUK DROPDOWN */
        select.form-select,
        select.form-select:active,
        select.form-select:focus,
        select.form-select:hover,
        select.form-select:visited {
            width: 100% !important;
            padding: 0.625rem 2.5rem 0.625rem 0.625rem !important;
            border: 2px solid var(--border) !important;
            border-radius: 0.375rem !important;
            font-size: 0.9rem !important;
            font-weight: 500 !important;
            transition: all 0.2s !important;
            
            /* FORCE BLACK TEXT ON WHITE BACKGROUND */
            color: #000000 !important;
            background-color: #ffffff !important;
            
            /* Remove default appearance */
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            appearance: none !important;
            
            /* Custom dropdown arrow */
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%23000000' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M6 8l4 4 4-4'/%3e%3c/svg%3e") !important;
            background-position: right 0.5rem center !important;
            background-repeat: no-repeat !important;
            background-size: 1.5em 1.5em !important;
        }

        select.form-select option,
        select.form-select option:checked,
        select.form-select option:hover {
            color: #000000 !important;
            background-color: #ffffff !important;
            padding: 0.5rem !important;
            font-weight: 500 !important;
        }

        select.form-select:focus {
            outline: none !important;
            border-color: var(--primary) !important;
            box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.2) !important;
        }

        /* Action Buttons */
        .action-buttons {
            display: flex;
            gap: 0.75rem;
            margin-top: 1rem;
        }

        .btn {
            padding: 0.625rem 1.25rem;
            border: none;
            border-radius: 0.375rem;
            font-size: 0.9rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.2s;
        }

        .btn:disabled {
            opacity: 0.5;
            cursor: not-allowed;
        }

        .btn-primary {
            background: var(--primary);
            color: white;
        }

        .btn-primary:hover:not(:disabled) {
            background: #2563eb;
            transform: translateY(-1px);
        }

        .btn-success {
            background: var(--success);
            color: white;
        }

        .btn-success:hover:not(:disabled) {
            background: #059669;
            transform: translateY(-1px);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 3rem 1rem;
            color: #6b7280;
        }

        .empty-state p {
            font-size: 1.1rem;
            font-weight: 600;
            margin-bottom: 0.5rem;
        }

        .empty-state small {
            font-size: 0.875rem;
        }

        /* Table */
        .table-responsive {
            overflow-x: auto;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.875rem;
        }

        .table thead {
            background: #f3f4f6;
        }

        .table th {
            padding: 0.75rem;
            text-align: left;
            font-weight: 600;
            color: #374151;
            border-bottom: 2px solid var(--border);
            white-space: nowrap;
        }

        .table td {
            padding: 0.75rem;
            border-bottom: 1px solid var(--border);
        }

        .table .col-no {
            width: 50px;
            text-align: center;
        }

        .table .col-nama {
            min-width: 200px;
        }

        .table .col-aspek {
            min-width: 100px;
            text-align: center;
        }

        .table .col-rata {
            min-width: 100px;
            text-align: center;
        }

        .table .col-spk {
            min-width: 100px;
            text-align: center;
        }

        .table .col-status {
            min-width: 200px;
        }

        .text-center {
            text-align: center;
        }

        /* Row Highlight */
        .row-highlight {
            background: #fef3c7 !important;
        }

        .row-highlight:hover {
            background: #fde68a !important;
        }

        .table tbody tr:hover {
            background: #f9fafb;
        }

        /* Santri Name */
        .santri-name {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        /* Badges */
        .badge {
            display: inline-block;
            padding: 0.25rem 0.5rem;
            font-size: 0.75rem;
            font-weight: 600;
            border-radius: 0.25rem;
        }

        .badge-gold {
            background: var(--gold);
            color: #78350f;
        }

        .nilai-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            background: #dbeafe;
            color: #1e40af;
            border-radius: 0.375rem;
            font-weight: 600;
        }

        .rata-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            background: #e0e7ff;
            color: #3730a3;
            border-radius: 0.375rem;
            font-weight: 700;
        }

        .nilai-empty {
            color: #9ca3af;
            font-style: italic;
        }

        .skor-spk {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            background: #d1fae5;
            color: #065f46;
            border-radius: 0.375rem;
            font-weight: 700;
        }

        /* Status Badge */
        .status-badge {
            display: inline-block;
            padding: 0.375rem 0.75rem;
            border-radius: 0.375rem;
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-success {
            background: #d1fae5;
            color: #065f46;
        }

        .status-warning {
            background: #fef3c7;
            color: #92400e;
        }

        .status-info {
            background: #dbeafe;
            color: #1e40af;
        }

        .status-muted {
            background: #f3f4f6;
            color: #6b7280;
        }

        /* Table Info */
        .table-info {
            margin-top: 1rem;
            padding: 1rem;
            background: #f9fafb;
            border-radius: 0.375rem;
            font-size: 0.9rem;
        }

        .table-info p {
            margin: 0.25rem 0;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                width: 100%;
                padding: 1rem;
            }

            .filter-grid {
                grid-template-columns: 1fr;
            }

            .action-buttons {
                flex-direction: column;
            }

            .table {
                font-size: 0.8rem;
            }

            .table th,
            .table td {
                padding: 0.5rem;
            }
        }
    </style>

    @push('scripts')
    <script>
        // Helper function untuk status class
        window.getStatusClass = function(status) {
            if (status.includes('Kandidat Terbaik')) return 'status-success';
            if (status.includes('Hitung SPK')) return 'status-warning';
            if (status === 'Cukup') return 'status-info';
            return 'status-muted';
        }
    </script>
    @endpush
</div>