<x-app-layout>
    <div class="container mx-auto p-6">

        <h2 class="text-2xl font-bold mb-6">
            Tambah Jadwal
        </h2>

        @if ($errors->any())
            <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
                <ul class="list-disc ml-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-white shadow rounded-lg p-6">

            <form action="{{ route('admin.jadwal.store') }}" method="POST">

                @csrf

                <div class="mb-4">
                    <label class="block font-semibold mb-2">
                        Mata Kuliah
                    </label>

                    <select
                        name="kode_matakuliah"
                        class="w-full border rounded-lg px-3 py-2">

                        <option value="">-- Pilih Mata Kuliah --</option>

                        @foreach($matakuliah as $mk)
                            <option value="{{ $mk->kode_matakuliah }}">
                                {{ $mk->kode_matakuliah }} - {{ $mk->nama_matakuliah }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="mb-4">
                    <label class="block font-semibold mb-2">
                        Dosen
                    </label>

                    <select
                        name="nidn"
                        class="w-full border rounded-lg px-3 py-2">

                        <option value="">-- Pilih Dosen --</option>

                        @foreach($dosen as $dsn)
                            <option value="{{ $dsn->nidn }}">
                                {{ $dsn->nama }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="mb-4">
                    <label class="block font-semibold mb-2">
                        Kelas
                    </label>

                    <input
                        type="text"
                        name="kelas"
                        class="w-full border rounded-lg px-3 py-2"
                        value="{{ old('kelas') }}">
                </div>

                <div class="mb-4">
                    <label class="block font-semibold mb-2">
                        Hari
                    </label>

                    <select
                        name="hari"
                        class="w-full border rounded-lg px-3 py-2">

                        @foreach($haris as $hari)
                            <option value="{{ $hari }}">
                                {{ $hari }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="mb-6">
                    <label class="block font-semibold mb-2">
                        Jam
                    </label>

                    <input
                        type="time"
                        name="jam"
                        class="w-full border rounded-lg px-3 py-2"
                        value="{{ old('jam') }}">
                </div>

                <div class="flex gap-2">

                    <button
                        class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded">

                        Simpan

                    </button>

                    <a href="{{ route('admin.jadwal.index') }}"
                        class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded">

                        Kembali

                    </a>

                </div>

            </form>

        </div>

    </div>
</x-app-layout>