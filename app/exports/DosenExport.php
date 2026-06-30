<?php
namespace App\Exports;

use App\Models\Dosen;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class DosenExport implements FromCollection, WithHeadings, WithStyles
{
    public function collection()
    {
        return Dosen::all()->map(function ($d) {
            return [
                'NIDN'  => $d->nidn,
                'Nama'  => $d->nama,
                'Created' => $d->created_at,
            ];
        });
    }

    public function headings(): array
    {
        return ['NIDN', 'Nama Dosen', 'Tanggal Dibuat'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                  'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '059669']]],
        ];
    }
}
