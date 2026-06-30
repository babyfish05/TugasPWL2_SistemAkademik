<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>KRS - {{ $mahasiswa->nama ?? '' }}</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; font-size: 12px; color: #333; padding: 20px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 2px solid #1a2160; padding-bottom: 12px; }
        .header h1 { font-size: 18px; color: #1a2160; font-weight: bold; }
        .header p { font-size: 12px; color: #666; margin-top: 2px; }
        .info { display: flex; justify-content: space-between; margin-bottom: 16px; font-size: 11px; }
        .info-box { background: #f5f7ff; border: 1px solid #dde2f0; border-radius: 6px; padding: 8px 12px; }
        .info-box strong { display: block; color: #1a2160; margin-bottom: 2px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        thead th { background: #1a2160; color: white; padding: 8px 10px; text-align: left; font-size: 11px; }
        tbody td { padding: 7px 10px; border-bottom: 1px solid #eee; font-size: 11px; }
        tbody tr:nth-child(even) { background: #f9fafb; }
        tfoot td { padding: 8px 10px; font-weight: bold; background: #EFF6FF; color: #1D4ED8; font-size: 12px; }
        .badge { display: inline-block; padding: 2px 8px; border-radius: 10px; font-size: 10px; font-weight: bold; }
        .badge-sks { background: #EFF6FF; color: #1D4ED8; }
        .footer { text-align: right; font-size: 10px; color: #999; margin-top: 10px; }
        .ttd { margin-top: 30px; display: flex; justify-content: flex-end; }
        .ttd-box { text-align: center; font-size: 11px; }
        .ttd-box .line { margin-top: 50px; border-top: 1px solid #333; padding-top: 4px; width: 180px; }
    </style>
</head>
<body>

    <div class="header">
        <h1>KARTU RENCANA STUDI (KRS)</h1>
        <p>Sistem Informasi Akademik &mdash; Semester Genap 2025/2026</p>
    </div>

    <div class="info">
        <div class="info-box">
            <strong>Nama Mahasiswa</strong>
            {{ $mahasiswa->nama ?? '-' }}
        </div>
        <div class="info-box">
            <strong>NPM</strong>
            {{ $mahasiswa->npm ?? '-' }}
        </div>
        <div class="info-box">
            <strong>Total SKS</strong>
            {{ $totalSks }} SKS (maks. 24)
        </div>
        <div class="info-box">
            <strong>Jumlah MK</strong>
            {{ $krsList->count() }} Mata Kuliah
        </div>
    </div>

    <table>
        <thead>
            <tr>
                <th style="width:30px">No</th>
                <th>Kode MK</th>
                <th>Nama Mata Kuliah</th>
                <th>Dosen Pengampu</th>
                <th style="width:40px; text-align:center">SKS</th>
                <th>Hari</th>
                <th>Jam</th>
                <th style="width:50px; text-align:center">Kelas</th>
            </tr>
        </thead>
        <tbody>
            @forelse($krsList as $i => $krs)
            <tr>
                <td style="text-align:center">{{ $i + 1 }}</td>
                <td style="font-family: monospace">{{ $krs['kode_matakuliah'] }}</td>
                <td><strong>{{ $krs['nama_matakuliah'] }}</strong></td>
                <td>{{ $krs['dosen'] }}</td>
                <td style="text-align:center">
                    <span class="badge badge-sks">{{ $krs['sks'] }}</span>
                </td>
                <td>{{ $krs['hari'] }}</td>
                <td>{{ $krs['jam'] }}</td>
                <td style="text-align:center">{{ $krs['kelas'] }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="8" style="text-align:center; color:#999; padding:20px">Belum ada KRS</td>
            </tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr>
                <td colspan="4" style="text-align:right">Total SKS:</td>
                <td style="text-align:center">{{ $totalSks }}</td>
                <td colspan="3"></td>
            </tr>
        </tfoot>
    </table>

    <div class="ttd">
        <div class="ttd-box">
            <p>Mengetahui,</p>
            <div class="line">Dosen Pembimbing Akademik</div>
        </div>
    </div>

    <div class="footer">
        Dicetak pada: {{ now()->format('d F Y, H:i') }} WIB
    </div>

</body>
</html>