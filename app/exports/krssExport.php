<?php
namespace App\Exports;

use App\Models\Krs;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class krssExport implements FromCollection, WithHeadings, WithStyles
{
    public function collection()
    {
        return Krs::with(['mahasiswa', 'matakuliah'])->get()->map(function ($k) {
            return [
                'ID'   => $k->id,
                'NPM'  => $k->npm,
                'Kode MK'   => $k->kode_matakuliah,
            ];
        });
    }

    public function headings(): array
    {
        return ['ID', 'NPM', 'Kode MK'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                  'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => 'D97706']]],
        ];
    }
}
