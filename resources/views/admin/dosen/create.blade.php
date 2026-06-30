<x-app-layout>
    <div class="max-w-3xl mx-auto py-8 px-4">

        <div class="bg-white shadow-lg rounded-2xl overflow-hidden">

            <div class="bg-gradient-to-r from-green-600 to-emerald-600 p-6">
                <h2 class="text-2xl font-bold text-white">
                    Tambah Dosen
                </h2>

                <p class="text-green-100 mt-1">
                    Masukkan data dosen baru ke dalam sistem.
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

                <form method="POST"
                      action="{{ route('admin.dosen.store') }}">

                    @csrf

                    {{-- NIDN --}}
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            NIDN
                        </label>

                        <input type="text"
                               name="nidn"
                               value="{{ old('nidn') }}"
                               placeholder="Masukkan NIDN"
                               class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    </div>

                    {{-- NAMA DOSEN --}}
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Dosen
                        </label>

                        <input type="text"
                               name="nama"
                               value="{{ old('nama') }}"
                               placeholder="Masukkan Nama Dosen"
                               class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-green-500 focus:border-green-500">
                    </div>

                    <div class="flex gap-3">

                        <a href="{{ route('admin.dosen.index') }}"
                           class="px-5 py-3 rounded-xl bg-gray-200 text-gray-700 hover:bg-gray-300 transition">
                            Kembali
                        </a>

                        <button type="submit"
                                class="px-5 py-3 rounded-xl bg-green-600 text-white hover:bg-green-700 transition">
                            Simpan Data
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>
</x-app-layout>