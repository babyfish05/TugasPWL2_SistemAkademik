{{-- resources/views/layouts/sidebar.blade.php --}}

<div
    x-data="{ open: false }"
    @toggle-sidebar.window="open = !open"
    @keydown.escape.window="open = false">

    {{-- Overlay mobile --}}
    <div
        x-show="open"
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0"
        x-transition:enter-end="opacity-100"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100"
        x-transition:leave-end="opacity-0"
        @click="open = false"
        class="fixed inset-0 bg-black/30 backdrop-blur-sm z-40 md:hidden"
        style="display: none;">
    </div>

    {{-- Sidebar --}}
    <aside
        :class="open ? 'translate-x-0' : '-translate-x-full md:translate-x-0'"
        class="fixed top-0 left-0 w-60 h-screen bg-white border-r border-gray-100 flex flex-col z-50 transition-transform duration-300">

        {{-- Logo --}}
        <div class="px-5 h-16 md:h-20 flex items-center justify-between border-b border-gray-100 flex-shrink-0">
            <div class="flex items-center">
                <div class="w-9 h-9 bg-indigo-600 rounded-xl flex items-center justify-center text-white">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>
                <span class="ml-3 font-bold text-gray-900 text-lg">SiAkad</span>
            </div>
            <button
                @click="open = false"
                class="md:hidden p-1.5 rounded-lg text-gray-400 hover:bg-gray-100 transition"
                aria-label="Tutup menu">
                <i class="bi bi-x-lg text-lg"></i>
            </button>
        </div>

        {{-- Menu scrollable --}}
        <div class="flex-1 overflow-y-auto">
            <nav class="p-4 space-y-0.5">

                {{-- ===================== MAHASISWA ===================== --}}
                @if(Auth::user()->hasRole('mahasiswa'))

                <p class="px-4 py-2 text-[10px] font-semibold text-gray-400 uppercase tracking-widest">Akademik</p>

                <a href="{{ route('mahasiswa.dashboard') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition
                          {{ request()->routeIs('mahasiswa.dashboard') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i class="bi bi-grid w-4 text-center"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('mahasiswa.jadwal') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition
                          {{ request()->routeIs('mahasiswa.jadwal') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i class="bi bi-calendar-week w-4 text-center"></i>
                    <span>Jadwal</span>
                </a>

                <a href="{{ route('mahasiswa.krs') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition
                          {{ request()->routeIs('mahasiswa.krs') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i class="bi bi-clipboard-check w-4 text-center"></i>
                    <span>KRS</span>
                </a>

                {{-- ===================== DOSEN ===================== --}}
                @elseif(Auth::user()->hasRole('dosen'))

                <p class="px-4 py-2 text-[10px] font-semibold text-gray-400 uppercase tracking-widest">Pengajaran</p>

                <a href="{{ route('dosen.dashboard') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition
                          {{ request()->routeIs('dosen.dashboard') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i class="bi bi-grid w-4 text-center"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('dosen.jadwal') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition
                          {{ request()->routeIs('dosen.jadwal') ? 'bg-blue-50 text-blue-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i class="bi bi-calendar-week w-4 text-center"></i>
                    <span>Jadwal Mengajar</span>
                </a>

                {{-- Menu dosen lain belum ada route-nya, pakai href="#" sementara --}}
                <a href="#"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition text-gray-600 hover:bg-gray-50 hover:text-gray-900">
                    <i class="bi bi-journal-bookmark w-4 text-center"></i>
                    <span>Mata Kuliah</span>
                </a>

                <a href="#"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition text-gray-600 hover:bg-gray-50 hover:text-gray-900">
                    <i class="bi bi-people w-4 text-center"></i>
                    <span>Data Mahasiswa</span>
                </a>

                <a href="#"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition text-gray-600 hover:bg-gray-50 hover:text-gray-900">
                    <i class="bi bi-bar-chart w-4 text-center"></i>
                    <span>Input Nilai</span>
                </a>

                <a href="#"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition text-gray-600 hover:bg-gray-50 hover:text-gray-900">
                    <i class="bi bi-clipboard-check w-4 text-center"></i>
                    <span>Absensi</span>
                </a>

                {{-- ===================== ADMIN ===================== --}}
                @elseif(Auth::user()->hasRole('admin'))

                <p class="px-4 py-2 text-[10px] font-semibold text-gray-400 uppercase tracking-widest">
                    Manajemen
                </p>

                <a href="{{ route('admin.dashboard') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition
                          {{ request()->routeIs('admin.dashboard') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i class="bi bi-speedometer2 w-4 text-center"></i>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin.mahasiswa.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition
                          {{ request()->routeIs('admin.mahasiswa.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i class="bi bi-people w-4 text-center"></i>
                    <span>Mahasiswa</span>
                </a>

                <a href="{{ route('admin.dosen.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition
                          {{ request()->routeIs('admin.dosen.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i class="bi bi-person-workspace w-4 text-center"></i>
                    <span>Dosen</span>
                </a>

                <a href="{{ route('admin.matakuliah.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition
                          {{ request()->routeIs('admin.matakuliah.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i class="bi bi-journal-bookmark w-4 text-center"></i>
                    <span>Mata Kuliah</span>
                </a>

                <a href="{{ route('admin.jadwal.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition
                          {{ request()->routeIs('admin.jadwal.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i class="bi bi-calendar-week w-4 text-center"></i>
                    <span>Jadwal</span>
                </a>

                <a href="{{ route('admin.krs.index') }}"
                   class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition
                          {{ request()->routeIs('admin.krs.*') ? 'bg-indigo-50 text-indigo-600' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                    <i class="bi bi-clipboard-check w-4 text-center"></i>
                    <span>KRS</span>
                </a>

                @endif

                {{-- Profil — semua role --}}
                <div class="pt-2">
                    <div class="border-t border-gray-100 pt-2">
                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center gap-3 px-4 py-2.5 rounded-lg text-sm font-medium transition
                                  {{ request()->routeIs('profile.*') ? 'bg-gray-100 text-gray-900' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' }}">
                            <i class="bi bi-person w-4 text-center"></i>
                            <span>Profil</span>
                        </a>
                    </div>
                </div>

            </nav>
        </div>

        {{-- Card bantuan --}}
        <div class="p-4 flex-shrink-0">
            <div class="bg-indigo-50 rounded-xl p-4 border border-indigo-100">
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-full bg-indigo-100 flex items-center justify-center flex-shrink-0">
                        <i class="bi bi-headset text-indigo-600"></i>
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-indigo-700">Butuh bantuan?</p>
                        <p class="text-xs text-gray-500">Hubungi admin kampus</p>
                    </div>
                </div>
            </div>
        </div>

    </aside>
</div>