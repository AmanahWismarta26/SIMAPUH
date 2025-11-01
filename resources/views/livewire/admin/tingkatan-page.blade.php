<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Tingkatan</title>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background-color: #f9fafb;
            min-height: 100vh;
        }

        .container {
            padding: 1.5rem;
            max-width: 64rem;
            margin: 0 auto;
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .page-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: #1f2937;
        }

        .card {
            background: white;
            border: 1px solid #e5e7eb;
            border-radius: 0.5rem;
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(to right, #3b82f6, #2563eb);
            color: white;
            padding: 1rem 1.5rem;
        }

        .card-header h3 {
            font-size: 1.125rem;
            font-weight: 600;
        }

        .card-header .flex-between {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .card-body {
            padding: 1.5rem;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
        }

        @media (min-width: 768px) {
            .form-grid {
                grid-template-columns: 1fr 1fr 1fr;
            }
        }

        .form-group {
            display: flex;
            flex-direction: column;
        }

        .form-label {
            display: block;
            margin-bottom: 0.25rem;
            font-weight: 500;
            color: #374151;
            font-size: 0.875rem;
        }

        .form-input {
            width: 100%;
            padding: 0.5rem;
            border: 1px solid #d1d5db;
            border-radius: 0.375rem;
            font-size: 0.875rem;
            transition: all 0.2s;
        }

        .form-input:focus {
            outline: none;
            ring: 2px;
            ring-color: #3b82f6;
            border-color: #3b82f6;
        }

        .error-text {
            color: #ef4444;
            font-size: 0.75rem;
            margin-top: 0.25rem;
        }

        .button-group {
            display: flex;
            align-items: flex-end;
            gap: 0.5rem;
        }

        .btn {
            padding: 0.5rem 1rem;
            border-radius: 0.375rem;
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.05);
            transition: all 0.2s;
            border: none;
            font-size: 0.875rem;
            font-weight: 500;
            cursor: pointer;
        }

        .btn-primary {
            background-color: #3b82f6;
            color: white;
        }

        .btn-primary:hover {
            background-color: #2563eb;
        }

        .btn-danger {
            background-color: #ef4444;
            color: white;
        }

        .btn-danger:hover {
            background-color: #dc2626;
        }

        .btn-secondary {
            background-color: #6b7280;
            color: white;
        }

        .btn-secondary:hover {
            background-color: #4b5563;
        }

        .btn-small {
            padding: 0.25rem 0.75rem;
            font-size: 0.75rem;
        }

        .badge {
            background-color: #dbeafe;
            color: #1e40af;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .table-container {
            overflow-x: auto;
        }

        .table {
            min-width: 100%;
            border-collapse: collapse;
        }

        .table-header {
            background-color: #f3f4f6;
            color: #374151;
            font-size: 0.875rem;
            font-weight: 600;
        }

        .table th,
        .table td {
            border-bottom: 1px solid #d1d5db;
            padding: 0.75rem;
            text-align: left;
        }

        .table th.center,
        .table td.center {
            text-align: center;
        }

        .table-row {
            transition: background-color 0.15s;
        }

        .table-row:hover {
            background-color: #f9fafb;
        }

        .table-body {
            font-size: 0.875rem;
        }

        .table-body td {
            color: #374151;
        }

        .table-body .font-medium {
            font-weight: 500;
        }

        .empty-state {
            padding: 1.5rem;
            text-align: center;
            color: #6b7280;
        }

        .empty-state svg {
            width: 4rem;
            height: 4rem;
            margin: 0 auto;
            color: #9ca3af;
        }

        .empty-state h3 {
            margin-top: 0.5rem;
            font-size: 0.875rem;
            font-weight: 500;
            color: #111827;
        }

        .action-buttons {
            display: flex;
            justify-content: center;
            gap: 0.5rem;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="page-title">Manajemen Tingkatan</h2>

        {{-- Form Tingkatan --}}
        <div class="card">
            <div class="card-header">
                <h3>{{ $tingkatan_id ? 'Edit Tingkatan' : 'Tambah Tingkatan Baru' }}</h3>
            </div>
            <div class="card-body">
                <form wire:submit.prevent="simpan" class="form-grid">
                    {{-- Nama Tingkatan --}}
                    <div class="form-group">
                        <label for="nama" class="form-label">Nama Tingkatan</label>
                        <select id="nama" wire:model="nama" class="form-input">
                            <option value="">Pilih</option>
                            <option value="Putra">Putra</option>
                            <option value="Putri">Putri</option>
                        </select>
                        @error('nama') <span class="error-text">{{ $message }}</span> @enderror
                    </div>

                    {{-- Jenjang --}}
                    <div class="form-group">
                        <label for="jenjang_id" class="form-label">Jenjang</label>
                        <select id="jenjang_id" wire:model="jenjang_id" class="form-input">
                            <option value="">Pilih Jenjang</option>
                            @foreach(\App\Models\Jenjang::orderBy('nama')->get() as $jenjang)
                                <option value="{{ $jenjang->id }}">{{ $jenjang->nama }}</option>
                            @endforeach
                        </select>
                        @error('jenjang_id') <span class="error-text">{{ $message }}</span> @enderror
                    </div>

                    {{-- Tombol --}}
                    <div class="button-group">
                        <button type="submit" class="btn btn-primary">
                            {{ $tingkatan_id ? 'Update' : 'Simpan' }}
                        </button>
                        <button type="button" wire:click="resetForm" class="btn btn-secondary">
                            Reset
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Tabel Tingkatan --}}
        <div class="card">
            <div class="card-header">
                <div class="flex-between">
                    <h3>Daftar Tingkatan</h3>
                    @if(count($tingkatans) > 0)
                        <span class="badge">{{ count($tingkatans) }} data</span>
                    @endif
                </div>
            </div>
            <div class="table-container">
                <table class="table">
                    <thead class="table-header">
                        <tr>
                            <th>Nama</th>
                            <th>Jenjang</th>
                            <th class="center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="table-body">
                        @forelse($tingkatans as $item)
                            <tr class="table-row">
                                <td class="font-medium">{{ $item->nama }}</td>
                                <td>{{ $item->jenjang->nama ?? '-' }}</td>
                                <td class="center">
                                    <div class="action-buttons">
                                        <button wire:click="edit({{ $item->id }})"
                                            class="btn btn-primary btn-small">
                                            ✏️ Edit
                                        </button>
                                        <button wire:click="delete({{ $item->id }})"
                                            class="btn btn-danger btn-small"
                                            onclick="return confirm('Yakin ingin menghapus?')">
                                            🗑️ Hapus
                                        </button>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="empty-state">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v10a2 2 0 002 2h8a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                                    </svg>
                                    <h3>Belum ada data tingkatan</h3>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        // Script untuk interaksi Livewire (jika diperlukan)
        document.addEventListener('livewire:init', () => {
            // Livewire event listeners bisa ditambahkan di sini
        });
    </script>
</body>
</html>
</main