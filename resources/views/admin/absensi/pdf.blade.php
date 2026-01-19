<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Riwayat Absensi Guru</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { border: 1px solid #000; padding: 6px 8px; text-align: left; }
        th { background-color: #f3f3f3; }
    </style>
</head>
<body>
    <h2>Riwayat Absensi Guru</h2>
    @if($from || $to)
        <p>Periode:
            @if($from)
                Dari {{ $from }}
            @endif
            @if($to)
                Sampai {{ $to }}
            @endif
        </p>
    @endif
    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Nama</th>
                <th>NIP</th>
                <th>Jam Masuk</th>
                <th>Jam Pulang</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($absensis as $a)
            <tr>
                <td>{{ \Carbon\Carbon::parse($a->tanggal)->format('d/m/Y') }}</td>
                <td>{{ $a->user ? $a->user->name : '' }}</td>
                <td>{{ $a->user && $a->user->guru ? $a->user->guru->nip : '' }}</td>
                <td>{{ $a->jam_masuk }}</td>
                <td>{{ $a->jam_pulang ?? '-' }}</td>
                <td>{{ $a->status_masuk ? ucfirst($a->status_masuk) : 'Belum Absen' }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>

