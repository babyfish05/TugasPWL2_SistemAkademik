<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class MahasiswaDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Cari mahasiswa by npm dari users (sudah ada kolom npm di tabel users)
        $mahasiswa = $user->npm
            ? DB::table('mahasiswa')->where('npm', $user->npm)->first()
            : null;

        $npm    = $mahasiswa->npm ?? null;
        $maxSks = 24;

        // Total SKS yang diambil
        $totalSks = $npm ? DB::table('krs')
            ->join('matakuliah', 'krs.kode_matakuliah', '=', 'matakuliah.kode_matakuliah')
            ->where('krs.npm', $npm)
            ->sum('matakuliah.sks') : 0;

        // Mata kuliah yang diambil (via KRS)
        $mataKuliah = $npm ? DB::table('krs')
            ->join('matakuliah', 'krs.kode_matakuliah', '=', 'matakuliah.kode_matakuliah')
            ->leftJoin('jadwal', 'jadwal.kode_matakuliah', '=', 'krs.kode_matakuliah')
            ->leftJoin('dosen',  'dosen.nidn', '=', 'jadwal.nidn')
            ->where('krs.npm', $npm)
            ->select(
                'matakuliah.kode_matakuliah',
                'matakuliah.nama_matakuliah',
                'matakuliah.sks',
                'dosen.nama as nama_dosen',
                'jadwal.kelas'
            )
            ->distinct()
            ->get() : collect();

        // Jadwal hari ini
        $hariIni       = Carbon::now()->locale('id')->isoFormat('dddd'); // Senin, Selasa, dst
        $hariIniEn     = Carbon::now()->format('l');                     // Monday, Tuesday, dst
        $jadwalHariIni = collect();

        if ($npm) {
            $jadwalHariIni = DB::table('jadwal')
                ->join('matakuliah', 'jadwal.kode_matakuliah', '=', 'matakuliah.kode_matakuliah')
                ->join('dosen',      'dosen.nidn', '=', 'jadwal.nidn')
                ->join('krs', function ($join) use ($npm) {
                    $join->on('krs.kode_matakuliah', '=', 'jadwal.kode_matakuliah')
                         ->where('krs.npm', $npm);
                })
                ->where(function ($q) use ($hariIni, $hariIniEn) {
                    $q->whereRaw("LOWER(jadwal.hari) = ?", [strtolower($hariIni)])
                      ->orWhereRaw("LOWER(jadwal.hari) = ?", [strtolower($hariIniEn)]);
                })
                ->select(
                    'matakuliah.nama_matakuliah',
                    'dosen.nama as nama_dosen',
                    'jadwal.jam',
                    'jadwal.kelas'
                )
                ->orderBy('jadwal.jam')
                ->get()
                ->map(function ($row) {
                    $now = Carbon::now();
                    try {
                        // Format jam bisa: "07:30:00", "07.30-09.10", "07:30"
                        $jamRaw = $row->jam;

                        // Jika format time HH:MM:SS (dari kolom time MySQL)
                        if (preg_match('/^\d{2}:\d{2}(:\d{2})?$/', $jamRaw)) {
                            $jamMulai   = Carbon::createFromFormat('H:i', substr($jamRaw, 0, 5));
                            $jamSelesai = $jamMulai->copy()->addMinutes(100);
                        }
                        // Jika format "07.30-09.10" atau "07:30-09:10"
                        elseif (str_contains($jamRaw, '-')) {
                            [$start, $end] = explode('-', $jamRaw);
                            $start = str_replace('.', ':', trim($start));
                            $end   = str_replace('.', ':', trim($end));
                            $jamMulai   = Carbon::createFromFormat('H:i', substr($start, 0, 5));
                            $jamSelesai = Carbon::createFromFormat('H:i', substr($end, 0, 5));
                        } else {
                            $jamMulai   = Carbon::createFromFormat('H:i', substr($jamRaw, 0, 5));
                            $jamSelesai = $jamMulai->copy()->addMinutes(100);
                        }

                        if ($now->gt($jamSelesai)) {
                            $row->status = 'Selesai';
                        } elseif ($now->between($jamMulai, $jamSelesai)) {
                            $row->status = 'Berlangsung';
                        } else {
                            $row->status = 'Akan Datang';
                        }

                        // Format jam untuk tampilan
                        $row->jam_tampil = $jamMulai->format('H:i');

                    } catch (\Exception $e) {
                        $row->status     = 'Akan Datang';
                        $row->jam_tampil = $row->jam;
                    }

                    return $row;
                });
        }

        // Kolom ipk, kehadiran, tugas belum ada di DB — set null
        $ipk          = null;
        $ipkLalu      = null;
        $kehadiran    = null;
        $tugasPending = null;

        return view('mahasiswa.dashboard', compact(
            'mahasiswa',
            'totalSks',
            'maxSks',
            'mataKuliah',
            'jadwalHariIni',
            'ipk',
            'ipkLalu',
            'kehadiran',
            'tugasPending'
        ));
    }
}