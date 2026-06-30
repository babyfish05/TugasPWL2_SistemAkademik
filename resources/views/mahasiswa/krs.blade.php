<x-app-layout>
    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-900">Kartu Rencana Studi (KRS)</h1>
                <p class="text-sm text-gray-500 mt-1">Semester Genap 2025/2026</p>
            </div>

            {{-- Alert --}}
            @if(session('success'))
                <div class="mb-4 p-4 bg-green-50 border border-green-200 text-green-700 rounded-xl text-sm flex items-center gap-2">
                    <i class="bi bi-check-circle-fill"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 p-4 bg-red-50 border border-red-200 text-red-700 rounded-xl text-sm flex items-center gap-2">
                    <i class="bi bi-exclamation-circle-fill"></i> {{ session('error') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- ===== PANEL KIRI ===== --}}
                <div class="space-y-4">

                    {{-- Form Input KRS --}}
                    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
                        <h2 class="font-semibold text-gray-900 text-sm mb-4 flex items-center gap-2">
                            <i class="bi bi-plus-circle text-indigo-600"></i>
                            Tambah Mata Kuliah
                        </h2>

                        @if($mahasiswa)
                        <form method="POST" action="{{ route('mahasiswa.krs.store') }}">
                            @csrf
                            <div class="mb-4">
                                <label class="block text-xs font-semibold text-gray-500 uppercase tracking-wider mb-2">
                                    Pilih Mata Kuliah
                                </label>
                                <select name="kode_matakuliah" required
                                    class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm text-gray-700
                                           focus:outline-none focus:border-indigo-400 focus:ring-2 focus:ring-indigo-100 bg-gray-50">
                                    <option value="">-- Pilih Mata Kuliah --</option>
                                    @forelse($mataKuliahList as $mk)
                                        <option value="{{ $mk->kode_matakuliah }}">
                                            [{{ $mk->kode_matakuliah }}] {{ $mk->nama_matakuliah }} — {{ $mk->sks }} SKS
                                        </option>
                                    @empty
                                        <option disabled>Semua mata kuliah sudah diambil</option>
                                    @endforelse
                                </select>
                                @error('kode_matakuliah')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                            <button type="submit"
                                class="w-full bg-indigo-600 text-white py-2.5 rounded-lg text-sm font-semibold hover:bg-indigo-700 transition">
                                <i class="bi bi-plus-lg mr-1"></i> Tambahkan ke KRS
                            </button>
                        </form>
                        @else
                            <div class="text-center py-6 text-gray-400 text-sm">
                                <i class="bi bi-exclamation-triangle text-2xl block mb-2 text-yellow-400"></i>
                                Data mahasiswa tidak ditemukan.<br>
                                <span class="text-xs">Hubungi admin untuk sinkronisasi akun.</span>
                            </div>
                        @endif
                    </div>

                    {{-- Ringkasan SKS --}}
                    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
                        <h2 class="font-semibold text-gray-900 text-sm mb-4 flex items-center gap-2">
                            <i class="bi bi-bar-chart text-indigo-600"></i>
                            Ringkasan SKS
                        </h2>
                        <div class="flex justify-between items-center mb-2">
                            <span class="text-xs text-gray-500">Total SKS Diambil</span>
                            <span class="text-sm font-bold {{ $totalSks > 21 ? 'text-red-600' : 'text-gray-900' }}">
                                {{ $totalSks }} / 24 SKS
                            </span>
                        </div>
                        <div class="h-3 bg-gray-100 rounded-full overflow-hidden mb-1">
                            <div class="h-3 rounded-full transition-all duration-500
                                {{ $totalSks > 21 ? 'bg-red-500' : ($totalSks > 16 ? 'bg-yellow-500' : 'bg-indigo-500') }}"
                                style="width: {{ min(100, ($totalSks / 24) * 100) }}%">
                            </div>
                        </div>
                        <p class="text-xs text-gray-400 mb-4">
                            Sisa: <strong>{{ 24 - $totalSks }} SKS</strong> lagi dapat diambil
                        </p>
                        <div class="grid grid-cols-2 gap-3">
                            <div class="bg-indigo-50 rounded-lg p-3 text-center">
                                <p class="text-2xl font-bold text-indigo-700">{{ $krsList->count() }}</p>
                                <p class="text-xs text-indigo-500 mt-0.5">Mata Kuliah</p>
                            </div>
                            <div class="bg-green-50 rounded-lg p-3 text-center">
                                <p class="text-2xl font-bold text-green-700">{{ $totalSks }}</p>
                                <p class="text-xs text-green-500 mt-0.5">Total SKS</p>
                            </div>
                        </div>
                    </div>

                    {{-- Export --}}
                    <div class="bg-white rounded-xl border border-gray-100 shadow-sm p-6">
                        <h2 class="font-semibold text-gray-900 text-sm mb-4 flex items-center gap-2">
                            <i class="bi bi-download text-indigo-600"></i>
                            Ekspor KRS
                        </h2>
                        <div class="space-y-2">
                            <a href="{{ route('krs.export.pdf') }}"
                               class="flex items-center gap-3 p-3 rounded-lg border border-red-100 bg-red-50
                                      text-red-700 hover:bg-red-100 transition text-sm font-medium">
                                <i class="bi bi-file-earmark-pdf text-lg"></i>
                                Download PDF
                            </a>
                        </div>
                    </div>

                </div>

                {{-- ===== PANEL KANAN: Daftar KRS ===== --}}
                <div class="lg:col-span-2 bg-white rounded-xl border border-gray-100 shadow-sm overflow-hidden">
                    <div class="flex items-center justify-between px-6 py-4 border-b border-gray-50">
                        <div>
                            <h2 class="font-semibold text-gray-900 text-sm">Daftar KRS Saya</h2>
                            @if($mahasiswa)
                                <p class="text-xs text-gray-400 mt-0.5">{{ $mahasiswa->nama }} — {{ $mahasiswa->npm }}</p>
                            @endif
                        </div>
                        <span class="text-xs bg-indigo-50 text-indigo-700 px-3 py-1 rounded-full font-semibold">
                            {{ $krsList->count() }} MK
                        </span>
                    </div>

                    @if($krsList->isEmpty())
                        <div class="flex flex-col items-center justify-center py-20 text-gray-400">
                            <i class="bi bi-clipboard-x text-5xl mb-3"></i>
                            <p class="text-sm font-medium text-gray-500">Belum ada mata kuliah di KRS</p>
                            <p class="text-xs mt-1">Tambahkan mata kuliah dari panel kiri</p>
                        </div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-gray-50 text-xs text-gray-400 uppercase tracking-wider">
                                    <tr>
                                        <th class="text-left px-4 py-3 w-8">No</th>
                                        <th class="text-left px-4 py-3">Mata Kuliah</th>
                                        <th class="text-left px-4 py-3">Dosen</th>
                                        <th class="text-left px-4 py-3 w-16">SKS</th>
                                        <th class="text-left px-4 py-3">Jadwal</th>
                                        <th class="text-left px-4 py-3 w-16">Kelas</th>
                                        <th class="text-left px-4 py-3 w-20">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @foreach($krsList as $i => $krs)
                                    <tr class="hover:bg-gray-50 transition">
                                        <td class="px-4 py-3 text-gray-400 text-xs">{{ $i + 1 }}</td>
                                        <td class="px-4 py-3">
                                            <p class="font-semibold text-gray-900 text-sm">{{ $krs['nama_matakuliah'] }}</p>
                                            <p class="text-xs text-gray-400 font-mono">{{ $krs['kode_matakuliah'] }}</p>
                                        </td>
                                        <td class="px-4 py-3 text-gray-600 text-xs">
                                            {{ $krs['dosen'] !== '-' ? $krs['dosen'] : '-' }}
                                        </td>
                                        <td class="px-4 py-3">
                                            <span class="inline-flex items-center justify-center px-2 py-1 rounded-full bg-indigo-50 text-indigo-700 text-xs font-bold whitespace-nowrap">
                                                {{ $krs['sks'] }} SKS
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-xs text-gray-600">
                                            @if($krs['hari'] !== '-')
                                                <span class="font-medium text-gray-800">{{ $krs['hari'] }}</span><br>
                                                <span class="text-gray-400">
                                                    {{-- Format jam: ambil HH:MM saja jika format datetime --}}
                                                    {{ strlen($krs['jam']) > 8 ? \Carbon\Carbon::parse($krs['jam'])->format('H:i') : $krs['jam'] }}
                                                </span>
                                            @else
                                                <span class="text-gray-300">-</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3">
                                            @if($krs['kelas'] !== '-')
                                                <span class="inline-flex items-center justify-center w-8 h-8 rounded-full bg-gray-100 text-gray-700 text-xs font-bold">
                                                    {{ $krs['kelas'] }}
                                                </span>
                                            @else
                                                <span class="text-gray-300 text-xs">-</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3">
                                            <form method="POST"
                                                  action="{{ route('mahasiswa.krs.destroy', $krs['id']) }}"
                                                  onsubmit="return confirm('Yakin ingin menghapus mata kuliah ini dari KRS?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                    class="inline-flex items-center gap-1 text-xs px-2.5 py-1.5 rounded-lg
                                                           bg-red-50 text-red-600 hover:bg-red-100 transition font-medium whitespace-nowrap">
                                                    <i class="bi bi-trash"></i> Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-indigo-50 border-t-2 border-indigo-100">
                                    <tr>
                                        <td colspan="3" class="px-4 py-3 text-sm font-bold text-gray-700">Total</td>
                                        <td class="px-4 py-3">
                                            <span class="inline-flex items-center justify-center px-2 py-1 rounded-full bg-indigo-100 text-indigo-700 text-xs font-bold whitespace-nowrap">
                                                {{ $totalSks }} SKS
                                            </span>
                                        </td>
                                        <td colspan="3"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    @endif
                </div>

            </div>
        </div>
    </div>
</x-app-layout>