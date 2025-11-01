<div>
    <div class="main-content">
        <div class="container">
            <h1 class="page-title">Dashboard Pengasuh</h1>

            <!-- Ringkasan KPI -->
            <div class="grid kpi-grid">
                @php
                    $stats = [
                        ['label' => 'Total Santri', 'value' => $totalSantri, 'color' => 'blue'],
                        ['label' => 'Total Kelas', 'value' => $totalKelas, 'color' => 'green'],
                        ['label' => 'Total Mapel', 'value' => $totalMapel, 'color' => 'purple'],
                        ['label' => 'Rata-rata Nilai', 'value' => $rataRataNilai, 'color' => 'yellow']
                    ];
                @endphp

                @foreach($stats as $stat)
                    <div class="stat-card">
                        <div class="stat-card-content">
                            <div class="stat-icon {{ $stat['color'] }}">
                                <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"
                                    xmlns="http://www.w3.org/2000/svg">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path>
                                </svg>
                            </div>
                            <div class="stat-text">
                                <p>{{ $stat['label'] }}</p>
                                <p>{{ $stat['label'] === 'Rata-rata Nilai' ? number_format($stat['value'], 2) : $stat['value'] }}</p>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Charts -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Top 5 Kelas -->
                <div class="card">
                    <div class="card-header">
                        <h3>Top 5 Kelas Berdasarkan Nilai</h3>
                    </div>
                    <div class="card-body">
                        @if(empty($nilaiPerKelas))
                            <p class="empty-text">Belum ada data nilai kelas.</p>
                        @else
                            <div class="progress-container">
                                @foreach($nilaiPerKelas as $kelas)
                                    @php
                                        $nilai = max(0, min($kelas['nilai'], 100));
                                        $warna = $nilai >= 85 ? 'var(--success)' : ($nilai >= 70 ? 'var(--warning)' : 'var(--danger)');
                                    @endphp
                                    <div class="progress-item">
                                        <div class="progress-labels">
                                            <span>{{ $kelas['nama'] }}</span>
                                            <span>{{ number_format($nilai, 2) }}</span>
                                        </div>
                                        <div class="progress-track">
                                            <div class="progress-bar" style="width: {{ $nilai }}%; background-color: {{ $warna }}"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Rata-rata Nilai per Mapel -->
                <div class="card">
                    <div class="card-header">
                        <h3>Rata-rata Nilai per Mapel</h3>
                    </div>
                    <div class="card-body">
                        @if(empty($nilaiPerMapel))
                            <p class="empty-text">Belum ada data nilai mapel.</p>
                        @else
                            <div class="progress-container">
                                @foreach($nilaiPerMapel as $mapel)
                                    @php
                                        $nilai = max(0, min($mapel['nilai'], 100));
                                        $warna = $nilai >= 85 ? 'var(--success)' : ($nilai >= 70 ? 'var(--warning)' : 'var(--danger)');
                                    @endphp
                                    <div class="progress-item">
                                        <div class="progress-labels">
                                            <span>{{ $mapel['nama'] }}</span>
                                            <span>{{ number_format($nilai, 2) }}</span>
                                        </div>
                                        <div class="progress-track">
                                            <div class="progress-bar" style="width: {{ $nilai }}%; background-color: {{ $warna }}"></div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Top Santri & Distribusi Nilai -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <!-- Top 5 Santri Berprestasi -->
                <div class="card">
                    <div class="card-header">
                        <h3>Top 5 Santri Berprestasi</h3>
                    </div>
                    <div class="card-body">
                        @if(empty($topSantri))
                            <p class="empty-text">Belum ada data santri.</p>
                        @else
                            <div class="table-container">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Peringkat</th>
                                            <th>Nama Santri</th>
                                            <th class="center">Nilai Rata-rata</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($topSantri as $index => $santri)
                                            <tr>
                                                <td><span class="rank-badge">{{ $index + 1 }}</span></td>
                                                <td>{{ $santri['nama'] }}</td>
                                                <td class="center"><span class="score-badge">{{ number_format($santri['nilai'], 2) }}</span></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Santri Perlu Perhatian -->
                <div class="card">
                    <div class="card-header" style="background: linear-gradient(to right, var(--danger), #dc2626);">
                        <h3>Santri Perlu Perhatian</h3>
                    </div>
                    <div class="card-body">
                        @if(empty($bottomSantri))
                            <p class="empty-text">Belum ada data santri.</p>
                        @else
                            <div class="table-container">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Peringkat</th>
                                            <th>Nama Santri</th>
                                            <th class="center">Nilai Rata-rata</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($bottomSantri as $index => $santri)
                                            <tr>
                                                <td><span class="rank-badge danger">{{ $index + 1 }}</span></td>
                                                <td>{{ $santri['nama'] }}</td>
                                                <td class="center"><span class="score-badge danger">{{ number_format($santri['nilai'], 2) }}</span></td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Distribusi Nilai -->
            <div class="grid grid-cols-1 gap-4">
                <div class="card">
                    <div class="card-header">
                        <h3>Distribusi Nilai Santri</h3>
                    </div>
                    <div class="card-body">
                        @if(empty($nilaiDistribusi))
                            <p class="empty-text">Belum ada data nilai santri.</p>
                        @else
                            <div class="distribution-grid">
                                @foreach($nilaiDistribusi as $i => $distribusi)
                                    <div class="distribution-card {{ $i % 2 === 0 ? 'alt' : '' }}">
                                        <div class="count">{{ $distribusi['count'] }}</div>
                                        <div class="range">{{ $distribusi['range'] }}</div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            </div>

        </div>
    </div>

    <!-- STYLES -->
    <style>
        
        :root {
            --primary: #3b82f6;
            --secondary: #2563eb;
            --success: #10b981;
            --warning: #f59e0b;
            --danger: #ef4444;
            --bg-light: #f9fafb;
            --text-dark: #1f2937;
        }

        body {
            font-family: 'Inter', 'Segoe UI', sans-serif;
            background: var(--bg-light);
        }

        .main-content {
            flex: 1;
            margin-left: 16rem;
            padding: 1.5rem;
            width: calc(100% - 16rem);
        }

        .container {
            max-width: 80rem;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .page-title {
            font-size: 1.4rem;
            font-weight: 600;
            color: var(--text-dark);
        }

        .grid {
            display: grid;
            gap: 1rem;
        }

        .kpi-grid {
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
        }

        .stat-card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            padding: 1rem;
            display: flex;
            align-items: center;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .stat-card:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        .stat-card-content {
            display: flex;
            align-items: center;
        }

        .stat-icon {
            padding: 0.6rem;
            border-radius: 0.5rem;
            margin-right: 0.75rem;
        }

        .stat-icon.blue { background-color: #dbeafe; color: #2563eb; }
        .stat-icon.green { background-color: #dcfce7; color: #16a34a; }
        .stat-icon.purple { background-color: #ede9fe; color: #7c3aed; }
        .stat-icon.yellow { background-color: #fef9c3; color: #eab308; }

        .stat-icon svg {
            width: 1.5rem;
            height: 1.5rem;
        }

        .stat-text p:first-child {
            font-size: 0.8rem;
            color: #6b7280;
        }

        .stat-text p:last-child {
            font-size: 1.25rem;
            font-weight: 700;
        }

        .card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
        }

        .card-header {
            background: linear-gradient(to right, var(--primary), var(--secondary));
            color: white;
            padding: 0.75rem 1rem;
        }

        .card-header h3 {
            font-size: 1rem;
            font-weight: 600;
        }

        .card-body {
            padding: 1rem;
        }

        .progress-container {
            display: flex;
            flex-direction: column;
            gap: 0.6rem;
        }

        .progress-item {
            margin-bottom: 0.5rem;
        }

        .progress-labels {
            display: flex;
            justify-content: space-between;
            font-size: 0.8rem;
            color: #374151;
            margin-bottom: 0.25rem;
        }

        .progress-track {
            width: 100%;
            height: 0.4rem;
            background-color: #e5e7eb;
            border-radius: 9999px;
            overflow: hidden;
        }

        .progress-bar {
            height: 0.4rem;
            border-radius: 9999px;
            transition: width 0.4s ease;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.85rem;
        }

        .table th, .table td {
            border-bottom: 1px solid #e5e7eb;
            padding: 0.5rem;
        }

        .table th {
            background-color: #f3f4f6;
            font-weight: 600;
        }

        .table .center {
            text-align: center;
        }

        .rank-badge {
            background: var(--primary);
            color: white;
            display: inline-block;
            width: 1.5rem;
            height: 1.5rem;
            border-radius: 9999px;
            text-align: center;
            line-height: 1.5rem;
            font-size: 0.75rem;
        }

        .rank-badge.danger {
            background: var(--danger);
        }

        .score-badge {
            background: #e0f2fe;
            color: var(--secondary);
            padding: 0.25rem 0.6rem;
            border-radius: 0.25rem;
            font-weight: 600;
        }

        .score-badge.danger {
            background: #fee2e2;
            color: var(--danger);
        }

        .distribution-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(120px, 1fr));
            gap: 0.75rem;
        }

        .distribution-card {
            background-color: #eff6ff;
            border: 1px solid #bfdbfe;
            border-radius: 0.5rem;
            text-align: center;
            padding: 0.75rem;
        }

        .distribution-card.alt {
            background-color: #dbeafe;
        }

        .distribution-card .count {
            font-weight: 700;
            font-size: 1.25rem;
            color: #1e40af;
        }

        .distribution-card .range {
            font-size: 0.75rem;
            color: #2563eb;
        }

        .empty-text {
            text-align: center;
            color: #9ca3af;
            font-size: 0.85rem;
            padding: 1rem 0;
        }

        @media (max-width: 768px) {
            .main-content {
                margin-left: 0;
                width: 100%;
                padding: 1rem;
            }
            
            .distribution-grid {
                grid-template-columns: repeat(auto-fit, minmax(100px, 1fr));
            }
        }
    </style>
</div>