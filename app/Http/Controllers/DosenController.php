<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\DosenExport;

class DosenController extends Controller
{
    public function index()
{
    $dosen = Dosen::withCount('jadwal')
                ->paginate(10);

    return view('admin.dosen.index', compact('dosen'));
}

    public function create()
    {
        return view('admin.dosen.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nidn' => 'required|unique:dosen,nidn',
            'nama' => 'required',
        ]);

        Dosen::create([
            'nidn' => $request->nidn,
            'nama' => $request->nama,

        ]);

        return redirect()
            ->route('admin.dosen.index')
            ->with('success', 'Data dosen berhasil ditambahkan');
    }

    public function show(Dosen $dosen)
    {
        return view('admin.dosen.show', compact('dosen'));
    }

    public function edit(Dosen $dosen)
    {
        return view('admin.dosen.edit', compact('dosen'));
    }

    public function update(Request $request, Dosen $dosen)
    {
       $request->validate([
                'nidn' => 'required|unique:dosen,nidn,' . $dosen->nidn . ',nidn',
]);
        $dosen->update([
            'nidn' => $request->nidn,
            'nama' => $request->nama,
        ]);

        return redirect()
            ->route('admin.dosen.index')
            ->with('success', 'Data dosen berhasil diperbarui');
    }

    public function destroy(Dosen $dosen)
    {
        $dosen->delete();

        return redirect()
            ->route('admin.dosen.index')
            ->with('success', 'Data dosen berhasil dihapus');
    }

     public function exportExcel()
    {
        return Excel::download(new DosenExport, 'dosen_' . date('Ymd') . '.xlsx');
    }

    public function exportPdf()
    {
        $dosen = Dosen::all();

        $pdf = Pdf::loadView(
            'admin.dosen.pdf',
            compact('dosen')
        )->setPaper('a4', 'landscape');

        return $pdf->download(
            'dosen_' . date('Ymd') . '.pdf'
        );
    }
}


























