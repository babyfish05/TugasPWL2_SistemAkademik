<?php
namespace App\Http\Controllers;

use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Exports\MahasiswaExport;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class MahasiswaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->search;
        $mahasiswa = Mahasiswa::with('dosen')
            ->when($search, fn($q) => $q->where('nama', 'like', "%$search%")
                ->orWhere('npm', 'like', "%$search%"))
            ->paginate(10);
        return view('mahasiswa.index', compact('mahasiswa', 'search'));
    }

    public function create()
    {
       
    }

    public function store(Request $request)
    {
       
    }

    public function edit(Mahasiswa $mahasiswa)
    {
       
    }

    public function update(Request $request, Mahasiswa $mahasiswa)
    {
       
    }

    public function destroy(Mahasiswa $mahasiswa)
    {
       
    }
}