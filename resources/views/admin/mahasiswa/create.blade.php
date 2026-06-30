<x-app-layout>
    <div class="max-w-3xl mx-auto py-8 px-4">

        <div class="bg-white shadow-lg rounded-2xl overflow-hidden">

            <div class="bg-gradient-to-r from-blue-600 to-indigo-600 p-6">
                <h2 class="text-2xl font-bold text-white">
                    Tambah Mahasiswa
                </h2>
                <p class="text-blue-100 mt-1">
                    Masukkan data mahasiswa baru ke dalam sistem.
                </p>
            </div>

            <div class="p-6">

                @if ($errors->any())
                    <div class="mb-4 bg-red-100 border border-red-300 text-red-700 p-4 rounded-lg">
                        <ul class="list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.mahasiswa.store') }}">
                    @csrf

                    {{-- NPM --}}
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            NPM
                        </label>

                        <input type="text"
                            name="npm"
                            value="{{ old('npm') }}"
                            placeholder="Masukkan NPM"
                            class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500">
                    </div>

                    {{-- DOSEN PEMBIMBING --}}
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Dosen Pembimbing
                        </label>

                        <select name="nidn"
                            class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500">

                            <option value="">
                                -- Pilih Dosen --
                            </option>

                            @foreach($dosen as $dsn)
                                <option value="{{ $dsn->nidn }}"
                                    {{ old('nidn') == $dsn->nidn ? 'selected' : '' }}>
                                    {{ $dsn->nidn }} - {{ $dsn->nama }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    {{-- NAMA --}}
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Mahasiswa
                        </label>

                        <input type="text"
                            name="nama"
                            value="{{ old('nama') }}"
                            placeholder="Masukkan Nama Mahasiswa"
                            class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div class="flex gap-3">
                        <a href="{{ route('admin.mahasiswa.index') }}"
                            class="px-5 py-3 rounded-xl bg-gray-200 text-gray-700 hover:bg-gray-300 transition">
                            Kembali
                        </a>

                        <button type="submit"
                            class="px-5 py-3 rounded-xl bg-blue-600 text-white hover:bg-blue-700 transition">
                            Simpan Data
                        </button>
                    </div>

                </form>

            </div>

        </div>

    </div>
</x-app-layout>