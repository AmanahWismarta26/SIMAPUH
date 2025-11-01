<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan Proses SAW - {{ $periode }}</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            font-size: 12px;
            line-height: 1.5;
            margin: 0;
            padding: 20px;
            color: #374151;
            background-color: #f9fafb;
        }

        .container {
            background-color: white;
            border-radius: 8px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
            padding: 24px;
            margin-bottom: 20px;
        }

        .header {
            text-align: center;
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 1px solid #e5e7eb;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
            font-weight: bold;
            color: #111827;
        }

        .header h2 {
            margin: 8px 0;
            font-size: 16px;
            color: #6b7280;
            font-weight: 500;
        }

        .info-section {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            padding: 12px 16px;
            background-color: #f3f4f6;
            border-radius: 6px;
            font-size: 12px;
        }

        .section-title {
            font-size: 16px;
            font-weight: 600;
            color: #111827;
            margin: 20px 0 12px 0;
            padding-left: 12px;
            border-left: 4px solid #3b82f6;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
            font-size: 12px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.05);
            border-radius: 6px;
            overflow: hidden;
        }

        th {
            background-color: #374151;
            color: white;
            padding: 10px 8px;
            text-align: center;
            font-weight: 600;
            border: 1px solid #4b5563;
        }

        td {
            padding: 8px;
            text-align: center;
            border: 1px solid #e5e7eb;
        }

        td.text-left {
            text-align: left;
        }

        tr:nth-child(even) {
            background-color: #f9fafb;
        }

        tr:hover {
            background-color: #f3f4f6;
        }

        .number {
            text-align: right;
            font-family: 'Courier New', monospace;
        }

        .ranking {
            font-weight: bold;
            color: #059669;
        }

        .score {
            font-weight: bold;
            color: #dc2626;
        }

        .footer {
            margin-top: 24px;
            text-align: center;
            font-size: 12px;
            color: #6b7280;
            padding-top: 16px;
            border-top: 1px solid #e5e7eb;
        }

        .tipe-benefit {
            color: #059669;
            font-weight: 600;
        }

        .tipe-cost {
            color: #dc2626;
            font-weight: 600;
        }

        .page-break {
            page-break-before: always;
        }

        .summary-box {
            background-color: #f3f4f6;
            padding: 12px 16px;
            border-radius: 6px;
            margin-bottom: 16px;
            font-size: 12px;
        }

        /* Style tambahan untuk footer yang lebih baik */
        .footer-enhanced {
            margin-top: 24px;
            padding: 16px;
            background-color: #f8f9fa;
            border-radius: 6px;
            border-left: 4px solid #3b82f6;
        }
        
        .footer-conclusion {
            font-weight: 600;
            color: #1f2937;
            margin-bottom: 12px;
        }
        
        .footer-info {
            display: flex;
            justify-content: space-between;
            margin-top: 16px;
            padding-top: 12px;
            border-top: 1px solid #e5e7eb;
            font-size: 11px;
            color: #6b7280;
        }
        
        .top-ranking {
            background-color: #ecfdf5;
            padding: 12px;
            border-radius: 6px;
            margin: 16px 0;
            border-left: 4px solid #059669;
        }
        
        .top-ranking-title {
            font-weight: 600;
            color: #065f46;
            margin-bottom: 8px;
        }
        
        .ranking-item {
            display: flex;
            justify-content: space-between;
            padding: 6px 0;
            border-bottom: 1px dashed #d1fae5;
        }
        
        .ranking-item:last-child {
            border-bottom: none;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>LAPORAN PROSES PERHITUNGAN SAW</h1>
            <h2>(Simple Additive Weighting)</h2>
            <h2>{{ $kelas }} - {{ $mapel }} | Periode: {{ $periode }}</h2>
        </div>

        <!-- Info Section -->
        <div class="info-section">
            <div>
                <strong>Total Kriteria:</strong> {{ count($kriteria) }}<br>
                <strong>Total Alternatif:</strong> {{ $hasil->details->count() }}
            </div>
            <div>
                <strong>Metode:</strong> SAW (Simple Additive Weighting)<br>
                <strong>Tanggal Cetak:</strong> {{ $tanggal_cetak }}
            </div>
        </div>

        <!-- 1. Tabel Kriteria -->
        <div class="section-title">1. KRITERIA DAN BOBOT</div>
        <table>
            <thead>
                <tr>
                    <th style="width: 5%">No</th>
                    <th style="width: 35%">Nama Kriteria</th>
                    <th style="width: 15%">Tipe</th>
                    <th style="width: 15%">Bobot</th>
                    <th style="width: 30%">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @foreach($kriteria as $index => $k)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="text-left">{{ $k['nama_aspek'] }}</td>
                    <td class="{{ $k['tipe'] === 'benefit' ? 'tipe-benefit' : 'tipe-cost' }}">
                        {{ strtoupper($k['tipe']) }}
                    </td>
                    <td class="number">{{ $k['bobot'] }}</td>
                    <td class="text-left">
                        {{ $k['tipe'] === 'benefit' ? 'Semakin tinggi semakin baik' : 'Semakin rendah semakin baik' }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- 2. Tabel Nilai Awal -->
        <div class="section-title">2. NILAI AWAL (DATA MENTAH)</div>
        <table>
            <thead>
                <tr>
                    <th rowspan="2" style="width: 5%">No</th>
                    <th rowspan="2" style="width: 20%">Nama Santri</th>
                    <th rowspan="2" style="width: 15%">NISN</th>
                    <th colspan="{{ count($kriteria) }}" style="background-color: #374151;">Kriteria</th>
                </tr>
                <tr>
                    @foreach($kriteria as $k)
                    <th style="width: {{ 60/count($kriteria) }}%">{{ $k['nama_aspek'] }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($hasil->details->sortBy('ranking') as $index => $detail)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="text-left">{{ $detail->santri->nama }}</td>
                    <td>{{ $detail->santri->nisn ?? '-' }}</td>
                    @foreach($kriteria as $k)
                        @php
                            $nilai = $nilai_awal[$detail->santri_id][$k['id']] ?? 0;
                        @endphp
                        <td class="number">{{ $nilai }}</td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>

        <div class="page-break"></div>

        <!-- 3. Tabel Normalisasi -->
        <div class="section-title">3. HASIL NORMALISASI</div>
        <div class="summary-box">
            <strong>Rumus Normalisasi:</strong><br>
            - <span class="tipe-benefit">BENEFIT:</span> R<sub>ij</sub> = X<sub>ij</sub> / Max(X<sub>ij</sub>)<br>
            - <span class="tipe-cost">COST:</span> R<sub>ij</sub> = Min(X<sub>ij</sub>) / X<sub>ij</sub>
        </div>
        <table>
            <thead>
                <tr>
                    <th rowspan="2" style="width: 5%">No</th>
                    <th rowspan="2" style="width: 20%">Nama Santri</th>
                    <th rowspan="2" style="width: 15%">NISN</th>
                    <th colspan="{{ count($kriteria) }}" style="background-color: #059669;">Hasil Normalisasi</th>
                </tr>
                <tr>
                    @foreach($kriteria as $k)
                    <th style="width: {{ 60/count($kriteria) }}%">{{ $k['nama_aspek'] }}</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($hasil->details->sortBy('ranking') as $index => $detail)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="text-left">{{ $detail->santri->nama }}</td>
                    <td>{{ $detail->santri->nisn ?? '-' }}</td>
                    @foreach($kriteria as $k)
                        @php
                            $nilai = $normalisasi[$detail->santri_id][$k['id']] ?? 0;
                        @endphp
                        <td class="number">{{ number_format($nilai, 4) }}</td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- 4. Tabel Weighted Score -->
        <div class="section-title">4. SKOR TERBOBOT (Normalisasi × Bobot)</div>
        <div class="summary-box">
            <strong>Rumus:</strong> S<sub>ij</sub> = R<sub>ij</sub> × W<sub>j</sub> (dimana W<sub>j</sub> = bobot kriteria j)
        </div>
        <table>
            <thead>
                <tr>
                    <th rowspan="2" style="width: 5%">No</th>
                    <th rowspan="2" style="width: 20%">Nama Santri</th>
                    <th rowspan="2" style="width: 15%">NISN</th>
                    <th colspan="{{ count($kriteria) }}" style="background-color: #d97706;">Skor Terbobot</th>
                </tr>
                <tr>
                    @foreach($kriteria as $k)
                    <th style="width: {{ 60/count($kriteria) }}%">{{ $k['nama_aspek'] }}<br>({{ $k['bobot'] }})</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($hasil->details->sortBy('ranking') as $index => $detail)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="text-left">{{ $detail->santri->nama }}</td>
                    <td>{{ $detail->santri->nisn ?? '-' }}</td>
                    @foreach($kriteria as $k)
                        @php
                            $nilai = $weighted_score[$detail->santri_id][$k['id']] ?? 0;
                        @endphp
                        <td class="number">{{ number_format($nilai, 4) }}</td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- 5. Ranking Final -->
        <div class="section-title">5. RANKING FINAL</div>
        <div class="summary-box">
            <strong>Skor Total:</strong> Σ(Skor Terbobot semua kriteria)<br>
            <strong>Ranking:</strong> Berdasarkan skor total tertinggi ke terendah
        </div>
        <table>
            <thead>
                <tr>
                    <th style="width: 8%">Ranking</th>
                    <th style="width: 30%">Nama Santri</th>
                    <th style="width: 15%">NISN</th>
                    <th style="width: 15%">Skor SAW</th>
                    <th style="width: 17%">Persentase</th>
                </tr>
            </thead>
            <tbody>
                @foreach($hasil->details->sortBy('ranking') as $detail)
                <tr>
                    <td class="ranking">{{ $detail->ranking }}</td>
                    <td class="text-left">{{ $detail->santri->nama }}</td>
                    <td>{{ $detail->santri->nisn ?? '-' }}</td>
                    <td class="score number">{{ number_format($detail->skor, 4) }}</td>
                    <td class="number">{{ number_format(($detail->skor / $hasil->details->max('skor')) * 100, 2) }}%</td>
                </tr>
                @endforeach
            </tbody>
        </table>

        <!-- Penjelasan Metode -->
        <div class="section-title">PENJELASAN METODE SAW</div>
        <div class="summary-box">
            <p><strong>Simple Additive Weighting (SAW)</strong> adalah metode penjumlahan terbobot yang mencari penjumlahan terbobot dari rating kinerja pada setiap alternatif pada semua atribut.</p>
            
            <p><strong>Langkah-langkah:</strong></p>
            <p>1. <strong>Normalisasi:</strong> Mengubah nilai mentah menjadi nilai ternormalisasi (0-1)</p>
            <p>2. <strong>Pembobotan:</strong> Mengalikan nilai ternormalisasi dengan bobot kriteria</p>
            <p>3. <strong>Penjumlahan:</strong> Menjumlahkan semua skor terbobot untuk mendapatkan skor final</p>
            <p>4. <strong>Ranking:</strong> Mengurutkan alternatif berdasarkan skor final tertinggi</p>

            <p><strong>Keterangan Tipe Kriteria:</strong></p>
            <p>- <span class="tipe-benefit">BENEFIT:</span> Kriteria yang nilai tinggi lebih diinginkan (contoh: prestasi, kehadiran)</p>
            <p>- <span class="tipe-cost">COST:</span> Kriteria yang nilai rendah lebih diinginkan (contoh: pelanggaran, ketidakhadiran)</p>
        </div>

        <!-- Footer yang Diperbarui -->
        <div class="footer-enhanced">
            <div class="footer-conclusion">
                <strong>Kesimpulan:</strong>
            </div>
            <p>Berdasarkan perhitungan SAW, santri dengan ranking 1 ({{ $hasil->details->sortBy('ranking')->first()->santri->nama }}) 
            memiliki skor tertinggi {{ number_format($hasil->details->max('skor'), 4) }} dan layak diprioritaskan.</p>
            
            <!-- Tambahan: Top 3 Ranking -->
            <div class="top-ranking">
                <div class="top-ranking-title">🏆 Top 3 Ranking</div>
                @foreach($hasil->details->sortBy('ranking')->take(3) as $detail)
                <div class="ranking-item">
                    <span>Ranking {{ $detail->ranking }}: {{ $detail->santri->nama }}</span>
                    <span class="score">{{ number_format($detail->skor, 4) }}</span>
                </div>
                @endforeach
            </div>
            
            <div class="footer-info">
                <div>
                    <p>Dokumen ini digenerate secara otomatis pada {{ $tanggal_cetak }}</p>
                </div>
                <div>
                    <p><em>Sistem Pendukung Keputusan - Metode SAW</em></p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>