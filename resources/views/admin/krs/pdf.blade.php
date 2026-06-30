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
        border-bottom:2px solid #2563eb;
        padding-bottom:12px;
    }

    .header h2{
        margin:0;
        color:#1e3a8a;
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
        background:#2563eb;
        color:#fff;
        padding:8px;
        text-align:center;
    }

    tbody tr:nth-child(even){
        background:#eff6ff;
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
    <h2>DAFTAR KARTU RENCANA STUDI (KRS)</h2>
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
            <th>NPM</th>
            <th>Nama Mahasiswa</th>
            <th>Kode MK</th>
            <th>Mata Kuliah</th>
            <th>SKS</th>
        </tr>
    </thead>

    <tbody>

    @foreach($krsList as $i => $krs)

        <tr>

            <td align="center">
                {{ $i + 1 }}
            </td>

            <td align="center">
                {{ $krs->npm }}
            </td>

            <td>
                {{ $krs->mahasiswa->nama ?? '-' }}
            </td>

            <td align="center">
                {{ $krs->kode_matakuliah }}
            </td>

            <td>
                {{ $krs->matakuliah->nama_matakuliah ?? '-' }}
            </td>

            <td align="center">
                {{ $krs->matakuliah->sks ?? '-' }}
            </td>

        </tr>

    @endforeach

    </tbody>

</table>

<div class="footer">
    Total Data :
    {{ $krsList->count() }}
    &mdash;
    {{ date('d/m/Y H:i:s') }}
</div>

</body>
</html>