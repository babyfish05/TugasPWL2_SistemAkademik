<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<title>Data Mata Kuliah</title>

<style>
    body{
        font-family: Arial, Helvetica, sans-serif;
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
        font-size:18px;
    }

    .header p{
        margin-top:5px;
        color:#666;
        font-size:10px;
    }

    table{
        width:100%;
        border-collapse:collapse;
    }

    thead th{
        background:#2563eb;
        color:white;
        padding:8px;
        text-align:left;
        border:1px solid #ddd;
    }

    tbody td{
        border:1px solid #ddd;
        padding:8px;
    }

    tbody tr:nth-child(even){
        background:#f8fafc;
    }

    .center{
        text-align:center;
    }

    .footer{
        margin-top:20px;
        text-align:right;
        font-size:10px;
        color:#666;
    }
</style>

</head>

<body>

<div class="header">
    <h2>DAFTAR MATA KULIAH</h2>
    <p>
        Sistem Informasi Akademik <br>
        Dicetak pada : {{ date('d-m-Y H:i:s') }}
    </p>
</div>

<table>

    <thead>

        <tr>
            <th width="8%">No</th>
            <th width="25%">Kode Mata Kuliah</th>
            <th>Nama Mata Kuliah</th>
            <th width="12%" class="center">SKS</th>
        </tr>

    </thead>

    <tbody>

        @foreach($matakuliah as $mk)

        <tr>

            <td class="center">
                {{ $loop->iteration }}
            </td>

            <td>
                {{ $mk->kode_matakuliah }}
            </td>

            <td>
                {{ $mk->nama_matakuliah }}
            </td>

            <td class="center">
                {{ $mk->sks }}
            </td>

        </tr>

        @endforeach

    </tbody>

</table>

<div class="footer">
    Total Mata Kuliah : {{ $matakuliah->count() }}
</div>

</body>
</html>