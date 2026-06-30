<x-app-layout>
<div class="container mx-auto p-6">
   <div class="flex justify-between items-center mb-4">
    <h2 class="text-2xl font-bold">Data Dosen</h2>
     <div class="flex gap-2">

        <a href="{{ route('admin.admin.dosen.excel') }}"
           class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded">
            Export Excel
        </a>

        <a href="{{ route('admin.admin.dosen.pdf') }}"
           target="_blank"
           class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded">
            Export PDF
        </a>

        <a href="{{ route('admin.dosen.create') }}"
           class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded">
            Tambah Dosen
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
                    <th class="border px-4 py-2">NIDN</th>
                    <th class="border px-4 py-2">Nama Dosen</th>
                    <th class="border px-4 py-2">Aksi</th>
                </tr>
            </thead>

            <tbody>
                @forelse($dosen as $dsn)
                    <tr>
                        <td class="border px-4 py-2">
                            {{ $dsn->nidn }}
                        </td>

                        <td class="border px-4 py-2">
                            {{ $dsn->nama }}
                        </td>
                        <td class="border px-4 py-2">
                            <div class="flex gap-2 justify-center">

                                <a href="{{ route('admin.dosen.edit',$dsn) }}"
                                   class="bg-yellow-500 text-white px-3 py-1 rounded">
                                    Edit
                                </a>

                                <form action="{{ route('admin.dosen.destroy',$dsn) }}"
                                      method="POST">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            onclick="return confirm('Yakin hapus?')"
                                            class="bg-red-500 text-white px-3 py-1 rounded">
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
                            Data dosen belum tersedia
                        </td>
                    </tr>
                @endforelse
            </tbody>

        </table>
    </div>

    <div class="mt-4">
        {{ $dosen->links() }}
    </div>

</div>
</x-app-layout>