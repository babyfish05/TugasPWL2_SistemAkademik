<?php

namespace App\Http\Controllers;

use App\Exports\MahasiswaExport;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
class DataMahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $mahasiswa = Mahasiswa::with('dosen')
            ->when($search, fn($q) => $q->where('nama', 'like', "%$search%")
                ->orWhere('npm', 'like', "%$search%"))
            ->paginate(10);
        return view('admin.mahasiswa.index', compact('mahasiswa', 'search'));
    }
    public function create()
    {
         $dosen = Dosen::all();
         return view('admin.mahasiswa.create', compact('dosen'));
    }

 public function store(Request $request)
{
    $request->validate([
        'npm'  => 'required|unique:mahasiswa,npm',
        'nama' => 'required|string|max:255',
        'nidn' => 'required|exists:dosen,nidn',
    ], [
        'npm.required' => 'NPM wajib diisi',
        'npm.unique'   => 'NPM sudah digunakan',

        'nama.required' => 'Nama wajib diisi',

        'nidn.required' => 'Dosen pembimbing wajib dipilih',
        'nidn.exists'   => 'Dosen yang dipilih tidak ditemukan',
    ]);

    Mahasiswa::create([
        'npm'  => $request->npm,
        'nama' => $request->nama,
        'nidn' => $request->nidn,
    ]);

    return redirect()
        ->route('admin.mahasiswa.index')
        ->with('success', 'Data mahasiswa berhasil ditambahkan');
}

  public function edit(Mahasiswa $mahasiswa)
{
    $dosen = Dosen::all();

    return view('admin.mahasiswa.edit', [
        'mahasiswa' => $mahasiswa,
        'dosen' => $dosen
    ]);
}

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
        $request->validate([
            'npm' => 'required',
            'nama' => 'required'
        ]);

        $mahasiswa->update($request->all());

        return redirect()
            ->route('admin.mahasiswa.index')
            ->with('success', 'Data berhasil diperbarui');
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
        $mahasiswa->delete();

        return redirect()
            ->route('admin.mahasiswa.index')
            ->with('success', 'Data berhasil dihapus');
    }
    
    public function exportExcel()
    {
        return Excel::download(new MahasiswaExport, 'mahasiswa_' . date('Ymd') . '.xlsx');
    }

    public function exportPdf()
    {
    $mahasiswa = Mahasiswa::with('dosen')->get();

    $pdf = Pdf::loadView(
        'admin.mahasiswa.pdf',
        compact('mahasiswa')
    )->setPaper('a4', 'landscape');

    return $pdf->download(
        'mahasiswa_' . date('Ymd') . '.pdf'
    );
    }
}