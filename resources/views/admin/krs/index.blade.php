<x-app-layout>
    <div class="container mx-auto p-6">

        <div class="flex justify-between items-center mb-4">
            <h2 class="text-2xl font-bold">
                Data KRS
            </h2>

            <div class="flex gap-2">

                <a href="{{ route('admin.krs.excel') }}"
                    class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
                    Export Excel
                </a>

                <a href="{{ route('admin.krs.pdf') }}"
                    target="_blank"
                    class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">
                    Export PDF
                </a>

                <a href="{{ route('admin.krs.create') }}"
                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
                    Tambah KRS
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
                            NPM
                        </th>

                        <th class="border px-4 py-2 text-left">
                            Kode Mata Kuliah
                        </th>

                        <th class="border px-4 py-2 text-center">
                            Aksi
                        </th>

                    </tr>

                </thead>

                <tbody>

                @forelse($krsList as $krs)

                    <tr class="hover:bg-gray-50">

                        <td class="border px-4 py-2 text-center">
                            {{ $loop->iteration + ($krsList->currentPage()-1) * $krsList->perPage() }}
                        </td>

                        <td class="border px-4 py-2">
                            {{ $krs->npm }}
                        </td>

                        <td class="border px-4 py-2">
                            {{ $krs->kode_matakuliah }}
                        </td>

                        <td class="border px-4 py-2 text-center">

                            <div class="flex justify-center gap-2">

                             <a href="{{ route('admin.krs.edit', $krs->id) }}"
    class="bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded">
    Edit
</a>

<form action="{{ route('admin.krs.destroy', $krs->id) }}"
      method="POST"
      onsubmit="return confirm('Yakin ingin menghapus data ini?')">

    @csrf
    @method('DELETE')

    <button type="submit"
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
                            Data KRS belum tersedia
                        </td>

                    </tr>

                @endforelse

                </tbody>

            </table>

        </div>

        <div class="mt-4">
            {{ $krsList->links() }}
        </div>

    </div>
</x-app-layout>