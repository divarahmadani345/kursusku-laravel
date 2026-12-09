<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Course</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        h2 { text-align: center; }
    </style>
</head>
<body>
    <h2>Laporan Course KursusKu</h2>
    <p>Tanggal Export: {{ date('d/m/Y H:i') }}</p>
    <table>
        <thead>
            <tr><th>Kode</th><th>Nama</th><th>Biaya</th><th>Kuota</th><th>Status</th></tr>
        </thead>
        <tbody>
            @foreach($courses as $c)
                <tr>
                    <td>{{ $c->code }}</td>
                    <td>{{ $c->name }}</td>
                    <td>Rp {{ number_format($c->fee, 0, ',', '.') }}</td>
                    <td>{{ $c->quota }}</td>
                    <td>{{ ucfirst($c->status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>