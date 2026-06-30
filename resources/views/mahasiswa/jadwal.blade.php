```blade
<x-app-layout>

<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 style="font-size:1.1rem;font-weight:600;color:#111827;display:flex;align-items:center;gap:8px;margin:0">
        <i class="bi bi-calendar3 text-danger"></i> Jadwal Kuliah
    </h1>
</div>

<div style="background:#fff;border-radius:12px;border:1px solid #e5e7eb;overflow:hidden">

    {{-- Toolbar --}}
    <div style="padding:14px 20px;border-bottom:1px solid #f3f4f6">
        <form method="GET" style="max-width:360px">
            <div style="display:flex;align-items:center;gap:8px;border:1px solid #e5e7eb;border-radius:8px;padding:0 12px;height:38px;background:#fafafa">
                <i class="bi bi-search" style="color:#9ca3af;font-size:13px"></i>

                <input
                    type="text"
                    name="search"
                    value="{{ $search }}"
                    placeholder="Cari hari atau kelas..."
                    style="border:none;background:none;outline:none;width:100%;font-size:13px;color:#374151">
            </div>
        </form>
    </div>

    {{-- Table --}}
    <div style="overflow-x:auto">
        <table style="width:100%;border-collapse:collapse;min-width:850px">

            <thead>
                <tr style="background:#f9fafb;border-bottom:1px solid #e5e7eb">

                    <th style="padding:10px 20px;font-size:11px;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.6px;width:50px;text-align:center">
                        No
                    </th>

                    <th style="padding:10px 16px;font-size:11px;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.6px">
                        Matakuliah
                    </th>

                    <th style="padding:10px 16px;font-size:11px;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.6px">
                        Dosen
                    </th>

                    <th style="padding:10px 16px;font-size:11px;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.6px;width:90px;text-align:center">
                        Kelas
                    </th>

                    <th style="padding:10px 16px;font-size:11px;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.6px;width:120px">
                        Hari
                    </th>

                    <th style="padding:10px 16px;font-size:11px;font-weight:600;color:#9ca3af;text-transform:uppercase;letter-spacing:.6px;width:140px">
                        Jam
                    </th>

                </tr>
            </thead>

            <tbody>

                @php
                $hariConfig = [
                    'Senin'  => ['bg'=>'#E6F1FB','color'=>'#0C447C','dot'=>'#378ADD'],
                    'Selasa' => ['bg'=>'#EAF3DE','color'=>'#27500A','dot'=>'#639922'],
                    'Rabu'   => ['bg'=>'#FAEEDA','color'=>'#633806','dot'=>'#EF9F27'],
                    'Kamis'  => ['bg'=>'#FCEBEB','color'=>'#791F1F','dot'=>'#E24B4A'],
                    'Jumat'  => ['bg'=>'#E1F5EE','color'=>'#085041','dot'=>'#1D9E75'],
                    'Sabtu'  => ['bg'=>'#F1EFE8','color'=>'#444441','dot'=>'#888780'],
                ];
                @endphp

                @forelse($jadwal as $i => $j)

                @php
                    $h = $hariConfig[$j->hari] ?? [
                        'bg'=>'#F3F4F6',
                        'color'=>'#374151',
                        'dot'=>'#9CA3AF'
                    ];
                @endphp

                <tr style="border-bottom:1px solid #f3f4f6;transition:background .1s"
                    onmouseover="this.style.background='#fafafa'"
                    onmouseout="this.style.background='transparent'">

                    {{-- No --}}
                    <td style="padding:14px 20px;text-align:center;font-size:13px;color:#d1d5db;font-weight:500">
                        {{ $jadwal->firstItem() + $i }}
                    </td>

                    {{-- Mata Kuliah --}}
                    <td style="padding:14px 16px">
                        <div style="font-size:14px;font-weight:600;color:#111827">
                            {{ $j->matakuliah->nama_matakuliah ?? '-' }}
                        </div>

                        <div style="font-size:11px;color:#9ca3af;font-family:monospace;margin-top:1px">
                            {{ $j->kode_matakuliah }}
                        </div>
                    </td>

                    {{-- Dosen --}}
                    <td style="padding:14px 16px">
                        <div style="font-size:14px;font-weight:600;color:#111827">
                            {{ $j->dosen->nama ?? '-' }}
                        </div>

                        <div style="font-size:11px;color:#9ca3af;margin-top:1px">
                            Pengampu Matakuliah
                        </div>
                    </td>

                    {{-- Kelas --}}
                    <td style="padding:14px 16px;text-align:center">
                        <span style="
                            display:inline-flex;
                            align-items:center;
                            justify-content:center;
                            min-width:42px;
                            height:28px;
                            padding:0 10px;
                            border-radius:999px;
                            background:#eff6ff;
                            color:#1d4ed8;
                            border:1px solid #bfdbfe;
                            font-size:12px;
                            font-weight:600;
                        ">
                            {{ $j->kelas }}
                        </span>
                    </td>

                    {{-- Hari --}}
                    <td style="padding:14px 16px">
                        <span style="
                            display:inline-flex;
                            align-items:center;
                            gap:6px;
                            padding:4px 12px;
                            border-radius:999px;
                            background:{{ $h['bg'] }};
                            color:{{ $h['color'] }};
                            font-size:12px;
                            font-weight:600;
                        ">
                            <span style="
                                width:6px;
                                height:6px;
                                border-radius:50%;
                                background:{{ $h['dot'] }};
                            "></span>

                            {{ $j->hari }}
                        </span>
                    </td>

                    {{-- Jam --}}
                    <td style="padding:14px 16px">
                        <div style="display:flex;align-items:center;gap:5px;font-size:13px;color:#6b7280">
                            <i class="bi bi-clock"></i>
                            {{ \Carbon\Carbon::parse($j->jam)->format('H:i') }} WIB
                        </div>
                    </td>

                </tr>

                @empty

                <tr>
                    <td colspan="6" style="padding:56px 20px;text-align:center">

                        <i class="bi bi-calendar-x"
                           style="font-size:2.5rem;color:#e5e7eb;display:block;margin-bottom:10px">
                        </i>

                        <p style="font-size:14px;font-weight:600;color:#6b7280;margin:0 0 4px">
                            Tidak ada data jadwal
                        </p>

                        <p style="font-size:13px;color:#d1d5db;margin:0">
                            Belum ada jadwal perkuliahan
                        </p>

                    </td>
                </tr>

                @endforelse

            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if($jadwal->hasPages())
    <div style="padding:12px 20px;border-top:1px solid #f3f4f6;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:8px">

        <span style="font-size:13px;color:#9ca3af">
            Menampilkan
            <strong style="color:#374151">{{ $jadwal->firstItem() }}</strong>–
            <strong style="color:#374151">{{ $jadwal->lastItem() }}</strong>
            dari
            <strong style="color:#374151">{{ $jadwal->total() }}</strong>
            data
        </span>

        {{ $jadwal->appends(['search' => $search])->links() }}

    </div>
    @endif

</div>

</x-app-layout>
```
