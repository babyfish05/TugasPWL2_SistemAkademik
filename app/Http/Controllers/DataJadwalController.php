<?php

namespace App\Http\Controllers;

use App\Models\Jadwal;
use App\Models\Matakuliah;
use App\Models\Dosen;
use App\Exports\JadwalExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class DataJadwalController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $jadwal = Jadwal::with(['matakuliah','dosen'])
            ->when($search, function ($query) use ($search) {
                $query->where('hari', 'like', "%{$search}%")
                      ->orWhere('kelas', 'like', "%{$search}%");
            })
            ->paginate(10);

        return view('admin.jadwal.index', compact('jadwal','search'));
    }

    public function create()
    {
        $matakuliah = Matakuliah::orderBy('nama_matakuliah')->get();
        $dosen = Dosen::orderBy('nama')->get();

        $haris = [
            'Senin',
            'Selasa',
            'Rabu',
            'Kamis',
            'Jumat',
            'Sabtu'
        ];

        return view('admin.jadwal.create', compact(
            'matakuliah',
            'dosen',
            'haris'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_matakuliah' => 'required|exists:matakuliah,kode_matakuliah',
            'nidn' => 'required|exists:dosen,nidn',
            'kelas' => 'required|max:1',
            'hari' => 'required',
            'jam' => 'required',
        ]);

        Jadwal::create($request->all());

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success','Data berhasil ditambahkan');
    }

    public function edit(Jadwal $jadwal)
    {
        $matakuliah = Matakuliah::all();
        $dosen = Dosen::all();

        $haris = [
            'Senin',
            'Selasa',
            'Rabu',
            'Kamis',
            'Jumat',
            'Sabtu'
        ];

        return view('admin.jadwal.edit', compact(
            'jadwal',
            'matakuliah',
            'dosen',
            'haris'
        ));
    }

    public function update(Request $request, Jadwal $jadwal)
    {
        $request->validate([
            'kode_matakuliah' => 'required|exists:matakuliah,kode_matakuliah',
            'nidn' => 'required|exists:dosen,nidn',
            'kelas' => 'required|max:1',
            'hari' => 'required',
            'jam' => 'required',
        ]);

        $jadwal->update($request->all());

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success','Data berhasil diubah');
    }

    public function destroy(Jadwal $jadwal)
    {
        $jadwal->delete();

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success','Data berhasil dihapus');
    }

    public function exportExcel()
    {
        return Excel::download(
            new JadwalExport,
            'jadwal.xlsx'
        );
    }

    public function exportPdf()
    {
        $jadwal = Jadwal::with(['matakuliah','dosen'])->get();

        $pdf = Pdf::loadView(
            'admin.jadwal.pdf',
            compact('jadwal')
        );

        return $pdf->download('jadwal.pdf');
    }
}