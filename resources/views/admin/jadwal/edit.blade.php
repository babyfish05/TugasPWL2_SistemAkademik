<x-app-layout>
    <div class="container mx-auto p-6">

        <h2 class="text-2xl font-bold mb-6">
            Edit Jadwal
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

            <form action="{{ route('admin.jadwal.update',$jadwal) }}" method="POST">

                @csrf
                @method('PUT')

                <div class="mb-4">

                    <label class="block font-semibold mb-2">
                        Mata Kuliah
                    </label>

                    <select
                        name="kode_matakuliah"
                        class="w-full border rounded-lg px-3 py-2">

                        @foreach($matakuliah as $mk)

                            <option
                                value="{{ $mk->kode_matakuliah }}"
                                {{ $jadwal->kode_matakuliah==$mk->kode_matakuliah ? 'selected':'' }}>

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

                        @foreach($dosen as $dsn)

                            <option
                                value="{{ $dsn->nidn }}"
                                {{ $jadwal->nidn==$dsn->nidn ? 'selected':'' }}>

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
                        value="{{ old('kelas',$jadwal->kelas) }}">

                </div>

                <div class="mb-4">

                    <label class="block font-semibold mb-2">
                        Hari
                    </label>

                    <select
                        name="hari"
                        class="w-full border rounded-lg px-3 py-2">

                        @foreach($haris as $hari)

                            <option
                                value="{{ $hari }}"
                                {{ $jadwal->hari==$hari ? 'selected':'' }}>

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
                        value="{{ old('jam',$jadwal->jam) }}">

                </div>

                <div class="flex gap-2">

                    <button
                        class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-2 rounded">

                        Update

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