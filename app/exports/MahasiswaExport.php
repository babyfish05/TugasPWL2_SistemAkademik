<?php
namespace App\Exports;

use App\Models\Mahasiswa;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MahasiswaExport implements FromCollection, WithHeadings, WithStyles
{
    public function collection()
    {
        return Mahasiswa::with('dosen')->get()->map(function ($m) {
            return [
                'NPM'   => $m->npm,
                'NIDN'  => $m->nidn,
                'Nama'  => $m->nama,
            ];
        });
    }

    public function headings(): array
    {
        return ['NPM', 'NIDN', 'Nama Mahasiswa',];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                  'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '2563EB']]],
        ];
    }
}
