<?php

namespace App\Http\Controllers;

use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\Matakuliah;
use App\Exports\KrsExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class DataKrsController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;

        $krsList = Krs::with(['mahasiswa', 'matakuliah'])
            ->when($search, function ($query) use ($search) {
                $query->where('npm', 'like', "%{$search}%")
                    ->orWhere('kode_matakuliah', 'like', "%{$search}%");
            })
            ->paginate(10);

        return view('admin.krs.index', compact('krsList', 'search'));
    }

    public function create()
    {
        $mahasiswa = Mahasiswa::orderBy('nama')->get();
        $matakuliah = Matakuliah::orderBy('nama_matakuliah')->get();

        return view('admin.krs.create', compact(
            'mahasiswa',
            'matakuliah'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'npm' => 'required|exists:mahasiswa,npm',
            'kode_matakuliah' => 'required|exists:matakuliah,kode_matakuliah',
        ]);

        $cek = Krs::where('npm', $request->npm)
            ->where('kode_matakuliah', $request->kode_matakuliah)
            ->exists();

        if ($cek) {
            return back()
                ->withInput()
                ->withErrors([
                    'kode_matakuliah' => 'Mahasiswa sudah mengambil mata kuliah tersebut.'
                ]);
        }

        Krs::create([
            'npm' => $request->npm,
            'kode_matakuliah' => $request->kode_matakuliah,
        ]);

        return redirect()
            ->route('admin.krs.index')
            ->with('success', 'Data KRS berhasil ditambahkan.');
    }

      public function edit(Krs $krs)
{
    $mahasiswa = Mahasiswa::orderBy('nama')->get();
    $matakuliah = Matakuliah::orderBy('nama_matakuliah')->get();

    return view('admin.krs.edit', compact(
        'krs',
        'mahasiswa',
        'matakuliah'
    ));
}

public function update(Request $request, Krs $krs)
{
    $request->validate([
        'npm' => 'required|exists:mahasiswa,npm',
        'kode_matakuliah' => 'required|exists:matakuliah,kode_matakuliah',
    ]);

    $cek = Krs::where('npm', $request->npm)
        ->where('kode_matakuliah', $request->kode_matakuliah)
        ->where('id', '!=', $krs->id)
        ->exists();

    if ($cek) {
        return back()
            ->withInput()
            ->withErrors([
                'kode_matakuliah' => 'Mahasiswa sudah mengambil mata kuliah tersebut.'
            ]);
    }

    $krs->update([
        'npm' => $request->npm,
        'kode_matakuliah' => $request->kode_matakuliah,
    ]);

    return redirect()
        ->route('admin.krs.index')
        ->with('success', 'Data KRS berhasil diperbarui.');
}
    public function destroy(Krs $krs)
    {
        $krs->delete();

        return redirect()
            ->route('admin.krs.index')
            ->with('success', 'Data KRS berhasil dihapus.');
    }

    //==========================
    // EXPORT EXCEL
    //==========================

    public function exportExcel()
    {
        return Excel::download(
            new KrsExport,
            'krs_' . date('Ymd') . '.xlsx'
        );
    }

    //==========================
    // EXPORT PDF
    //==========================

    public function exportPdf()
{
    $krsList = Krs::with(['mahasiswa', 'matakuliah'])->get();

    $pdf = Pdf::loadView(
        'admin.krs.pdf',
        compact('krsList')
    )->setPaper('a4', 'portrait');

    return $pdf->download(
        'krs_' . date('Ymd') . '.pdf'
    );
}
}