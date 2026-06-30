<x-app-layout>
    <div class="py-4">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-2">

            {{-- WELCOME CARD --}}
            <div class="rounded-2xl p-6 text-white shadow-lg mb-6 relative overflow-hidden"
                style="background: linear-gradient(135deg, #0F172A 0%, #1E3A5F 60%, #1D4ED8 100%);">
                <div class="absolute -right-10 -top-10 w-48 h-48 rounded-full opacity-10" style="background:#60A5FA"></div>
                <div class="absolute right-24 -bottom-8 w-32 h-32 rounded-full opacity-10" style="background:#93C5FD"></div>
                <div class="relative flex items-center justify-between flex-wrap gap-4">
                    <div>
                        <p class="text-blue-300 text-xs font-semibold uppercase tracking-widest mb-1">Panel Administrator</p>
                        <h2 class="text-2xl font-bold">Selamat datang, {{ Auth::user()->name }}</h2>
                        <p class="mt-1 text-blue-200 text-sm">Sistem Informasi Akademik &mdash; Semester Genap 2025/2026</p>
                    </div>
                    <div class="flex gap-3">
                        <a href="{{ route('admin.krs.index') }}"
                           class="bg-white text-blue-800 px-4 py-2 rounded-lg font-semibold text-sm hover:bg-blue-50 transition">
                            Kelola KRS
                        </a>
                        <a href="#"
                           class="bg-white/15 border border-white/30 text-white px-4 py-2 rounded-lg font-semibold text-sm hover:bg-white/25 transition">
                            Laporan
                        </a>
                    </div>
                </div>
            </div>

            {{-- STATISTIK UTAMA --}}
            @php
            $stats = [
                ['label'=>'Total Mahasiswa', 'value'=>$totalMahasiswa,  'sub'=>'Aktif terdaftar',     'icon'=>'bi-people-fill',      'bg'=>'#EFF6FF','color'=>'#1D4ED8','route'=>route('admin.mahasiswa.index')],
                ['label'=>'Total Dosen',     'value'=>$totalDosen,      'sub'=>'Pengajar aktif',      'icon'=>'bi-person-workspace', 'bg'=>'#F0FDF4','color'=>'#15803D','route'=>route('admin.dosen.index')],
                ['label'=>'Mata Kuliah',     'value'=>$totalMataKuliah, 'sub'=>'Semester ini',        'icon'=>'bi-journal-bookmark', 'bg'=>'#FFF7ED','color'=>'#C2410C','route'=>route('admin.matakuliah.index')],
                ['label'=>'Total KRS',       'value'=>$totalKRS,        'sub'=>'KRS diajukan',        'icon'=>'bi-card-checklist',   'bg'=>'#FAF5FF','color'=>'#7C3AED','route'=>route('admin.krs.index')],
                ['label'=>'Jadwal Hari Ini', 'value'=>$jadwalHariIni,   'sub'=>'Sesi berlangsung',    'icon'=>'bi-calendar-event',   'bg'=>'#FFF1F2','color'=>'#BE123C','route'=>route('admin.jadwal.index')],
                ['label'=>'Kelas/Rombongan', 'value'=>$totalKelas,      'sub'=>'Aktif semester ini',  'icon'=>'bi-diagram-3',        'bg'=>'#ECFDF5','color'=>'#059669','route'=>route('admin.jadwal.index')],
                ['label'=>'Roles Sistem',    'value'=>$totalRoles,      'sub'=>'Admin, Dosen, Mhs',   'icon'=>'bi-shield-check',     'bg'=>'#F0F9FF','color'=>'#0369A1','route'=>'#'],
                ['label'=>'Pengguna Aktif',  'value'=>$totalUsers,      'sub'=>'Terdaftar di sistem', 'icon'=>'bi-person-circle',    'bg'=>'#FDF4FF','color'=>'#A21CAF','route'=>'#'],
            ];
            @endphp

            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                @foreach($stats as $s)
                <a href="{{ $s['route'] }}"
                   class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 hover:shadow-md transition block">
                    <div class="flex items-center justify-between mb-3">
                        <p class="text-gray-500 text-xs font-medium">{{ $s['label'] }}</p>
                        <span class="w-9 h-9 rounded-xl flex items-center justify-center"
                              style="background:{{ $s['bg'] }}; color:{{ $s['color'] }}">
                            <i class="bi {{ $s['icon'] }} text-base"></i>
                        </span>
                    </div>
                    <h3 class="text-3xl font-bold text-gray-900">{{ $s['value'] }}</h3>
                    <p class="text-gray-400 text-xs mt-1">{{ $s['sub'] }}</p>
                </a>
                @endforeach
            </div>

            {{-- ROW: TABEL MAHASISWA + REKAP KRS --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

                {{-- Mahasiswa Terbaru --}}
                <div class="lg:col-span-2 bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-50">
                        <h3 class="font-semibold text-gray-900 text-sm">Mahasiswa Terdaftar</h3>
                        <a href="{{ route('admin.mahasiswa.index') }}" class="text-xs text-blue-600 hover:underline">Lihat Semua</a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 text-xs text-gray-400 uppercase tracking-wider">
                                <tr>
                                    <th class="text-left px-5 py-3">NPM</th>
                                    <th class="text-left px-5 py-3">Nama</th>
                                    <th class="text-left px-5 py-3">Status KRS</th>
                                    <th class="text-left px-5 py-3">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @forelse($mahasiswaTerbaru as $mhs)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-5 py-3 font-mono text-gray-500 text-xs">{{ $mhs['npm'] }}</td>
                                    <td class="px-5 py-3 font-medium text-gray-900">{{ $mhs['nama'] }}</td>
                                    <td class="px-5 py-3">
                                        @if($mhs['krs'] === 'confirmed')
                                            <span class="text-xs px-2 py-0.5 rounded-full bg-green-100 text-green-700 font-medium">Sudah Isi</span>
                                        @else
                                            <span class="text-xs px-2 py-0.5 rounded-full bg-gray-100 text-gray-500 font-medium">Belum Isi</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3">
                                        <div class="flex gap-1">
                                            <a href="{{ route('admin.mahasiswa.index') }}"
                                               class="text-xs px-2 py-1 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition">Detail</a>
                                            <a href="{{ route('admin.krs.index') }}"
                                               class="text-xs px-2 py-1 rounded-lg bg-gray-100 text-gray-600 hover:bg-gray-200 transition">KRS</a>
                                        </div>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="px-5 py-8 text-center text-gray-400 text-sm">
                                        <i class="bi bi-inbox text-2xl block mb-1"></i>
                                        Belum ada data mahasiswa
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Rekap KRS --}}
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                    <h3 class="font-semibold text-gray-900 text-sm mb-4">Rekap KRS Semester Ini</h3>
                    @php
                    $krsStats = [
                        ['label'=>'Sudah Isi',  'val'=>$krsConfirmed, 'total'=>max(1,$totalMahasiswa), 'color'=>'#16A34A','bg'=>'#DCFCE7'],
                        ['label'=>'Belum Isi',  'val'=>$krsNone,      'total'=>max(1,$totalMahasiswa), 'color'=>'#9CA3AF','bg'=>'#F3F4F6'],
                    ];
                    @endphp
                    <div class="space-y-4">
                        @foreach($krsStats as $ks)
                        @php $pct = round(($ks['val'] / $ks['total']) * 100) @endphp
                        <div>
                            <div class="flex justify-between items-center mb-1">
                                <span class="text-sm text-gray-700 font-medium">{{ $ks['label'] }}</span>
                                <span class="text-sm font-bold text-gray-900">{{ $ks['val'] }}
                                    <span class="text-xs text-gray-400 font-normal">/ {{ $ks['total'] }}</span>
                                </span>
                            </div>
                            <div class="h-2 rounded-full" style="background:{{ $ks['bg'] }}">
                                <div class="h-2 rounded-full transition-all" style="width:{{ $pct }}%; background:{{ $ks['color'] }}"></div>
                            </div>
                            <p class="text-xs text-gray-400 mt-0.5">{{ $pct }}% dari total mahasiswa</p>
                        </div>
                        @endforeach
                    </div>

                    <div class="mt-6 pt-4 border-t border-gray-50">
                        <p class="text-xs text-gray-500 mb-3 font-medium uppercase tracking-wider">Aksi Cepat</p>
                        <div class="space-y-2">
                            <a href="{{ route('admin.krs.index') }}"
                               class="flex items-center gap-2 text-sm text-blue-700 hover:text-blue-900 transition">
                                <span class="w-7 h-7 rounded-lg bg-blue-50 flex items-center justify-center"><i class="bi bi-check2-circle text-xs"></i></span>
                                Kelola KRS
                            </a>
                            <a href="{{ route('admin.mahasiswa.index') }}"
                               class="flex items-center gap-2 text-sm text-gray-700 hover:text-gray-900 transition">
                                <span class="w-7 h-7 rounded-lg bg-gray-100 flex items-center justify-center"><i class="bi bi-people text-xs"></i></span>
                                Lihat Semua Mahasiswa
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            {{-- ROW: JADWAL + DOSEN --}}
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

                {{-- Jadwal Hari Ini --}}
                <div class="lg:col-span-2 bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-50">
                        <h3 class="font-semibold text-gray-900 text-sm">Jadwal Kuliah Hari Ini</h3>
                        <span class="text-xs text-gray-400 bg-gray-100 px-2 py-0.5 rounded-full">
                            {{ now()->translatedFormat('l, d F Y') }}
                        </span>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50 text-xs text-gray-400 uppercase tracking-wider">
                                <tr>
                                    <th class="text-left px-5 py-3">Mata Kuliah</th>
                                    <th class="text-left px-5 py-3">Dosen</th>
                                    <th class="text-left px-5 py-3">Kelas</th>
                                    <th class="text-left px-5 py-3">Jam</th>
                                    <th class="text-left px-5 py-3">Status</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @forelse($jadwalHariIniList as $j)
                                <tr class="hover:bg-gray-50 transition">
                                    <td class="px-5 py-3">
                                        <div class="flex items-center gap-2">
                                            <span class="w-2 h-2 rounded-full flex-shrink-0" style="background:{{ $j['color'] }}"></span>
                                            <span class="font-medium text-gray-900 text-xs">{{ $j['mk'] }}</span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-3 text-gray-500 text-xs">{{ $j['dosen'] }}</td>
                                    <td class="px-5 py-3">
                                        <span class="text-xs px-2 py-0.5 rounded-full bg-gray-100 text-gray-600">Kls {{ $j['kelas'] }}</span>
                                    </td>
                                    <td class="px-5 py-3 text-gray-700 text-xs whitespace-nowrap">{{ $j['jam'] }}</td>
                                    <td class="px-5 py-3">
                                        <span class="text-xs px-2 py-0.5 rounded-full bg-yellow-100 text-yellow-700">Akan Datang</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="px-5 py-8 text-center text-gray-400 text-sm">
                                        <i class="bi bi-calendar-x text-2xl block mb-1"></i>
                                        Tidak ada jadwal hari ini
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div class="px-5 py-3 border-t border-gray-50 text-right">
                        <a href="{{ route('admin.jadwal.index') }}" class="text-xs text-blue-600 hover:underline">Lihat Semua Jadwal →</a>
                    </div>
                </div>

                {{-- Dosen Aktif --}}
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-5">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-semibold text-gray-900 text-sm">Dosen Aktif</h3>
                        <a href="{{ route('admin.dosen.index') }}" class="text-xs text-blue-600 hover:underline">Lihat Semua</a>
                    </div>
                    <div class="space-y-3">
                        @forelse($dosenAktif as $d)
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-full flex items-center justify-center text-white text-sm font-bold flex-shrink-0"
                                 style="background:{{ $d['color'] }}">
                                {{ strtoupper(substr($d['nama'], 0, 1)) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900 truncate">{{ $d['nama'] }}</p>
                                <p class="text-xs text-gray-400 truncate">{{ $d['mk'] }}</p>
                            </div>
                            <a href="{{ route('admin.dosen.index') }}"
                               class="text-xs px-2 py-1 rounded-lg bg-gray-100 text-gray-600 hover:bg-gray-200 transition flex-shrink-0">
                                Detail
                            </a>
                        </div>
                        @empty
                        <p class="text-sm text-gray-400 text-center py-4">Belum ada data dosen</p>
                        @endforelse
                    </div>
                    <a href="{{ route('admin.dosen.create') }}"
                       class="mt-5 w-full flex items-center justify-center gap-1 text-sm py-2 rounded-xl border-2 border-dashed border-gray-200 text-gray-400 hover:border-blue-300 hover:text-blue-500 transition">
                        <i class="bi bi-plus-lg text-xs"></i> Tambah Dosen
                    </a>
                </div>
            </div>

            {{-- MATA KULIAH + ROLES --}}
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">

                {{-- Mata Kuliah --}}
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-50">
                        <h3 class="font-semibold text-gray-900 text-sm">Mata Kuliah Semester Ini</h3>
                        <a href="{{ route('admin.matakuliah.index') }}" class="text-xs text-blue-600 hover:underline">Kelola</a>
                    </div>
                    <div class="divide-y divide-gray-50">
                        @forelse($mataKuliahList as $mk)
                        <div class="flex items-center gap-3 px-5 py-3 hover:bg-gray-50 transition">
                            <div class="w-8 h-8 rounded-lg flex items-center justify-center text-white text-xs font-bold flex-shrink-0"
                                 style="background:{{ $mk['color'] }}">
                                {{ substr($mk['kode'], -3) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <p class="text-sm font-medium text-gray-900">{{ $mk['nama'] }}</p>
                                <p class="text-xs text-gray-400">{{ $mk['kode'] }} &bull; {{ $mk['sks'] }} SKS</p>
                            </div>
                            <span class="text-xs px-2 py-0.5 rounded-full bg-indigo-50 text-indigo-700 font-medium flex-shrink-0">
                                {{ $mk['kelas'] }} Kelas
                            </span>
                        </div>
                        @empty
                        <p class="text-sm text-gray-400 text-center py-8">Belum ada mata kuliah</p>
                        @endforelse
                    </div>
                    <div class="px-5 py-3 border-t border-gray-50">
                        <a href="{{ route('admin.matakuliah.create') }}"
                           class="flex items-center justify-center gap-1 text-sm text-blue-600 hover:text-blue-800 transition">
                            <i class="bi bi-plus-circle text-xs"></i> Tambah Mata Kuliah
                        </a>
                    </div>
                </div>

                {{-- Roles --}}
                <div class="bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-50">
                        <h3 class="font-semibold text-gray-900 text-sm">Roles &amp; Permissions</h3>
                    </div>
                    <div class="p-5 space-y-4">
                        @php
                        $roles = [
                            ['name'=>'Admin',     'desc'=>'Akses penuh ke semua fitur sistem', 'users'=>$totalUsers,      'color'=>'#DC2626','bg'=>'#FEF2F2'],
                            ['name'=>'Dosen',     'desc'=>'Kelola jadwal, nilai, dan absensi', 'users'=>$totalDosen,      'color'=>'#1D4ED8','bg'=>'#EFF6FF'],
                            ['name'=>'Mahasiswa', 'desc'=>'Lihat jadwal, isi KRS, cek nilai',  'users'=>$totalMahasiswa,  'color'=>'#059669','bg'=>'#F0FDF4'],
                        ];
                        $perms = ['manage-users','manage-jadwal','manage-krs','input-nilai','view-laporan','manage-roles'];
                        @endphp
                        @foreach($roles as $role)
                        <div class="flex items-start gap-3 p-3 rounded-xl" style="background:{{ $role['bg'] }}">
                            <div class="w-9 h-9 rounded-xl flex items-center justify-center flex-shrink-0"
                                 style="background:{{ $role['color'] }}22; color:{{ $role['color'] }}">
                                <i class="bi bi-shield-fill text-sm"></i>
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2">
                                    <p class="font-semibold text-gray-900 text-sm">{{ $role['name'] }}</p>
                                    <span class="text-xs font-medium px-2 py-0.5 rounded-full text-white"
                                          style="background:{{ $role['color'] }}">
                                        {{ $role['users'] }} user
                                    </span>
                                </div>
                                <p class="text-xs text-gray-500 mt-0.5">{{ $role['desc'] }}</p>
                            </div>
                        </div>
                        @endforeach
                        <div class="pt-2 border-t border-gray-100">
                            <p class="text-xs text-gray-500 font-medium mb-2">Permissions Terdaftar</p>
                            <div class="flex flex-wrap gap-1">
                                @foreach($perms as $perm)
                                <span class="text-xs px-2 py-0.5 rounded-full bg-gray-100 text-gray-600 font-mono">{{ $perm }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>