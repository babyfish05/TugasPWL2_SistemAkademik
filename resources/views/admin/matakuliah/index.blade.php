<x-app-layout>
    <div class="container mx-auto p-6">

        {{-- Header --}}
        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-bold">
                Data Mata Kuliah
            </h2>

            <div class="flex gap-2">

                <a href="{{ route('admin.matakuliah.excel') }}"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                    Export Excel
                </a>

                <a href="{{ route('admin.matakuliah.pdf') }}"
                    target="_blank"
                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">
                    Export PDF
                </a>

                <a href="{{ route('admin.matakuliah.create') }}"
                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                    Tambah Mata Kuliah
                </a>

            </div>
        </div>

        {{-- Alert --}}
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        {{-- Table --}}
        <div class="bg-white shadow rounded-lg overflow-hidden">

            <table class="min-w-full border border-gray-200">

                <thead class="bg-gray-100">

                    <tr>

                        <th class="border px-4 py-2 text-left">
                            Kode Mata Kuliah
                        </th>

                        <th class="border px-4 py-2 text-left">
                            Nama Mata Kuliah
                        </th>

                        <th class="border px-4 py-2 text-center">
                            SKS
                        </th>

                        <th class="border px-4 py-2 text-center">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody>

                    @forelse($matakuliah as $mk)

                        <tr class="hover:bg-gray-50">

                            <td class="border px-4 py-2">
                                {{ $mk->kode_matakuliah }}
                            </td>

                            <td class="border px-4 py-2">
                                {{ $mk->nama_matakuliah }}
                            </td>

                            <td class="border px-4 py-2 text-center">
                                {{ $mk->sks }}
                            </td>

                            <td class="border px-4 py-2 text-center">

                                <div class="flex justify-center gap-2">

                                    <a href="{{ route('admin.matakuliah.edit', $mk) }}"
                                        class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">
                                        Edit
                                    </a>

                                    <form
                                        action="{{ route('admin.matakuliah.destroy', $mk) }}"
                                        method="POST"
                                        onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded">
                                            Hapus
                                        </button>

                                    </form>

                                </div>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="4"
                                class="text-center py-4 text-gray-500">
                                Data Mata Kuliah belum tersedia
                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        {{-- Pagination --}}
        <div class="mt-4">
            {{ $matakuliah->links() }}
        </div>

    </div>
</x-app-layout>