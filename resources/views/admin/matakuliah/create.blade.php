<x-app-layout>
    <div class="container mx-auto p-6">

        <div class="bg-white shadow rounded-lg">

            <div class="border-b px-6 py-4">
                <h2 class="text-2xl font-bold">
                    Tambah Mata Kuliah
                </h2>
            </div>

            <div class="p-6">

                @if ($errors->any())
                    <div class="bg-red-100 text-red-700 p-4 rounded mb-4">
                        <ul class="list-disc ml-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form action="{{ route('admin.matakuliah.store') }}"
                    method="POST">

                    @csrf

                    <div class="mb-4">
                        <label class="block font-semibold mb-2">
                            Kode Mata Kuliah
                        </label>

                        <input
                            type="text"
                            name="kode_matakuliah"
                            value="{{ old('kode_matakuliah') }}"
                            class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-200"
                            placeholder="Contoh : IF001">

                    </div>

                    <div class="mb-4">
                        <label class="block font-semibold mb-2">
                            Nama Mata Kuliah
                        </label>

                        <input
                            type="text"
                            name="nama_matakuliah"
                            value="{{ old('nama_matakuliah') }}"
                            class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-200"
                            placeholder="Masukkan Nama Mata Kuliah">

                    </div>

                    <div class="mb-4">
                        <label class="block font-semibold mb-2">
                            SKS
                        </label>

                        <input
                            type="number"
                            name="sks"
                            value="{{ old('sks') }}"
                            min="1"
                            max="6"
                            class="w-full border rounded-lg px-4 py-2 focus:ring focus:ring-blue-200">

                    </div>

                    <div class="flex gap-2 mt-6">

                        <button
                            type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded">
                            Simpan
                        </button>

                        <a href="{{ route('admin.matakuliah.index') }}"
                            class="bg-gray-500 hover:bg-gray-600 text-white px-5 py-2 rounded">
                            Kembali
                        </a>

                    </div>

                </form>

            </div>

        </div>

    </div>
</x-app-layout>