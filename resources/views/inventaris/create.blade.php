<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800">
            Tambah Inventaris
        </h2>
    </x-slot>

    <div class="py-6 max-w-xl mx-auto">
        <form action="{{ route('inventaris.store') }}" method="POST"
              class="bg-white p-6 rounded shadow">
            @csrf

            <input type="text" name="nama_barang" placeholder="Nama Barang"
                   class="w-full mb-3 border p-2">

            <input type="text" name="kode_barang" placeholder="Kode Barang"
                   class="w-full mb-3 border p-2">

            <input type="text" name="kategori" placeholder="Kategori"
                   class="w-full mb-3 border p-2">

            <input type="number" name="jumlah" placeholder="Jumlah"
                   class="w-full mb-3 border p-2">

            <input type="text" name="kondisi" placeholder="Kondisi"
                   class="w-full mb-3 border p-2">

            <input type="text" name="lokasi" placeholder="Lokasi"
                   class="w-full mb-3 border p-2">

            <button class="bg-blue-500 text-black px-4 py-2 rounded">
                Simpan
            </button>
        </form>
    </div>
</x-app-layout>
