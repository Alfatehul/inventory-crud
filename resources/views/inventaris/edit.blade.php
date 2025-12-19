<x-app-layout>
    <div class="max-w-4xl mx-auto mt-10">

        {{-- Card --}}
        <div class="bg-white dark:bg-gray-800 shadow-lg rounded-lg p-8">

            {{-- Title --}}
            <div class="mb-6 border-b pb-3">
                <h1 class="text-2xl font-bold text-gray-800 dark:text-gray-100">
                    ✏️ Edit Inventaris
                </h1>
                <p class="text-sm text-gray-500 dark:text-gray-400">
                    Perbarui data barang inventaris
                </p>
            </div>

            {{-- Error --}}
            @if ($errors->any())
                <div class="mb-6 bg-red-100 border border-red-300 text-red-700 p-4 rounded">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('inventaris.update', $inventaris->id) }}" method="POST">
                @csrf
                @method('PUT')

                {{-- Grid --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                    {{-- Nama --}}
                    <div>
                        <label class="block mb-1 font-medium text-gray-700 dark:text-gray-200">
                            Nama Barang
                        </label>
                        <input type="text" name="nama_barang"
                            value="{{ old('nama_barang', $inventaris->nama_barang) }}"
                            class="w-full border-gray-300 rounded-lg focus:ring focus:ring-blue-200"
                            required>
                    </div>

                    {{-- Kode --}}
                    <div>
                        <label class="block mb-1 font-medium text-gray-700 dark:text-gray-200">
                            Kode Barang
                        </label>
                        <input type="text" name="kode_barang"
                            value="{{ old('kode_barang', $inventaris->kode_barang) }}"
                            class="w-full border-gray-300 rounded-lg focus:ring focus:ring-blue-200"
                            required>
                    </div>

                    {{-- Kategori --}}
                    <div>
                        <label class="block mb-1 font-medium text-gray-700 dark:text-gray-200">
                            Kategori
                        </label>
                        <input type="text" name="kategori"
                            value="{{ old('kategori', $inventaris->kategori) }}"
                            class="w-full border-gray-300 rounded-lg focus:ring focus:ring-blue-200"
                            required>
                    </div>

                    {{-- Jumlah --}}
                    <div>
                        <label class="block mb-1 font-medium text-gray-700 dark:text-gray-200">
                            Jumlah
                        </label>
                        <input type="number" name="jumlah"
                            value="{{ old('jumlah', $inventaris->jumlah) }}"
                            class="w-full border-gray-300 rounded-lg focus:ring focus:ring-blue-200"
                            required>
                    </div>

                    {{-- Kondisi --}}
                    <div>
                        <label class="block mb-1 font-medium text-gray-700 dark:text-gray-200">
                            Kondisi
                        </label>
                        <select name="kondisi"
                            class="w-full border-gray-300 rounded-lg focus:ring focus:ring-blue-200">
                            <option value="Baik" {{ $inventaris->kondisi == 'Baik' ? 'selected' : '' }}>Baik</option>
                            <option value="Rusak Ringan" {{ $inventaris->kondisi == 'Rusak Ringan' ? 'selected' : '' }}>Rusak Ringan</option>
                            <option value="Rusak Berat" {{ $inventaris->kondisi == 'Rusak Berat' ? 'selected' : '' }}>Rusak Berat</option>
                        </select>
                    </div>

                    {{-- Lokasi --}}
                    <div>
                        <label class="block mb-1 font-medium text-gray-700 dark:text-gray-200">
                            Lokasi
                        </label>
                        <input type="text" name="lokasi"
                            value="{{ old('lokasi', $inventaris->lokasi) }}"
                            class="w-full border-gray-300 rounded-lg focus:ring focus:ring-blue-200"
                            required>
                    </div>
                </div>

                {{-- Button --}}
                <div class="mt-8 flex gap-4">
                    <button
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2 rounded-lg shadow">
                        💾 Update
                    </button>

                    <a href="{{ route('inventaris.index') }}"
                        class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2 rounded-lg shadow">
                        ⬅ Kembali
                    </a>
                </div>

            </form>
        </div>
    </div>
</x-app-layout>
