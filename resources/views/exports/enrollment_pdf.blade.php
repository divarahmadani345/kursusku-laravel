<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Pendaftaran</title>
    <style>
        body { font-family: 'DejaVu Sans', sans-serif; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        th, td { border: 1px solid #000; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; font-weight: bold; }
        h2 { text-align: center; }
    </style>
</head>
<body>
    <h2>Laporan Pendaftaran KursusKu</h2>
    <p>Tanggal Export: {{ date('d/m/Y H:i') }}</p>
    <table>
        <thead>
            <tr>
                <th>Nama Peserta</th>
                <th>Email</th>
                <th>Kursus</th>
                <th>Tanggal Mulai</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach($enrollments as $e)
                <tr>
                    <td>{{ $e->participant->name }}</td>
                    <td>{{ $e->participant->email }}</td>
                    <td>{{ $e->course->name }}</td>
                    <td>{{ $e->course->start_date->format('d/m/Y') }}</td>
                    <td>{{ ucfirst($e->status) }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</body>
</html>