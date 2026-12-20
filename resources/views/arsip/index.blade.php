<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Data Arsip</h2>
            @if (auth()->user()->bisaMengelolaArsip())
                <a href="{{ route('arsip.pilih') }}" class="inline-flex items-center px-4 py-2 bg-gray-800 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                    Tambah arsip
                </a>
            @endif
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            @if (session('status'))
                <div class="p-4 bg-green-100 text-green-800 rounded">{{ session('status') }}</div>
            @endif

            <form method="GET" action="{{ route('arsip.index') }}" class="flex flex-wrap gap-2">
                <input type="text" name="q" value="{{ $cari }}" placeholder="Cari nama, nomor akta, NIK, nomor seri, lokasi..."
                       class="w-full sm:w-96 rounded-md border-gray-300 shadow-sm text-sm">
                <select name="kategori" class="rounded-md border-gray-300 shadow-sm text-sm">
                    <option value="">Semua kategori</option>
                    @foreach (\App\Support\Kategori::semua() as $s => $info)
                        <option value="{{ $s }}" @selected($slug === $s)>{{ $info['nama'] }}</option>
                    @endforeach
                </select>
                <button class="px-4 py-2 bg-white border border-gray-300 rounded-md text-sm hover:bg-gray-50">Cari</button>
            </form>

            <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
                <table class="min-w-full text-sm">
                    <thead class="bg-gray-50 text-left text-gray-600">
                        <tr>
                            <th class="px-4 py-3">Nomor</th>
                            <th class="px-4 py-3">Kategori</th>
                            <th class="px-4 py-3">Judul</th>
                            <th class="px-4 py-3">Lokasi penyimpanan</th>
                            @if (auth()->user()->isAdminKabupaten())
                                <th class="px-4 py-3">KUA</th>
                            @endif
                            <th class="px-4 py-3">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @forelse ($arsip as $a)
                            @php $s = \App\Support\Kategori::slugDariKode($a->jenisArsip->kode); @endphp
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-mono text-xs">{{ $a->nomor_arsip }}</td>
                                <td class="px-4 py-3">{{ $a->jenisArsip->nama }}</td>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $a->judul }}</td>
                                <td class="px-4 py-3">{{ $a->lokasi_penyimpanan }}</td>
                                @if (auth()->user()->isAdminKabupaten())
                                    <td class="px-4 py-3">{{ $a->kua->nama ?? '-' }}</td>
                                @endif
                                <td class="px-4 py-3">
                                    <div class="flex gap-3">
                                        <a href="{{ route('arsip.show', ['kategori' => $s, 'arsip' => $a->id]) }}" class="text-indigo-700 underline">Lihat</a>
                                        @if (auth()->user()->bisaMengelolaArsip() && auth()->user()->kua_id === $a->kua_id)
                                            <a href="{{ route('arsip.edit', ['kategori' => $s, 'arsip' => $a->id]) }}" class="text-indigo-700 underline">Ubah</a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-gray-500">Belum ada arsip yang cocok.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{ $arsip->links() }}
        </div>
    </div>
</x-app-layout>
