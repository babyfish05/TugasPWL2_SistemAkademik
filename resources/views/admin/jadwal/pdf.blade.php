<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<style>
    body{
        font-family: Arial, sans-serif;
        font-size:11px;
        color:#333;
    }

    .header{
        text-align:center;
        margin-bottom:20px;
        border-bottom:2px solid #059669;
        padding-bottom:12px;
    }

    .header h2{
        margin:0;
        color:#064e3b;
        font-size:16px;
    }

    .header p{
        margin:4px 0 0;
        color:#666;
        font-size:10px;
    }

    table{
        width:100%;
        border-collapse:collapse;
    }

    thead th{
        background:#059669;
        color:#fff;
        padding:8px;
        text-align:center;
    }

    tbody tr:nth-child(even){
        background:#f0fdf4;
    }

    tbody td{
        padding:7px;
        border-bottom:1px solid #ddd;
    }

    .footer{
        margin-top:20px;
        font-size:10px;
        color:#777;
        text-align:right;
    }
</style>
</head>

<body>

<div class="header">
    <h2>DAFTAR JADWAL KULIAH</h2>
    <p>
        Sistem Informasi Akademik
        &mdash;
        Dicetak : {{ date('d/m/Y H:i') }}
    </p>
</div>

<table>

    <thead>

        <tr>
            <th>No</th>
            <th>Kode MK</th>
            <th>Mata Kuliah</th>
            <th>Dosen</th>
            <th>Kelas</th>
            <th>Hari</th>
            <th>Jam</th>
        </tr>

    </thead>

    <tbody>

    @foreach($jadwal as $i => $j)

        <tr>

            <td align="center">
                {{ $i+1 }}
            </td>

            <td align="center">
                {{ $j->kode_matakuliah }}
            </td>

            <td>
                {{ $j->matakuliah->nama_matakuliah }}
            </td>

            <td>
                {{ $j->dosen->nama }}
            </td>

            <td align="center">
                {{ $j->kelas }}
            </td>

            <td align="center">
                {{ $j->hari }}
            </td>

            <td align="center">
                {{ $j->jam }}
            </td>

        </tr>

    @endforeach

    </tbody>

</table>

<div class="footer">
    Total Jadwal :
    {{ $jadwal->count() }}
    &mdash;
    {{ date('d/m/Y H:i:s') }}
</div>

</body>
</html>