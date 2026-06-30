<x-app-layout>
    <div class="container mx-auto p-6">

        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-bold">
                Data Jadwal
            </h2>

            <div class="flex gap-2">
            <a href="{{ route('admin.jadwal.excel') }}"
            class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                Export Excel
            </a>

            <a href="{{ route('admin.jadwal.pdf') }}"
            target="_blank"
            class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">
                Export PDF
            </a>
                <a href="{{ route('admin.jadwal.create') }}"
                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                    Tambah Jadwal
                </a>

            </div>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white shadow rounded-lg overflow-hidden">

            <table class="min-w-full border border-gray-200">

                <thead class="bg-gray-100">

                    <tr>

                        <th class="border px-4 py-2 text-center">No</th>

                        <th class="border px-4 py-2 text-left">
                            Mata Kuliah
                        </th>

                        <th class="border px-4 py-2 text-left">
                            Dosen
                        </th>

                        <th class="border px-4 py-2 text-center">
                            Kelas
                        </th>

                        <th class="border px-4 py-2 text-center">
                            Hari
                        </th>

                        <th class="border px-4 py-2 text-center">
                            Jam
                        </th>

                        <th class="border px-4 py-2 text-center">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody>

                @forelse($jadwal as $item)

                    <tr class="hover:bg-gray-50">

                        <td class="border px-4 py-2 text-center">
                            {{ $loop->iteration + ($jadwal->currentPage()-1) * $jadwal->perPage() }}
                        </td>

                        <td class="border px-4 py-2">
                            {{ $item->matakuliah->nama_matakuliah }}
                        </td>

                        <td class="border px-4 py-2">
                            {{ $item->dosen->nama }}
                        </td>

                        <td class="border px-4 py-2 text-center">
                            {{ $item->kelas }}
                        </td>

                        <td class="border px-4 py-2 text-center">
                            {{ $item->hari }}
                        </td>

                        <td class="border px-4 py-2 text-center">
                            {{ $item->jam }}
                        </td>

                        <td class="border px-4 py-2 text-center">

                            <div class="flex justify-center gap-2">

                                <a href="{{ route('admin.jadwal.edit', $item) }}"
                                    class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">
                                    Edit
                                </a>

                                <form action="{{ route('admin.jadwal.destroy', $item) }}"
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

                        <td colspan="7"
                            class="text-center py-4 text-gray-500">
                            Data Jadwal belum tersedia
                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-4">
            {{ $jadwal->links() }}
        </div>

    </div>
</x-app-layout>