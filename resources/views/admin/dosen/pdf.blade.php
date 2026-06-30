<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
    body { font-family: Arial, sans-serif; font-size: 11px; color: #333; }
    .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #059669; padding-bottom: 12px; }
    .header h2 { margin: 0; color: #064e3b; font-size: 16px; }
    .header p { margin: 4px 0 0; color: #666; font-size: 10px; }
    table { width: 100%; border-collapse: collapse; }
    thead th { background: #059669; color: white; padding: 8px 10px; text-align: left; }
    tbody tr:nth-child(even) { background: #f0fdf4; }
    tbody td { padding: 7px 10px; border-bottom: 1px solid #e5e7eb; }
    .footer { margin-top: 20px; font-size: 9px; color: #999; text-align: right; }
</style>
</head>
<body>
<div class="header">
    <h2>DAFTAR DOSEN</h2>
    <p>Sistem Informasi Akademik &mdash; Dicetak: {{ date('d/m/Y H:i') }}</p>
</div>
<table>
    <thead><tr><th>No</th><th>NIDN</th><th>Nama Dosen</th></tr></thead>
    <tbody>
        @foreach($dosen as $i => $d)
        <tr>
            <td>{{ $i+1 }}</td>
            <td>{{ $d->nidn }}</td>
            <td><strong>{{ $d->nama }}</strong></td>
        </tr>
        @endforeach
    </tbody>
</table>
<div class="footer">Total: {{ $dosen->count() }} dosen &mdash; {{ date('d/m/Y H:i:s') }}</div>
</body>
</html>
