<x-app-layout>
<div class="py-4">
<div class="max-w-7xl mx-auto sm:px-6 lg:px-2">

    {{-- ── Welcome Card ── --}}
    <div class="rounded-2xl p-6 text-white shadow-lg mb-6 relative overflow-hidden"
         style="background: linear-gradient(135deg,#5B5FF7 0%,#7C6CFF 60%,#A78BFA 100%);">
        <div class="absolute -right-8 -top-8 w-40 h-40 rounded-full opacity-10 bg-white"></div>
        <div class="absolute right-20 -bottom-6 w-24 h-24 rounded-full opacity-10 bg-white"></div>
        <div class="relative">
            <p class="text-indigo-200 text-xs font-semibold uppercase tracking-widest mb-1">Portal Mahasiswa</p>
            <h2 class="text-2xl font-bold">
                Selamat datang, {{ $mahasiswa->nama ?? Auth::user()->name }} 👋
            </h2>
            <p class="mt-1 opacity-80 text-sm">
                @if($mahasiswa)
                    NPM: <strong>{{ $mahasiswa->npm }}</strong> &nbsp;·&nbsp;
                @endif
                Semester Genap 2025/2026 sedang berjalan. Pastikan KRS kamu sudah dikonfirmasi.
            </p>
            <a href="{{ route('mahasiswa.krs') }}"
               class="inline-block mt-4 bg-white text-indigo-600 px-5 py-2 rounded-lg font-semibold text-sm hover:bg-indigo-50 transition">
                Lihat KRS
            </a>
        </div>
    </div>

    {{-- ── Statistik ── --}}
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">

        {{-- SKS Diambil --}}
        <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <p class="text-gray-500 text-xs font-medium">SKS Diambil</p>
                <span class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center">
                    <i class="bi bi-journal-check text-indigo-600 text-sm"></i>
                </span>
            </div>
            <h3 class="text-3xl font-bold text-gray-900">{{ $totalSks }}</h3>
            <div class="mt-2">
                <div class="h-1.5 bg-gray-100 rounded-full">
                    <div class="h-1.5 bg-indigo-500 rounded-full"
                         style="width:{{ min(100,($totalSks/$maxSks)*100) }}%"></div>
                </div>
                <p class="text-gray-400 text-xs mt-1">dari maks. {{ $maxSks }} SKS</p>
            </div>
        </div>

        {{-- IPK --}}
        <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <p class="text-gray-500 text-xs font-medium">IPK</p>
                <span class="w-8 h-8 rounded-lg bg-green-50 flex items-center justify-center">
                    <i class="bi bi-star text-green-600 text-sm"></i>
                </span>
            </div>
            @if(!empty($ipk))
                <h3 class="text-3xl font-bold text-gray-900">{{ number_format($ipk,2) }}</h3>
                <p class="text-gray-400 text-xs mt-1">Semester lalu {{ number_format($ipkLalu??0,2) }}</p>
            @else
                <h3 class="text-3xl font-bold text-gray-300 mt-2">—</h3>
                <p class="text-gray-400 text-xs mt-1">Belum ada nilai</p>
            @endif
        </div>

        {{-- Kehadiran --}}
        <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <p class="text-gray-500 text-xs font-medium">Kehadiran</p>
                <span class="w-8 h-8 rounded-lg bg-yellow-50 flex items-center justify-center">
                    <i class="bi bi-person-check text-yellow-600 text-sm"></i>
                </span>
            </div>
            @if(!empty($kehadiran))
                <h3 class="text-3xl font-bold text-gray-900">{{ round($kehadiran) }}%</h3>
            @else
                <h3 class="text-3xl font-bold text-gray-300 mt-2">—</h3>
            @endif
            <p class="text-gray-400 text-xs mt-1">Rata-rata semua MK</p>
        </div>

        {{-- Mata Kuliah --}}
        <div class="bg-white p-5 rounded-xl border border-gray-100 shadow-sm">
            <div class="flex items-center justify-between mb-3">
                <p class="text-gray-500 text-xs font-medium">Mata Kuliah</p>
                <span class="w-8 h-8 rounded-lg bg-purple-50 flex items-center justify-center">
                    <i class="bi bi-book text-purple-600 text-sm"></i>
                </span>
            </div>
            <h3 class="text-3xl font-bold text-gray-900">{{ $mataKuliah->count() }}</h3>
            <p class="text-gray-400 text-xs mt-1">Semester ini</p>
        </div>

    </div>

    {{-- ── Mata Kuliah Semester Ini ── --}}
    <div class="mb-6">
        <div class="flex justify-between items-center mb-3">
            <h3 class="text-base font-semibold text-gray-900">Mata Kuliah Semester Ini</h3>
            <a href="{{ route('mahasiswa.krs') }}" class="text-indigo-600 text-sm hover:underline">Lihat Semua</a>
        </div>

        @php $warnaMk = ['#5B5FF7','#10B981','#F97316','#EF4444','#8B5CF6','#0EA5E9']; @endphp

        @if($mataKuliah->isEmpty())
            <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-8 text-center text-gray-400">
                <i class="bi bi-journal-x text-3xl block mb-2"></i>
                <p class="text-sm">Belum ada mata kuliah yang diambil.</p>
                <a href="{{ route('mahasiswa.krs') }}"
                   class="inline-block mt-3 text-indigo-600 text-sm font-medium hover:underline">
                    + Tambah KRS sekarang
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @foreach($mataKuliah as $i => $mk)
                    <div class="rounded-xl text-white  p-5 shadow-sm relative overflow-hidden"
                         style="background: {{ $warnaMk[$i % count($warnaMk)] }}">
                        <div class="absolute -right-4 -top-4 w-20 h-20 rounded-full bg-white opacity-10"></div>
                        <h4 class="font-semibold text-sm leading-tight">{{ $mk->nama_matakuliah ?? '-' }}</h4>
                        <p class="text-xs mt-1 opacity-80">{{ $mk->nama_dosen ?? '-' }}</p>
                        <div class="mt-3 flex items-center gap-2 text-xs font-medium opacity-90">
                            <span class="bg-white/20 px-2 py-0.5 rounded-full">{{ $mk->sks ?? 0 }} SKS</span>
                            @if($mk->kelas)
                                <span class="bg-white/20 px-2 py-0.5 rounded-full">Kelas {{ $mk->kelas }}</span>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>

    {{-- ── Jadwal Hari Ini ── --}}
    <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
        <div class="px-5 py-4 border-b border-gray-50 flex items-center justify-between">
            <h3 class="font-semibold text-gray-900 text-sm">Jadwal Hari Ini</h3>
            <span class="text-xs text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full">
                {{ \Carbon\Carbon::now()->locale('id')->isoFormat('dddd, D MMMM Y') }}
            </span>
        </div>

        @if($jadwalHariIni->isEmpty())
            <div class="p-10 text-center text-gray-400">
                <i class="bi bi-calendar-x text-3xl block mb-2"></i>
                <p class="text-sm">Tidak ada jadwal kuliah hari ini.</p>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead class="bg-gray-50 text-xs text-gray-400 uppercase tracking-wider">
                        <tr>
                            <th class="text-left px-5 py-3">Mata Kuliah</th>
                            <th class="text-left px-5 py-3">Dosen</th>
                            <th class="text-left px-5 py-3">Waktu</th>
                            <th class="text-left px-5 py-3">Kelas</th>
                            <th class="text-left px-5 py-3">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @foreach($jadwalHariIni as $jadwal)
                        <tr class="hover:bg-gray-50 transition">
                            <td class="px-5 py-3 font-medium text-gray-900">{{ $jadwal->nama_matakuliah ?? '-' }}</td>
                            <td class="px-5 py-3 text-gray-500 text-xs">{{ $jadwal->nama_dosen ?? '-' }}</td>
                            <td class="px-5 py-3 text-gray-700 text-xs">{{ $jadwal->jam_tampil ?? $jadwal->jam }}</td>
                            <td class="px-5 py-3">
                                <span class="text-xs px-2 py-0.5 rounded-full bg-gray-100 text-gray-600">
                                    Kls {{ $jadwal->kelas ?? '-' }}
                                </span>
                            </td>
                            <td class="px-5 py-3">
                                @php
                                    $badge = match($jadwal->status ?? '') {
                                        'Selesai'      => 'bg-green-100 text-green-700',
                                        'Berlangsung'  => 'bg-blue-100 text-blue-700',
                                        default        => 'bg-yellow-100 text-yellow-700',
                                    };
                                @endphp
                                <span class="{{ $badge }} px-2 py-0.5 rounded-full text-xs font-medium
                                    {{ ($jadwal->status??'') === 'Berlangsung' ? 'animate-pulse' : '' }}">
                                    {{ $jadwal->status ?? 'Akan Datang' }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

</div>
</div>
</x-app-layout>