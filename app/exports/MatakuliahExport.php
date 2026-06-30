<?php
namespace App\Exports;

use App\Models\Matakuliah;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class MatakuliahExport implements FromCollection, WithHeadings, WithStyles
{
    public function collection()
    {
        return Matakuliah::all()->map(function ($mk) {
            return [
                'Kode' => $mk->kode_matakuliah,
                'Nama' => $mk->nama_matakuliah,
                'SKS'  => $mk->sks,
                'Created' => $mk->created_at,
            ];
        });
    }

    public function headings(): array
    {
        return ['Kode Matakuliah', 'Nama Matakuliah', 'SKS', 'Tanggal Dibuat'];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
                  'fill' => ['fillType' => 'solid', 'startColor' => ['rgb' => '7C3AED']]],
        ];
    }
}
