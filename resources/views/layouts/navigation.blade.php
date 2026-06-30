{{-- resources/views/layouts/navigation.blade.php --}}

<nav class="fixed top-0 left-0 md:left-60 right-0 h-16 md:h-20 bg-white border-b border-gray-100 z-40 transition-all duration-300">

    <div class="h-full px-4 md:px-8 flex justify-between items-center gap-4">

        {{-- Hamburger + Logo (mobile) --}}
        <div class="flex items-center gap-3">

            <button
                @click="$dispatch('toggle-sidebar')"
                class="md:hidden p-2 rounded-lg text-gray-500 hover:bg-gray-100 transition"
                aria-label="Buka menu">
                <i class="bi bi-list text-xl"></i>
            </button>

            <div class="flex items-center md:hidden">
                <div class="w-8 h-8 bg-indigo-600 rounded-lg flex items-center justify-center text-white text-sm">
                    <i class="bi bi-mortarboard-fill"></i>
                </div>
                <span class="ml-2 font-bold text-gray-900">SiAkad</span>
            </div>

        </div>
        {{-- Right side --}}
        <div class="flex items-center gap-2 md:gap-5">

            <button class="sm:hidden p-2 rounded-lg text-gray-500 hover:bg-gray-100 transition" aria-label="Cari">
                <i class="bi bi-search text-lg"></i>
            </button>

            <span class="hidden lg:block text-gray-400 text-sm whitespace-nowrap">
                {{ now()->translatedFormat('l, d F Y') }}
            </span>

            <button class="relative p-2 rounded-lg text-gray-500 hover:bg-gray-100 transition" aria-label="Notifikasi">
                <i class="bi bi-bell text-lg"></i>
                <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-red-500 rounded-full"></span>
            </button>

            {{-- User dropdown --}}
            <div class="relative" x-data="{ open: false }" @click.outside="open = false">

                <button
                    @click="open = !open"
                    class="flex items-center gap-2 md:gap-3 border border-gray-200 rounded-xl px-2 md:px-4 py-1.5 md:py-2 hover:bg-gray-50 transition"
                    aria-haspopup="true"
                    :aria-expanded="open">

                    {{-- Avatar warna per role (Spatie) --}}
                    <div class="w-8 h-8 md:w-9 md:h-9 rounded-full text-white flex items-center justify-center font-semibold text-sm flex-shrink-0
                        @if(Auth::user()->hasRole('admin')) bg-red-600
                        @elseif(Auth::user()->hasRole('dosen')) bg-blue-600
                        @else bg-indigo-600
                        @endif">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>

                    <div class="hidden md:block text-left">
                        <div class="font-semibold text-sm text-gray-900 leading-tight">
                            {{ Auth::user()->name }}
                        </div>
                        <div class="text-xs text-gray-400 leading-tight">
                            @if(Auth::user()->hasRole('admin')) Admin
                            @elseif(Auth::user()->hasRole('dosen')) Dosen
                            @else Mahasiswa
                            @endif
                        </div>
                    </div>

                    <i class="bi bi-chevron-down text-xs text-gray-400 hidden md:block transition-transform duration-200"
                       :class="{ 'rotate-180': open }"></i>
                </button>

                {{-- Dropdown panel --}}
                <div
                    x-show="open"
                    x-transition:enter="transition ease-out duration-150"
                    x-transition:enter-start="opacity-0 scale-95 translate-y-1"
                    x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                    x-transition:leave="transition ease-in duration-100"
                    x-transition:leave-start="opacity-100 scale-100 translate-y-0"
                    x-transition:leave-end="opacity-0 scale-95 translate-y-1"
                    class="absolute right-0 mt-2 w-56 bg-white border border-gray-100 rounded-xl shadow-lg overflow-hidden z-50"
                    style="display: none;">

                    {{-- Header info user --}}
                    <div class="px-4 py-3 border-b border-gray-100 bg-gray-50">
                        <p class="text-sm font-semibold text-gray-900 truncate">{{ Auth::user()->name }}</p>
                        <p class="text-xs text-gray-500 truncate">{{ Auth::user()->email }}</p>
                        <span class="inline-flex items-center gap-1 mt-1.5 px-2 py-0.5 rounded-full text-xs font-medium
                            @if(Auth::user()->hasRole('admin')) bg-red-50 text-red-700
                            @elseif(Auth::user()->hasRole('dosen')) bg-blue-50 text-blue-700
                            @else bg-indigo-50 text-indigo-700
                            @endif">
                            @if(Auth::user()->hasRole('admin'))
                                <i class="bi bi-shield-check"></i> Admin
                            @elseif(Auth::user()->hasRole('dosen'))
                                <i class="bi bi-person-workspace"></i> Dosen
                            @else
                                <i class="bi bi-person-check"></i> Mahasiswa
                            @endif
                        </span>
                    </div>

                    {{-- Menu items --}}
                    <div class="py-1">

                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center gap-3 px-4 py-2.5 text-sm text-gray-700 hover:bg-gray-50 transition">
                            <i class="bi bi-person text-gray-400 w-4 text-center"></i>
                            Profil Saya
                        </a>

                        <div class="border-t border-gray-100 mt-1 pt-1">
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit"
                                    class="w-full flex items-center gap-3 px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 transition">
                                    <i class="bi bi-box-arrow-right w-4 text-center"></i>
                                    Keluar
                                </button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>

        </div>
    </div>
</nav>