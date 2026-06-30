<?php
namespace App\Exports;

use App\Models\Jadwal;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class JadwalExport implements FromCollection, WithHeadings, WithStyles
{
    public function collection()
    {
        return Jadwal::with(['matakuliah', 'dosen'])->get()->map(function ($j) {
            return [
                'ID'   => $j->id,
                'Matakuliah' => $j->matakuliah ? $j->matakuliah->nama_matakuliah : '-',
                'Dosen'      => $j->dosen ? $j->dosen->nama : '-',
                'Kelas'      => $j->kelas,
                'Hari'       => $j->hari,
                'Jam'        => $j->jam,
            ];
        });
    }

    public function headings(): array
    {
        return ['ID', 'Matakuliah', 'Dosen', 'Kelas', 'Hari', 'Jam'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                  'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'DC2626']]],
        ];
    }
}
