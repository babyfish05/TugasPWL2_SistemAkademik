<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\MataKuliah;
use App\Models\Jadwal;
use App\Models\Krs;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->hasRole('admin')) {
            return $this->adminDashboard();
        }

        if ($user->hasRole('dosen')) {
            return view('dosen.dashboard');
        }

        if ($user->hasRole('mahasiswa')) {
            return redirect()->route('mahasiswa.dashboard');
        }

        abort(403);
    }

    public function adminDashboard()
    {
        $totalMahasiswa  = Mahasiswa::count();
        $totalDosen      = Dosen::count();
        $totalMataKuliah = MataKuliah::count();
        $totalKRS        = Krs::count();
        $totalUsers      = User::count();
        $totalRoles      = Role::count();

        $hariIni       = Carbon::now()->locale('id')->isoFormat('dddd');
        $hariIniEn     = Carbon::now()->format('l');

        $jadwalHariIni = Jadwal::whereRaw("LOWER(hari) = ?", [strtolower($hariIni)])
                            ->orWhereRaw("LOWER(hari) = ?", [strtolower($hariIniEn)])
                            ->count();

        $totalKelas = Jadwal::distinct('kelas')->count('kelas');

        $npmSudahIsi  = Krs::distinct('npm')->pluck('npm');
        $krsConfirmed = $npmSudahIsi->count();
        $krsPending   = 0;
        $krsNone      = max(0, $totalMahasiswa - $krsConfirmed);

        $mahasiswaTerbaru = Mahasiswa::latest()->take(6)->get()->map(function ($mhs) use ($npmSudahIsi) {
            return [
                'npm'  => $mhs->npm,
                'nama' => $mhs->nama,
                'krs'  => $npmSudahIsi->contains($mhs->npm) ? 'confirmed' : 'none',
            ];
        })->toArray();

        $colors = ['#5B5FF7', '#10B981', '#F97316', '#0EA5E9', '#8B5CF6'];

        $jadwalQuery = Jadwal::whereRaw("LOWER(hari) = ?", [strtolower($hariIni)])
            ->orWhereRaw("LOWER(hari) = ?", [strtolower($hariIniEn)])
            ->take(5)->get();

        if ($jadwalQuery->isEmpty()) {
            $jadwalQuery = Jadwal::take(5)->get();
        }

        $jadwalHariIniList = $jadwalQuery->map(function ($j, $i) use ($colors) {
            $mk    = MataKuliah::where('kode_matakuliah', $j->kode_matakuliah)->first();
            $dosen = Dosen::where('nidn', $j->nidn)->first();
            return [
                'mk'     => $mk->nama_matakuliah ?? '-',
                'dosen'  => $dosen->nama ?? '-',
                'kelas'  => $j->kelas ?? '-',
                'jam'    => $j->jam ?? '-',
                'ruang'  => '-',
                'status' => 'akan_datang',
                'color'  => $colors[$i % count($colors)],
            ];
        })->toArray();

        $dosenAktif = Dosen::latest()->take(5)->get()->map(function ($d, $i) use ($colors) {
            $mk = Jadwal::where('nidn', $d->nidn)
                ->join('matakuliah', 'jadwal.kode_matakuliah', '=', 'matakuliah.kode_matakuliah')
                ->value('matakuliah.nama_matakuliah');
            return [
                'nidn'  => $d->nidn,
                'nama'  => $d->nama,
                'mk'    => $mk ?? '-',
                'color' => $colors[$i % count($colors)],
            ];
        })->toArray();

        $mataKuliahList = MataKuliah::take(5)->get()->map(function ($mk, $i) use ($colors) {
            $jumlahKelas = Jadwal::where('kode_matakuliah', $mk->kode_matakuliah)
                ->distinct('kelas')->count('kelas');
            return [
                'kode'  => $mk->kode_matakuliah,
                'nama'  => $mk->nama_matakuliah,
                'sks'   => $mk->sks,
                'kelas' => $jumlahKelas,
                'color' => $colors[$i % count($colors)],
            ];
        })->toArray();

        return view('admin.dashboard', compact(
            'totalMahasiswa', 'totalDosen', 'totalMataKuliah', 'totalKRS',
            'totalUsers', 'totalRoles', 'jadwalHariIni', 'totalKelas',
            'krsConfirmed', 'krsPending', 'krsNone', 'mahasiswaTerbaru',
            'jadwalHariIniList', 'dosenAktif', 'mataKuliahList'
        ));
    }
}
