<x-app-layout>
    <div class="max-w-7xl mx-auto mt-10">

        {{-- Header --}}
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">
                    📦 Data Inventaris
                </h1>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Daftar barang inventaris prodi
                </p>
            </div>

            <a href="{{ route('inventaris.create') }}"
               class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-lg shadow">
                ➕ Tambah Inventaris
            </a>
        </div>

        {{-- Alert Success --}}
        @if (session('success'))
            <div class="mb-4 bg-green-100 border border-green-300 text-green-700 p-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        {{-- Table --}}
        <div class="bg-white dark:bg-gray-800 shadow-lg rounded-lg overflow-hidden">

            <table class="w-full border-collapse">
                <thead class="bg-gray-100 dark:bg-gray-700">
                    <tr class="text-left text-gray-700 dark:text-gray-200">
                        <th class="px-4 py-3">No</th>
                        <th class="px-4 py-3">Nama Barang</th>
                        <th class="px-4 py-3">Kode</th>
                        <th class="px-4 py-3">Kategori</th>
                        <th class="px-4 py-3">Jumlah</th>
                        <th class="px-4 py-3">Kondisi</th>
                        <th class="px-4 py-3">Lokasi</th>
                        <th class="px-4 py-3">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y dark:divide-gray-700">
                    @forelse ($inventaris as $item)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700">

                            <td class="px-4 py-3">
                                {{ $loop->iteration }}
                            </td>

                            <td class="px-4 py-3 font-medium text-gray-800 dark:text-gray-100">
                                {{ $item->nama_barang }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $item->kode_barang }}
                            </td>

                            <td class="px-4 py-3">
                                {{ $item->kategori }}
                            </td>

                            <td class="px-4 py-3 text-center">
                                {{ $item->jumlah }}
                            </td>

                            <td class="px-4 py-3 text-center">
                                @if ($item->kondisi == 'Baik')
                                    <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-sm">
                                        Baik
                                    </span>
                                @elseif ($item->kondisi == 'Rusak Ringan')
                                    <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-sm">
                                        Rusak Ringan
                                    </span>
                                @else
                                    <span class="bg-red-100 text-red-700 px-2 py-1 rounded text-sm">
                                        Rusak Berat
                                    </span>
                                @endif
                            </td>

                            <td class="px-4 py-3">
                                {{ $item->lokasi }}
                            </td>

                            <td class="px-4 py-3 text-center">
                                <div class="flex justify-center gap-2">

                                    <a href="{{ route('inventaris.edit', $item->id) }}"
                                       class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-1 rounded text-sm">
                                        Edit
                                    </a>

                                    <form action="{{ route('inventaris.destroy', $item->id) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin hapus data ini?')">
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded text-sm">
                                            Hapus
                                        </button>
                                    </form>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-6 text-gray-500">
                                Data inventaris belum tersedia
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

        </div>
    </div>
</x-app-layout>
