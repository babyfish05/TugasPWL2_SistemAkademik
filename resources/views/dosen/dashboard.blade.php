<x-app-layout>

    <div class="py-2">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-1">

            <!-- Welcome Card -->
            <div class="rounded-2xl p-6 text-white shadow-lg mb-6"
                 style="background: linear-gradient(135deg,#1D4ED8,#3B82F6);">

                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-200 text-sm font-medium mb-1">Selamat datang kembali</p>
                        <h2 class="text-2xl font-bold">
                            {{ Auth::user()->name }}
                        </h2>
                        <p class="mt-2 opacity-90 text-sm">
                            Semester Genap 2025/2026 &mdash; Kelola kelas dan jadwal mengajarmu.
                        </p>
                    </div>
                    <div class="hidden md:flex w-16 h-16 rounded-full bg-white/20 items-center justify-center text-3xl">
                        <i class="bi bi-person-workspace"></i>
                    </div>
                </div>

                <div class="flex gap-3 mt-4">
                    <a href="{{ route('dosen.jadwal') }}"
                       class="bg-white text-blue-700 px-4 py-2 rounded-lg font-semibold text-sm hover:bg-blue-50 transition">
                        Lihat Jadwal
                    </a>
                    <a href="#"
                       class="bg-white/20 text-white border border-white/30 px-4 py-2 rounded-lg font-semibold text-sm hover:bg-white/30 transition">
                        Input Nilai
                    </a>
                </div>
            </div>

            <!-- Statistik -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">

                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-gray-500 text-sm">Mata Kuliah</p>
                        <span class="w-8 h-8 rounded-lg bg-blue-50 flex items-center justify-center text-blue-600">
                            <i class="bi bi-journal-bookmark text-sm"></i>
                        </span>
                    </div>
                    <h3 class="text-3xl font-bold text-gray-900">
                        {{ $totalMataKuliah ?? 3 }}
                    </h3>
                    <p class="text-gray-400 text-xs mt-1">Diampu semester ini</p>
                </div>

                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-gray-500 text-sm">Total Mahasiswa</p>
                        <span class="w-8 h-8 rounded-lg bg-indigo-50 flex items-center justify-center text-indigo-600">
                            <i class="bi bi-people text-sm"></i>
                        </span>
                    </div>
                    <h3 class="text-3xl font-bold text-gray-900">
                        {{ $totalMahasiswa ?? 87 }}
                    </h3>
                    <p class="text-gray-400 text-xs mt-1">Dari semua kelas</p>
                </div>

                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-gray-500 text-sm">Pertemuan Hari Ini</p>
                        <span class="w-8 h-8 rounded-lg bg-green-50 flex items-center justify-center text-green-600">
                            <i class="bi bi-calendar-check text-sm"></i>
                        </span>
                    </div>
                    <h3 class="text-3xl font-bold text-gray-900">
                        {{ $pertemuanHariIni ?? 2 }}
                    </h3>
                    <p class="text-gray-400 text-xs mt-1">Kelas hari ini</p>
                </div>

                <div class="bg-white p-5 rounded-xl shadow-sm border border-gray-100">
                    <div class="flex items-center justify-between mb-2">
                        <p class="text-gray-500 text-sm">Nilai Belum Diinput</p>
                        <span class="w-8 h-8 rounded-lg bg-orange-50 flex items-center justify-center text-orange-600">
                            <i class="bi bi-exclamation-circle text-sm"></i>
                        </span>
                    </div>
                    <h3 class="text-3xl font-bold text-gray-900">
                        {{ $nilaiBelumInput ?? 12 }}
                    </h3>
                    <p class="text-gray-400 text-xs mt-1">Perlu diisi segera</p>
                </div>

            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">

                <!-- Mata Kuliah Diampu -->
                <div class="lg:col-span-2">

                    <div class="flex justify-between items-center mb-3">
                        <h3 class="text-lg font-semibold text-gray-900">Mata Kuliah Diampu</h3>
                        <a href="#" class="text-blue-600 text-sm hover:underline">Lihat Semua</a>
                    </div>

                    <div class="space-y-3">

                        @php
                        $mataKuliah = $mataKuliahDiampu ?? [
                            [
                                'nama'  => 'Basis Data Lanjut',
                                'kode'  => 'IF-301',
                                'kelas' => 'A',
                                'sks'   => 3,
                                'mhs'   => 32,
                                'hari'  => 'Senin',
                                'jam'   => '07.30 - 09.10',
                                'ruang' => 'GK-204',
                                'color' => '#5B5FF7',
                            ],
                            [
                                'nama'  => 'Pemrograman Web',
                                'kode'  => 'IF-215',
                                'kelas' => 'B',
                                'sks'   => 3,
                                'mhs'   => 28,
                                'hari'  => 'Selasa',
                                'jam'   => '10.00 - 11.40',
                                'ruang' => 'Lab-B1',
                                'color' => '#10B981',
                            ],
                            [
                                'nama'  => 'Kecerdasan Buatan',
                                'kode'  => 'IF-412',
                                'kelas' => 'A',
                                'sks'   => 4,
                                'mhs'   => 27,
                                'hari'  => 'Rabu',
                                'jam'   => '13.00 - 15.30',
                                'ruang' => 'GK-301',
                                'color' => '#F97316',
                            ],
                        ];
                        @endphp

                        @foreach($mataKuliah as $mk)
                        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4 flex items-center gap-4">

                            <div class="w-12 h-12 rounded-xl flex items-center justify-center text-white font-bold text-lg flex-shrink-0"
                                 style="background: {{ $mk['color'] }}">
                                {{ strtoupper(substr($mk['nama'], 0, 1)) }}
                            </div>

                            <div class="flex-1 min-w-0">
                                <div class="flex items-center gap-2 flex-wrap">
                                    <h4 class="font-semibold text-gray-900 text-sm">{{ $mk['nama'] }}</h4>
                                    <span class="text-xs px-2 py-0.5 rounded-full bg-gray-100 text-gray-500">
                                        Kelas {{ $mk['kelas'] }}
                                    </span>
                                </div>
                                <p class="text-xs text-gray-400 mt-0.5">
                                    {{ $mk['kode'] }} &bull; {{ $mk['sks'] }} SKS &bull; {{ $mk['hari'] }} {{ $mk['jam'] }} &bull; {{ $mk['ruang'] }}
                                </p>
                            </div>

                            <div class="text-right flex-shrink-0">
                                <div class="text-sm font-semibold text-gray-900">{{ $mk['mhs'] }}</div>
                                <div class="text-xs text-gray-400">Mahasiswa</div>
                            </div>

                        </div>
                        @endforeach

                    </div>
                </div>

                <!-- Jadwal Hari Ini -->
                <div>
                    <div class="flex justify-between items-center mb-3">
                        <h3 class="text-lg font-semibold text-gray-900">Jadwal Hari Ini</h3>
                        <span class="text-xs text-gray-400">{{ now()->translatedFormat('l') }}</span>
                    </div>

                    <div class="space-y-3">

                        @php
                        $jadwalHariIni = $jadwalToday ?? [
                            [
                                'nama'   => 'Basis Data Lanjut',
                                'jam'    => '07.30',
                                'selesai'=> '09.10',
                                'ruang'  => 'GK-204',
                                'status' => 'selesai',
                                'color'  => '#5B5FF7',
                            ],
                            [
                                'nama'   => 'Pemrograman Web',
                                'jam'    => '10.00',
                                'selesai'=> '11.40',
                                'ruang'  => 'Lab-B1',
                                'status' => 'berlangsung',
                                'color'  => '#10B981',
                            ],
                        ];
                        @endphp

                        @foreach($jadwalHariIni as $jadwal)
                        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-4">
                            <div class="flex items-start gap-3">
                                <div class="w-1 self-stretch rounded-full flex-shrink-0"
                                     style="background: {{ $jadwal['color'] }}"></div>
                                <div class="flex-1">
                                    <p class="text-sm font-semibold text-gray-900">{{ $jadwal['nama'] }}</p>
                                    <p class="text-xs text-gray-400 mt-0.5">
                                        {{ $jadwal['jam'] }} – {{ $jadwal['selesai'] }} &bull; {{ $jadwal['ruang'] }}
                                    </p>
                                    <div class="mt-2">
                                        @if($jadwal['status'] === 'selesai')
                                            <span class="text-xs px-2 py-0.5 rounded-full bg-green-100 text-green-700">Selesai</span>
                                        @elseif($jadwal['status'] === 'berlangsung')
                                            <span class="text-xs px-2 py-0.5 rounded-full bg-blue-100 text-blue-700 animate-pulse">Berlangsung</span>
                                        @else
                                            <span class="text-xs px-2 py-0.5 rounded-full bg-yellow-100 text-yellow-700">Akan Datang</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endforeach

                        @if(empty($jadwalHariIni))
                        <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6 text-center">
                            <i class="bi bi-calendar-x text-3xl text-gray-300"></i>
                            <p class="text-sm text-gray-400 mt-2">Tidak ada kelas hari ini</p>
                        </div>
                        @endif

                    </div>
                </div>

            </div>

            <!-- Tabel Jadwal Lengkap Minggu Ini -->
            <div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">

                <div class="p-4 border-b border-gray-100 flex items-center justify-between">
                    <h3 class="font-semibold text-gray-900">Jadwal Mengajar Minggu Ini</h3>
                    <a href="{{ route('dosen.jadwal') }}" class="text-sm text-blue-600 hover:underline">
                        Lihat Semua
                    </a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm">

                        <thead class="bg-gray-50 text-xs text-gray-500 uppercase tracking-wider">
                            <tr>
                                <th class="text-left px-4 py-3">Mata Kuliah</th>
                                <th class="text-left px-4 py-3">Kode</th>
                                <th class="text-left px-4 py-3">Kelas</th>
                                <th class="text-left px-4 py-3">Hari</th>
                                <th class="text-left px-4 py-3">Waktu</th>
                                <th class="text-left px-4 py-3">Ruang</th>
                                <th class="text-left px-4 py-3">Mahasiswa</th>
                                <th class="text-left px-4 py-3">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-50">

                            @php
                            $jadwalMinggu = $jadwalMingguIni ?? [
                                ['nama'=>'Basis Data Lanjut',  'kode'=>'IF-301','kelas'=>'A','hari'=>'Senin',  'jam'=>'07.30 - 09.10','ruang'=>'GK-204','mhs'=>32,'color'=>'#5B5FF7'],
                                ['nama'=>'Pemrograman Web',    'kode'=>'IF-215','kelas'=>'B','hari'=>'Selasa', 'jam'=>'10.00 - 11.40','ruang'=>'Lab-B1','mhs'=>28,'color'=>'#10B981'],
                                ['nama'=>'Kecerdasan Buatan',  'kode'=>'IF-412','kelas'=>'A','hari'=>'Rabu',   'jam'=>'13.00 - 15.30','ruang'=>'GK-301','mhs'=>27,'color'=>'#F97316'],
                                ['nama'=>'Basis Data Lanjut',  'kode'=>'IF-301','kelas'=>'B','hari'=>'Kamis',  'jam'=>'07.30 - 09.10','ruang'=>'GK-205','mhs'=>30,'color'=>'#5B5FF7'],
                                ['nama'=>'Kecerdasan Buatan',  'kode'=>'IF-412','kelas'=>'B','hari'=>'Jumat',  'jam'=>'09.00 - 11.30','ruang'=>'GK-302','mhs'=>27,'color'=>'#F97316'],
                            ];
                            @endphp

                            @foreach($jadwalMinggu as $row)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2">
                                        <span class="w-2 h-2 rounded-full flex-shrink-0"
                                              style="background:{{ $row['color'] }}"></span>
                                        <span class="font-medium text-gray-900">{{ $row['nama'] }}</span>
                                    </div>
                                </td>
                                <td class="px-4 py-3 text-gray-500">{{ $row['kode'] }}</td>
                                <td class="px-4 py-3">
                                    <span class="px-2 py-0.5 rounded-full bg-gray-100 text-gray-600 text-xs font-medium">
                                        Kelas {{ $row['kelas'] }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-gray-700">{{ $row['hari'] }}</td>
                                <td class="px-4 py-3 text-gray-700 whitespace-nowrap">{{ $row['jam'] }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $row['ruang'] }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $row['mhs'] }} orang</td>
                                <td class="px-4 py-3">
                                    <div class="flex gap-2">
                                        <a href="#"
                                           class="text-xs px-2 py-1 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 transition whitespace-nowrap">
                                            Input Nilai
                                        </a>
                                        <a href="#"
                                           class="text-xs px-2 py-1 rounded-lg bg-gray-100 text-gray-600 hover:bg-gray-200 transition whitespace-nowrap">
                                            Absensi
                                        </a>
                                    </div>
                                </td>
                            </tr>
                            @endforeach

                        </tbody>
                    </table>
                </div>

            </div>

        </div>
    </div>

</x-app-layout> 