<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Export Data Siswa</title>
    <style>
        body {
            font-family: DejaVu Sans, sans-serif;
            color: #1f2937;
            font-size: 12px;
        }

        .header {
            margin-bottom: 24px;
        }

        .title {
            margin: 0;
            font-size: 24px;
            font-weight: 700;
            color: #0f172a;
        }

        .subtitle {
            margin: 6px 0 0;
            color: #475569;
        }

        .meta {
            margin-top: 14px;
            font-size: 11px;
            color: #64748b;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th, td {
            border: 1px solid #cbd5e1;
            padding: 8px 10px;
            text-align: left;
            vertical-align: top;
        }

        th {
            background: #e2e8f0;
            color: #0f172a;
            font-size: 11px;
            text-transform: uppercase;
        }

        tbody tr:nth-child(even) {
            background: #f8fafc;
        }

        .empty {
            text-align: center;
            color: #64748b;
            padding: 18px;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1 class="title">Data Siswa</h1>
        <p class="subtitle">Rekap data siswa berdasarkan akun {{ $user->name }}</p>
        <div class="meta">
            Diekspor pada: {{ $exportedAt->format('d M Y H:i') }}<br>
            Email akun: {{ $user->email }}
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>NIS</th>
                <th>Jurusan</th>
                <th>Jenis Kelamin</th>
                <th>No Telepon</th>
                <th>Mata Pelajaran</th>
                <th>Tanggal Daftar</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($siswas as $index => $siswa)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $siswa->nama }}</td>
                    <td>{{ $siswa->nis }}</td>
                    <td>{{ $siswa->jurusan?->nama_jurusan ?? '-' }}</td>
                    <td>{{ $siswa->jenis_kelamin ?? '-' }}</td>
                    <td>{{ $siswa->no_telepon ?? '-' }}</td>
                    <td>{{ $siswa->mataPelajarans->pluck('nama_pelajaran')->join(', ') ?: '-' }}</td>
                    <td>{{ $siswa->created_at?->format('d-m-Y') ?? '-' }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="8" class="empty">Belum ada data siswa untuk diekspor.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
