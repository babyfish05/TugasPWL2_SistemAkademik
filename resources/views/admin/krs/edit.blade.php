<x-app-layout>
    <div class="container mx-auto p-6">

        <div class="max-w-2xl mx-auto bg-white shadow-lg rounded-lg p-6">

            <h2 class="text-2xl font-bold mb-6">
                Edit Data KRS
            </h2>

            @if ($errors->any())
                <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

        <form action="{{ route('admin.krs.update', $krs->id) }}" method="POST">
            @csrf
            @method('PUT')

                {{-- Mahasiswa --}}
                <div class="mb-4">
                    <label class="block font-semibold mb-2">
                        Mahasiswa
                    </label>

                    <select
                        name="npm"
                        class="w-full border rounded-lg px-4 py-2"
                        required>

                        <option value="">-- Pilih Mahasiswa --</option>

                        @foreach($mahasiswa as $mhs)
                            <option
                                value="{{ $mhs->npm }}"
                                {{ old('npm', $krs->npm) == $mhs->npm ? 'selected' : '' }}>
                                {{ $mhs->npm }} - {{ $mhs->nama }}
                            </option>
                        @endforeach

                    </select>
                </div>

                {{-- Mata Kuliah --}}
                <div class="mb-4">
                    <label class="block font-semibold mb-2">
                        Mata Kuliah
                    </label>

                    <select
                        name="kode_matakuliah"
                        class="w-full border rounded-lg px-4 py-2"
                        required>

                        <option value="">-- Pilih Mata Kuliah --</option>

                        @foreach($matakuliah as $mk)
                            <option
                                value="{{ $mk->kode_matakuliah }}"
                                {{ old('kode_matakuliah', $krs->kode_matakuliah) == $mk->kode_matakuliah ? 'selected' : '' }}>
                                {{ $mk->kode_matakuliah }} - {{ $mk->nama_matakuliah }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <div class="flex justify-end gap-3 mt-6">

                    <a href="{{ route('admin.krs.index') }}"
                        class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded">
                        Batal
                    </a>

                    <button
                        type="submit"
                        class="bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-2 rounded">
                        Update
                    </button>

                </div>

            </form>

        </div>

    </div>
</x-app-layout>