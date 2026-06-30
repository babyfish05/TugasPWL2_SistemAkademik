<?php

namespace App\Http\Controllers;

use App\Models\Matakuliah;
use App\Exports\MatakuliahExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class MataKuliahController extends Controller
{
    // ==========================
    // INDEX
    // ==========================
   public function index(Request $request)
{
    $search = $request->input('search');

    $matakuliah = Matakuliah::query()
        ->when($search, function ($query) use ($search) {
            $query->where('kode_matakuliah', 'LIKE', "%{$search}%")
                  ->orWhere('nama_matakuliah', 'LIKE', "%{$search}%");
        })
        ->orderBy('kode_matakuliah', 'asc')
        ->paginate(10)
        ->withQueryString();

    return view('admin.matakuliah.index', [
        'matakuliah' => $matakuliah,
        'search' => $search,
    ]);
}

    // ==========================
    // CREATE
    // ==========================
    public function create()
    {
        return view('admin.matakuliah.create');
    }

    // ==========================
    // STORE
    // ==========================
    public function store(Request $request)
    {
        $request->validate([
            'kode_matakuliah' => 'required|max:8|unique:matakuliah,kode_matakuliah',
            'nama_matakuliah' => 'required|max:50',
            'sks'             => 'required|integer|min:1|max:6',
        ]);

        Matakuliah::create([
            'kode_matakuliah' => $request->kode_matakuliah,
            'nama_matakuliah' => $request->nama_matakuliah,
            'sks'             => $request->sks,
        ]);

        return redirect()
            ->route('admin.matakuliah.index')
            ->with('success', 'Data mata kuliah berhasil ditambahkan.');
    }

    // ==========================
    // EDIT
    // ==========================
    public function edit(Matakuliah $matakuliah)
    {
        return view('admin.matakuliah.edit', compact('matakuliah'));
    }

    // ==========================
    // UPDATE
    // ==========================
    public function update(Request $request, Matakuliah $matakuliah)
    {
        $request->validate([
            'kode_matakuliah' => 'required|max:8|unique:matakuliah,kode_matakuliah,' . $matakuliah->kode_matakuliah . ',kode_matakuliah',
            'nama_matakuliah' => 'required|max:50',
            'sks'             => 'required|integer|min:1|max:6',
        ]);

        $matakuliah->update([
            'kode_matakuliah' => $request->kode_matakuliah,
            'nama_matakuliah' => $request->nama_matakuliah,
            'sks'             => $request->sks,
        ]);

        return redirect()
            ->route('admin.matakuliah.index')
            ->with('success', 'Data mata kuliah berhasil diperbarui.');
    }

    // ==========================
    // DELETE
    // ==========================
    public function destroy(Matakuliah $matakuliah)
    {
        $matakuliah->delete();

        return redirect()
            ->route('admin.matakuliah.index')
            ->with('success', 'Data mata kuliah berhasil dihapus.');
    }

    // ==========================
    // EXPORT EXCEL
    // ==========================
    public function exportExcel()
    {
        return Excel::download(
            new MatakuliahExport,
            'matakuliah_' . date('Ymd') . '.xlsx'
        );
    }

    // ==========================
    // EXPORT PDF
    // ==========================
    public function exportPdf()
    {
        $matakuliah = Matakuliah::all();

        $pdf = Pdf::loadView(
            'admin.matakuliah.pdf',
            compact('matakuliah')
        )->setPaper('a4', 'portrait');

        return $pdf->download(
            'matakuliah_' . date('Ymd') . '.pdf'
        );
    }
}