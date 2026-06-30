<x-app-layout>
    <div class="max-w-3xl mx-auto py-8 px-4">

        <div class="bg-white shadow-lg rounded-2xl overflow-hidden">

            <div class="bg-gradient-to-r from-yellow-500 to-orange-500 p-6">
                <h2 class="text-2xl font-bold text-white">
                    Edit Dosen
                </h2>

                <p class="text-yellow-100 mt-1">
                    Perbarui data dosen pada sistem.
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
                      action="{{ route('admin.dosen.update', $dosen) }}">

                    @csrf
                    @method('PUT')

                    {{-- NIDN --}}
                    <div class="mb-5">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            NIDN
                        </label>

                        <input type="text"
                               name="nidn"
                               value="{{ old('nidn', $dosen->nidn) }}"
                               placeholder="Masukkan NIDN"
                               class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500">
                    </div>

                    {{-- NAMA DOSEN --}}
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Dosen
                        </label>

                        <input type="text"
                               name="nama"
                               value="{{ old('nama', $dosen->nama) }}"
                               placeholder="Masukkan Nama Dosen"
                               class="w-full border border-gray-300 rounded-xl px-4 py-3 focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500">
                    </div>

                    <div class="flex gap-3">

                        <a href="{{ route('admin.dosen.index') }}"
                           class="px-5 py-3 rounded-xl bg-gray-200 text-gray-700 hover:bg-gray-300 transition">
                            Kembali
                        </a>

                        <button type="submit"
                                class="px-5 py-3 rounded-xl bg-yellow-500 text-white hover:bg-yellow-600 transition">
                            Update Data
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>
</x-app-layout>