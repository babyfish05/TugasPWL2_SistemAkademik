<?php

namespace App\Http\Controllers;

use App\Models\Krs;
use App\Models\Mahasiswa;
use App\Models\MataKuliah;
use App\Models\Jadwal;
use App\Models\Dosen;
use App\Exports\KrsExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class KrsController extends Controller
{
    /**
     * Lihat daftar KRS milik mahasiswa yang login
     */
    public function index(Request $request)
    {
        $user      = Auth::user();
        $mahasiswa = Mahasiswa::where('npm', $user->npm)->first();

        if (!$mahasiswa) {
            return view('mahasiswa.krs', [
                'krsList'        => collect(),
                'mataKuliahList' => collect(),
                'totalSks'       => 0,
                'mahasiswa'      => null,
            ]);
        }

        // KRS milik mahasiswa ini
        $krsList = Krs::where('npm', $mahasiswa->npm)
            ->get()
            ->map(function ($krs) {
                $mk     = MataKuliah::where('kode_matakuliah', $krs->kode_matakuliah)->first();
                $jadwal = Jadwal::where('kode_matakuliah', $krs->kode_matakuliah)->first();
                $dosen  = $jadwal ? Dosen::where('nidn', $jadwal->nidn)->first() : null;

                return [
                    'id'              => $krs->id,
                    'kode_matakuliah' => $krs->kode_matakuliah,
                    'nama_matakuliah' => $mk->nama_matakuliah ?? '-',
                    'sks'             => $mk->sks ?? 0,
                    'dosen'           => $dosen->nama ?? '-',
                    'kelas'           => $jadwal->kelas ?? '-',
                    'hari'            => $jadwal->hari ?? '-',
                    'jam'             => $jadwal->jam ?? '-',
                ];
            });

        $totalSks = $krsList->sum('sks');

        // Mata kuliah yang belum diambil (untuk dropdown)
        $sudahAmbil     = $krsList->pluck('kode_matakuliah')->toArray();
        $mataKuliahList = MataKuliah::whereNotIn('kode_matakuliah', $sudahAmbil)->get();

        return view('mahasiswa.krs', compact('krsList', 'mataKuliahList', 'totalSks', 'mahasiswa'));
    }

    /**
     * Simpan KRS baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'kode_matakuliah' => 'required|exists:matakuliah,kode_matakuliah',
        ]);

        $user      = Auth::user();
        $mahasiswa = Mahasiswa::where('npm', $user->npm)->first();

        if (!$mahasiswa) {
            return back()->with('error', 'Data mahasiswa tidak ditemukan.');
        }

        // Cek sudah ambil matkul ini
        $sudah = Krs::where('npm', $mahasiswa->npm)
                    ->where('kode_matakuliah', $request->kode_matakuliah)
                    ->exists();

        if ($sudah) {
            return back()->with('error', 'Mata kuliah ini sudah ada di KRS kamu.');
        }

        // Cek batas 24 SKS
        $totalSks = Krs::where('npm', $mahasiswa->npm)
            ->join('matakuliah', 'krs.kode_matakuliah', '=', 'matakuliah.kode_matakuliah')
            ->sum('matakuliah.sks');

        $mk = MataKuliah::where('kode_matakuliah', $request->kode_matakuliah)->first();

        if (($totalSks + $mk->sks) > 24) {
            return back()->with('error', 'Total SKS melebihi batas maksimal 24 SKS.');
        }

        Krs::create([
            'npm'             => $mahasiswa->npm,
            'kode_matakuliah' => $request->kode_matakuliah,
        ]);

        return back()->with('success', 'Mata kuliah berhasil ditambahkan ke KRS.');
    }

    /**
     * Hapus KRS
     */
    public function destroy($id)
    {
        $user      = Auth::user();
        $mahasiswa = Mahasiswa::where('npm', $user->npm)->first();

        $krs = Krs::where('id', $id)
                   ->where('npm', $mahasiswa->npm ?? '')
                   ->firstOrFail();

        $krs->delete();

        return back()->with('success', 'Mata kuliah berhasil dihapus dari KRS.');
    }

    /**
     * Export Excel
     */
    public function exportExcel()
    {
        return Excel::download(new KrsExport, 'krs_' . date('Ymd') . '.xlsx');
    }

    /**
     * Export PDF
     */
    public function exportPdf()
    {
        $user      = Auth::user();
        $mahasiswa = Mahasiswa::where('npm', $user->npm)->first();

        $krsList = Krs::where('npm', $mahasiswa->npm ?? '')
            ->get()
            ->map(function ($krs) {
                $mk     = MataKuliah::where('kode_matakuliah', $krs->kode_matakuliah)->first();
                $jadwal = Jadwal::where('kode_matakuliah', $krs->kode_matakuliah)->first();
                $dosen  = $jadwal ? Dosen::where('nidn', $jadwal->nidn)->first() : null;
                return [
                    'kode_matakuliah' => $krs->kode_matakuliah,
                    'nama_matakuliah' => $mk->nama_matakuliah ?? '-',
                    'sks'             => $mk->sks ?? 0,
                    'dosen'           => $dosen->nama ?? '-',
                    'hari'            => $jadwal->hari ?? '-',
                    'jam'             => $jadwal->jam ?? '-',
                    'kelas'           => $jadwal->kelas ?? '-',
                ];
            });

        $totalSks = $krsList->sum('sks');

        $pdf = Pdf::loadView('mahasiswa.krs-pdf', compact('krsList', 'totalSks', 'mahasiswa'))
                  ->setPaper('a4', 'landscape');

        return $pdf->download('krs_' . ($mahasiswa->npm ?? 'mahasiswa') . '_' . date('Ymd') . '.pdf');
    }
}
